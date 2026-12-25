<?php

namespace Verot\Upload;

final class ImageOptimizer
{
    public static function preserve($path, $mime)
    {
        if ($mime === 'image/gif' || $mime === 'image/svg+xml') return true;
        $stream = @fopen($path, 'rb');
        if (!$stream) return false;
        try {
            $header = fread($stream, 30);
            if (substr($header, 0, 4) === 'RIFF' && substr($header, 8, 8) === 'WEBPVP8X') {
                return strlen($header) > 20 && (ord($header[20]) & 2) !== 0;
            }
            if (substr($header, 0, 8) === "\x89PNG\r\n\x1a\n") {
                fseek($stream, 8);
                while (!feof($stream)) {
                    $chunk = fread($stream, 8);
                    if (strlen($chunk) !== 8) break;
                    $size = unpack('Nsize', substr($chunk, 0, 4));
                    $type = substr($chunk, 4, 4);
                    if ($type === 'acTL') return true;
                    if ($type === 'IDAT' || $type === 'IEND') break;
                    if ($size['size'] > 33554432 || fseek($stream, $size['size'] + 4, SEEK_CUR) !== 0) break;
                }
            }
        } finally {
            fclose($stream);
        }
        return false;
    }

    public static function hasMemory($upload)
    {
        $memory = trim(ini_get('memory_limit'));
        if ($memory === '' || $memory === '-1') return true;
        $limit = $upload->getsize($memory);
        $width = $upload->image_resize ? $upload->image_x : $upload->image_src_x;
        $height = $upload->image_resize ? $upload->image_y : $upload->image_src_y;
        $estimate = $upload->image_src_pixels * 8 + max(1, $width) * max(1, $height) * 16 + 8388608;
        return $limit > memory_get_usage(true) + $estimate;
    }

    private static function encode($upload, $image, $quality)
    {
        ob_start();
        try {
            switch ($upload->image_convert) {
                case 'jpg':
                case 'jpeg': $ok = @imagejpeg($image, null, $quality); break;
                case 'webp': $ok = @imagewebp($image, null, $quality); break;
                case 'png':
                    imagealphablending($image, false);
                    imagesavealpha($image, true);
                    $ok = @imagepng($image, null, 9);
                    break;
                case 'gif': $ok = @imagegif($image); break;
                case 'bmp': $ok = $upload->imagebmp($image); break;
                default: return false;
            }
            $content = ob_get_contents();
            return $ok && strlen($content) > 0 ? $content : false;
        } finally {
            ob_end_clean();
        }
    }

    public static function content($upload, $original)
    {
        $limit = max(1, (int) $upload->getsize($upload->image_output_max_size));
        $lossy = in_array($upload->image_convert, array('jpg', 'jpeg', 'webp'), true);
        $quality = $upload->image_convert === 'webp' ? $upload->webp_quality : $upload->jpeg_quality;
        $quality = max(0, min(100, (int) $quality));
        $minimum = min($quality, 45);
        $image = $original;
        $width = imagesx($original);
        $height = imagesy($original);
        try {
            for ($attempt = 0; $attempt < 16; $attempt++) {
                $content = self::encode($upload, $image, $quality);
                if ($content === false) return false;
                if (strlen($content) > $limit && $lossy && $quality > $minimum) {
                    $small = self::encode($upload, $image, $minimum);
                    if ($small === false) return false;
                    if (strlen($small) <= $limit) {
                        $low = $minimum;
                        $high = $quality - 1;
                        $content = $small;
                        while ($low <= $high) {
                            $middle = (int) floor(($low + $high) / 2);
                            $candidate = self::encode($upload, $image, $middle);
                            if ($candidate === false) return false;
                            if (strlen($candidate) <= $limit) {
                                $content = $candidate;
                                $low = $middle + 1;
                            } else {
                                $high = $middle - 1;
                            }
                        }
                    } else {
                        $content = $small;
                    }
                }
                if (strlen($content) <= $limit) {
                    $upload->image_dst_x = imagesx($image);
                    $upload->image_dst_y = imagesy($image);
                    return $content;
                }
                $scale = max(0.4, min(0.85, sqrt($limit / strlen($content)) * 0.95));
                $nextWidth = max(1, (int) floor(imagesx($image) * $scale));
                $nextHeight = max(1, (int) floor(imagesy($image) * $scale));
                if ($nextWidth === imagesx($image) && $nextHeight === imagesy($image)) break;
                $next = @imagecreatetruecolor($nextWidth, $nextHeight);
                if (!$next) return false;
                imagealphablending($next, false);
                imagesavealpha($next, true);
                $transparent = imagecolorallocatealpha($next, 0, 0, 0, 127);
                imagefill($next, 0, 0, $transparent);
                if (!imagecopyresampled($next, $original, 0, 0, 0, 0, $nextWidth, $nextHeight, $width, $height)) {
                    imagedestroy($next);
                    return false;
                }
                if ($image !== $original) imagedestroy($image);
                $image = $next;
            }
        } finally {
            if ($image !== $original) imagedestroy($image);
        }
        $upload->error = $upload->translate('image_output_too_big');
        return false;
    }

    public static function write($path, $content, $overwrite)
    {
        if (!$overwrite) {
            $stream = @fopen($path, 'xb');
            if (!$stream) return false;
            $success = false;
            try {
                $written = 0;
                $length = strlen($content);
                while ($written < $length) {
                    $bytes = @fwrite($stream, substr($content, $written));
                    if ($bytes === false || $bytes === 0) return false;
                    $written += $bytes;
                }
                $success = @fflush($stream);
                return $success;
            } finally {
                fclose($stream);
                if (!$success) @unlink($path);
            }
        }
        $temporary = @tempnam(dirname($path), '.zonely-image-');
        if ($temporary === false) return false;
        try {
            if (realpath(dirname($temporary)) !== realpath(dirname($path))) return false;
            if (@file_put_contents($temporary, $content, LOCK_EX) !== strlen($content)) return false;
            $mode = file_exists($path) ? (fileperms($path) & 0777) : (0666 & ~umask());
            if (!@chmod($temporary, $mode)) return false;
            return @rename($temporary, $path);
        } finally {
            if (file_exists($temporary)) @unlink($temporary);
        }
    }
}
