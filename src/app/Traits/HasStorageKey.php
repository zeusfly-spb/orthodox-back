<?php

declare(strict_types=1);

namespace App\Traits;

trait HasStorageKey
{
    public function getStorageKey()
    {
        return $this->getAttribute('uuid') ?? $this->getKey();
    }
}
