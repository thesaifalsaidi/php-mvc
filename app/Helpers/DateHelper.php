<?php

declare(strict_types=1);

namespace App\Helpers;

final class DateHelper
{
    public static function nowIso(): string
    {
        return date('Y-m-d\TH:i:s.vP');
    }

    public static function now(): string
    {
        return date('Y-m-d H:i:s');
    }

    public static function today(): string
    {
        return date('Y-m-d');
    }

    public static function format(string $date, string $format = 'Y-m-d H:i:s'): string
    {
        $timestamp = strtotime($date);
        return $timestamp !== false ? date($format, $timestamp) : '';
    }

    public static function diffForHumans(string $date): string
    {
        $timestamp = strtotime($date);
        if ($timestamp === false) {
            return '';
        }

        $diff = time() - $timestamp;

        if ($diff < 60) {
            return 'just now';
        }

        if ($diff < 3600) {
            $minutes = (int)floor($diff / 60);
            return $minutes . ' minute' . ($minutes > 1 ? 's' : '') . ' ago';
        }

        if ($diff < 86400) {
            $hours = (int)floor($diff / 3600);
            return $hours . ' hour' . ($hours > 1 ? 's' : '') . ' ago';
        }

        if ($diff < 2592000) {
            $days = (int)floor($diff / 86400);
            return $days . ' day' . ($days > 1 ? 's' : '') . ' ago';
        }

        return self::format($date, 'M j, Y');
    }
}
