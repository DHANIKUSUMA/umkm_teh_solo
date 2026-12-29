<?php

namespace App\Http\Controllers\Karyawan;

use App\Http\Controllers\Controller;
use App\Models\DetailPenjualan;
use App\Models\Penjualan;
use App\Models\Produk;
use App\Models\VarianProduk;
use App\Services\SupabaseStorage;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class KasirController extends Controller
{
    /**
     * Tampilkan halaman kasir untuk karyawan.
     *
     * Menampilkan daftar produk yang tersedia dan riwayat penjualan karyawan hari ini.
     */
    public function index(Request $request): View
    {
        // Produk aktif beserta varian aktifnya untuk dipilih kasir
        $produks = Produk::where('is_active', true)
            ->with(['varians' => function ($q) {
                $q->where('is_active', true)->orderBy('nama_varian');
            }])
            ->orderBy('nama')
            ->get();

        // Riwayat penjualan hari ini oleh karyawan yang sedang login
        $penjualanHariIni = Penjualan::with('detailPenjualans.varianProduk.produk')
            ->where('user_id', Auth::id())
            ->whereDate('tanggal', Carbon::today())
            ->latest('tanggal')
            ->get();

        $totalHariIni = $penjualanHariIni->where('status', 'selesai')->sum('total');
        $jumlahTransaksiHariIni = $penjualanHariIni->where('status', 'selesai')->count();

        return view('karyawan.kasir.index', compact(
            'produks',
            'penjualanHariIni',
            'totalHariIni',
            'jumlahTransaksiHariIni',
        ));
    }

    /**
     * Simpan transaksi pesanan baru dari kasir karyawan.
     */
    public function store(Request $request, SupabaseStorage $supabaseStorage): RedirectResponse
    {
        $validated = $request->validate([
            'items' => ['required', 'string'],
            'metode_bayar' => ['required', 'in:tunai,qris'],
            'bukti_bayar' => ['required_if:metode_bayar,qris', 'nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:4096'],
            'catatan' => ['nullable', 'string', 'max:255'],
        ], [
            'bukti_bayar.required_if' => 'Foto bukti bayar QRIS wajib diunggah untuk metode pembayaran QRIS.',
        ]);

        $cartItems = json_decode($validated['items'], true);

        if (! is_array($cartItems) || empty($cartItems)) {
            return back()->with('error', 'Keranjang pesanan masih kosong. Silakan pilih minimal 1 item produk.');
        }

        try {
            // Upload bukti pembayaran jika disertakan.
            $buktiPath = null;
            if ($request->hasFile('bukti_bayar')) {
                $buktiPath = $supabaseStorage->store($request->file('bukti_bayar'));
            }

            $penjualan = DB::transaction(function () use ($cartItems, $validated, $buktiPath) {
                $today = Carbon::today()->format('Ymd');
                $countToday = Penjualan::whereDate('tanggal', Carbon::today())->count() + 1;
                $noNota = 'NOTA-'.$today.'-'.sprintf('%04d', $countToday);
                while (Penjualan::where('no_nota', $noNota)->exists()) {
                    $countToday++;
                    $noNota = 'NOTA-'.$today.'-'.sprintf('%04d', $countToday);
                }

                $total = 0;
                $detailsToInsert = [];

                foreach ($cartItems as $item) {
                    $varianId = $item['varian_id'] ?? null;
                    $qty = (int) ($item['qty'] ?? 1);

                    if (! $varianId || $qty <= 0) {
                        continue;
                    }

                    $varian = VarianProduk::findOrFail($varianId);
                    $subtotal = $varian->harga_jual * $qty;
                    $total += $subtotal;

                    $detailsToInsert[] = [
                        'varian_produk_id' => $varian->id,
                        'qty' => $qty,
                        'harga_satuan' => $varian->harga_jual,
                        'harga_modal' => $varian->harga_modal,
                        'subtotal' => $subtotal,
                    ];
                }

                if (empty($detailsToInsert)) {
                    throw new \Exception('Item pesanan tidak valid.');
                }

                $penjualan = Penjualan::create([
                    'no_nota' => $noNota,
                    'user_id' => Auth::id(),
                    'tanggal' => now(),
                    'total' => $total,
                    'metode_bayar' => $validated['metode_bayar'],
                    'bukti_bayar' => $buktiPath,
                    'status' => 'selesai',
                    'catatan' => $validated['catatan'] ?? null,
                ]);

                foreach ($detailsToInsert as $detail) {
                    $detail['penjualan_id'] = $penjualan->id;
                    DetailPenjualan::create($detail);
                }

                return $penjualan;
            });

            return redirect()->route('karyawan.kasir.index')
                ->with('success', "Pesanan baru berhasil dicatat! No. Nota: {$penjualan->no_nota} (Total: Rp ".number_format($penjualan->total, 0, ',', '.').')')
                ->with('last_penjualan_id', $penjualan->id);
        } catch (\Throwable $e) {
            return back()->withInput()->with('error', 'Gagal menyimpan pesanan: '.$e->getMessage());
        }
    }

    /**
     * Tampilkan halaman cetak struk thermal untuk pesanan kasir.
     */
    public function struk(Penjualan $penjualan): View
    {
        abort_unless($penjualan->user_id === Auth::id(), 404);

        $penjualan->load(['user', 'detailPenjualans.varianProduk.produk']);

        return view('karyawan.kasir.struk', compact('penjualan'));
    }

    public function paymentProof(Penjualan $penjualan, SupabaseStorage $supabaseStorage): RedirectResponse
    {
        abort_unless($penjualan->user_id === Auth::id(), 404);
        abort_if(! $penjualan->bukti_bayar, 404);

        return redirect()->away($supabaseStorage->temporaryUrl($penjualan->bukti_bayar));
    }
}
