<?php

namespace App\Http\Controllers;

use App\Enums\ProjeDurumu;
use App\Enums\ProjeSureci;
use App\Http\Requests\ProjectRequest;
use App\Models\Project;
use App\Models\ProjectNote;
use App\Models\Urun;
use App\Notifications\SurecIlerlemeBildirimi;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ProjectController extends Controller
{
    public function index()
    {
        return view('admin.include.proje_liste', [
            'projeler' => Project::latest('id')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.include.proje_ekle', [
            'newProjectCode' => Project::yeniKod(),
        ]);
    }

    public function store(ProjectRequest $request)
    {
        $proje = DB::transaction(function () use ($request) {
            $proje = Project::create([
                ...$request->validated(),
                'proje_kodu' => Project::yeniKod(),
                'created_by' => $request->user()->id,
            ]);

            $proje->sabitNotlariEkle();

            return $proje;
        });

        return redirect()->route('proje.edit', $proje)
            ->with('success', 'Proje başarıyla eklendi. Şimdi ürün ekleyebilirsiniz.');
    }

    public function edit(Request $request, Project $proje)
    {
        $proje->load('urunler', 'files', 'notlar');

        return view('admin.include.proje_ekle', [
            'proje' => $proje,
            'duzenlenenUrun' => $proje->urunler->find($request->integer('urun_id')) ?? new Urun,
        ]);
    }

    public function update(ProjectRequest $request, Project $proje)
    {
        $proje->update($request->validated());

        return redirect()->route('proje.edit', $proje)->with('success', 'Proje başarıyla güncellendi.');
    }

    public function destroy(Project $proje)
    {
        // Diskteki dosyaların da silinmesi için kayıtlar tek tek silinir
        $proje->files->each->delete();
        $proje->delete();

        return redirect()->route('proje-liste')->with('success', 'Proje silindi.');
    }

    public function show(Project $proje)
    {
        $proje->load('urunler', 'files', 'notlar', 'surecTarihleri', 'siparisler.company');

        return view('admin.include.proje_detay', [
            'proje' => $proje,
            'surecler' => ProjeSureci::cases(),
        ]);
    }

    public function ilerletSurec(Project $proje)
    {
        if ($engel = $proje->ilerlemeEngeli()) {
            return back()->with('error', $engel);
        }

        DB::transaction(function () use ($proje) {
            $proje->surecTarihleri()->create([
                'surec' => $proje->surec->value,
                'tarih' => now(),
            ]);

            $proje->surec = $proje->surec->sonraki();

            if ($proje->surec === ProjeSureci::SevkIcinHazir) {
                $proje->durum = ProjeDurumu::SevkeHazir;
            }

            $proje->save();
        });

        // Posta sunucusu hata verse de süreç ilerlemiş olur, hata loga yazılır
        foreach ($proje->bildirimAlicilari() as $alici) {
            rescue(fn () => $alici->notify(new SurecIlerlemeBildirimi($proje)));
        }

        return redirect()->route('proje.detay', $proje)
            ->with('success', "Proje \"{$proje->surec->value}\" aşamasına ilerletildi.");
    }

    /**
     * Üretim emri ve sipariş notu aynı tabloda tutulur, is_order_note ile ayrılır.
     */
    public function storeNote(Request $request)
    {
        $siparisNotu = $request->boolean('is_order_note');

        abort_unless($siparisNotu || $request->user()->can('production order'), 403);

        $veri = $request->validate([
            'proje_id' => ['required', 'integer', 'exists:proje_ekle,id'],
            'surec' => [Rule::requiredIf(! $siparisNotu), Rule::enum(ProjeSureci::class)],
            'not' => ['required', 'string', 'max:2000'],
        ]);

        ProjectNote::create([
            'proje_id' => $veri['proje_id'],
            'surec' => $veri['surec'] ?? ProjeSureci::YeniProje->value,
            'not' => $veri['not'],
            'is_order_note' => $siparisNotu,
        ]);

        return back()->with('success', 'Not başarıyla eklendi.');
    }

    public function toggleCheckbox(Request $request, ProjectNote $not)
    {
        $not->update($request->validate(['checked' => ['required', 'boolean']]));

        return response()->json(['status' => 'success']);
    }

    public function generatePDF(Project $proje)
    {
        $proje->load('urunler');

        return Pdf::loadView('pdf.proje_detay', [
            'proje' => $proje,
            'siparisNotlari' => $proje->notlar()->where('is_order_note', true)->get(),
        ])->setOption('isFontSubsettingEnabled', true)->download('proje_'.$proje->proje_kodu.'.pdf');
    }
}
