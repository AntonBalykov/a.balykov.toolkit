<?php

declare(strict_types=1);

namespace Balykov\Toolkit\Facades;

use Balykov\Toolkit\Iblock\IblockManager;

final class Iblock
{
    private static ?IblockManager $manager = null;


    private static function manager(): IblockManager
    {
        if (self::$manager === null) {
            self::$manager = new IblockManager();
        }

        return self::$manager;
    }


    public static function elements(int|string $iblock)
    {
        return self::manager()
            ->elements($iblock);
    }


    public static function getById(int $id): ?array
    {
        return self::manager()
            ->getById($id);
    }


    public static function getByCode(string $code): ?array
    {
        return self::manager()
            ->getByCode($code);
    }
}