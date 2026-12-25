<?php

declare(strict_types=1);

namespace Zonely\MVC\Services;

require_once __DIR__ . '/AuditLogService.php';

class AuditPDO extends \PDO
{
    private array $pendingAudit = [];

    public function captureStatement(string $sql, array $params, int $affected): void
    {
        if (!preg_match('/^\s*(?:INSERT|UPDATE|DELETE|REPLACE|CREATE|ALTER|DROP|TRUNCATE|RENAME|\/\*|--|#)/i', $sql))
            return;
        $info = AuditSql::inspect($sql);
        if (!isset(AuditSql::ACTIONS[$info['action']]) || $info['noise'])
            return;
        if ($this->inTransaction()) {
            $this->pendingAudit[] = [AuditSql::redact(AuditSql::bind($sql, $params)), [], $affected];
            return;
        }
        if ($this->pendingAudit) {
            $pending = $this->pendingAudit;
            $this->pendingAudit = [];
            foreach ($pending as [$text, $values, $rows])
                $this->captureStatement($text, $values, $rows);
        }
        AuditLogService::capture($GLOBALS['db'] ?? null, $sql, $params, $affected);
    }

    public function commit(): bool
    {
        $ok = parent::commit();
        if ($ok) {
            $pending = $this->pendingAudit;
            $this->pendingAudit = [];
            foreach ($pending as [$sql, $params, $affected])
                $this->captureStatement($sql, $params, $affected);
        }
        return $ok;
    }

    public function rollBack(): bool
    {
        $ok = parent::rollBack();
        if ($ok)
            $this->pendingAudit = [];
        return $ok;
    }

    public function exec(string $statement): int|false
    {
        $n = parent::exec($statement);
        if ($n !== false) {
            if (preg_match('/^\s*ROLLBACK\b/i', $statement))
                $this->pendingAudit = [];
            elseif (preg_match('/^\s*COMMIT\b/i', $statement)) {
                $pending = $this->pendingAudit;
                $this->pendingAudit = [];
                foreach ($pending as [$sql, $params, $affected])
                    $this->captureStatement($sql, $params, $affected);
            } else
                $this->captureStatement($statement, [], $n);
        }
        return $n;
    }

    public function query(string $query, ?int $fetchMode = null, mixed ...$fetchModeArgs): \PDOStatement|false
    {
        $s = $fetchMode === null ? parent::query($query) : parent::query($query, $fetchMode, ...$fetchModeArgs);
        if ($s !== false)
            $this->captureStatement($query, [], $s->rowCount());
        return $s;
    }
}
