<?php

declare(strict_types=1);

namespace Balykov\Toolkit\Highload;

use Bitrix\Main\Loader;

final class HighloadQuery
{
    private string $dataClass;

    private array $select = ['*'];

    private array $filter = [];

    private array $order = [
        'ID' => 'ASC',
    ];

    private int $limit = 0;


    public function __construct(
        string $dataClass
    ) {
        Loader::includeModule('highloadblock');

        $this->dataClass = $dataClass;
    }


    public function select(array $fields): self
    {
        $this->select = $fields;

        return $this;
    }


    public function where(
        string $field,
        mixed $value
    ): self {
        $this->filter[$field] = $value;

        return $this;
    }


    public function orderBy(
        string $field,
        string $direction = 'ASC'
    ): self {
        $this->order[$field] = strtoupper($direction);

        return $this;
    }


    public function limit(int $limit): self
    {
        $this->limit = $limit;

        return $this;
    }


    public function get(): array
    {
        $params = [
            'select' => $this->select,
            'filter' => $this->filter,
            'order'  => $this->order,
        ];


        if ($this->limit > 0) {
            $params['limit'] = $this->limit;
        }


        return $this->dataClass::getList($params)
            ->fetchAll();
    }


    public function first(): ?array
    {
        return $this
            ->limit(1)
            ->get()[0] ?? null;
    }
}