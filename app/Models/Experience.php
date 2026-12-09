<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Experience extends Model
{
    protected $fillable = [
        'type', 'title', 'institution', 'location', 'period', 'description', 'is_current', 'sort_order',
    ];

    protected function casts(): array
    {
        return ['is_current' => 'boolean'];
    }
}
