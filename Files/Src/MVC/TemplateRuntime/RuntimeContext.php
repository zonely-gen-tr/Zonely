<?php
namespace Zonely\MVC\TemplateRuntime;
require_once __DIR__.'/../I18n/Runtime.php';


final class RuntimeContext
{
    private static $pending = array();
    private static $active = array();
    private static $includedOnce = array();

    public static function queue($legacyFile, $themeRoot)
    {
        self::$pending[] = array(
            'legacyFile' => (string) $legacyFile,
            'themeRoot' => (string) $themeRoot,
        );
    }

    public static function enterPending()
    {
        $frame = array_pop(self::$pending);
        if (!$frame) {
            throw new \RuntimeException(\mvc_i18n_label('ui_617f4aebfee7f329'));
        }
        self::$active[] = $frame;
    }

    public static function leave()
    {
        array_pop(self::$active);
    }

    public static function currentFile()
    {
        $frame = end(self::$active);
        return $frame ? $frame['legacyFile'] : '';
    }

    public static function currentDir()
    {
        $file = self::currentFile();
        return $file !== '' ? dirname($file) : '';
    }

    public static function currentThemeRoot()
    {
        $frame = end(self::$active);
        return $frame ? $frame['themeRoot'] : '';
    }

    public static function reset()
    {
        self::$pending = array();
        self::$active = array();
        self::$includedOnce = array();
    }

    public static function claimOnce($legacyFile)
    {
        $key = str_replace('\\', '/', (string) $legacyFile);
        if (isset(self::$includedOnce[$key])) return false;
        self::$includedOnce[$key] = true;
        return true;
    }
}
