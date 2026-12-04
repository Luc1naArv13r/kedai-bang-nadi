// Refresh otomatis: setiap elemen ber-atribut data-segar="detik" diperbarui berkala.
// Hanya isi elemen itu yang diganti (halaman tidak berkedip dan tidak kembali ke atas).
//  - data-bunyi="1"   : bunyi "ting" bila jumlah kartu bertambah (pesanan baru)
//  - data-berhenti="1": (dibaca dari respons server) berhenti memuat ulang bila sudah tidak perlu
(function () {
    function bunyi() {
        try {
            var C = window.AudioContext || window.webkitAudioContext;
            var c = new C(), o = c.createOscillator(), g = c.createGain();
            o.connect(g); g.connect(c.destination);
            o.frequency.value = 880; g.gain.value = 0.08;
            o.start();
            setTimeout(function () { o.stop(); c.close(); }, 300);
        } catch (e) { /* browser memblokir suara sebelum ada interaksi, abaikan */ }
    }

    document.querySelectorAll('[data-segar]').forEach(function (wadah) {
        var id = wadah.id;
        if (!id || wadah.dataset.berhenti === '1') return;
        var detik = Math.max(1, parseInt(wadah.dataset.segar, 10) || 10);
        var hitung = wadah.querySelectorAll('.kartu').length;

        var timer = setInterval(async function () {
            if (document.hidden) return;                       // tab tidak sedang dilihat
            var a = document.activeElement;
            if (a && ['INPUT', 'SELECT', 'TEXTAREA'].indexOf(a.tagName) !== -1) return; // jangan ganggu yang sedang mengetik

            try {
                var res = await fetch(window.location.href, {
                    credentials: 'same-origin',
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                });
                if (!res.ok) return;
                var doc = new DOMParser().parseFromString(await res.text(), 'text/html');
                var baru = doc.getElementById(id);
                if (!baru) return;

                if (baru.innerHTML.trim() !== wadah.innerHTML.trim()) {
                    var jumlahBaru = baru.querySelectorAll('.kartu').length;
                    wadah.innerHTML = baru.innerHTML;
                    if (wadah.dataset.bunyi && jumlahBaru > hitung) bunyi();
                    hitung = jumlahBaru;
                }
                if (baru.dataset.berhenti === '1') clearInterval(timer);
            } catch (e) { /* koneksi putus sebentar, coba lagi di putaran berikutnya */ }
        }, detik * 1000);
    });
})();
