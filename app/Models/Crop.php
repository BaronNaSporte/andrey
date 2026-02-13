<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Crop extends Model
{
    protected $fillable = [
        'name',
        'type',
        'protein',
        'moisture',
        'min_batch_tons',
        'description',
        'image_path',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'protein' => 'decimal:2',
            'moisture' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    protected $appends = ['image_url'];

    public function getImageUrlAttribute(): ?string
    {
        if (! $this->image_path) {
            return null;
        }

        return Storage::url($this->image_path);
    }
}
