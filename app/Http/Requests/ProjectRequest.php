<?php

namespace App\Http\Requests;

use App\Enums\ProjeDurumu;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProjectRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'proje_adi' => ['required', 'string', 'max:50'],
            'musteri' => ['required', 'string', 'max:50'],
            'teslim_tarihi' => ['required', 'date_format:Y-m-d'],
            'durum' => ['sometimes', 'required', Rule::enum(ProjeDurumu::class)],
        ];
    }
}
