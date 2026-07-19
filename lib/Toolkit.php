<?php

declare(strict_types=1);

namespace Balykov\Toolkit;

class Toolkit
{
    public const VERSION = '0.0.1';

    public static function version(): string
    {
        return self::VERSION;
    }

    public static function moduleId(): string
    {
        return 'a.balykov.toolkit';
    }

    public static function modulePath(): string
    {
        return dirname(__DIR__);
    }

    public static function rootPath(): string
    {
        return $_SERVER['DOCUMENT_ROOT'];
    }
}