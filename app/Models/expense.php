<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class expense extends Model
{
    protected $guarded = [];

    public function expenseType(): BelongsTo
    {
        return $this->belongsTo(expenseType::class, "expense_type_id");
    }
}
