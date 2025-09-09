<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Nota Penjualan – PT. Tupai Anggora</title>
    <style>
        :root {
            --border: #000;
            --font: "Inter", system-ui, -apple-system, Segoe UI, Roboto, Helvetica, Arial, "Apple Color Emoji", "Segoe UI Emoji";
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: var(--font);
            margin: 0;
            background: #f6f7f9;
            color: #000;
        }

        .page {
            width: 900px;
            max-width: 100%;
            margin: 24px auto;
            background: #fff;
            padding: 16px;
            border: 2px solid var(--border);
        }

        .grid-top {
            display: grid;
            grid-template-columns: 1fr 380px;
            gap: 12px;
            border-bottom: 2px solid var(--border);
            padding-bottom: 12px;
            margin-bottom: 12px;
        }

        .cell {
            padding: 8px 12px;
        }

        h1 {
            font-size: 20px;
            margin: 0 0 4px 0;
        }

        .muted {
            font-size: 13px;
            line-height: 1.35;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }

        thead th {
            border: 2px solid var(--border);
            text-align: left;
            padding: 10px;
            font-weight: 600;
            font-size: 14px;
            background-color: #f0f0f0;
        }

        tbody td {
            border-left: 2px solid var(--border);
            border-right: 2px solid var(--border);
            padding: 8px 10px;
            font-size: 14px;
            vertical-align: middle;
            height: 28px;
            /* baris tetap */
        }

        tbody tr:last-child td {
            border-bottom: 2px solid var(--border);
        }

        .qty {
            width: 120px;
        }

        .price,
        .subtotal {
            width: 140px;
            text-align: right;
        }

        .total-row td {
            font-weight: 700;
            border-top: 2px solid var(--border);
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 1fr 300px;
            gap: 12px;
            margin-top: 16px;
            border-top: 2px solid var(--border);
            padding: 12px 0;
            border-bottom: 2px solid var(--border);
        }

        .footer-grid .cell {
            min-height: 80px;
        }

        .note-title {
            font-weight: 700;
            margin-bottom: 4px;
        }

        .signature {
            display: flex;
            justify-content: center;
            font-size: 14px;
            border-left: 2px solid var(--border);
            padding-bottom: 8px;
        }

        @media print {
            body {
                background: #fff;
            }

            .page {
                border: none;
                margin: 0;
                width: auto;
                padding: 0;
            }
        }
    </style>
</head>

<body onload="window.print()">
    <div class="page" id="nota">
        <!-- HEADER -->
        <div class="grid-top">
            <div class="cell">
                <h1>PT. Tupai Anggora</h1>
                <div class="muted">Jln. Kedinding Lor No. 15<br>Telepon 0857-3025-1715</div>
            </div>
            <div class="cell">
                <div class="muted" style="display:flex; gap:6px; flex-direction:column;">
                    <div><strong>Tanggal:</strong> {{ $data->tanggal_transaksi }}</div>
                    <div><strong>No Transaksi:</strong> {{ $data->nomor_pengeluaran }}</div>
                    <div><strong>Petugas:</strong> {{ $data->nama_petugas }}</div>
                </div>
            </div>
        </div>

        <!-- TABEL BARANG -->
        <table>
            <thead>
                <tr>
                    <th class="qty">Banyaknya</th>
                    <th class="name">Nama Barang</th>
                    <th class="price">Harga Satuan</th>
                    <th class="subtotal">Jumlah Harga</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($data->items as $item)
                    <tr>
                        <td class="qty">{{ number_format($item->qty, 0, ',', '.') }} pcs</td>
                        <td class="name">{{ $item->nama_produk }}</td>
                        <td class="price">Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                        <td class="subtotal">Rp {{ number_format($item->sub_total, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
                <tr class="total-row">
                    <td colspan="3" style="text-align:right">Total</td>
                    <td class="subtotal">Rp {{ number_format($data->items->sum('sub_total'), 0, ',', '.') }}</td>
                </tr>
            </tbody>
        </table>

        <!-- FOOTER -->
        <div class="footer-grid">
            <div class="cell">
                <div class="note-title">Perhatian:</div>
                <div class="muted">Barang yang sudah dibeli tidak bisa ditukar atau dikembalikan</div>
            </div>
            <div class="cell signature">Tanda tangan</div>
        </div>
    </div>
</body>

</html>
