<?php

declare(strict_types=1);

namespace App\Facades;

use App\Contracts\Services\OneTimePasswordServiceInterface;
use App\Services\OneTimePasswordService;
use Exception;
use Illuminate\Support\Facades\Facade;

/**
 * Фасад для работы с одноразовыми паролями
 *
 * @method static string getOtpCode(int|string $identifier, string $subject = 'user') Создание и получение OTP кода
 * @method static bool verifyOtpCode(string $code, int|string $identifier, string $subject = 'user') Проверка OTP кода
 *
 * @throws \Random\RandomException
 * @throws Exception
 *
 * @see OneTimePasswordService
 */
class OneTimePasswordFacade extends Facade implements OneTimePasswordServiceInterface
{
    protected static function getFacadeAccessor(): string
    {
        return OneTimePasswordService::class;
    }
}
