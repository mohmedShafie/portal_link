<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProfileFieldValue extends Model
{
    protected $fillable = ['profile_field_id', 'value'];

    public function field(): BelongsTo
    {
        return $this->belongsTo(ProfileField::class, 'profile_field_id');
    }
}
