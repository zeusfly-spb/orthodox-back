<?php

declare(strict_types=1);

namespace App\Services;

use App\Contracts\Services\OneTimePasswordServiceInterface;
use Exception;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Random\RandomException;

readonly class OneTimePasswordService implements OneTimePasswordServiceInterface
{
    /**
     * Создание кода
     *
     * @throws RandomException|Exception
     */
    public function getOtpCode(int|string $identifier, string $subject = 'user'): string
    {
        $cacheKey = static::getOtpKey($identifier, $subject);

        return static::setOtpCode($cacheKey);
    }

    /**
     * Проверка кода
     */
    public function verifyOtpCode(string $code, int|string $identifier, string $subject = 'user'): bool
    {
        $cacheKey = static::getOtpKey($identifier, $subject);

        $otpCode = Cache::get($cacheKey);

        $isCorrect = $otpCode && ($code === (string) data_get($otpCode, 'code'));

        if ($isCorrect) {
            Cache::forget($cacheKey);
        }

        return $isCorrect;
    }

    /**
     * Установка кода
     *
     * @throws RandomException|Exception
     */
    protected static function setOtpCode(string $cacheKey): string
    {
        $otpCode = static::generateOtpCode(config('auth.totp.length'));

        Cache::put($cacheKey, ['code' => $otpCode, 'stored_at' => now()], config('auth.totp.expires'));

        return (string) $otpCode;
    }

    protected static function getOtpKey(int|string $identifier, string $subject): string
    {
        return "otp:{$subject}:{$identifier}";
    }

    /**
     * @throws RandomException
     */
    protected static function generateOtpCode(int $length = 6): int|string
    {
        return Str::padLeft(random_int(0, 10 ** $length - 1), $length, '0');
    }
}
