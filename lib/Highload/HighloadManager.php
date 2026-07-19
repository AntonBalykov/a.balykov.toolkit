<?php

declare(strict_types=1);

namespace Balykov\Toolkit\Highload;

use Balykov\Toolkit\Highload\HighloadQuery;
use Bitrix\Highloadblock as HL;
use Bitrix\Main\Loader;
use RuntimeException;

final class HighloadManager
{
    /**
     * Получить ORM-класс HL блока по имени.
     */
    public function getDataClass(string $name): string
    {
        Loader::includeModule('highloadblock');

        $hlBlock = HL\HighloadBlockTable::getList([
            'filter' => [
                '=NAME' => $name,
            ],
        ])->fetch();


        if (!$hlBlock) {
            throw new RuntimeException(
                "Highload block {$name} not found"
            );
        }


        $entity = HL\HighloadBlockTable::compileEntity(
            $hlBlock
        );


        return $entity->getDataClass();
    }

    public function table(string $name): HighloadQuery
    {
        return new HighloadQuery(
            $this->getDataClass($name)
        );
    }
}