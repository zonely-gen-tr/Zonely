<?php
namespace Zonely\MVC\TemplateRuntime;

final class TemplateSourceGuard
{
    public static function assertSafe($source)
    {
        $source = (string) $source;
        if ($source === '') return;

        if (strpos($source, "\0") !== false) {
            throw new \RuntimeException('Template parser blocked a null-byte payload.');
        }

        if (preg_match('/<\?(?:php|=)?/i', $source)) {
            throw new \RuntimeException('Template parser blocked executable PHP source.');
        }

        if (preg_match('/\[%\s*raw\s+[A-Za-z0-9_.-]+\s*%\]/i', $source)) {
            throw new \RuntimeException('Template parser blocked an unescaped raw value directive.');
        }

        $databasePatterns = array(
            'database variable' => '/\$(?:db|pdo|mysqli|database|connection|conn)\b/i',
            'PDO constructor' => '/\bnew\s+\\?PDO\s*\(/i',
            'PDO static access' => '/\bPDO\s*::/i',
            'mysqli API' => '/\bmysqli_(?:connect|query|prepare|real_query|multi_query|execute)\s*\(/i',
            'mysql API' => '/\bmysql_(?:connect|query|real_query)\s*\(/i',
            'database query method' => '/->\s*(?:prepare|query|exec)\s*\(/i',
            'SELECT FROM statement' => '/\bSELECT\s+(?:ALL\s+|DISTINCT\s+)?(?:\*|[`"\[\]A-Za-z0-9_.,()]+(?:\s+AS\s+[`"\[\]A-Za-z0-9_]+)?)(?:\s*,\s*(?:\*|[`"\[\]A-Za-z0-9_.,()]+))*\s+FROM\s+[`"\[\]A-Za-z0-9_.]+/i',
            'INSERT statement' => '/\bINSERT\s+INTO\b/i',
            'UPDATE statement' => '/\bUPDATE\s+[`"\[\]A-Za-z0-9_.]+\s+SET\s+/i',
            'DELETE statement' => '/\bDELETE\s+FROM\b/i',
            'DDL statement' => '/\b(?:DROP|ALTER|CREATE|TRUNCATE)\s+(?:TABLE|DATABASE)\s+(?:IF\s+(?:NOT\s+)?EXISTS\s+)?[`"\[]?[A-Za-z0-9_.-]+/i',
            'UNION SELECT statement' => '/\bUNION\s+(?:ALL\s+)?SELECT\b/i',
            'information_schema access' => '/\binformation_schema\b/i',
            'database DSN' => '/\b(?:mysql|pgsql|sqlite):(?:host|dbname|\/)/i',
        );
        foreach ($databasePatterns as $label => $pattern) {
            if (preg_match($pattern, $source)) {
                throw new \RuntimeException('Template parser blocked database/SQL source in a presentation file: ' . $label . '.');
            }
        }
    }

    public static function assertDirectivePath($path, $label = 'template asset')
    {
        $path = str_replace('\\', '/', trim((string) $path));
        if ($path === '' || strpos($path, "\0") !== false) {
            throw new \RuntimeException('Template parser blocked an invalid ' . $label . ' path.');
        }
        if ($path[0] === '/' || preg_match('~^[A-Za-z]:/~', $path) || preg_match('~^[a-z][a-z0-9+.-]*://~i', $path)) {
            throw new \RuntimeException('Template parser blocked an absolute/external ' . $label . ' path.');
        }
        foreach (explode('/', $path) as $segment) {
            if ($segment === '' || $segment === '.' || $segment === '..') {
                throw new \RuntimeException('Template parser blocked path traversal in ' . $label . '.');
            }
        }
        return $path;
    }
}
