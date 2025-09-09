<?php

declare(strict_types=1);

use App\Enums\Roles;
use App\Http\Controllers\Api\V1\Auth\EmailVerificationController;
use App\Http\Controllers\Api\V1\Auth\NewPasswordController;
use App\Http\Controllers\Api\V1\Auth\PasswordResetLinkController;
use App\Http\Controllers\Api\V1\Auth\SignInController;
use App\Http\Controllers\Api\V1\Auth\SignOutController;
use App\Http\Controllers\Api\V1\Auth\SignUpController;
use App\Http\Controllers\Api\V1\Auth\UserProfileController;
use App\Http\Controllers\Api\V1\Manage\BookingController;
use App\Http\Controllers\Api\V1\Manage\CustomerController;
use App\Http\Controllers\Api\V1\Manage\DaDataController;
use App\Http\Controllers\Api\V1\Manage\Entity\EntityController;
use App\Http\Controllers\Api\V1\Manage\Entity\EntityUploadController;
use App\Http\Controllers\Api\V1\Manage\Partners\CounterPartyController;
use App\Http\Controllers\Api\V1\Manage\Partners\CounterPartyUploadController;
use App\Http\Controllers\Api\V1\Manage\TaxonomyController;
use App\Http\Controllers\Api\V1\Manage\Tour\TourController;
use App\Http\Controllers\Api\V1\Manage\Tour\TourDayUploadController;
use App\Http\Controllers\Api\V1\Manage\Tour\TourTemplateController;
use App\Http\Controllers\Api\V1\Manage\Tour\TourUploadController;
use App\Http\Controllers\Api\V1\Manage\TourOperator\TourOperatorIndexController;
use App\Http\Controllers\Api\V1\Manage\TourOperator\TourOperatorManagerController;
use App\Http\Controllers\Api\V1\Manage\TourOperator\TourOperatorUploadController;
use App\Http\Controllers\Api\V1\Manage\UserController;
use App\Http\Controllers\Api\V1\Public\TourOperatorListController;
use App\Http\Controllers\Api\V1\System\TourOperatorController;
use Illuminate\Support\Facades\Route;
use Spatie\Permission\Middleware\RoleMiddleware;
use Symfony\Component\HttpFoundation\Request as SymfonyRequest;

Route::get('/', static fn () => ['data' => 'Ok'])->name('api.home');
Route::get('/operators', TourOperatorListController::class)->name('api.tour-operators.list');

Route::group([
    'prefix' => 'email',
    'middleware' => ['throttle:10,1'],
], static function (): void {
    Route::get('/verify/{id}/{hash}', [EmailVerificationController::class, 'verify'])
        ->middleware(['signed'])
        ->name('verification.verify');

    Route::group(['middleware' => ['jwt']], static function (): void {
        Route::post('/verify/code', [EmailVerificationController::class, 'verifyOtp'])
            ->name('verification.verify-code');
        Route::post('/resend', [EmailVerificationController::class, 'resend'])
            ->middleware(['rate_limit:1,1'])
            ->name('verification.resend');
    });
});

Route::group([
    'prefix' => 'auth',
    'middleware' => ['throttle:20,1'],
], static function (): void {
    Route::group(['middleware' => ['guest:api', 'rate_limit:5,5']], static function (): void {
        Route::post('/register', SignUpController::class)->name('auth.register');
        Route::post('/login', SignInController::class)->name('auth.login');
        Route::post('/forgot-password', PasswordResetLinkController::class)->name('auth.password.email');
        Route::post('/reset-password', NewPasswordController::class)->name('auth.password.store');
    });

    Route::middleware(['jwt'])->group(static function (): void {
        Route::get('/user', UserProfileController::class)->name('auth.user');
        Route::post('/logout', SignOutController::class)->name('auth.logout');
    });
});

