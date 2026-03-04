<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #333;
        }

        .company-header {
            width: 100%;
            margin-bottom: 10px;
        }

        .company-header td {
            border: none;
        }

        .logo {
            width: 120px;
        }

        .company-name {
            font-size: 18px;
            font-weight: bold;
        }

        .company-sub {
            font-size: 11px;
        }

        .line {
            border-top: 2px solid #000;
            margin: 10px 0 15px 0;
        }

        .report-title {
            text-align: center;
            margin-bottom: 15px;
        }

        .report-title h2 {
            margin: 0;
            font-size: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: transparent;
        }

        thead {
            background: transparent;
        }

        th {
            padding: 6px;
            border: 1px solid #444;
            text-align: center;
            font-size: 11px;
            background: transparent;
        }

        td {
            padding: 5px;
            border: 1px solid #777;
            font-size: 10px;
            background: transparent;
        }

        tbody tr:nth-child(even) {
            background: transparent;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .summary {
            margin-top: 15px;
            width: 45%;
        }

        .summary td {
            border: none;
            padding: 4px;
            font-size: 11px;
        }

        .footer {
            margin-top: 40px;
            text-align: right;
            font-size: 10px;
        }

        .watermark {
            position: fixed;
            top: 10%;
            left: 8%;
            width: 900px;
            opacity: 0.15;
            z-index: -1;
        }


        .summary-table {
            margin-top: 20px;
            width: 40%;
            margin-left: auto; /* biar rata kanan */
            border-collapse: collapse;
        }

        .summary-table td {
            padding: 8px 10px;
            font-size: 12px;
            border: 1px solid #444;
        }

        .summary-table tr:first-child td {
            background: #f5f5f5;
            font-weight: bold;
        }

        .summary-table .label {
            width: 60%;
        }

        .summary-table .value {
            text-align: right;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <img src="{{ public_path('logo_travel.png') }}" class="watermark">
    <!-- HEADER -->
    <table class="company-header">
        <tr>
            <td width="15%">
                <img src="{{ public_path('logo_travel.png') }}" class="logo">
            </td>
            <td width="85%">
                <div class="company-name">PT. Travella Satt Set</div>
                <div class="company-sub">
                    Perusahaan Jasa Transportasi & Penjualan Tiket<br>
                    Indonesia
                </div>
            </td>
        </tr>
    </table>

    <div class="line"></div>

    <!-- JUDUL -->
    <div class="report-title">
        <h2>LAPORAN PENJUALAN TIKET</h2>

        <p>
            <b>Rute :</b>
            {{ $namaRute !== 'Semua-Rute' ? str_replace('-', ' - ', $namaRute) : 'Semua Rute' }}
            <br>

            <b>Tahun :</b> {{ $tahun }}

            @if ($bulan)
                | <b>Bulan :</b>
                {{ \Carbon\Carbon::createFromDate(null, (int)$bulan, 1)->translatedFormat('F') }}
            @endif
        </p>
    </div>

    @php
        $totalPendapatan = 0;
        $totalTiket = 0;
    @endphp

    <table>
        <thead>
            <tr>
                <th width="3%">No</th>
                <th width="8%">Tanggal</th>
                <th width="9%">Kode</th>
                <th width="12%">Pemesan</th>
                <th width="15%">Penumpang</th>
                <th width="12%">Rute</th>
                <th width="12%">Kendaraan</th>
                <th width="10%">type</th>
                <th width="5%">Jml</th>
                <th width="10%">Total</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($pemesanan as $i => $row)

                @php
                    $totalPendapatan += $row->total_harga;
                    $totalTiket += $row->jumlah_tiket;
                @endphp

                <tr>
                    <td class="text-center">{{ $i + 1 }}</td>
                    <td class="text-center">
                        {{ date('d-m-Y', strtotime($row->tanggal_pesan)) }}
                    </td>
                    <td class="text-center">{{ $row->kode_booking }}</td>
                    <td>{{ $row->nama_pemesan }}</td>
                    <td>{{ $row->nama_penumpang }}</td>
                    <td>{{ $row->nama_rute }}</td>
                    <td>{{ $row->nama_kendaraan ?? '-' }}</td>
                    <td>{{ $row->type ?? '' }}</td>
                    <td class="text-center">{{ $row->jumlah_tiket }}</td>
                    <td class="text-right">
                        {{ number_format($row->total_harga, 0, ',', '.') }}
                    </td>
                </tr>

            @endforeach

            <!-- BARIS SUMMARY -->
            <tr class="summary-row">
                <td colspan="8" class="text-right text-center" style="font-weight: bold; font-size: 14px;">
                    TOTAL TIKET TERJUAL & TOTAL PENDAPATAN
                </td>
                <td class="text-center" style="font-weight: bold; font-size: 13px;">
                    {{ $totalTiket }}
                </td>
                <td class="text-right" style="font-weight: bold; font-size: 13px;">
                    Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
                </td>
            </tr>

        </tbody>
    </table>

    <!-- FOOTER -->
    <div class="footer">
        @php
            date_default_timezone_set('Asia/Jakarta');
        @endphp

        Dicetak pada : {{ date('d-m-Y H:i') }}
    </div>

</body>
</html>