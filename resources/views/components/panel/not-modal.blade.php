@props(['id', 'baslik', 'rota', 'alan'])

<div class="modal fade" id="{{ $id }}" tabindex="-1" role="dialog" aria-labelledby="{{ $id }}-baslik" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <form action="{{ $rota }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title" id="{{ $id }}-baslik">{{ $baslik }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Kapat">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                {{ $slot }}
                <div class="form-group">
                    <label for="{{ $id }}-not">Not</label>
                    <textarea name="{{ $alan }}" id="{{ $id }}-not" class="form-control" rows="4" required></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Kapat</button>
                <button type="submit" class="btn btn-primary">Kaydet</button>
            </div>
        </form>
    </div>
</div>
