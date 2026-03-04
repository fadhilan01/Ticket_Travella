@extends('template.layout_admin')

@section('content')
    <style>
        .laporan-card {
            background: #ffffff;
            border-radius: 14px;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.06);
        }

        .laporan-title {
            font-weight: 600;
            font-size: 18px;
            color: #344767;
        }

        .table {
            font-size: 14px;
        }

        .table thead {
            background: #f8f9fa;
            color: #344767;
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 0.5px;
        }

        .table thead th {
            border-bottom: 2px solid #dee2e6;
        }

        .table tbody tr:hover {
            background: #f9fafb;
            transition: 0.2s;
        }

        .table td,
        .table th {
            vertical-align: middle;
            padding: 10px 12px;
        }

        .badge-status {
            padding: 6px 10px;
            font-size: 11px;
            border-radius: 20px;
            font-weight: 500;
        }

        .badge-success-soft {
            background: #d1f7e3;
            color: #0f5132;
        }

        .badge-warning-soft {
            background: #fff3cd;
            color: #664d03;
        }

        .badge-danger-soft {
            background: #f8d7da;
            color: #842029;
        }

        tfoot {
            font-size: 14px;
        }

        .total-highlight {
            font-size: 15px;
            font-weight: 600;
        }



        .filter-card {
            background: #ffffff;
            padding: 20px 25px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            margin-bottom: 25px;
        }

        .filter-card .form-label {
            font-size: 13px;
            font-weight: 600;
            color: #495057;
            margin-bottom: 6px;
        }

        .filter-card .form-control,
        .filter-card .form-select {
            height: 38px;
            font-size: 13px;
        }

        .filter-actions {
            display: flex;
            justify-content: flex-end;
            align-items: end;
            gap: 10px;
        }

        .btn-filter {
            padding: 7px 16px;
            font-size: 13px;
            font-weight: 500;
        }

        /* ===== FILTER HORIZONTAL FIX ===== */

        .filter-card {
            background: #ffffff;
            padding: 20px 25px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            margin-bottom: 25px;
        }

        .filter-inline {
            display: flex;
            align-items: flex-end;
            width: 100%;
            gap: 20px;
        }

        .filter-group {
            display: flex;
            flex-direction: column;
            min-width: 160px;
        }

        .filter-group label {
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 6px;
            color: #495057;
        }

        .filter-group .form-control,
        .filter-group .form-select {
            height: 38px;
            font-size: 13px;
        }

        .filter-actions {
            margin-left: auto;
            /* INI YANG BIKIN KE KANAN */
            display: flex;
            gap: 10px;
        }

        .btn-success-custom{
            background-color:#198754 !important;
            color:white !important;
            border:none;
            transition: all 0.2s ease;
            border-radius: 20px;
            padding: 5px 15px 5px 15px;
        }

        .btn-success-custom:hover{
            background-color:#157347 !important;
            transform: translateY(-3px);
            box-shadow: 0 6px 12px rgba(0,0,0,0.15);
        }

        .btn-danger-custom {
            background-color: #dc3545 !important;
            color: white !important;
            border: none;
            border-radius: 20px;
            transition: all 0.2s ease;
            padding: 5px 15px 5px 15px;
        }

        .btn-danger-custom:hover {
            background-color: #9d2531 !important;
            transform: translateY(-4px);
            box-shadow: 0 6px 12px rgba(0,0,0,0.15);
        }



        #loadingOverlay{
            position: fixed;
            inset: 0;
            background: rgba(89, 88, 88, 0.8);
            backdrop-filter: blur(3px);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            transition: opacity 0.2s ease;
            opacity: 0;
        }

        .loading-box{
            text-align: center;
            background: white;
            padding: 30px 40px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn{
            from { opacity:0; transform: translateY(10px); }
            to { opacity:1; transform: translateY(0); }
        }

        .custom-spinner {
            width: 55px;
            height: 55px;
            border: 5px solid #e9ecef;
            border-top: 5px solid #198754;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
            margin: auto;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        .loading-text {
            font-size: 15px;
            margin-top: 20px;
            font-weight: 500;
            color: #495057;
            letter-spacing: 0.5px;
        }
        

        .admin-summary td {
            padding: 0 !important;
            border: none !important;
        }

        .summary-wrapper {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: linear-gradient(135deg, #2c3e50, #344767);
            color: white;
            padding: 25px 40px;
            border-radius: 0 0 12px 12px;
            height: 100px;
        }

        .summary-item {
            text-align: center;
            flex: 1;
        }

        .summary-title {
            font-size: 13px;
            letter-spacing: 1px;
            opacity: 0.8;
            margin-bottom: 8px;
        }

        .summary-number {
            font-size: 26px;
            font-weight: 800;
        }

        .summary-number.income {
            color: #2ecc71;
        }

        .summary-divider {
            width: 1px;
            height: 50px;
            background: rgba(255,255,255,0.3);
        }
    </style>
    {{-- ================= HEADER ================= --}}
    <div class="w-full px-6 py-6 mx-auto">

        <nav class="relative flex flex-wrap items-center justify-between px-0 py-2 mb-6 rounded-2xl shadow-sm">
            <div class="flex items-center justify-between w-full px-4 py-1 flex-wrap">
                <div>
                    <ol class="flex flex-wrap pt-1 mr-12 bg-transparent rounded-lg sm:mr-16">
                        <li class="text-sm text-white opacity-50">Pages</li>
                        <li class="text-sm pl-2 capitalize text-white before:content-['/']">
                            Data Pemesanan Tiket
                        </li>
                    </ol>
                    <h6 class="mb-0 font-bold text-white capitalize">Data Pemesanan Tiket</h6>
                </div>
            </div>
        </nav>

        {{-- ================= CARD ================= --}}
        <div class="laporan-card p-4">

            {{-- ================= FILTER ================= --}}
            <div class="filter-card no-print">

                <form action="{{ url('/laporan/penjualan-tiket') }}"
                    method="GET">

                    <div class="filter-inline">

                        <div class="filter-group">
                            <label>Tahun</label>
                            <input type="number"
                                name="tahun"
                                value="{{ $tahun }}"
                                class="form-control">
                        </div>

                        <div class="filter-group">
                            <label>Bulan</label>
                            <select name="bulan" class="form-select">
                                <option value="">Semua Bulan</option>
                                @foreach(range(1,12) as $m)
                                    <option value="{{ $m }}"
                                    {{ $bulan_filter==$m?'selected':'' }}>
                                        {{ DateTime::createFromFormat('!m',$m)->format('F') }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="filter-group" style="min-width:220px;">
                            <label>Rute</label>
                            <select name="rute" class="form-select">
                                <option value="">Semua Rute</option>
                                @foreach($rute_list as $r)
                                    <option value="{{ $r->id_rute }}"
                                    {{ $rute_filter==$r->id_rute?'selected':'' }}>
                                        {{ $r->kota_asal }} - {{ $r->kota_tujuan }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="filter-actions">

                            <button type="submit"
                                    class="btn btn-success-custom">
                                <i class="bi bi-search"></i>
                                Tampilkan
                            </button>

                            @if(count($pemesanan)>0)
                                <a href="{{ route('laporan.cetak_pdf', [
                                    'tahun' => $tahun,
                                    'bulan' => $bulan_filter,
                                    'rute'  => $rute_filter
                                ]) }}"
                                target="_blank"
                                class="btn btn-danger-custom">
                                    <i class="bi bi-printer"></i>
                                    Cetak
                                </a>
                            @endif

                        </div>

                    </div>

                </form>

            </div>

            {{-- ================= TABLE ================= --}}
            <div class="table-responsive">

                <table class="table table-bordered align-middle">

                    <thead>
                        <tr class="text-center">
                            <th width="50">No</th>
                            <th width="110">Tanggal</th>
                            <th width="130">Kode Booking</th>
                            <th>Pemesan</th>
                            <th>Penumpang</th>
                            <th>Rute</th>
                            <th>Jenis Mobil</th>
                            <th>Tipe Mobil</th>
                            <th width="80">Tiket</th>
                            <th width="150" class="text-end">Total (Rp)</th>
                        </tr>
                    </thead>

                    <tbody>

                        @php
                            $totalPendapatan = 0;
                            $totalTiket = 0;
                        @endphp

                        @forelse($pemesanan as $row)
                            @php
                                $totalPendapatan += $row->total_harga;
                                $totalTiket += $row->jumlah_tiket;
                            @endphp

                            <tr>

                                <td class="text-center">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="text-center">
                                    {{ date('d M Y', strtotime($row->tanggal_pesan)) }}
                                </td>

                                <td class="fw-semibold text-primary">
                                    {{ $row->kode_booking }}
                                </td>

                                <td>{{ $row->nama_pemesan }}</td>

                                <td>{{ $row->nama_penumpang }}</td>

                                <td>{{ $row->nama_rute }}</td>

                                <td>{{ $row->nama_kendaraan }}</td>

                                <td>{{ $row->type }}</td>

                                <td class="text-center">
                                    {{ $row->jumlah_tiket }}
                                </td>

                                <td class="text-end fw-semibold text-center">
                                    {{ number_format($row->total_harga, 0, ',', '.') }}
                                </td>

                            </tr>

                        @empty
                            <tr>
                                <td colspan="10" class="text-center text-muted py-4">
                                    Tidak ada data pemesanan
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                    @if (count($pemesanan) > 0)
                        <tfoot class="admin-summary">

                            <tr>
                                <td colspan="10">
                                    <div class="summary-wrapper">

                                        <div class="summary-item">
                                            <div class="summary-title">TOTAL TIKET TERJUAL</div>
                                            <div class="summary-number">
                                                {{ $totalTiket }}
                                            </div>
                                        </div>

                                        <div class="summary-divider"></div>

                                        <div class="summary-item">
                                            <div class="summary-title">TOTAL PENDAPATAN</div>
                                            <div class="summary-number income">
                                                Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
                                            </div>
                                        </div>

                                    </div>
                                </td>
                            </tr>

                        </tfoot>
                    @endif

                </table>
            </div>

        </div>

    </div>

    <!-- ===== LOADING OVERLAY ===== -->
    <div id="loadingOverlay">
        <div class="loading-box">

            <div class="custom-spinner"></div>

            <p class="mt-3 loading-text">Memuat data...</p>

        </div>
    </div>

<script>
document.addEventListener("DOMContentLoaded", function () {

    const btnSubmit = document.querySelector('button[type="submit"]');
    const loading = document.getElementById('loadingOverlay');

    btnSubmit.addEventListener('click', function () {
        loading.style.display = 'flex';
        loading.style.opacity = '0';
        setTimeout(() => {
            loading.style.opacity = '1';
        }, 10);
    });

});
</script>

@endsection
