<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Notifications\Auth\UserWelcomeNotification;
use App\Services\OneTimePasswordService;
use Illuminate\Auth\Events\Verified;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EmailVerificationController extends Controller
{
    public function verify(Request $request, int|string $id, string $hash): JsonResponse
    {
        if (! $request->hasValidSignature()) {
            abort(Response::HTTP_FORBIDDEN, 'Invalid or expired signature');
        }

        $user = User::query()->findOrFail($id);

        if (! hash_equals($hash, sha1($user->getEmailForVerification()))) {
            abort(Response::HTTP_FORBIDDEN, 'Неверная ссылка верификации');
        }

        if ($user->hasVerifiedEmail()) {
            abort(Response::HTTP_UNPROCESSABLE_ENTITY, 'Email уже верифицирован');
        }

        if ($user->markEmailAsVerified()) {
            event(new Verified($user));
        }

        return new JsonResponse(['message' => 'Email успешно верифицирован']);
    }

    public function resend(Request $request): JsonResponse
    {
        if ($request->user()->hasVerifiedEmail()) {
            abort(Response::HTTP_UNPROCESSABLE_ENTITY, 'Email уже верифицирован');
        }

        $request->user()->sendEmailVerificationNotification();

        return new JsonResponse(['message' => 'Email для верификации отправлен']);
    }

    public function verifyOtp(Request $request, int|string $id): JsonResponse
    {
        $validated = $request->validate([
            'code' => 'required|digits:6',
        ]);

        $user = User::query()->findOrFail($id);

        if ($user->hasVerifiedEmail()) {
            abort(Response::HTTP_UNPROCESSABLE_ENTITY, 'Email уже верифицирован');
        }

        $otpService = app(OneTimePasswordService::class);

        if (! $otpService->verifyOtpCode($validated['code'], $user->getKey(), $user->getIdentityKey())) {
            abort(Response::HTTP_UNPROCESSABLE_ENTITY, 'Неверный код верификации');
        }

        if ($user->markEmailAsVerified()) {
            event(new Verified($user));
        }

        $user->notify(new UserWelcomeNotification());

        return new JsonResponse(['message' => 'Email успешно верифицирован']);
    }
}
