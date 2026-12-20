/*
 * tabel.js: pencarian, filter jenis, dan konfirmasi hapus pada halaman tabel.
 * Seluruh baris dari database sudah dimuat PHP; filter hanya menyembunyikan baris.
 */
(function () {
    var baris = Array.prototype.slice.call(document.querySelectorAll('#tbl tbody tr'));
    var elCari = document.getElementById('cari');
    var elJenis = document.getElementById('jenis');
    var elJumlah = document.getElementById('jumlah');
    var elKosong = document.getElementById('kosong');

    function terapkan() {
        var kata = elCari.value.trim().toLowerCase();
        var jenis = elJenis.value;
        var n = 0;

        baris.forEach(function (tr) {
            var ok = (!kata || tr.dataset.cari.toLowerCase().indexOf(kata) > -1) &&
                     (!jenis || tr.dataset.jenis === jenis);
            tr.hidden = !ok;
            if (ok) n++;
        });
        elJumlah.textContent = n;
        elKosong.hidden = n > 0;
    }

    elCari.addEventListener('input', terapkan);
    elJenis.addEventListener('change', terapkan);
    terapkan();

    // Modal hapus: isi id dan nama dari tombol yang diklik
    var modal = document.getElementById('modalHapus');
    modal.addEventListener('show.bs.modal', function (e) {
        var tombol = e.relatedTarget;
        modal.querySelector('input[name="id"]').value = tombol.dataset.id;
        document.getElementById('namaHapus').textContent = tombol.dataset.nama || '(tanpa nama)';
    });
})();
