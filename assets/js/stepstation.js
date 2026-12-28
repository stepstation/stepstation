var daftarThumbnail = Array.from(document.querySelectorAll('.galeri-pilihan button'));
var fotoAktif = 0;

function tampilkanFoto(nomor) {
    daftarThumbnail[fotoAktif].classList.remove('aktif');
    fotoAktif = (nomor + daftarThumbnail.length) % daftarThumbnail.length;
    daftarThumbnail[fotoAktif].classList.add('aktif');
    document.getElementById('foto_utama').src = daftarThumbnail[fotoAktif].dataset.foto;
}

daftarThumbnail.forEach(function (tombol, nomor) {
    tombol.addEventListener('click', function () {
        tampilkanFoto(nomor);
    });
});

document.querySelectorAll('[data-geser]').forEach(function (tombol) {
    tombol.addEventListener('click', function () {
        tampilkanFoto(fotoAktif + Number(tombol.dataset.geser));
    });
});
