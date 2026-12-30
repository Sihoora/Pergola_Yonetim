<?php

namespace App\Models;

use App\Models\Concerns\DiskteDosyasiVar;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderFile extends Model
{
    use DiskteDosyasiVar;

    protected $fillable = ['order_id', 'file_name', 'file_path', 'file_type'];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
