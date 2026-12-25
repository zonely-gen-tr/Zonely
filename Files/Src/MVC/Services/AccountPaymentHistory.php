<?php

namespace Zonely\MVC\Services;

require_once __DIR__ . '/AccountStatusBadge.php';

final class AccountPaymentHistory
{
    public static function listing(\PDO $db, int $userId, array $input): array
    {
        if ($userId < 1)
            throw new \InvalidArgumentException('An authenticated account is required.');
        $start = max(0, (int) ($input['start'] ?? 0));
        $length = min(100, max(1, (int) ($input['length'] ?? 10)));
        $search = $input['search'] ?? '';
        if (is_array($search))
            $search = $search['value'] ?? '';
        $search = is_scalar($search) ? mb_substr((string) $search, 0, 200) : '';
        $where = 'userid = :userid AND credit LIKE :search';
        $stmt = $db->prepare('SELECT id, userid, status, payment, credit, created_at FROM paymentlist
            WHERE ' . $where . ' ORDER BY id DESC LIMIT :start, :length');
        $stmt->bindValue(':userid', $userId, \PDO::PARAM_INT);
        $stmt->bindValue(':search', '%' . $search . '%', \PDO::PARAM_STR);
        $stmt->bindValue(':start', $start, \PDO::PARAM_INT);
        $stmt->bindValue(':length', $length, \PDO::PARAM_INT);
        $stmt->execute();
        $rows = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        foreach ($rows as &$row) {
            $status = (int) $row['status'];
            $label = $status === 1 ? _('Ödeme Başarılı!') : ($status === 0 ? _('Ödeme Başarısız!') : _('Ödeme İptal Edildi'));
            $class = $status === 1 ? 'success' : ($status === 0 ? 'danger' : 'warning');
            $row['creditHtml'] = formatPrice($row['credit']);
            $row['creditcheck'] = AccountStatusBadge::render($label, $class);
            $row['created_at'] = convertTime($row['created_at'], 2, true);
        }
        unset($row);
        $count = $db->prepare('SELECT COUNT(*) FROM paymentlist WHERE ' . $where);
        $count->execute([':userid' => $userId, ':search' => '%' . $search . '%']);
        $filtered = (int) $count->fetchColumn();
        $total = $db->prepare('SELECT COUNT(*) FROM paymentlist WHERE userid = ?');
        $total->execute([$userId]);
        return ['draw' => max(0, (int) ($input['draw'] ?? 1)), 'recordsTotal' => (int) $total->fetchColumn(),
            'recordsFiltered' => $filtered, 'data' => $rows];
    }
}
