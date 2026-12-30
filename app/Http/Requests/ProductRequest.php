<?php

namespace App\Http\Requests;

use App\Models\Urun;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
{
    public function rules(): array
    {
        $alanlar = array_fill_keys(array_keys(Urun::ALANLAR), ['nullable', 'string', 'max:50']);

        return [
            ...$alanlar,
            'proje_id' => ['required', 'integer', 'exists:proje_ekle,id'],
            'urun_name' => ['required', Rule::in(Urun::GRUPLAR)],
            'en' => ['required', 'string', 'max:50'],
            'boy' => ['required', 'string', 'max:50'],
        ];
    }

    public function attributes(): array
    {
        return ['urun_name' => 'ürün grubu', ...Urun::ALANLAR];
    }
}
