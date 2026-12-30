$(function () {
    const csrf = $('meta[name="csrf-token"]').attr('content');

    // Liste sayfaları
    $('.veri-tablosu').DataTable({
        order: [],
        language: {
            search: 'Ara:',
            lengthMenu: 'Sayfada _MENU_ kayıt göster',
            info: '_TOTAL_ kayıttan _START_ - _END_ arası gösteriliyor',
            infoEmpty: 'Kayıt yok',
            infoFiltered: '(_MAX_ kayıt içinden)',
            zeroRecords: 'Eşleşen kayıt bulunamadı',
            emptyTable: 'Henüz kayıt yok',
            paginate: { previous: 'Önceki', next: 'Sonraki' },
        },
    });

    // data-onay olan formlar gönderilmeden önce onay ister
    $(document).on('submit', 'form[data-onay]', function (e) {
        e.preventDefault();

        Swal.fire({
            title: this.dataset.onay,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Evet',
            cancelButtonText: 'Vazgeç',
        }).then((sonuc) => {
            if (sonuc.isConfirmed) {
                this.submit();
            }
        });
    });

    // Dosya önizleme
    $(document).on('click', '[data-onizle]', function () {
        $('#filePreviewIframe').attr('src', this.dataset.onizle);
        $('#filePreviewModal').modal('show');
    });

    // Form gönderilip sayfa yenilenince aynı sekmede kal
    const sekmeAnahtari = 'sekme:' + location.pathname;
    const sonSekme = sessionStorage.getItem(sekmeAnahtari);

    $('a[data-toggle="tab"]').on('shown.bs.tab', (e) => sessionStorage.setItem(sekmeAnahtari, e.target.hash));

    if (sonSekme) {
        $(`a[data-toggle="tab"][href="${sonSekme}"]`).tab('show');
    }

    // Süreç notları: hepsi işaretlenince "Süreci İlerlet" açılır
    const notlar = $('.toggle-checkbox');

    function ilerletButonunuGuncelle() {
        $('#advance-process-btn').prop('disabled', notlar.length !== notlar.filter(':checked').length);
    }

    notlar.on('change', function () {
        const kutu = this;

        $.post(kutu.dataset.url, { _token: csrf, checked: kutu.checked ? 1 : 0 })
            .done(() => $(kutu).closest('li').toggleClass('done', kutu.checked))
            .fail(() => {
                kutu.checked = !kutu.checked;
                Swal.fire({ icon: 'error', title: 'Hata', text: 'Not güncellenemedi.' });
            })
            .always(ilerletButonunuGuncelle);
    });

    ilerletButonunuGuncelle();
});
