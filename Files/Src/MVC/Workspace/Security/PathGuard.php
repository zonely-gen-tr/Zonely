<?php

namespace Zonely\MVC\Workspace\Security;

final class PathGuard
{
    public static function normalizeRelative($path)
    {
        $path = str_replace('\\', '/', (string) $path);
        $path = preg_replace('/[\x00-\x1F\x7F]/', '', $path);
        $path = preg_replace('~^/+~', '', $path);
        $parts = explode('/', $path);
        $safe = array();
        foreach ($parts as $part) {
            if ($part === '' || $part === '.') {
                continue;
            }
            if ($part === '..') {
                if (empty($safe)) {
                    throw new \RuntimeException('Path traversal blocked.');
                }
                array_pop($safe);
                continue;
            }
            if ($part[0] === '.' && !in_array($part, array('.po', '.mo'), true)) {
                throw new \RuntimeException('Hidden paths are not allowed.');
            }
            $safe[] = $part;
        }
        return implode('/', $safe);
    }

    public static function joinInside($root, $relative)
    {
        $root = rtrim(str_replace('\\', '/', (string) $root), '/');
        $relative = self::normalizeRelative($relative);
        $candidate = $root . ($relative !== '' ? '/' . $relative : '');
        $parent = is_dir($candidate) ? $candidate : dirname($candidate);
        $realParent = realpath($parent);
        $realRoot = realpath($root);
        if ($realRoot === false) {
            throw new \RuntimeException('Workspace root does not exist.');
        }
        if ($realParent !== false) {
            $realParent = str_replace('\\', '/', $realParent);
            $realRootNorm = rtrim(str_replace('\\', '/', $realRoot), '/');
            if ($realParent !== $realRootNorm && strpos($realParent . '/', $realRootNorm . '/') !== 0) {
                throw new \RuntimeException('Path escapes workspace root.');
            }
        }
        $realCandidate = realpath($candidate);
        if ($realCandidate !== false) {
            $realCandidate = str_replace('\\', '/', $realCandidate);
            $realRootNorm = rtrim(str_replace('\\', '/', $realRoot), '/');
            if ($realCandidate !== $realRootNorm && strpos($realCandidate . '/', $realRootNorm . '/') !== 0) {
                throw new \RuntimeException('Linked path escapes workspace root.');
            }
        }
        return $candidate;
    }

    public static function sanitizeSlug($value, $fallback = '')
    {
        $value = trim((string) $value);
        $value = preg_replace('/[^A-Za-z0-9_-]+/', '-', $value);
        $value = trim($value, '-_');
        return $value !== '' ? $value : $fallback;
    }

    public static function assertEditableExtension($path)
    {
        $extension = strtolower((string) pathinfo((string) $path, PATHINFO_EXTENSION));
        $allowed = array('php', 'json', 'po', 'pot', 'txt', 'md', 'svg', 'xml', 'yml', 'yaml');
        if (!in_array($extension, $allowed, true)) {
            throw new \RuntimeException('This file type cannot be edited from the workspace.');
        }
    }

    public static function assertReadableExtension($path)
    {
        $extension = strtolower((string) pathinfo((string) $path, PATHINFO_EXTENSION));
        if ($extension === 'mo') {
            return;
        }
        self::assertEditableExtension($path);
    }

    public static function assertUploadExtension($path, $rootId)
    {
        $extension = strtolower((string) pathinfo((string) $path, PATHINFO_EXTENSION));
        $rootId = strtolower(trim((string) $rootId));
        if ($rootId === 'languages') {
            if (!in_array($extension, array('po', 'pot', 'mo'), true)) {
                throw new \RuntimeException('Only PO, POT and MO files can be uploaded to the language directory.');
            }
            return;
        }
        if ($rootId === 'modules') {
            throw new \RuntimeException('Modules must be installed from the module ZIP uploader.');
        }
        $allowed = array(
            'php', 'tpl', 'css', 'js', 'json', 'txt', 'md', 'svg', 'xml', 'yml', 'yaml',
            'png', 'jpg', 'jpeg', 'webp', 'gif', 'avif', 'ico',
            'woff', 'woff2', 'ttf', 'otf', 'eot'
        );
        if (!in_array($extension, $allowed, true)) {
            throw new \RuntimeException('This file type cannot be uploaded to the workspace.');
        }
    }

