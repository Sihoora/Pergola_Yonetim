@props(['proje', 'tur'])

<x-panel.kutu :baslik="$tur->etiket()">
    <form method="POST" action="{{ route('file.upload') }}" enctype="multipart/form-data" class="form-inline mb-3">
        @csrf
        <input type="hidden" name="proje_id" value="{{ $proje->id }}">
        <input type="hidden" name="file_type" value="{{ $tur->value }}">
        <input type="file" name="file" class="form-control-file w-auto mr-2" required>
        <button type="submit" class="btn btn-sm btn-success">Dosyayı Yükle</button>
    </form>

    <x-panel.dosya-kartlari :dosyalar="$proje->files->where('file_type', $tur->value)" rota="file" />
</x-panel.kutu>
