<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OrderRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'order_type' => ['required', 'string', 'max:50'],
            'product_name' => ['required', 'string', 'max:50'],
            'quantity' => ['required', 'integer', 'min:1', 'max:1000000'],
            'proje_id' => ['nullable', 'integer', 'exists:proje_ekle,id'],
            'company_id' => ['nullable', 'integer', 'exists:companies,id'],
            'file' => ['nullable', 'file', 'extensions:pdf,png,jpg,jpeg,doc,docx,xlsx,txt', 'max:8192'],
        ];
    }
}
