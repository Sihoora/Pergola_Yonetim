<div class="chat-container" wire:poll.10s>
    <div class="chat-messages" id="chat-messages">
        @foreach ($mesajlar as $mesaj)
            <div wire:key="mesaj-{{ $mesaj->id }}" class="message {{ $mesaj->user_id === auth()->id() ? 'message-mine' : 'message-other' }}">
                <div class="message-header">
                    <strong class="mr-3">{{ $mesaj->user->name }}</strong>
                    <span title="{{ $mesaj->created_at->format('d/m/Y H:i') }}">{{ $mesaj->created_at->format('H:i') }}</span>
                </div>
                <div class="message-content">{!! $this->mesajHtml($mesaj, $isimler) !!}</div>
            </div>
        @endforeach
    </div>

    <div class="chat-input">
        <form wire:submit="sendMessage">
            <div class="input-group">
                <div class="users-list" id="users-list" wire:ignore></div>
                <input type="text" id="chat-message" wire:model="message" autocomplete="off" maxlength="1000"
                       class="form-control @error('message') is-invalid @enderror"
                       placeholder="@ ile kullanıcı etiketleyebilirsiniz...">
                <button type="submit" class="btn btn-primary">Gönder</button>
            </div>
            @error('message')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </form>
    </div>
</div>

@script
<script>
    const mesajlar = document.getElementById('chat-messages');
    const girdi = document.getElementById('chat-message');
    const liste = document.getElementById('users-list');
    let zamanlayici;

    // Yeni mesaj gelince en alta kaydır
    const enAltaKaydir = () => mesajlar.scrollTop = mesajlar.scrollHeight;
    new MutationObserver(enAltaKaydir).observe(mesajlar, { childList: true });
    enAltaKaydir();

    const secenekler = () => [...liste.children];
    const listeyiKapat = () => liste.classList.remove('visible');

    // İmleçten önce yazılmakta olan @isim
    function arananIsim() {
        const oncesi = girdi.value.slice(0, girdi.selectionStart);
        const baslangic = oncesi.lastIndexOf('@');

        return baslangic === -1 ? null : { baslangic, metin: oncesi.slice(baslangic + 1) };
    }

    function kullaniciSec(isim) {
        const aranan = arananIsim();
        if (!aranan) return;

        const oncesi = girdi.value.slice(0, aranan.baslangic) + '@' + isim + ' ';
        girdi.value = oncesi + girdi.value.slice(girdi.selectionStart).trimStart();
        girdi.dispatchEvent(new Event('input'));
        girdi.setSelectionRange(oncesi.length, oncesi.length);
        girdi.focus();
        clearTimeout(zamanlayici);
        listeyiKapat();
    }

    async function listeyiGuncelle() {
        const aranan = arananIsim();
        if (!aranan) return listeyiKapat();

        const isimler = await $wire.getUsersList(aranan.metin);

        liste.replaceChildren(...isimler.map((isim, sira) => {
            const satir = document.createElement('div');
            satir.className = 'user-item' + (sira === 0 ? ' selected' : '');
            satir.textContent = isim;
            satir.addEventListener('mousedown', (e) => {
                e.preventDefault();
                kullaniciSec(isim);
            });
            return satir;
        }));
        liste.classList.toggle('visible', isimler.length > 0);
    }

    girdi.addEventListener('input', () => {
        clearTimeout(zamanlayici);
        zamanlayici = setTimeout(listeyiGuncelle, 150);
    });

    girdi.addEventListener('keydown', (e) => {
        if (!liste.classList.contains('visible')) return;

        const satirlar = secenekler();
        const secili = satirlar.findIndex((satir) => satir.classList.contains('selected'));

        if (e.key === 'Enter') {
            e.preventDefault();
            kullaniciSec(satirlar[secili].textContent);
        } else if (e.key === 'Escape') {
            listeyiKapat();
        } else if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
            e.preventDefault();
            const yeni = (secili + (e.key === 'ArrowDown' ? 1 : -1) + satirlar.length) % satirlar.length;
            satirlar[secili].classList.remove('selected');
            satirlar[yeni].classList.add('selected');
        }
    });

    girdi.addEventListener('blur', listeyiKapat);
</script>
@endscript
