<?php

declare(strict_types=1);

namespace App\Contracts;

interface JwtTokenAuthenticatable
{
    public static function findForJwt($id): ?static;

    public function getJwtType(): string;
}
