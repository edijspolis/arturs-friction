<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Registration extends Model
{
    protected $fillable = ['class_date_id', 'parent_name', 'parent_phone', 'child_name', 'child_phone', 'birth_year'];

    public function classDate(): BelongsTo
    {
        return $this->belongsTo(ClassDate::class);
    }
}
