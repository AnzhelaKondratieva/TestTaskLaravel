<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Tag extends Model
{
    use HasFactory;

    protected $fillable = [
        'name_ua',
        'name_en',
        'slug',
        'usage_count',
    ];

    public function persons(): BelongsToMany
    {
        return $this->belongsToMany(Person::class)->withTimestamps();
    }

    public function movies(): BelongsToMany
    {
        return $this->belongsToMany(Movie::class)->withTimestamps();
    }

    public function recalculateUsageAttribute(): void
    {
        $this->usage_count = $this->movies()->count() + $this->persons()->count();
        $this->save();
    }

}
