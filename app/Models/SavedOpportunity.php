<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * No surrogate `id` column (spec §5: composite unique key on user_id+opportunity_id), so this
 * model is only ever queried/inserted/deleted through the query builder — never `::find()`.
 */
#[Fillable(['user_id', 'opportunity_id'])]
class SavedOpportunity extends Model
{
    public $incrementing = false;

    protected $primaryKey = 'user_id';

    const UPDATED_AT = null;

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function opportunity(): BelongsTo
    {
        return $this->belongsTo(Opportunity::class);
    }
}
