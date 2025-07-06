<?php

declare(strict_types=1);

namespace App\Models;

use App\Traits\HasBankAccounts;
use App\Traits\HasJsonAttributes;
use App\Traits\HasLegalRequisite;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CounterParty extends Model
{
    use HasBankAccounts;

    /** @use HasFactory<\Database\Factories\CounterPartyFactory> */
    use HasFactory;

    use HasJsonAttributes;
    use HasLegalRequisite;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    public $fillable = [
        'name',
        'type',
        'email',
        'phone',
        'description',
        'json_attributes',
        'is_active',
        'inn',
        'ogrn',
        'kpp',
        'okpo',
        'legal_address',
        'real_address',
    ];

    /**
     * Get the Tour Operator
     */
    public function tourOperator(): BelongsTo
    {
        return $this->belongsTo(TourOperator::class);
    }
}
