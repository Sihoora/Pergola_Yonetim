<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProjectNote extends Model
{
    protected $fillable = ['proje_id', 'surec', 'not', 'checked', 'is_order_note'];

    protected $attributes = [
        'checked' => false,
        'is_order_note' => false,
    ];

    protected function casts(): array
    {
        return [
            'checked' => 'boolean',
            'is_order_note' => 'boolean',
        ];
    }

    public function proje(): BelongsTo
    {
        return $this->belongsTo(Project::class, 'proje_id');
    }
}
