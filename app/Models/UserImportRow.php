<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['user_import_id', 'row_number', 'email', 'status', 'message'])]
class UserImportRow extends Model
{
    public function import(): BelongsTo
    {
        return $this->belongsTo(UserImport::class, 'user_import_id');
    }
}
