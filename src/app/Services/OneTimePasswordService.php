<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\User;
use Exception;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Facades\Cache;
use Random\RandomException;

class OneTimePasswordService
{
    /**
     * Создание кода
     *
     * @throws RandomException|Exception
     */
    public function getOtpCode(Authenticatable $authenticatable, string $subject = 'user'): string
    {
        /** @var User $authenticatable */
        $cacheKey = static::getOtpKey($authenticatable->getKey(), $subject);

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
        $otpCode = static::generateOtpCode();

        $cachedCode = Cache::get($cacheKey);

        if ($cachedCode) {
            $canSendAt = $cachedCode['stored_at']->addSeconds(config('auth.totp.timeout'));
            $time = $canSendAt->diffInSeconds(now());

            if (now()->lt($canSendAt)) {
                throw new Exception('Повторная отправка кода возможна через '.$time.' секунд', 400);
            }

            Cache::forget($cacheKey);
        }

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
    protected static function generateOtpCode(): int
    {
        return random_int(100000, 999999);
    }
}
