<?php

if (!function_exists('po_escape')) {
    function po_escape($s)
    {
        $s = str_replace(["\\", "\""], ["\\\\", "\\\""], $s);
        $s = str_replace(["\r\n", "\r", "\n"], ["\\n", "\\n", "\\n"], $s);
        $s = str_replace(["\t"], ["\\t"], $s);
        return $s;
    }
}

if (!function_exists('po_unescape')) {
    function po_unescape($s)
    {
        return preg_replace_callback('~\\\\(x[0-9a-fA-F]{1,2}|[0-7]{1,3}|[abfnrtv\\\\"])~', static function ($m) {
            $map = ['a' => "\x07", 'b' => "\x08", 'f' => "\f", 'n' => "\n", 'r' => "\r", 't' => "\t", 'v' => "\v", '\\' => '\\', '"' => '"'];
            if (isset($map[$m[1]]))
                return $map[$m[1]];
            return $m[1][0] === 'x' ? chr(hexdec(substr($m[1], 1))) : chr(octdec($m[1]));
        }, (string) $s);
    }
}

if (!function_exists('po_to_mo_parse_po')) {
    function po_to_mo_parse_po($poFile)
    {
        $lines = @file($poFile, FILE_IGNORE_NEW_LINES);
        if ($lines === false)
            return [];
        $entries = [];
        $ctx = '';
        $msgid = null;
        $msgidPlural = null;
        $msgstr = [];
        $state = null;

        $commit = function () use (&$entries, &$ctx, &$msgid, &$msgidPlural, &$msgstr) {
            if ($msgid === null)
                return;
            $orig = ($ctx !== '' ? $ctx . "\004" : '') . $msgid;
            if ($msgidPlural !== null)
                $orig .= "\0" . $msgidPlural;
            if ($msgidPlural !== null) {
                if ($msgstr)
                    ksort($msgstr, SORT_NUMERIC);
                $trans = implode("\0", $msgstr);
            } else {
                $trans = $msgstr[0] ?? '';
            }
            $entries[$orig] = $trans;
            $ctx = '';
            $msgid = null;
            $msgidPlural = null;
            $msgstr = [];
        };
        $unq = function ($s) {
            $s = trim($s);
            if ($s !== '' && $s[0] === '"')
                $s = substr($s, 1);
            if ($s !== '' && substr($s, -1) === '"')
                $s = substr($s, 0, -1);
            return po_unescape($s);
        };

        foreach ($lines as $raw) {
            $line = trim($raw);
            if ($line === '' || (isset($line[0]) && $line[0] === '#')) {
                if ($state !== null && $line === '') {
                    $commit();
                    $state = null;
                }
                continue;
            }
            if (strncmp($line, 'msgctxt', 7) === 0) {
                if ($state !== null && $msgid !== null)
                    $commit();
                $state = 'msgctxt';
                $ctx = $unq(substr($line, 7));
                continue;
            }
            if (strncmp($line, 'msgid_plural', 12) === 0) {
                $state = 'msgid_plural';
                $msgidPlural = $unq(substr($line, 12));
                continue;
            }
            if (strncmp($line, 'msgid', 5) === 0) {
                if ($state !== null && $msgid !== null)
                    $commit();
                $state = 'msgid';
                $msgid = $unq(substr($line, 5));
                continue;
            }
            if (strncmp($line, 'msgstr[', 7) === 0) {
                $state = 'msgstrn';
                if (preg_match('/^msgstr\[(\d+)\]\s+(.*)$/', $line, $m)) {
                    $msgstr[(int) $m[1]] = $unq($m[2]);
                }
                continue;
            }
            if (strncmp($line, 'msgstr', 6) === 0) {
                $state = 'msgstr';
                $msgstr[0] = $unq(substr($line, 6));
                continue;
            }

            if ($line !== '' && $line[0] === '"' && substr($line, -1) === '"') {
                $chunk = $unq($line);
                if ($state === 'msgctxt') {
                    $ctx .= $chunk;
                } elseif ($state === 'msgid') {
                    $msgid .= $chunk;
                } elseif ($state === 'msgid_plural') {
                    $msgidPlural .= $chunk;
                } elseif ($state === 'msgstr') {
                    $msgstr[0] = ($msgstr[0] ?? '') . $chunk;
                } elseif ($state === 'msgstrn') {
                    if ($msgstr) {
                        end($msgstr);
                        $last = key($msgstr);
                        $msgstr[$last] .= $chunk;
                    }
                }
                continue;
            }
            if ($state !== null) {
                $commit();
                $state = null;
            }
        }
        if ($state !== null || $msgid !== null)
            $commit();
        return $entries;
    }
}

if (!function_exists('mo_compile_from_entries')) {
    function mo_compile_from_entries($entries, $moFile)
    {
        if (!$entries || !is_array($entries))
            return false;
        foreach ($entries as $id => $value) {
            if ($id !== '' && in_array('', explode("\0", (string) $value), true))
                unset($entries[$id]);
        }
        ksort($entries, SORT_STRING);
        $origStrings = array_keys($entries);
        $transStrings = array_values($entries);

        $origData = '';
        $transData = '';
        $origTable = '';
        $transTable = '';
        foreach ($origStrings as $s) {
            $bin = $s . "\0";
            $origTable .= pack('V2', strlen($bin) - 1, 0);
            $origData .= $bin;
        }
        foreach ($transStrings as $s) {
            $bin = $s . "\0";
            $transTable .= pack('V2', strlen($bin) - 1, 0);
            $transData .= $bin;
        }

        $magic = 0x950412de;
        $revision = 0;
        $n = count($entries);
        $headerSize = 7 * 4;
        $offOrigTbl = $headerSize;
        $offTransTbl = $offOrigTbl + strlen($origTable);
        $offStrings = $offTransTbl + strlen($transTable);
        $offTransBase = $offStrings + strlen($origData);
        $hashSize = 0;
        $offHash = 0;

        $ot = '';
        $running = 0;
        foreach ($origStrings as $s) {
            $len = strlen($s);
            $ot .= pack('V2', $len, $offStrings + $running);
            $running += ($len + 1);
        }
        $tt = '';
        $running = 0;
        foreach ($transStrings as $s) {
            $len = strlen($s);
            $tt .= pack('V2', $len, $offTransBase + $running);
            $running += ($len + 1);
        }

        $fh = @fopen($moFile, 'wb');
        if (!$fh)
            return false;
        @flock($fh, LOCK_EX);
        fwrite($fh, pack('V7', $magic, $revision, $n, $offOrigTbl, $offTransTbl, $hashSize, $offHash));
        fwrite($fh, $ot);
        fwrite($fh, $tt);
        fwrite($fh, $origData);
        fwrite($fh, $transData);
        @flock($fh, LOCK_UN);
        fclose($fh);
        return true;
    }
}

if (!function_exists('po_to_mo_compile')) {
    function po_to_mo_compile($poFile, $moFile)
    {
        if (!is_file($poFile))
            return false;
        $entries = po_to_mo_parse_po($poFile);
        if (!$entries)
            return false;
        return mo_compile_from_entries($entries, $moFile);
    }
}