    public static function assertSafeUploadContent($path, $content, $rootId)
    {
        $extension = strtolower((string) pathinfo((string) $path, PATHINFO_EXTENSION));
        if (in_array(strtolower((string) $rootId), array('theme', 'themes', 'admin', 'admincp', 'drawers'), true) &&
                in_array($extension, array('php', 'tpl', 'css', 'js', 'json', 'txt', 'md', 'svg', 'xml', 'yml', 'yaml'), true)) {
            self::assertNoExecutablePhp((string) $content);
        }
        if ($extension === 'svg' && preg_match('~<(?:script|iframe|object|embed|foreignObject)\b|\bon[a-z]+\s*=|javascript\s*:|data\s*:\s*text/html~i', (string) $content)) {
            throw new \RuntimeException('Unsafe SVG content detected.');
        }
    }

    public static function assertNoExecutablePhp($content)
    {
        $content = (string) $content;
        if (preg_match('/<\?(?:php|=)?/i', $content)) {
            throw new \RuntimeException('Executable PHP source is not allowed in editable theme/admin assets.');
        }
        if (preg_match('/^\s*#!\s*(?:\/usr\/bin\/env\s+|\/(?:usr\/)?bin\/)?(?:php|sh|bash|zsh|ksh|python|python3|perl|ruby)\b/im', $content)) {
            throw new \RuntimeException('Executable script payload is not allowed in editable theme/admin assets.');
        }
    }

