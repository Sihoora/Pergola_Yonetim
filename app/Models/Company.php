<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Company extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_name', 'phone', 'email', 'tax_id', 'address', 'city', 'postal_code', 'contact_person', 'contact_phone',
    ];

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}
