<?php

declare(strict_types=1);

namespace App\Traits;

use Illuminate\Support\Arr;

trait HasOptions
{
    protected static string $optionsFieldAttribute = 'options';

    public function setOptionsDataKey(string $key, mixed $value): array
    {
        $dataArr = $this->optionsDataToArray();

        $this->setOptionsDataAttribute(Arr::set($dataArr, $key, $value));

        return $dataArr;
    }

    public function getOptionsDataKey(string $key, string $default = '')
    {
        $dataArr = $this->optionsDataToArray();

        return Arr::get($dataArr, $key);
    }

    public function removeOptionsDataKey(string $key): array
    {
        $this->setOptionsDataAttribute(Arr::except($this->optionsDataToArray(), $key));

        return $this->optionsDataToArray();
    }

    public function optionsDataToArray(): array
    {
        return blank($this->getAttribute(static::$optionsFieldAttribute)) ? [] : $this->getAttribute(static::$optionsFieldAttribute);
    }

    public function setOptionsDataAttribute(array $dataValues): void
    {

        $dataArr = array_filter($dataValues, fn ($value): bool => ! blank($value));

        $this->setAttribute(static::$optionsFieldAttribute, $dataArr);
    }
}
