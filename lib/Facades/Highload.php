<?php

declare(strict_types=1);

namespace Balykov\Toolkit\Facades;

use Balykov\Toolkit\Highload\HighloadManager;
use Balykov\Toolkit\Highload\HighloadQuery;

final class Highload
{
    private static ?HighloadManager $manager = null;


    private static function manager(): HighloadManager
    {
        if (self::$manager === null) {
            self::$manager = new HighloadManager();
        }

        return self::$manager;
    }


    public static function table(string $name): HighloadQuery
    {
        return self::manager()
            ->table($name);
    }
}