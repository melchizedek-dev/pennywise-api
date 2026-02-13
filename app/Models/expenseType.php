<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class expenseType extends Model
{
    protected $guarded = [];
    public function expenses(): HasMany
    {
        return $this->hasMany(Expense::class);
    }
}
