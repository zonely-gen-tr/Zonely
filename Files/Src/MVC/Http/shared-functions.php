<?php

if (!function_exists('convertTime')) {
    function convertTime($value, $format = 0, $absolute = false)
    {
        if ($value === null || $value === '')
            return '-';

        if (is_numeric($value) && preg_match('/^\d{10}$/', (string) $value)) {
            $timestamp = (int) $value;
        } else {
            $timestamp = strtotime((string) $value);
        }

        if ($timestamp === false)
            return '-';

        return date('d.m.Y H:i', $timestamp);
    }
}

if (!function_exists('get')) {
    function get($key)
    {
        return isset($_GET[$key]) ? $_GET[$key] : null;
    }
}
