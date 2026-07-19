<?php

declare(strict_types=1);

namespace Balykov\Toolkit\Iblock;

use Bitrix\Iblock\IblockTable;

final class IblockManager
{
    public function getById(int $id): ?array
    {
        return IblockTable::getByPrimary($id)->fetch() ?: null;
    }

    public function getByCode(string $code): ?array
    {
        return IblockTable::getList([
            'filter' => [
                '=CODE' => $code,
            ],
            'limit' => 1,
        ])->fetch() ?: null;
    }

    public function getList(array $filter = []): array
    {
        return IblockTable::getList([
            'filter' => $filter,
            'order' => [
                'SORT' => 'ASC',
                'ID'   => 'ASC',
            ],
        ])->fetchAll();
    }

    public function exists(int $id): bool
    {
        return $this->getById($id) !== null;
    }

    public function getIdByCode(string $code): ?int
    {
        return $this->getByCode($code)['ID'] ?? null;
    }

    public function getName(int $id): ?string
    {
        return $this->getById($id)['NAME'] ?? null;
    }

    public function elements(int|string $iblock): ElementQuery
    {
        return new ElementQuery($iblock);
    }

    public function sections(int|string $iblock): SectionManager
    {
        return new SectionManager($iblock);
    }

    public function properties(int|string $iblock): PropertyManager
    {
        return new PropertyManager($iblock);
    }
}