    public static function assertSafeUntrustedPhp($content)
    {
        $content = (string) $content;
        if ($content === '')
            return;
        if (preg_match('/\x00/', $content)) {
            throw new \RuntimeException('Binary/null-byte PHP payload is not allowed.');
        }
        if (preg_match('/^\s*#!/m', $content)) {
            throw new \RuntimeException('Executable script headers are not allowed in module API files.');
        }

        $blockedFunctions = array_fill_keys(array(
            'eval', 'assert', 'exec', 'shell_exec', 'system', 'passthru', 'proc_open', 'proc_close', 'proc_get_status', 'popen',
            'pcntl_exec', 'pcntl_fork', 'pcntl_alarm', 'pcntl_signal', 'create_function', 'call_user_func', 'call_user_func_array', 'forward_static_call', 'forward_static_call_array',
            'array_map', 'array_walk', 'array_walk_recursive', 'array_filter', 'usort', 'uasort', 'uksort', 'preg_replace_callback', 'preg_replace_callback_array',
            'register_shutdown_function', 'register_tick_function', 'set_error_handler', 'set_exception_handler', 'ob_start', 'fromcallable',
            'file_put_contents', 'fopen', 'fwrite', 'fputs', 'unlink', 'rename', 'copy', 'mkdir', 'rmdir', 'chmod', 'chown', 'chgrp', 'touch', 'symlink', 'link',
            'file_get_contents', 'readfile', 'file', 'fpassthru', 'parse_ini_file', 'show_source', 'highlight_file', 'scandir', 'glob', 'opendir', 'readdir',
            'move_uploaded_file', 'is_uploaded_file',
            'getenv', 'putenv', 'apache_getenv', 'apache_setenv', 'get_cfg_var', 'ini_set', 'ini_alter', 'ini_restore', 'dl', 'phpinfo',
            'set_time_limit', 'sleep', 'usleep', 'time_nanosleep', 'time_sleep_until', 'array_reduce',
            'fsockopen', 'pfsockopen', 'stream_socket_client', 'stream_socket_server', 'stream_socket_accept', 'get_headers', 'dns_get_record', 'gethostbyname', 'gethostbyaddr',
            'reflectionfunction', 'reflectionmethod', 'reflectionclass', 'ffi', 'com', 'dotnet', 'soapclient',
            'base64_decode', 'gzinflate', 'gzdecode', 'gzuncompress', 'str_rot13', 'unserialize'
        ), true);
        $blockedPrefixes = array('curl_', 'socket_', 'ftp_', 'ssh2_', 'pcntl_');

        $tokens = token_get_all($content, TOKEN_PARSE);
        $count = count($tokens);
        for ($i = 0; $i < $count; $i++) {
            $token = $tokens[$i];
            if (in_array($token, array(')', ']', '}'), true) || is_array($token) && $token[0] === T_CONSTANT_ENCAPSED_STRING) {
                $next = $i + 1;
                while ($next < $count && is_array($tokens[$next]) && in_array($tokens[$next][0], array(T_WHITESPACE, T_COMMENT, T_DOC_COMMENT), true))
                    $next++;
                if (isset($tokens[$next]) && $tokens[$next] === '(') {
                    throw new \RuntimeException('Expression-based calls are not allowed in module API files.');
                }
            }
            if ($token === '`') {
                throw new \RuntimeException('Backtick shell execution is not allowed in module API files.');
            }
            if (!is_array($token))
                continue;

            $id = $token[0];
            $text = (string) $token[1];
            if ($id === T_GLOBAL) {
                throw new \RuntimeException('Global scope imports are not allowed in module API files.');
            }
            if ($id === T_USE) {
                $next = $i + 1;
                while ($next < $count && is_array($tokens[$next]) && in_array($tokens[$next][0], array(T_WHITESPACE, T_COMMENT, T_DOC_COMMENT), true))
                    $next++;
                if (isset($tokens[$next]) && is_array($tokens[$next]) && $tokens[$next][0] === T_FUNCTION) {
                    throw new \RuntimeException('Function aliases are not allowed in module API files.');
                }
            }
            if ($id === T_NEW) {
                $next = $i + 1;
                while ($next < $count && is_array($tokens[$next]) && in_array($tokens[$next][0], array(T_WHITESPACE, T_COMMENT, T_DOC_COMMENT), true))
                    $next++;
                $className = isset($tokens[$next]) && is_array($tokens[$next]) ? strtolower(ltrim($tokens[$next][1], '\\')) : '';
                if (!in_array($className, array('runtimeexception', 'invalidargumentexception', 'exception', 'datetime', 'datetimeimmutable', 'dateinterval', 'stdclass'), true)) {
                    throw new \RuntimeException('Module API must use its supplied database and runtime objects.');
                }
            }
            if ($id === T_EVAL || $id === T_INCLUDE || $id === T_INCLUDE_ONCE || $id === T_REQUIRE || $id === T_REQUIRE_ONCE) {
                throw new \RuntimeException('eval/include/require is not allowed in module API files.');
            }
            if (defined('T_HALT_COMPILER') && $id === T_HALT_COMPILER) {
                throw new \RuntimeException('__halt_compiler is not allowed in module API files.');
            }
            if ($id === T_VARIABLE) {
                $lowerVar = strtolower($text);
                if ($lowerVar === '$_env' || $lowerVar === '$globals') {
                    throw new \RuntimeException('Environment/global scope access is not allowed in module API files.');
                }
                $j = $i + 1;
                while ($j < $count && is_array($tokens[$j]) && in_array($tokens[$j][0], array(T_WHITESPACE, T_COMMENT, T_DOC_COMMENT), true))
                    $j++;
                if ($j < $count && $tokens[$j] === '(') {
                    throw new \RuntimeException('Dynamic function calls are not allowed in module API files.');
                }
                continue;
            }
            $nameTokens = array(T_STRING);
            foreach (array('T_NAME_FULLY_QUALIFIED', 'T_NAME_QUALIFIED', 'T_NAME_RELATIVE') as $nameToken) {
                if (defined($nameToken))
                    $nameTokens[] = constant($nameToken);
            }
            if (!in_array($id, $nameTokens, true))
                continue;

            $segments = explode('\\', strtolower($text));
            $name = end($segments);
            $j = $i + 1;
            while ($j < $count && is_array($tokens[$j]) && in_array($tokens[$j][0], array(T_WHITESPACE, T_COMMENT, T_DOC_COMMENT), true))
                $j++;
            if ($j >= $count || $tokens[$j] !== '(')
                continue;

            $blocked = isset($blockedFunctions[$name]);
            if (!$blocked) {
                foreach ($blockedPrefixes as $prefix) {
                    if (strpos($name, $prefix) === 0) {
                        $blocked = true;
                        break;
                    }
                }
            }
            if ($blocked) {
                throw new \RuntimeException('Unsafe PHP function is not allowed in module API files: ' . $name);
            }
        }

        if (preg_match('~(?:php|phar|data|expect|zip|glob|ssh2|ftp|ftps|https?)://~i', $content)) {
            throw new \RuntimeException('Stream/network wrappers are not allowed in module API files.');
        }
        if (preg_match('/(?:\\\\x[0-9a-fA-F]{2}){12,}|(?:\bchr\s*\(\s*\d{1,3}\s*\)\s*\.\s*){4,}/i', $content)) {
            throw new \RuntimeException('Obfuscated executable payload is not allowed in module API files.');
        }
    }
}
