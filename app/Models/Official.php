<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Official extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'position', 'email', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public function dispositions(): HasMany
    {
        return $this->hasMany(Disposition::class);
    }
}
