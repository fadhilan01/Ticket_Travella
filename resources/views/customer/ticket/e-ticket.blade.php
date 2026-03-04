@extends('template.layout_customer')

@section('content')

<div class="eticket-wrapper" style="margin-top: 100px;">

    <div class="company-header text-center">
        <img src="{{ asset('asset_customer/img/frrl.ico') }}" class="logo">
        <h5 class="company-name text-white">PT. Travella SAT SET</h5>
        <small class="text-white">
            Jl. Semarang Raya No.5 Gayamsari, Semarang, Jawa Tengah
        </small>
    </div>

    <div class="ticket-card">

        <div class="watermark">
            <img src="{{ asset('asset_customer/img/logo_travel.png') }}">
        </div>

        <div class="ticket-top">

            <div>
                <img src="{{ asset('asset_customer/img/logo_travel.png') }}" class="brand-logo">
            </div>

            <div class="text-end">
                <h4>E-Tiket</h4>

                <div class="booking-box">
                    No. Booking<br>
                    <strong>{{ $pemesanan->kode_booking }}</strong>
                </div>

            </div>

        </div>

        <hr>

        <div class="section" style="color: black">
            Tanggal berangkat :
            <strong style="color: black">
                {{ \Carbon\Carbon::parse($pemesanan->jadwal->tanggal)->format('d-m-Y') }}
            </strong> 
        </div>
        <div class="section" style="margin-top: -10px; color: black">
            Jam : 
            <strong style="color: black">
                {{ $pemesanan->jadwal->waktu }} WIB
            </strong>
        </div>
            
        <div class="section route-wrapper">

            <div class="route-item">
                <div class="route-line">
                    <i class="bi bi-geo-alt-fill start"></i>
                </div>

                <div class="route-content">
                    <strong style="color: black">{{ $pemesanan->jadwal->rute->kota_asal }}</strong><br>
                    <div class="fw-bold">{{ $pickup->nama_titik }}</div>
                    <small class="text-muted">{{ $pickup->alamat }}</small>
                </div>
            </div>


            <div class="route-item">
                <div class="route-line">
                    <i class="bi bi-flag-fill end"></i>
                </div>

                <div class="route-content">
                    <strong style="margin-left: -5px; color: black">{{ $pemesanan->jadwal->rute->kota_tujuan }}</strong><br>
                    <div class="fw-bold" style="margin-left: -5px;">{{ $dropoff->nama_titik }}</div>
                    <small class="text-muted" style="margin-left: -5px;">{{ $dropoff->alamat }}</small>
                </div>
            </div>

        </div>

        <hr>

        <div class="row section">

           <div class="col-6">

                <div class="d-flex align-items-center">
                    <i class="bi bi-person-fill me-2"></i>
                    <span class="text-dark">Nama</span>
                </div>

                <div class="divider"></div>

                <div class="passenger-list" style="margin-left: 22px;">
                    <strong>{{ $pemesanan->nama_penumpang }}</strong>
                </div>

            </div>

            <div class="col-6 text-end" style="color: black">
                <i class="bi bi-archive me-1"></i>
                Seat No.<br>
                <strong class="seat">
                    {{ $pemesanan->nomor_kursi_dipilih ?? '-' }}
                </strong>
            </div>

        </div>

        <hr>

        <div class="section">

            <div class="d-flex justify-content-between">
                <span>Harga / Tiket</span>
                <span>
                    Rp {{ number_format($pemesanan->jadwal->total_harga,0,',','.') }}
                </span>
            </div>

            <div class="d-flex justify-content-between">
                <span>Biaya Adm.</span>
                <span>Rp 0</span>
            </div>

        </div>

        <hr>

        <div class="total" style="color: black">
            TOTAL BAYAR

            <span>
                Rp {{ number_format($pemesanan->total_harga,0,',','.') }}
            </span>
        </div>

        <hr>

        <div class="note text-center">

            Tiket yang sudah dibeli tidak bisa di refund dan hanya bisa di reschedule.<br>

            Customer Service : 0811-1234-0987

        </div>
        <div class="text-center mt-3">
            <a href="{{ route('customer.ticket.eticket_pdf', ['id' => $pemesanan->id_pemesanan_tiket]) }}" 
            class="btn-download" id="downloadBtn">
                Download E-Tiket
            </a>
        </div>
    </div>
    
</div>

