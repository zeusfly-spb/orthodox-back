<?php

declare(strict_types=1);

namespace App\Traits;

use Illuminate\Support\Arr;

trait HasJsonAttributes
{
    protected static string $jsonFieldAttribute = 'json_attributes';

    public function setJsonDataKey(string $key, mixed $value): array
    {
        $dataArr = $this->jsonDataToArray();

        $this->setJsonDataAttribute(Arr::set($dataArr, $key, $value));

        return $dataArr;
    }

    public function getJsonDataKey(string $key, string $default = '')
    {
        $dataArr = $this->jsonDataToArray();

        return Arr::get($dataArr, $key);
    }

    public function removeJsonDataKey(string $key): array
    {
        $this->setJsonDataAttribute(Arr::except($this->jsonDataToArray(), $key));

        return $this->jsonDataToArray();
    }

    public function jsonDataToArray(): array
    {
        return blank($this->getAttribute(static::$jsonFieldAttribute)) ? [] : $this->getAttribute(static::$jsonFieldAttribute);
    }

    public function setJsonDataAttribute(array $dataValues): void
    {

        $dataArr = array_filter($dataValues, fn ($value): bool => ! blank($value));

        $this->setAttribute(static::$jsonFieldAttribute, $dataArr);
    }
}
