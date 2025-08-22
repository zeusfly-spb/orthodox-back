<?php

declare(strict_types=1);

namespace App\Contracts\Services;

interface OneTimePasswordServiceInterface
{
    public function getOtpCode(int|string $identifier, string $subject = 'user'): string;

    public function verifyOtpCode(string $code, int|string $identifier, string $subject = 'user'): bool;
}
