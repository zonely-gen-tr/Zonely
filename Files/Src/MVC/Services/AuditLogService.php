<?php

declare(strict_types=1);

namespace Zonely\MVC\Services;

require_once __DIR__ . '/../I18n/Runtime.php';

require_once __DIR__ . '/AuditSql.php';
require_once __DIR__ . '/AuditPresentation.php';

final class AuditLogService
{
    private ?AuditPresentation $presentation = null;
    private bool $ready = false;
    private ?bool $sameSiteDatabase = null;
    private static bool $writing = false;

    public function __construct(
        private $db,
        public readonly string $host = '',
        private bool $legacy = true,
        private string $unit = '',
        private $accountDb = null
    ) {}

    public static function authorized(): bool
    {
        $id = (int) ($GLOBALS['getAccount']['id'] ?? 0);
        if (!$id || !function_exists('getMergedPermissions'))
            return false;
        $p = getMergedPermissions($id);
        if (is_string($p))
            $p = json_decode($p, true);
        return is_array($p) && in_array('logs', $p, true);
    }

    public static function host(): string
    {
        return strtolower((string) parse_url((string) ($GLOBALS['getSettings']['siteURL'] ?? ''), PHP_URL_HOST));
    }

    public static function runtime(): self
    {
        $db = $GLOBALS['loggedDb'] ?? $GLOBALS['db'] ?? null;
        if (!is_object($db) || !method_exists($db, 'prepare'))
            throw new \RuntimeException(\mvc_i18n_label('ui_4a4dfcc4b9c9ed19'));
        return new self($db, self::host(), true, (string) ($GLOBALS['getSettings']['cashName'] ?? ''), $GLOBALS['db'] ?? $db);
    }

    private function q(string $sql, array $p = [])
    {
        $s = $this->db->prepare($sql);
        $s->execute($p);
        return $s;
    }

    private function presenter(): AuditPresentation
    {
        return $this->presentation ??= new AuditPresentation($this->accountDb ?? $this->db);
    }

    public function boot(): void
    {
        if ($this->ready)
            return;
        $this->q('SELECT id FROM sql_logs LIMIT 0');
        $this->ready = true;
    }

    public static function capture($db, string $sql, array $params, int $affected): void
    {
        if (self::$writing || !is_object($db) || !method_exists($db, 'prepare'))
            return;
        $info = AuditSql::inspect($sql);
        if (!isset(\mvc_i18n_literals(AuditSql::ACTIONS)[$info['action']]) || $info['noise'] || !AuditPresentation::known($info['table']) || ($affected === 0 && in_array($info['action'], ['INSERT', 'UPDATE', 'DELETE', 'REPLACE'], true)))
            return;
        self::$writing = true;
        try {
            $s = $db->prepare('INSERT INTO sql_logs (action_type,executed_sql,executed_by) VALUES (?,?,?)');
            $s->execute([$info['action'], AuditSql::encodeStorage(AuditSql::redact(AuditSql::bind($sql, $params))), max(0, (int) ($GLOBALS['getAccount']['id'] ?? 0))]);
        } catch (\Throwable $e) {
            error_log('[SQLLogs] Geçmiş kaydı yazılamadı; ana işlem korundu.');
        } finally {
            self::$writing = false;
        }
    }

