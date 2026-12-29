<?php

namespace Database\Seeders;

use App\Models\DetailPenjualan;
use App\Models\Penjualan;
use App\Models\User;
use App\Models\VarianProduk;
use Illuminate\Database\Seeder;

class PenjualanSeeder extends Seeder
{
    /**
     * Seed data dummy transaksi penjualan untuk kebutuhan pengujian.
     */
    public function run(): void
    {
        $users = User::where('role', 'karyawan')->get();
        if ($users->isEmpty()) {
            $users = User::all();
        }

        $varians = VarianProduk::where('is_active', true)->get();
        if ($varians->isEmpty() || $users->isEmpty()) {
            return;
        }

        $skenarioTransaksi = [
            // Transaksi hari ini (untuk Dashboard & default filter Penjualan Hari Ini)
            ['days_ago' => 0, 'hour' => 9, 'minute' => 15, 'metode' => 'tunai', 'status' => 'selesai', 'catatan' => null],
            ['days_ago' => 0, 'hour' => 10, 'minute' => 40, 'metode' => 'qris', 'status' => 'selesai', 'catatan' => 'Es batu sedikit'],
            ['days_ago' => 0, 'hour' => 12, 'minute' => 10, 'metode' => 'tunai', 'status' => 'selesai', 'catatan' => null],
            ['days_ago' => 0, 'hour' => 14, 'minute' => 25, 'metode' => 'qris', 'status' => 'selesai', 'catatan' => null],
            ['days_ago' => 0, 'hour' => 16, 'minute' => 5, 'metode' => 'tunai', 'status' => 'batal', 'catatan' => 'Pelanggan membatalkan pesanan'],

            // Transaksi beberapa hari terakhir di bulan ini (untuk Laporan Penjualan Harian & Produk Terlaris)
            ['days_ago' => 1, 'hour' => 10, 'minute' => 20, 'metode' => 'tunai', 'status' => 'selesai', 'catatan' => null],
            ['days_ago' => 1, 'hour' => 13, 'minute' => 45, 'metode' => 'qris', 'status' => 'selesai', 'catatan' => null],
            ['days_ago' => 2, 'hour' => 11, 'minute' => 15, 'metode' => 'tunai', 'status' => 'selesai', 'catatan' => 'Gula normal'],
            ['days_ago' => 2, 'hour' => 15, 'minute' => 30, 'metode' => 'qris', 'status' => 'selesai', 'catatan' => null],
            ['days_ago' => 3, 'hour' => 9, 'minute' => 50, 'metode' => 'tunai', 'status' => 'selesai', 'catatan' => null],
            ['days_ago' => 3, 'hour' => 14, 'minute' => 10, 'metode' => 'tunai', 'status' => 'batal', 'catatan' => 'Salah input varian'],
            ['days_ago' => 5, 'hour' => 11, 'minute' => 5, 'metode' => 'qris', 'status' => 'selesai', 'catatan' => null],
            ['days_ago' => 5, 'hour' => 16, 'minute' => 20, 'metode' => 'tunai', 'status' => 'selesai', 'catatan' => null],
            ['days_ago' => 7, 'hour' => 12, 'minute' => 35, 'metode' => 'qris', 'status' => 'selesai', 'catatan' => null],
            ['days_ago' => 10, 'hour' => 13, 'minute' => 15, 'metode' => 'tunai', 'status' => 'selesai', 'catatan' => null],

            // Transaksi bulan sebelumnya (untuk pengujian filter bulan di Laporan Penjualan)
            ['months_ago' => 1, 'days_ago' => 2, 'hour' => 10, 'minute' => 30, 'metode' => 'tunai', 'status' => 'selesai', 'catatan' => null],
            ['months_ago' => 1, 'days_ago' => 5, 'hour' => 13, 'minute' => 15, 'metode' => 'qris', 'status' => 'selesai', 'catatan' => null],
            ['months_ago' => 1, 'days_ago' => 9, 'hour' => 15, 'minute' => 45, 'metode' => 'tunai', 'status' => 'selesai', 'catatan' => null],
            ['months_ago' => 1, 'days_ago' => 12, 'hour' => 11, 'minute' => 20, 'metode' => 'qris', 'status' => 'batal', 'catatan' => 'Pembayaran QRIS gagal'],
            ['months_ago' => 1, 'days_ago' => 15, 'hour' => 16, 'minute' => 10, 'metode' => 'tunai', 'status' => 'selesai', 'catatan' => null],
        ];

        $varianCount = $varians->count();

        foreach ($skenarioTransaksi as $index => $item) {
            $urutan = $index + 1;
            $tanggal = now()
                ->subMonths($item['months_ago'] ?? 0)
                ->subDays($item['days_ago'])
                ->setTime($item['hour'], $item['minute'], 0);

            $noNota = 'NOTA-'.$tanggal->format('Ymd').'-D'.sprintf('%03d', $urutan);

            // Hindari duplikasi jika seeder dijalankan ulang
            if (Penjualan::where('no_nota', $noNota)->exists()) {
                continue;
            }

            $kasir = $users[$index % $users->count()];

            $penjualan = Penjualan::create([
                'no_nota' => $noNota,
                'user_id' => $kasir->id,
                'tanggal' => $tanggal,
                'total' => 0,
                'metode_bayar' => $item['metode'],
                'status' => $item['status'],
                'catatan' => $item['catatan'],
            ]);

            $totalTransaksi = 0;
            $jumlahItem = ($index % 3) + 1;

            for ($j = 0; $j < $jumlahItem; $j++) {
                $varian = $varians[($index + $j) % $varianCount];
                $qty = (($index + $j) % 3) + 1;
                $subtotal = $qty * $varian->harga_jual;
                $totalTransaksi += $subtotal;

                DetailPenjualan::create([
                    'penjualan_id' => $penjualan->id,
                    'varian_produk_id' => $varian->id,
                    'qty' => $qty,
                    'harga_satuan' => $varian->harga_jual,
                    'harga_modal' => $varian->harga_modal,
                    'subtotal' => $subtotal,
                ]);
            }

            $penjualan->update(['total' => $totalTransaksi]);
        }
    }
}
