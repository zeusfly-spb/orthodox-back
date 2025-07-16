<?php

declare(strict_types=1);

namespace App\Traits;

trait HasStorage
{
    public function getStorageKey(): string|int
    {
        return $this->getAttribute('uuid') ?? $this->getKey();
    }

    public function getStoragePath(string $suffix = 'default', ?string $prefix = null): string
    {
        if ($prefix !== null && $prefix !== '' && $prefix !== '0') {
            return $prefix.'/'.mb_strtolower(class_basename($this)).'/'.$this->getStorageKey().'/'.$suffix;
        }

        return mb_strtolower(class_basename($this)).'/'.$this->getStorageKey().'/'.$suffix;
    }
}
