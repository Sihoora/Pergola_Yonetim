<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProjeSurecTarihleri extends Model
{
    protected $table = 'proje_surec_tarihleri';

    protected $fillable = ['proje_id', 'surec', 'tarih'];

    protected function casts(): array
    {
        return [
            'tarih' => 'datetime',
        ];
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class, 'proje_id');
    }
}
