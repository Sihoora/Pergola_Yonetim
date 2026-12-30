<?php

namespace App\Http\Controllers;

use App\Enums\SiparisDosyaTuru;
use App\Http\Requests\OrderRequest;
use App\Models\Company;
use App\Models\Order;
use App\Models\OrderNote;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        return view('admin.include.orders.order_create', [
            'newOrderNumber' => Order::yeniKod(),
            'companies' => Company::orderBy('company_name')->get(),
            'projeler' => Project::latest('id')->get(),
            'seciliProje' => $request->integer('proje_id') ?: null,
        ]);
    }

    public function order_list()
    {
        return view('admin.include.orders.orders_list', [
            'orders' => Order::with('proje', 'company')->latest('id')->get(),
        ]);
    }

    public function store(OrderRequest $request)
    {
        $order = DB::transaction(function () use ($request) {
            $order = Order::create([
                ...$request->safe()->except('file'),
                'order_code' => Order::yeniKod(),
                'created_by' => $request->user()->id,
            ]);

            $order->sabitNotlariEkle();

            if ($dosya = $request->file('file')) {
                $order->order_files()->create([
                    'file_type' => SiparisDosyaTuru::SiparisIcerigi->value,
                    'file_path' => $dosya->store('order_files'),
                    'file_name' => $dosya->getClientOriginalName(),
                ]);
            }

            return $order;
        });

        return redirect()->route('order.details', $order)->with('success', 'Sipariş başarıyla oluşturuldu.');
    }

    public function edit(Order $order)
    {
        return view('admin.include.orders.order_create', [
            'order' => $order,
            'companies' => Company::orderBy('company_name')->get(),
            'projeler' => Project::latest('id')->get(),
            'seciliProje' => $order->proje_id,
        ]);
    }

    public function update(OrderRequest $request, Order $order)
    {
        $order->update($request->safe()->except('file'));

        return redirect()->route('order.details', $order)->with('success', 'Sipariş başarıyla güncellendi.');
    }

    public function show(Order $order)
    {
        $order->load('order_files', 'order_notes', 'proje', 'company');

        return view('admin.include.orders.order_detail', [
            'order' => $order,
            'gecmisSiparisler' => $order->company_id
                ? Order::where('company_id', $order->company_id)->whereKeyNot($order->id)->latest('id')->get()
                : collect(),
            'icerikResmi' => $order->order_files->firstWhere('file_type', SiparisDosyaTuru::SiparisIcerigi->value),
        ]);
    }

    public function storeNote(Request $request)
    {
        $veri = $request->validate([
            'order_id' => ['required', 'integer', 'exists:orders,id'],
            'note' => ['required', 'string', 'max:255'],
        ]);

        $order = Order::findOrFail($veri['order_id']);

        $order->order_notes()->create([
            'note' => $veri['note'],
            'status' => $order->status->value,
        ]);

        return back()->with('success', 'Sipariş notu başarıyla eklendi.');
    }

    public function ilerletSurec(Order $order)
    {
        if ($engel = $order->ilerlemeEngeli()) {
            return back()->with('error', $engel);
        }

        DB::transaction(function () use ($order) {
            $order->update(['status' => $order->status->sonraki()]);
            $order->sabitNotlariEkle();
        });

        return redirect()->route('order.details', $order)
            ->with('success', "Sipariş \"{$order->status->value}\" aşamasına ilerletildi.");
    }

    public function toggleCheckbox(Request $request, OrderNote $not)
    {
        $not->update($request->validate(['checked' => ['required', 'boolean']]));

        return response()->json(['status' => 'success']);
    }
}
