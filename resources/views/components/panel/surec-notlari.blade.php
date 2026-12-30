@props(['notlar', 'metinAlani', 'rota', 'ilerletRota' => null])

@if ($notlar->isEmpty())
    <p class="text-muted">Bu aşama için not bulunmuyor.</p>
@else
    <ul class="todo-list">
        @foreach ($notlar as $not)
            <li @class(['done' => $not->checked])>
                <div class="icheck-primary d-inline ml-2">
                    <input type="checkbox" class="toggle-checkbox" id="not-{{ $not->id }}" data-url="{{ route($rota, $not) }}" @checked($not->checked)>
                    <label for="not-{{ $not->id }}"></label>
                </div>
                <span class="text">{{ $not->{$metinAlani} }}</span>
            </li>
        @endforeach
    </ul>
@endif

@if ($ilerletRota)
    <form method="POST" action="{{ $ilerletRota }}" class="mt-3 text-right" data-onay="Süreç bir sonraki aşamaya ilerletilsin mi? Bu işlem geri alınamaz.">
        @csrf
        <button type="submit" class="btn btn-primary" id="advance-process-btn">Süreci İlerlet</button>
    </form>
@endif
