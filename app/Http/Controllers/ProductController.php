<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductRequest;
use App\Models\Urun;

class ProductController extends Controller
{
    public function storeUrun(ProductRequest $request)
    {
        $urun = Urun::create($request->validated());

        return redirect()->route('proje.edit', $urun->proje_id)
            ->with('success', 'Ürün başarıyla eklendi. Şimdi dosya ekleyebilirsiniz.');
    }

    public function updateUrun(ProductRequest $request, Urun $urun)
    {
        $urun->update($request->safe()->except('proje_id'));

        return redirect()->route('proje.edit', $urun->proje_id)
            ->with('success', 'Ürün başarıyla güncellendi.');
    }
}
