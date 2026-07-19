<?php

declare(strict_types=1);

namespace Balykov\Toolkit\Iblock;

use CIBlockElement;
use Bitrix\Main\Loader;

final class ElementQuery
{
    private array $filter = [];
    private array $select = ['*'];
    private array $order = [
        'SORT' => 'ASC',
    ];

    private int $limit = 0;

    public function __construct(
        private readonly int|string $iblock
    ) {
        if (is_numeric($iblock)) {
            $this->filter['IBLOCK_ID'] = (int)$iblock;
        }
    }


    public function active(): self
    {
        $this->filter['ACTIVE'] = 'Y';

        return $this;
    }


    public function select(array $fields): self
    {
        $this->select = $fields;

        return $this;
    }


    public function limit(int $limit): self
    {
        $this->limit = $limit;

        return $this;
    }


    public function orderBy(
        string $field,
        string $direction = 'ASC'
    ): self {
        $this->order[$field] = strtoupper($direction);

        return $this;
    }


    public function get(): array
    {
        Loader::includeModule('iblock');

        $result = [];

        $items = CIBlockElement::GetList(
            $this->order,
            $this->filter,
            false,
            $this->limit > 0
                ? ['nTopCount' => $this->limit]
                : false,
            $this->select
        );


        while ($item = $items->Fetch()) {
            $result[] = $item;
        }

        return $result;
    }
}