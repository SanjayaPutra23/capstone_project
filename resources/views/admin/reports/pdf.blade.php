<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Bisnis Gress Collection ({{ $report['period_start'] }} s.d. {{ $report['period_end'] }})</title>
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            font-family: Helvetica, Arial, sans-serif;
            font-size: 11px;
            color: #171c28;
            line-height: 1.45;
            margin: 0;
            padding: 18px 22px;
        }
        .header {
            border-bottom: 2px solid #2457d6;
            padding-bottom: 12px;
            margin-bottom: 16px;
        }
        .brand-title {
            font-size: 17px;
            font-weight: bold;
            color: #171c28;
            margin: 0;
        }
        .brand-sub {
            font-size: 10px;
            color: #475467;
            margin: 3px 0 0 0;
        }
        .report-badge {
            margin-top: 8px;
            font-size: 11px;
            font-weight: bold;
            color: #2457d6;
        }
        .section-title {
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
            color: #171c28;
            margin: 16px 0 8px 0;
            padding-bottom: 4px;
            border-bottom: 1px solid #d0d5dd;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }
        th, td {
            border: 1px solid #d0d5dd;
            padding: 7px 9px;
            text-align: left;
            vertical-align: top;
        }
        th {
            background-color: #f5f8ff;
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
            color: #344054;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .row-total td {
            background-color: #f8fafc;
            font-weight: bold;
        }
        .row-profit td {
            background-color: #eff6ff;
            font-weight: bold;
            font-size: 12px;
            color: #173b8f;
        }
        .footer {
            margin-top: 26px;
            width: 100%;
        }
        .signature-box {
            width: 240px;
            margin-left: auto;
            text-align: center;
            font-size: 10.5px;
        }
        .signature-space {
            height: 52px;
        }
    </style>
</head>
<body>
    <div class="header">
        <p class="brand-title">GRESS COLLECTION KAOS &amp; SABLON CIREBON</p>
        <p class="brand-sub">
            Jl. Raya Sunan Gunung Jati No. 05 (No. 347/04), Desa Wanakaya, Kec. Gunungjati, Kab. Cirebon, Jawa Barat 45151<br>
            WhatsApp: 0812-1470-0434 / 0821-2788-3011 &bull; Pemilik: Bapak Selamet Riyadi
        </p>
        <p class="report-badge">
            LAPORAN REKAPITULASI PENJUALAN, BIAYA PRODUKSI &amp; ESTIMASI KEUNTUNGAN<br>
            Periode: {{ $report['period_label'] }} &bull; Dicetak: {{ $generatedAt->format('d M Y, H:i') }} WIB
        </p>
    </div>

    <div class="section-title">I. Ringkasan Keuangan &amp; Estimasi Keuntungan</div>
    <table>
        <thead>
            <tr>
                <th>Komponen Keuangan</th>
                <th class="text-center">Volume Transaksi / Tiket</th>
                <th class="text-right">Nominal (Rp)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Penjualan Toko Online (Ready Stock Terverifikasi)</td>
                <td class="text-center">{{ $report['ready_stock_orders_count'] }} pesanan</td>
                <td class="text-right">Rp {{ number_format((float) $report['ready_stock_sales'], 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Penjualan Pesanan Custom (Quotation Disetujui)</td>
                <td class="text-center">{{ $report['custom_orders_count'] }} pesanan</td>
                <td class="text-right">Rp {{ number_format((float) $report['custom_order_sales'], 0, ',', '.') }}</td>
            </tr>
            <tr class="row-total">
                <td>Total Penjualan</td>
                <td class="text-center">{{ $report['total_transactions_count'] }} transaksi</td>
                <td class="text-right">Rp {{ number_format((float) $report['total_sales'], 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Biaya Bahan Baku Produksi</td>
                <td class="text-center">{{ $report['costs_count'] }} tiket</td>
                <td class="text-right">Rp {{ number_format((float) $report['material_cost_total'], 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Biaya Tenaga Kerja / Upah Produksi</td>
                <td class="text-center">{{ $report['costs_count'] }} tiket</td>
                <td class="text-right">Rp {{ number_format((float) $report['labor_cost_total'], 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Biaya Operasional Lainnya</td>
                <td class="text-center">{{ $report['costs_count'] }} tiket</td>
                <td class="text-right">Rp {{ number_format((float) $report['other_cost_total'], 0, ',', '.') }}</td>
            </tr>
            <tr class="row-total">
                <td>Total Biaya Produksi (HPP)</td>
                <td class="text-center">{{ $report['costs_count'] }} tiket</td>
                <td class="text-right">Rp {{ number_format((float) $report['total_production_cost'], 0, ',', '.') }}</td>
            </tr>
            <tr class="row-profit">
                <td colspan="2">Estimasi Keuntungan (Total Penjualan &minus; Total Biaya Produksi)</td>
                <td class="text-right">Rp {{ number_format((float) $report['estimated_profit'], 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <div class="section-title">II. Produk Ready Stock Terlaris</div>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Produk</th>
                <th>Kategori</th>
                <th class="text-center">Pesanan</th>
                <th class="text-center">Terjual (pcs)</th>
                <th class="text-right">Pendapatan (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($report['top_products'] as $idx => $item)
                <tr>
                    <td class="text-center">{{ $idx + 1 }}</td>
                    <td>{{ $item['product_name'] }}</td>
                    <td>{{ $item['category_name'] }}</td>
                    <td class="text-center">{{ $item['orders_count'] }}</td>
                    <td class="text-center">{{ $item['qty_sold'] }}</td>
                    <td class="text-right">Rp {{ number_format((float) $item['revenue'], 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Tidak ada penjualan produk ready stock terverifikasi pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="section-title">III. Kategori Pesanan Custom Terpopuler</div>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Jenis Produk Custom</th>
                <th class="text-center">Jumlah Pesanan</th>
                <th class="text-center">Total Kuantitas (pcs)</th>
                <th class="text-right">Nilai Quotation Disetujui (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($report['top_custom_categories'] as $idx => $cat)
                <tr>
                    <td class="text-center">{{ $idx + 1 }}</td>
                    <td>{{ $cat['product_type'] }}</td>
                    <td class="text-center">{{ $cat['orders_count'] }}</td>
                    <td class="text-center">{{ $cat['total_quantity'] }}</td>
                    <td class="text-right">Rp {{ number_format((float) $cat['revenue'], 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">Tidak ada pesanan custom disetujui pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <div class="signature-box">
            <p>Cirebon, {{ $generatedAt->format('d M Y') }}<br>Pemilik &amp; Admin Gress Collection</p>
            <div class="signature-space"></div>
            <p><strong>Bapak Selamet Riyadi</strong></p>
        </div>
    </div>
</body>
</html>
