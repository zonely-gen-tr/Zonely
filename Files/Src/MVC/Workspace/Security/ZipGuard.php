<?php

namespace Zonely\MVC\Workspace\Security;

require_once __DIR__ . '/../../I18n/Runtime.php';

final class ZipGuard
{
    private $maxEntries;
    private $maxTotalBytes;
    private $maxFileBytes;
    private $maxArchiveBytes;

    public function __construct($maxEntries = 3000, $maxTotalBytes = 31457280, $maxFileBytes = 12582912, $maxArchiveBytes = 31457280)
    {
        $this->maxEntries = (int) $maxEntries;
        $this->maxTotalBytes = (int) $maxTotalBytes;
        $this->maxFileBytes = (int) $maxFileBytes;
        $this->maxArchiveBytes = (int) $maxArchiveBytes;
    }

    public function inspect($zipPath, array $allowedExtensions, $rejectPhpSource = true)
    {
        if (!class_exists('ZipArchive')) {
            throw new \RuntimeException('ZIP support is not available.');
        }
        if (!is_file($zipPath)) {
            throw new \RuntimeException('ZIP file not found.');
        }
        if ((int) @filesize($zipPath) > $this->maxArchiveBytes) {
            throw new \RuntimeException('ZIP file cannot exceed 30 MB.');
        }

        $zip = new \ZipArchive();
        if ($zip->open($zipPath) !== true) {
            throw new \RuntimeException('ZIP could not be opened.');
        }
        if ($zip->numFiles > $this->maxEntries) {
            $zip->close();
            throw new \RuntimeException(\mvc_i18n_label('ui_21adab60338af646'));
        }

        $entries = array();
        $seen = array();
        $total = 0;
        try {
            for ($i = 0; $i < $zip->numFiles; $i++) {
                $stat = $zip->statIndex($i);
                if (!$stat || !isset($stat['name'])) {
                    continue;
                }
                $rawName = (string) $stat['name'];
                if ($rawName === '' || substr($rawName, -1) === '/') {
                    continue;
                }
                if (strpos($rawName, "\0") !== false || preg_match('~^(?:/|[A-Za-z]:[\\/])~', $rawName)) {
                    throw new \RuntimeException('Unsafe ZIP path detected.');
                }
                $name = PathGuard::normalizeRelative($rawName);
                if ($name === '' || strpos('/' . $name . '/', '/__MACOSX/') !== false) {
                    continue;
                }
                if (substr_count($name, '/') > 14) {
                    throw new \RuntimeException('ZIP directory nesting is too deep.');
                }

                $lower = strtolower($name);
                if (isset($seen[$lower])) {
                    throw new \RuntimeException('ZIP contains duplicate paths: ' . $name);
                }
                $seen[$lower] = true;

                $size = isset($stat['size']) ? (int) $stat['size'] : 0;
                $compressed = isset($stat['comp_size']) ? (int) $stat['comp_size'] : 0;
                if ($size > $this->maxFileBytes) {
                    throw new \RuntimeException('ZIP file is too large: ' . $name);
                }
                $total += max(0, $size);
                if ($total > $this->maxTotalBytes) {
                    throw new \RuntimeException('ZIP uncompressed size limit exceeded.');
                }
                if ($size > 1048576 && $compressed > 0 && ($size / $compressed) > 250) {
                    throw new \RuntimeException('Suspicious ZIP compression ratio detected.');
                }

                $opsys = 0;
                $attr = 0;
                if (method_exists($zip, 'getExternalAttributesIndex') && $zip->getExternalAttributesIndex($i, $opsys, $attr)) {
                    $mode = ($attr >> 16) & 0170000;
                    if ($mode === 0120000) {
                        throw new \RuntimeException('Symlinks are not allowed in ZIP packages.');
                    }
                }

                $base = basename($name);
                $lowerBase = strtolower($base);
                if (
                    $lowerBase === '.htaccess' ||
                    $lowerBase === '.user.ini' ||
                    $lowerBase === 'php.ini' ||
                    $lowerBase === 'web.config' ||
                    preg_match('/^\.env(?:\.|$)/i', $base) ||
                    preg_match('/\.(?:phtml|pht|phar|phps|cgi|pl|py|sh|bash|zsh|ksh|exe|dll|so|bin|com|bat|cmd|ps1|jar|sql)$/i', $base) ||
                    preg_match('/\.(?:php[0-9]?|phtml|pht|phar)(?:\.[^.]+)+$/i', $base)
                ) {
                    throw new \RuntimeException('Forbidden file in ZIP: ' . $name);
                }
                $extension = strtolower((string) pathinfo($base, PATHINFO_EXTENSION));
                if ($extension !== '' && !in_array($extension, $allowedExtensions, true)) {
                    throw new \RuntimeException('Unsupported file type in ZIP: ' . $name);
                }

                $content = $zip->getFromIndex($i);
                if ($content === false) {
                    throw new \RuntimeException('ZIP entry could not be read: ' . $name);
                }
                if ($rejectPhpSource) {
                    try {
                        PathGuard::assertNoExecutablePhp($content);
                    } catch (\Throwable $e) {
                        throw new \RuntimeException('Executable server-side payload is not allowed in theme/template ZIP: ' . $name, 0, $e);
                    }
                }
                $entries[] = array('name' => $name, 'content' => $content, 'size' => $size);
            }
        } finally {
            $zip->close();
        }
        return $entries;
    }
}
