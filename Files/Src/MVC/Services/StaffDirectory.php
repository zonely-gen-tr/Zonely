<?php

declare(strict_types=1);

namespace Zonely\MVC\Services;

final class StaffDirectory
{
    public static function members($db): array
    {
        $rows = $db->query(<<<'SQL'
SELECT staff.id AS kullaniciID, pl.uuid, COALESCE(NULLIF(staff.nick, ''), pl.username) AS username,
       g.web_perms, COALESCE(w.weight, 0) AS role_weight
FROM zonely_perms_groups g
JOIN zonely_perms_user_permissions up ON up.permission = CONCAT('group.', g.name)
JOIN zonely_perms_players pl ON pl.uuid = up.uuid
JOIN userslist staff ON staff.id = pl.userid
LEFT JOIN (
    SELECT name, MAX(CAST(SUBSTRING_INDEX(permission, '.', -1) AS UNSIGNED)) AS weight
    FROM zonely_perms_group_permissions
    WHERE permission LIKE 'weight.%'
    GROUP BY name
) w ON w.name = g.name
WHERE COALESCE(g.default_role, '0') <> '1'
  AND g.web_perms IS NOT NULL
  AND up.value = 1
  AND (up.expiry = 0 OR up.expiry > UNIX_TIMESTAMP())
ORDER BY role_weight DESC, username ASC, staff.id ASC
SQL)->fetchAll(\PDO::FETCH_ASSOC);

        $members = [];
        foreach ($rows as $row) {
            $id = (int) $row['kullaniciID'];
            if (isset($members[$id])) {
                continue;
            }
            $permissions = json_decode((string) $row['web_perms'], true);
            if (!is_array($permissions)) {
                continue;
            }
            $enabled = array_is_list($permissions)
                ? array_filter($permissions, static fn($key) => is_string($key) && trim($key) !== '')
                : array_filter($permissions);
            if ($enabled !== []) {
                unset($row['web_perms']);
                $members[$id] = $row;
            }
        }
        return array_values($members);
    }
}
