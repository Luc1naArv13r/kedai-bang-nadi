<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\DetailPesanan;
use App\Models\MetodePembayaran;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use App\Services\PembayaranService;
use App\Support\Keranjang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PesananController extends Controller
{
    private const KUNCI_PESANAN_SAYA = 'pesanan_saya';

    // Pelanggan hanya boleh melihat pesanan yang dibuat dari perangkat (browser) ini
    private function milikSaya(Pesanan $pesanan): bool
    {
        return in_array($pesanan->id_pesanan, session(self::KUNCI_PESANAN_SAYA, []), true);
    }

    // UC-04 Kirim Pesanan (+ memilih metode pembayaran untuk UC-05)
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_pemesan' => ['nullable', 'string', 'max:50'],
            // Nomor meja otomatis dari QR (session). Wajib diisi hanya jika belum terdeteksi.
            'nomor_meja'   => [Rule::requiredIf(!session('meja')), 'nullable', 'string', 'max:5', 'regex:/^[A-Za-z0-9]+$/'],
            'id_metode'    => ['required', 'exists:metode_pembayaran,id_metode'],
        ], [
            'id_metode.required' => 'Pilih metode pembayaran.',
            'nomor_meja.regex'   => 'Nomor meja hanya boleh huruf dan angka.',
            'nomor_meja.required' => 'Nomor meja belum terdeteksi. Scan QR di meja Anda atau isi nomor meja.',
        ]);

        $item = Keranjang::item();
        if (empty($item)) {
            return redirect()->route('menu')->with('gagal', 'Pesanan masih kosong.');
        }

        $metode = MetodePembayaran::findOrFail($data['id_metode']);

        $pesanan = DB::transaction(function () use ($data, $item, $metode) {
            // Algoritma total pembayaran (Bab 6 SDD)
            $jumlahItem = (int) array_sum(array_column($item, 'jumlah'));
            $total      = (int) array_sum(array_column($item, 'subtotal'));

            $nama = trim((string) ($data['nama_pemesan'] ?? ''));
            if ($nama === '') {
                $nama = 'Pelanggan ' . (Pesanan::whereDate('waktu_pesan', today())->count() + 1);
            }

            $pesanan = Pesanan::create([
                'id_pesanan'     => Pesanan::buatId(),
                'nama_pemesan'   => $nama,
                'nomor_meja'     => session('meja') ?: ($data['nomor_meja'] ?? null),
                'jumlah_item'    => $jumlahItem,
                'total_harga'    => $total,
                'status_pesanan' => 'menunggu_pembayaran',
                'waktu_pesan'    => now(),
            ]);

            foreach ($item as $i) {
                DetailPesanan::create([
                    'id_pesanan' => $pesanan->id_pesanan,
                    'id_menu'    => $i['menu']->id_menu,
                    'jumlah'     => $i['jumlah'],
                    'catatan'    => $i['catatan'],
                    'subtotal'   => $i['subtotal'],
                ]);
            }

            Pembayaran::create([
                'id_pembayaran'     => Pembayaran::buatId(),
                'id_pesanan'        => $pesanan->id_pesanan,
                'id_metode'         => $metode->id_metode,
                'jumlah_bayar'      => $total,
                'status_pembayaran' => 'menunggu',
            ]);

            return $pesanan;
        });

        session()->push(self::KUNCI_PESANAN_SAYA, $pesanan->id_pesanan);
        Keranjang::kosongkan();

        return redirect()->route('pesanan.status', $pesanan->id_pesanan)
            ->with('sukses', 'Pesanan terkirim. Nomor pesanan Anda: ' . $pesanan->id_pesanan);
    }

    // UC-05 (status pembayaran) dan UC-11 (notifikasi pesanan siap)
    public function show(Pesanan $pesanan, PembayaranService $layanan)
    {
        if (!$this->milikSaya($pesanan)) {
            return redirect()->route('menu')->with('gagal', 'Pesanan tidak ditemukan di perangkat ini.');
        }

        $pesanan->load(['detail.menu', 'pembayaran.metode']);
        $bayar = $pesanan->pembayaran->sortByDesc('created_at')->first();

        // QRIS: periksa status ke payment gateway setiap halaman dibuka
        if ($bayar && $bayar->id_metode === 'MO1' && $pesanan->status_pesanan === 'menunggu_pembayaran') {
            $layanan->perbaruiStatus($bayar);
            $pesanan->refresh()->load(['detail.menu', 'pembayaran.metode']);
            $bayar = $pesanan->pembayaran->sortByDesc('created_at')->first();
        }

        return view('pelanggan.status', compact('pesanan', 'bayar'));
    }

    public function saya()
    {
        $ids = session(self::KUNCI_PESANAN_SAYA, []);
        $pesanan = $ids ? Pesanan::whereIn('id_pesanan', $ids)->orderByDesc('waktu_pesan')->get() : collect();
        return view('pelanggan.saya', compact('pesanan'));
    }

    // Pelanggan boleh membatalkan selama belum dibayar
    public function batal(Pesanan $pesanan)
    {
        if (!$this->milikSaya($pesanan)) {
            abort(403);
        }
        if ($pesanan->status_pesanan !== 'menunggu_pembayaran') {
            return back()->with('gagal', 'Pesanan yang sudah dibayar tidak bisa dibatalkan sendiri. Hubungi pemilik.');
        }
        $pesanan->pembayaran()->where('status_pembayaran', 'menunggu')->update(['status_pembayaran' => 'gagal']);
        $pesanan->update(['status_pesanan' => 'dibatalkan']);

        return back()->with('sukses', 'Pesanan dibatalkan.');
    }

    // KHUSUS PENGEMBANGAN (APP_ENV=local): menandai QRIS sudah dibayar, karena gateway belum tersambung
    public function simulasiBayar(Pesanan $pesanan)
    {
        abort_unless(app()->environment('local'), 404);
        if (!$this->milikSaya($pesanan)) {
            abort(403);
        }
        if ($pesanan->status_pesanan === 'menunggu_pembayaran') {
            $pesanan->pembayaran()->where('status_pembayaran', 'menunggu')
                ->update(['status_pembayaran' => 'berhasil', 'waktu_bayar' => now()]);
            $pesanan->update(['status_pesanan' => 'dibayar']);
        }
        return back()->with('sukses', 'Simulasi: pembayaran ditandai berhasil.');
    }
}
