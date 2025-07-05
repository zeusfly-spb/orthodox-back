<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BankAccount extends Model
{
    /** @use HasFactory<\Database\Factories\BankAccountFactory> */
    use HasFactory;

    use SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'account_holder',
        'account_number',
        'bank_name',
        'bank_bik',
        'correspondent_account',
        'bank_inn',
        'bank_kpp',
        'bank_okpo',
        'bank_ogrn',
        'bank_swift',
        'bank_city',
        'bank_address',
        'is_default',
        'currency',
        'description',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected $casts = [
        'is_default' => 'boolean',
    ];

    /**
     * Format account number
     */
    public function getFormattedAccountNumberAttribute(): string
    {
        return wordwrap((string) $this->getAttribute('account_number'), 4, ' ', true);
    }

    /**
     * Format correspondent account
     */
    public function getFormattedCorrespondentAccountAttribute(): string
    {
        return wordwrap((string) $this->getAttribute('correspondent_account'), 4, ' ', true);
    }
}
