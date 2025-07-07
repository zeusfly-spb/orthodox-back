<?php

declare(strict_types=1);

namespace App\Models\TourOperator;

use Illuminate\Database\Eloquent\Relations\Pivot;

class TourOperatorManager extends Pivot
{
    public const string TABLE_NAME = 'tour_operator_managers';

    public $incrementing = false;

    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    public $fillable = [
        'user_id',
        'tour_operator_id',
    ];

    protected $table = 'tour_operator_managers';

    protected $primaryKey;
}