<script>
    const btn = document.getElementById("downloadBtn");

    btn.addEventListener("click", function() {

        // Tambah loading
        btn.classList.add("loading");
        btn.innerHTML = "Processing...";

    });
</script>

<style>
    .btn-download {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        background: linear-gradient(135deg, #ef4444, #dc2626);
        color: white;
        padding: 12px 24px;
        border-radius: 12px;
        text-decoration: none;
        font-weight: bold;
        border: none;
        cursor: pointer;
        position: relative;
        transition: all 0.2s ease;
        box-shadow: 0 6px 0 #b91c1c;
    }

    /* Hover */
    .btn-download:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 0 #b91c1c;
    }

    /* Effect ditekan */
    .btn-download:active {
        transform: translateY(4px);
        box-shadow: 0 2px 0 #b91c1c;
    }

    /* Loading State */
    .btn-download.loading {
        pointer-events: none;
        opacity: 0.8;
    }

    .btn-download.loading::after {
        content: "";
        width: 16px;
        height: 16px;
        border: 3px solid white;
        border-top: 3px solid transparent;
        border-radius: 50%;
        animation: spin 0.7s linear infinite;
    }

    /* Success State */
    .btn-download.success {
        background: linear-gradient(135deg, #16a34a, #15803d);
        box-shadow: 0 6px 0 #166534;
    }

    @keyframes spin {
        to { transform: rotate(360deg); }
    }




    body{
        font-family:Poppins;
        position:relative;
        min-height:100vh;
        overflow-x:hidden;
    }

    body::before{
        content:"";
        position:fixed;
        inset:0;
        background:url("{{ asset('asset_customer/img/bepergian.jpg') }}") center/cover no-repeat;
        filter:blur(8px);
        transform:scale(1.1); 
        z-index:-2;
    }

    body::after{
        content:"";
        position:fixed;
        inset:0;
        background:rgba(0,0,0,0.35);
        z-index:-1;
    }

    .eticket-wrapper{
        max-width:420px;
        margin:auto;
        padding:20px;
    }

    .company-header{
        margin-bottom:10px;
    }

    .logo{
        width:60px;
        border-radius: 200px;
    }

    .company-name{
        font-weight:bold;
    }

    .ticket-card{
        background:white;
        border-radius:20px;
        padding:20px;
        box-shadow:0 10px 30px rgba(0,0,0,0.2);
        position:relative;
        overflow:hidden;
    }

    .watermark{
        position:absolute;
        top:45%;
        left:50%;
        transform:translate(-50%, -50%);
        
        opacity:0.30; /* dari 0.05 → 0.15 */

        z-index:0;
    }

    .watermark img{
        width:450px; /* dari 250 → 320 */
        border-radius: 300px;
    }

    /* SEMUA KONTEN DI ATAS WATERMARK */
    .ticket-card > *:not(.watermark){
        position:relative;
        z-index:1;
    }

    .ticket-top{
        display:flex;
        justify-content:space-between;
        align-items:center;
    }

    .brand-logo{
        width:120px;
    }

    .booking-box{

        background:#ef4444;
        color:white;
        padding:8px 15px;
        border-radius:8px;
        font-size:14px;
        margin-top:5px;
    }

    .section{

        margin:15px 0;
        font-size:14px;
    }

    .route-wrapper{
        position:relative;
    }

    /* ITEM */
    .route-item{
        display:flex;
        gap:15px;
        position:relative;
        margin-bottom:20px;
    }

    /* ICON AREA */
    .route-line{
        position:relative;
        width:25px;
        text-align:center;
    }

    /* GARIS */
    .route-line::after{
        content:"";
        position:absolute;
        top:28px;
        left:50%;
        transform:translateX(-50%);
        width:2px;
        height:77px;
        background:#d1d5db;
    }

    /* HILANGKAN GARIS TERAKHIR */
    .route-item:last-child .route-line::after{
        display:none;
    }

    /* ICON */
    .route-line i{
        font-size:20px;
    }

    /* WARNA */
    .start{
        color:#16a34a;
    }

    .end{
        color:#ef4444;
    }

    .seat{

        color:red;
        font-size:22px;
    }

    .total{

        font-weight:bold;
        font-size:18px;
        display:flex;
        justify-content:space-between;
    }

    .note{

        font-size:12px;
        color:#555;
    }

</style>

@endsection