<?php

namespace App\Models;

use App\Models\Concerns\DiskteDosyasiVar;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class File extends Model
{
    use DiskteDosyasiVar;

    protected $fillable = ['proje_id', 'file_name', 'file_path', 'file_type'];

    public function proje(): BelongsTo
    {
        return $this->belongsTo(Project::class, 'proje_id');
    }
}
