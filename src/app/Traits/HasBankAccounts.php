<?php

declare(strict_types=1);

namespace App\Traits;

use App\Models\BankAccount;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;

trait HasBankAccounts
{
    public static function bootHasBankAccounts(): void
    {
        static::deleting(function (Model $model): void {
            if (method_exists($model, 'bankAccounts') && $model->bankAccounts()->exists()
                && (! method_exists($model, 'isForceDeleting') || $model->isForceDeleting())
            ) {
                $model->bankAccounts()->delete();
            }
        });
    }

    public function bankAccounts(): MorphMany
    {
        return $this->morphMany(BankAccount::class, 'accountable');
    }

    public function addAccount(array $data): BankAccount
    {
        return $this->bankAccounts()->create([
            'account_holder' => data_get($data, 'account_holder'),
            'account_number' => data_get($data, 'account_number'),
            'bank_name' => data_get($data, 'bank_name'),
            'bank_bik' => data_get($data, 'bank_bik'),
            'correspondent_account' => data_get($data, 'correspondent_account'),
            'bank_inn' => data_get($data, 'bank_inn'),
            'bank_kpp' => data_get($data, 'bank_kpp'),
            'bank_okpo' => data_get($data, 'bank_okpo'),
            'bank_ogrn' => data_get($data, 'bank_ogrn'),
            'bank_swift' => data_get($data, 'bank_swift'),
            'bank_city' => data_get($data, 'bank_city'),
            'bank_address' => data_get($data, 'bank_address'),
            'is_default' => data_get($data, 'is_default'),
            'currency' => data_get($data, 'currency'),
            'description' => data_get($data, 'description'),
        ]);
    }

    public function hasAccount(): bool
    {
        return $this->bankAccounts()->exists();
    }

    public function accountsCount(): int
    {
        return $this->bankAccounts()->count();
    }
}