Route::group([
    'prefix' => 'manage',
    'middleware' => ['throttle:60,1', 'jwt', 'tour_operator', 'verified'],
], static function (): void {
    Route::group(['prefix' => 'operator'], static function (): void {
        Route::get('/images', [TourOperatorUploadController::class, 'getImages']);
        Route::post('/images', [TourOperatorUploadController::class, 'uploadImage']);
        Route::get('/uploads', [TourOperatorUploadController::class, 'getFiles']);
        Route::post('/uploads', [TourOperatorUploadController::class, 'uploadFile']);
        Route::apiResource('/managers', TourOperatorManagerController::class);
    });
    Route::apiResource('/operator', TourOperatorIndexController::class);

    Route::get('/tours/parameters', [TourController::class, 'getParameters']);

    Route::apiResource('/tours/templates', TourTemplateController::class)->whereNumber('id');
    Route::get('/tours/templates/{id}/children', [TourTemplateController::class, 'children'])->whereNumber('id');

    Route::apiResource('/tours', TourController::class)->whereNumber('id');
    Route::group(['prefix' => 'tours'], static function (): void {
        Route::get('/{id}/images', [TourUploadController::class, 'getImages']);
        Route::post('/{id}/images', [TourUploadController::class, 'uploadImage']);
        Route::get('/{id}/uploads', [TourUploadController::class, 'getFiles']);
        Route::post('/{id}/uploads', [TourUploadController::class, 'uploadFile']);
        Route::get('/{tour_id}/days/{day_id}/images', [TourDayUploadController::class, 'getImages']);
        Route::post('/{tour_id}/days/{day_id}/images', [TourDayUploadController::class, 'uploadImage']);
    })->whereNumber(['id', 'day']);

    Route::get('/bookings/parameters', [BookingController::class, 'getParameters']);
    Route::apiResource('/bookings', BookingController::class)->whereNumber('id');

    Route::apiResource('/partners', CounterPartyController::class)->whereNumber('id');
    Route::group(['prefix' => 'partners'], static function (): void {
        Route::get('/{id}/images', [CounterPartyUploadController::class, 'getImages']);
        Route::post('/{id}/images', [CounterPartyUploadController::class, 'uploadImage']);
        Route::get('/{id}/uploads', [CounterPartyUploadController::class, 'getFiles']);
        Route::post('/{id}/uploads', [CounterPartyUploadController::class, 'uploadFile']);
    })->whereNumber('id');

    Route::apiResource('/customers', CustomerController::class)->whereNumber('id');

    Route::get('/entities/parameters', [EntityController::class, 'getParameters']);
    Route::apiResource('/entities', EntityController::class)->whereNumber('id');
    Route::group(['prefix' => 'entities'], static function (): void {
        Route::get('/{id}/images', [EntityUploadController::class, 'getImages']);
        Route::post('/{id}/images', [EntityUploadController::class, 'uploadImage']);
        Route::get('/{id}/uploads', [EntityUploadController::class, 'getFiles']);
        Route::post('/{id}/uploads', [EntityUploadController::class, 'uploadFile']);
    })->whereNumber('id');

    Route::get('/taxonomies/tags', [TaxonomyController::class, 'getTags']);
    Route::apiResource('/taxonomies', TaxonomyController::class)->whereNumber('id');
    Route::group(['prefix' => 'taxonomies'], static function (): void {
        Route::match([SymfonyRequest::METHOD_PUT, SymfonyRequest::METHOD_PATCH], '/{taxonomy}/restore', [TaxonomyController::class, 'restore'])->name('taxonomies.restore');
        Route::delete('/{taxonomy}/force', [TaxonomyController::class, 'delete'])->name('taxonomies.delete');
    })->whereNumber('taxonomy');

    Route::group(['prefix' => 'suggestions'], static function (): void {
        Route::post('/address', [DaDataController::class, 'suggestAddress']);
        Route::post('/geo/reverse', [DaDataController::class, 'suggestAddressFromLatLng']);
    });
});

Route::group([
    'prefix' => 'manage',
    'middleware' => ['throttle:60,1', 'jwt', RoleMiddleware::using(Roles::SYSTEM_ADMIN)],
], static function (): void {
    Route::apiResource('/operators', TourOperatorController::class);
    Route::apiResource('/users', UserController::class);
    Route::group(['prefix' => 'users'], static function (): void {
        Route::match([SymfonyRequest::METHOD_PUT, SymfonyRequest::METHOD_PATCH], '/{user}/restore', [UserController::class, 'restore'])->name('users.restore');
        Route::delete('/{user}/force', [UserController::class, 'delete'])->name('users.delete');
    });
});
