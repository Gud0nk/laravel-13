<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    // пиля для массового заполнения
    protected $fillable = [
        'name',
        'description',
    ];
    public function user(): HasMany {
        return $this->hasMany(User::class);
    }


}
