<?php

declare(strict_types=1);

namespace App\Facades;

use App\Services\OneTimePasswordService;
use Illuminate\Support\Facades\Facade;

/**
 * @method static string getOtpCode(int|string $identifier, string $subject = 'user')
 * @method static bool verifyOtpCode(string $code, int|string $identifier, string $subject = 'user')
 * @method static string setOtpCode(string $cacheKey)
 * @method static string getOtpKey(int|string $identifier, string $subject)
 * @method static int|string generateOtpCode(int $length = 6)
 *
 * @see OneTimePasswordService
 */
class OneTimePasswordFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return OneTimePasswordService::class;
    }
}