    private function filters(array $f): array
    {
        [$routine, $args] = AuditSql::routineFilter();
        $where = 'NOT (' . $routine . ')';
        $term = $f['q'] ?? $f['search[value]'] ?? (is_array($f['search'] ?? null) ? ($f['search']['value'] ?? '') : '');
        $term = is_scalar($term) ? mb_substr(trim((string) $term), 0, 100) : '';
        if ($term !== '') {
            $like = '%' . str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $term) . '%';
            $where .= " AND (executed_sql LIKE ? ESCAPE '!' OR CAST(executed_by AS CHAR) LIKE ? ESCAPE '!')";
            array_push($args, $like, $like);
        }
        $action = (string) ($f['action_type'] ?? '');
        if (isset(\mvc_i18n_literals(AuditSql::ACTIONS)[$action])) {
            $where .= ' AND action_type=?';
            $args[] = $action;
        }
        $actor = (string) ($f['actor_id'] ?? '');
        if ($actor !== '') {
            if (!ctype_digit($actor))
                throw new \InvalidArgumentException(\mvc_i18n_label('ui_df34489deb1dde62'));
            $where .= ' AND COALESCE(executed_by,0)=?';
            $args[] = $actor;
        }
        $category = (string) ($f['category'] ?? 'all');
        if ($category !== 'all') {
            if ($category === 'finance') {
                $where .= ' AND (executed_sql REGEXP ? OR (executed_sql REGEXP ? AND executed_sql REGEXP ?))';
                array_push($args, AuditSql::tablePattern(['lastcredits', 'credits', 'credits_process', 'credit_transfers']), AuditSql::tablePattern(['userslist']), 'SET[[:space:]]+(`?credit`?[[:space:]]*=|[^;]*,[[:space:]]*`?credit`?[[:space:]]*=)');
            } elseif (str_starts_with($category, 'table:')) {
                $table = substr($category, 6);
                if (!AuditPresentation::known($table))
                    throw new \InvalidArgumentException(\mvc_i18n_label('ui_b0fd67684172d540'));
                $where .= ' AND executed_sql REGEXP ?';
                $args[] = AuditSql::tablePattern([$table]);
            } elseif (isset(\mvc_i18n_literals(AuditSql::CATEGORIES)[$category])) {
                $tables = AuditPresentation::tablesForGroup($category);
                if ($tables) {
                    $where .= $category === 'other' ? ' AND NOT (executed_sql REGEXP ?)' : ' AND executed_sql REGEXP ?';
                    $args[] = AuditSql::tablePattern($tables);
                }
            } else
                throw new \InvalidArgumentException(\mvc_i18n_label('ui_b0fd67684172d540'));
        }
        foreach (['from' => '>=', 'until' => '<'] as $key => $op) {
            $date = (string) ($f[$key] ?? '');
            if ($date !== '') {
                if (!preg_match('/^\d{4}-\d{2}-\d{2}$/D', $date) || date('Y-m-d', strtotime($date)) !== $date)
                    throw new \InvalidArgumentException(\mvc_i18n_label('ui_0ba28b14f605f041'));
                $where .= ' AND created_at' . $op . '?';
                $args[] = $key === 'until' ? date('Y-m-d', strtotime($date . ' +1 day')) : $date;
            }
        }
        return [$where, $args];
    }

    public function listing(array $f): array
    {
        $this->boot();
        $this->pruneRoutineNoise();
        [$where, $args] = $this->filters($f);
        [$routine, $routineArgs] = AuditSql::routineFilter();
        $total = (int) $this->q('SELECT COUNT(*) FROM sql_logs WHERE NOT (' . $routine . ')', $routineArgs)->fetchColumn();
        $count = (int) $this->q('SELECT COUNT(*) FROM sql_logs WHERE ' . $where, $args)->fetchColumn();
        $length = max(10, min(100, (int) ($f['length'] ?? 25)));
        $start = max(0, min(1000000, (int) ($f['start'] ?? 0)));
        $dir = strtolower((string) ($f['order_dir'] ?? $f['order[0][dir]'] ?? 'desc')) === 'asc' ? 'ASC' : 'DESC';
        $rows = $this->q('SELECT * FROM sql_logs WHERE ' . $where . ' ORDER BY id ' . $dir . ' LIMIT ' . $length . ' OFFSET ' . $start, $args)->fetchAll(\PDO::FETCH_ASSOC);
        $this->presenter()->people(array_column($rows, 'executed_by'));
        foreach ($rows as $key => $item)
            $rows[$key]['executed_sql'] = AuditSql::redact(AuditSql::decodeStorage((string) $item['executed_sql']));
        $this->presenter()->prefetch($rows);
        $data = [];
        foreach ($rows as $r) {
            $r['source'] = 'sql_logs';
            $p = $this->presenter()->enrich(AuditSql::present($r, $this->unit));
            unset($p['sql'], $p['fields']);
            $data[] = $p;
        }
        return ['draw' => max(0, (int) ($f['draw'] ?? 0)), 'recordsTotal' => $total, 'recordsFiltered' => $count, 'data' => $data, 'source' => 'sql_logs'];
    }

    public function details(string $source, int $id): array
    {
        $this->boot();
        $r = $this->q('SELECT * FROM sql_logs WHERE id=?', [$id])->fetch(\PDO::FETCH_ASSOC);
        if (!$r || AuditSql::routineNoise((string) $r['executed_sql']))
            throw new \OutOfBoundsException(\mvc_i18n_label('ui_e37f626a0ded6bad'));
        $r['source'] = 'sql_logs';
        return $this->presenter()->enrich(AuditSql::present($r, $this->unit));
    }

    private function verifiedSiteDatabase(): bool
    {
        if ($this->sameSiteDatabase !== null)
            return $this->sameSiteDatabase;
        $account = $this->accountDb ?? $this->db;
        try {
            $actual = $this->q('SELECT CONCAT(@@hostname,CHAR(0),DATABASE()) AS db_identity')->fetchColumn();
            $expected = $account->query('SELECT CONCAT(@@hostname,CHAR(0),DATABASE()) AS db_identity')->fetchColumn();
            return $this->sameSiteDatabase = (bool) ($actual && $expected && hash_equals((string) $expected, (string) $actual));
        } catch (\Throwable $e) {
            return $this->sameSiteDatabase = false;
        }
    }

    public function pruneRoutineNoise(): int
    {
        if (!$this->verifiedSiteDatabase())
            return 0;
        try {
            [$where, $args] = AuditSql::routineFilter();
            return (int) $this->q('DELETE FROM sql_logs WHERE ' . $where . ' ORDER BY id LIMIT 1000', $args)->rowCount();
        } catch (\Throwable $e) {
            error_log('[SQLLogs] Otomatik geçmiş kayıtlarının temizliği ertelendi.');
            return 0;
        }
    }

    public function cleanup(): int
    {
        $this->boot();
        $deleted = $this->pruneRoutineNoise();
        $protected = ['userslist', 'lastcredits', 'credits', 'credits_process', 'credit_transfers', 'payment', 'payments', 'paymentlist', 'paymentsettings', 'orders', 'orderproducts', 'invoices', 'redemptions', 'zonely_admin_credit_requests', 'banneds', 'punishments', 'mutes', 'ipbans', 'warnings', 'reports', 'perms', 'permissions', 'roles', 'zonely_perms_groups', 'zonely_perms_group_permissions', 'expiries'];
        $ordinary = array_values(array_diff(AuditPresentation::tablesForGroup('other'), $protected));
        $where = 'executed_sql REGEXP ? AND NOT (executed_sql REGEXP ?)';
        $where .= " AND NOT (executed_sql REGEXP '(credit|payment|invoice|refund|balance|ban(ned)?|punish|mute|moderation|permission|role|warning)')";
        $args = [AuditSql::tablePattern($ordinary), AuditSql::tablePattern($protected)];
        $deleted += (int) $this->q('DELETE FROM sql_logs WHERE ' . $where . ' AND created_at<DATE_SUB(NOW(),INTERVAL 90 DAY) ORDER BY id LIMIT 1000', $args)->rowCount();
        $bytes = 'OCTET_LENGTH(COALESCE(executed_sql,\'\'))+OCTET_LENGTH(COALESCE(action_type,\'\'))+32';
        $total = (int) $this->q('SELECT COALESCE(SUM(' . $bytes . '),0) FROM sql_logs WHERE ' . $where, $args)->fetchColumn();
        $excess = $total - 1048576;
        if ($excess <= 0)
            return $deleted;
        $rows = $this->q('SELECT id,(' . $bytes . ') AS payload_bytes FROM sql_logs WHERE ' . $where . ' ORDER BY id LIMIT 1000', $args)->fetchAll(\PDO::FETCH_ASSOC);
        $ids = [];
        foreach ($rows as $row) {
            $ids[] = (int) $row['id'];
            $excess -= (int) $row['payload_bytes'];
            if ($excess <= 0)
                break;
        }
        if ($ids)
            $deleted += (int) $this->q('DELETE FROM sql_logs WHERE id IN (' . implode(',', array_fill(0, count($ids), '?')) . ') AND ' . $where, array_merge($ids, $args))->rowCount();
        return $deleted;
    }

    public static function maintenance(): void
    {
        if (!empty($GLOBALS['__ZONELY_LOCAL_PREVIEW__']))
            return;
        $lock = null;
        try {
            $key = hash('sha256', (defined('__ROOT__') ? __ROOT__ : __DIR__) . '|' . self::host());
            $file = sys_get_temp_dir() . '/zonely-sqllogs-maintenance-' . $key;
            if (is_file($file) && filemtime($file) > time() - 3600)
                return;
            $lock = @fopen($file, 'c+');
            if (!$lock || !flock($lock, LOCK_EX | LOCK_NB))
                return;
            $stamp = trim((string) stream_get_contents($lock));
            if (ctype_digit($stamp) && (int) $stamp > time() - 3600)
                return;
            $service = self::runtime();
            $config = $GLOBALS['db'] ?? null;
            $actual = $service->q('SELECT CONCAT(@@hostname,CHAR(0),DATABASE()) AS db_identity')->fetchColumn();
            $expected = is_object($config) ? $config->query('SELECT CONCAT(@@hostname,CHAR(0),DATABASE()) AS db_identity')->fetchColumn() : false;
            if (!$actual || !$expected || !hash_equals((string) $expected, (string) $actual))
                return;
            $service->cleanup();
            ftruncate($lock, 0);
            rewind($lock);
            fwrite($lock, (string) time());
            fflush($lock);
        } catch (\Throwable $e) {
            error_log('[SQLLogs maintenance] Geçmiş temizliği ertelendi.');
        } finally {
            if (is_resource($lock)) {
                flock($lock, LOCK_UN);
                fclose($lock);
            }
        }
    }
}
