<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Struk {{ $penjualan->no_nota }} - {{ config('app.name', 'UMKM Teh Solo') }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <style>
        :root {
            --paper-width: 58mm;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Courier New', Courier, monospace;
            background: #f5f5f4;
            color: #1c1917;
            padding: 16px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 14px;
        }

        .toolbar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: center;
            gap: 8px;
            background: #ffffff;
            border: 1px solid #e7e5e4;
            border-radius: 12px;
            padding: 10px 14px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
            font-family: system-ui, -apple-system, sans-serif;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 14px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            border: 1px solid transparent;
            text-decoration: none;
            transition: all 0.15s ease;
        }

        .btn-primary {
            background: #047857;
            color: #ffffff;
        }

        .btn-primary:hover {
            background: #065f46;
        }

        .btn-secondary {
            background: #f5f5f4;
            color: #44403c;
            border-color: #d6d3d1;
        }

        .btn-secondary:hover {
            background: #e7e5e4;
        }

        .btn-size {
            background: #ffffff;
            color: #44403c;
            border-color: #d6d3d1;
            padding: 6px 10px;
            font-size: 12px;
        }

        .btn-size.active {
            background: #ecfdf5;
            color: #065f46;
            border-color: #10b981;
        }

        .receipt {
            width: var(--paper-width);
            background: #ffffff;
            padding: 4mm 3.5mm;
            font-size: 11px;
            line-height: 1.4;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.08);
            border: 1px dashed #d6d3d1;
        }

        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-bold { font-weight: 700; }

        .brand-title {
            font-size: 14px;
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        .brand-subtitle {
            font-size: 10px;
            color: #57534e;
        }

        .divider {
            border-top: 1px dashed #44403c;
            margin: 6px 0;
        }

        .meta-row,
        .total-row {
            display: flex;
            justify-content: space-between;
            gap: 6px;
        }

        .item-block {
            margin-bottom: 5px;
        }

        .item-name {
            font-weight: 700;
            word-break: break-word;
        }

        .item-detail {
            display: flex;
            justify-content: space-between;
            font-size: 10.5px;
        }

        .total-row {
            font-size: 12.5px;
            font-weight: 700;
            margin: 4px 0;
        }

        .status-badge {
            display: inline-block;
            margin-top: 4px;
            padding: 1px 6px;
            border: 1px solid #1c1917;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .note-box {
            margin-top: 4px;
            font-size: 10px;
            word-break: break-word;
        }

        .footer {
            margin-top: 8px;
            font-size: 10px;
            text-align: center;
        }

        @media print {
            @page {
                size: var(--paper-width) auto;
                margin: 0mm;
            }

            html, body {
                width: var(--paper-width);
                background: #ffffff;
                padding: 0;
                margin: 0;
                display: block;
            }

            .no-print {
                display: none !important;
            }

            .receipt {
                width: 100%;
                border: none;
                box-shadow: none;
                padding: 3mm 2.5mm;
                margin: 0;
            }
        }
    </style>
</head>
<body>
    <div class="toolbar no-print">
        <a href="{{ route('karyawan.kasir.index') }}" class="btn btn-secondary">
            &larr; Kembali ke Kasir
        </a>
        <button type="button" class="btn btn-size active" id="btn-58" onclick="setPaperSize('58mm')">
            Thermal 58mm
        </button>
        <button type="button" class="btn btn-size" id="btn-80" onclick="setPaperSize('80mm')">
            Thermal 80mm
        </button>
        <button type="button" class="btn btn-primary" onclick="window.print()">
            Cetak Struk
        </button>
    </div>

    <div class="receipt" id="receipt">
        <div class="text-center">
            <div class="brand-title">UMKM TEH SOLO</div>
            <div class="brand-subtitle">Otentik Tradisi Surakarta</div>
        </div>

        <div class="divider"></div>

        <div class="meta-row">
            <span>Nota</span>
            <span class="font-bold">{{ $penjualan->no_nota }}</span>
        </div>
        <div class="meta-row">
            <span>Waktu</span>
            <span>{{ \Carbon\Carbon::parse($penjualan->tanggal)->format('d/m/Y H:i') }} WIB</span>
        </div>
        <div class="meta-row">
            <span>Kasir</span>
            <span>{{ $penjualan->user?->name ?? 'Kasir' }}</span>
        </div>
        <div class="meta-row">
            <span>Bayar</span>
            <span class="font-bold" style="text-transform: uppercase;">{{ $penjualan->metode_bayar }}</span>
        </div>
        @if ($penjualan->status === 'batal')
            <div class="text-center">
                <span class="status-badge">TRANSAKSI BATAL</span>
            </div>
        @endif

        <div class="divider"></div>

        @foreach ($penjualan->detailPenjualans as $detail)
            <div class="item-block">
                <div class="item-name">
                    {{ $detail->varianProduk?->produk?->nama ?? 'Produk' }} - {{ $detail->varianProduk?->nama_varian ?? '-' }}
                </div>
                <div class="item-detail">
                    <span>{{ $detail->qty }} x Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}</span>
                    <span class="font-bold">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</span>
                </div>
            </div>
        @endforeach

        <div class="divider"></div>

        <div class="total-row">
            <span>TOTAL</span>
            <span>Rp {{ number_format($penjualan->total, 0, ',', '.') }}</span>
        </div>

        @if ($penjualan->catatan)
            <div class="divider"></div>
            <div class="note-box">
                <span class="font-bold">Catatan:</span> {{ $penjualan->catatan }}
            </div>
        @endif

        <div class="divider"></div>

        <div class="footer">
            <div class="font-bold">Terima Kasih!</div>
            <div>Selamat menikmati kesegaran Teh Solo</div>
        </div>
    </div>

    <script>
        function setPaperSize(size) {
            document.documentElement.style.setProperty('--paper-width', size);
            document.getElementById('btn-58').classList.toggle('active', size === '58mm');
            document.getElementById('btn-80').classList.toggle('active', size === '80mm');
        }
    </script>
</body>
</html>
