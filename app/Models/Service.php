<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Service extends Model
{
    protected $fillable = ['name', 'slug', 'description', 'base_price', 'is_active'];

    protected function casts(): array
    {
        return ['base_price' => 'decimal:2', 'is_active' => 'boolean'];
    }

    public function events(): BelongsToMany
    {
        return $this->belongsToMany(Event::class, 'event_services')->withPivot('agreed_price')->withTimestamps();
    }
}
