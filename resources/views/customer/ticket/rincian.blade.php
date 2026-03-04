@extends('template.layout_customer')

@section('content')
<div class="page-bg">

    <div id="toastContainer" style="
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 99999;">
    </div>

    <!-- SUCCESS MODAL TARUH DI SINI -->
    <div id="successOverlay" style="
        position: fixed;
        inset: 0;
        background: rgba(0,0,0,0.5);
        display: none;
        justify-content: center;
        align-items: center;
        z-index: 999999;
    ">

        <div id="successModal" style="
            background: #fff;
            padding: 30px 35px;
            border-radius: 14px;
            text-align: center;
            min-width: 300px;
            transform: scale(0.8);
            opacity: 0;
            transition: all 0.3s ease;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        ">
            <div style="
                font-size: 55px;
                color: #22c55e;
                margin-bottom: 10px;
            ">
                <i class="bi bi-check-circle-fill"></i>
            </div>

            <div id="successMessage" style="
                font-size: 18px;
                font-weight: 600;
                color: #111827;
            ">
                Success
            </div>

        </div>

    </div>


    <div class="container my-5 content-wrapper mt-6 pt-5">
        <div class="card shadow border-0 rounded-4 overflow-hidden position-relative">


            @if($pemesanan->status == 'lunas')
                <div style="
                    position:absolute;
                    top:20px;
                    right:-60px;
                    background:#28a745;
                    color:white;
                    padding:14px 80px;
                    font-weight:bold;
                    font-size:18px;
                    letter-spacing:2px;
                    transform:rotate(45deg);
                    z-index:10;
                    box-shadow:0 4px 12px rgba(0,0,0,0.4);
                    border-radius:4px;
                ">
                LUNAS
                </div>
            @endif

            <div class="card-body p-4">
                @php
                    // Batas waktu 30 menit sejak pemesanan dibuat
                    $expiredAt = \Carbon\Carbon::parse($pemesanan->created_at)->addMinutes(30)->timestamp * 1000;
                @endphp



                {{-- <div class="alert alert-warning d-flex justify-content-between align-items-center mb-4" id="payment-timer">
                    <div>
                        <strong>Batas Waktu Pembayaran</strong><br>
                        <small class="text-muted">Segera lakukan transfer sebelum waktu habis</small>
                    </div>
                    <div class="fs-4 fw-bold text-danger" id="countdown">--:--</div>
                </div> --}}

                @if($pemesanan->status == 'pending')
                <div class="alert alert-warning d-flex justify-content-between align-items-center mb-4" id="payment-timer">
                    <div>
                        <strong>Batas Waktu Pembayaran</strong><br>
                        <small class="text-muted">Segera lakukan transfer sebelum waktu habis</small>
                    </div>
                    <div class="fs-4 fw-bold text-danger" id="countdown">--:--</div>
                </div>
                @endif





                <div class="d-flex justify-content-between mb-4">
                    <div>
                        <h4 class="fw-bold mb-0">Rincian Tiket</h4>
                        <small class="text-muted">Detail pemesanan perjalanan</small>
                    </div>
                <div class="booking-code-box">
                    <div class="booking-label">Kode Booking</div>
                    <div class="booking-code">{{ $pemesanan->kode_booking }}</div>
                </div>
                </div>

                <!-- Data Pemesan -->
                <span class="badge bg-primary mb-2 d-inline-flex align-items-center gap-1">
                    <i class="bi bi-person-fill"></i> Data Pemesan
                </span>
                <p class="mb-1"><strong>Nama:</strong> {{ $pemesanan->user->name }}</p>
                <p class="mb-3"><strong>Email:</strong> {{ $pemesanan->user->email }}</p>

                <!-- Detail Perjalanan -->
                <span class="badge bg-primary mb-2 d-inline-flex align-items-center gap-1">
                    <i class="bi bi-geo-alt-fill"></i> Detail Perjalanan
                </span>
                <div class="row">
                    <div class="col-md-6">
                        <div class="info-row">
                            <span class="info-label">Rute</span>
                            <span class="info-value">
                                {{ $pemesanan->jadwal->rute->kota_asal }} → {{ $pemesanan->jadwal->rute->kota_tujuan }}
                            </span>
                        </div>

                        <div class="info-row">
                            <span class="info-label">Tanggal</span>
                            <span class="info-value">
                                {{ \Carbon\Carbon::parse($pemesanan->jadwal->tanggal)->format('d M Y') }}
                            </span>
                        </div>

                        <div class="info-row">
                            <span class="info-label">Jam</span>
                            <span class="info-value">
                                {{ $pemesanan->jadwal->waktu }}
                            </span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Jenis Mobil</span>
                            <span class="info-value">
                                {{ $pemesanan->jadwal->kendaraan->nama_kendaraan ?? '-' }}
                            </span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Tipe Mobil</span>
                            <span class="info-value">
                                {{ $pemesanan->jadwal->kendaraan->type ?? '-' }}
                            </span>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-2 d-flex align-items-start gap-2">
                            <i class="bi bi-geo-fill text-primary mt-1"></i>
                            <div>
                                <div class="fw-bold bg-light rounded col-md-4" style="color: #656565; padding: 5px 5px 5px 17px">Titik Jemput {{ $pemesanan->jadwal->rute->kota_asal }}</div>
                                <div class="fw-bold">{{ $pickup->nama_titik }}</div>
                                <small class="text-muted">{{ $pickup->alamat }}</small>
                            </div>
                        </div>

                        <div class="mb-2 d-flex align-items-start gap-2">
                            <i class="bi bi-geo-alt-fill text-danger mt-1"></i>
                            <div>
                                <div class="fw-bold bg-light rounded col-md-12" style="color: #656565; padding: 5px 17px 5px 17px">Titik Turun {{ $pemesanan->jadwal->rute->kota_tujuan }}</div>
                                <div class="fw-bold">{{ $dropoff->nama_titik }}</div>
                                <small class="text-muted">{{ $dropoff->alamat }}</small>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Kursi & Penumpang -->
                <span class="badge bg-primary mb-3 d-inline-flex align-items-center gap-1">
                    <i class="bi bi-grid-3x3-gap-fill"></i> Kursi & Penumpang
                </span>

                @php
                    $kursi = explode(',', $pemesanan->nomor_kursi_dipilih);
                    $penumpang = explode(',', $pemesanan->nama_penumpang);
                @endphp

                <div class="row g-3">
                    @foreach($kursi as $i => $s)
                        <div class="col-md-6">
                            <div class="seat-card">
                                <div class="seat-left">
                                    <i class="bi bi-archive"></i>
                                    <div>
                                        <div class="seat-no">Kursi {{ trim($s) }}</div>
                                        <small class="seat-text">Nomor Tempat Duduk</small>
                                    </div>
                                </div>
                                <div class="seat-name">
                                    {{ $penumpang[$i] ?? '-' }}
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>


                <!-- Pembayaran -->
                <span class="badge bg-primary mb-2 d-inline-flex align-items-center gap-1 mt-3">
                    <i class="bi bi-cash-coin"></i> Pembayaran
                </span>
                <div class="total-bar">
                    <div>
                        <div class="total-title">Total Bayar</div>
                        <div class="total-sub">Jumlah yang harus dibayar</div>
                    </div>
                    <div class="total-price">
                        Rp. {{ number_format($pemesanan->total_harga,0,',','.') }}
                    </div>
                </div>


                <div class="d-flex justify-content-between align-items-center mt-4">

                    <a href="{{ route('customer.ticket.index') }}" class="btn btn-outline-secondary btn-sm">
                        ← Kembali
                    </a>

                    @if($pemesanan->status == 'pending')
                    <a href="#" class="btn btn-primary btn-sm px-4" id="btn-lanjut">
                        Lanjut →
                    </a>
                    @endif

                    @if($pemesanan->status == 'lunas')
                        <a href="{{ route('customer.ticket.eticket', $pemesanan->id_pemesanan_tiket) }}"
                        class="btn btn-success btn-lg px-4">
                        <i class="bi bi-ticket-detailed me-2"></i>
                            <span>E - Ticket</span>
                        </a>
                    @endif

                </div>


            </div>
        </div>
    </div>
</div>

<!-- Overlay Form -->
<div id="payment-overlay" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.6); z-index:9999; justify-content:center; align-items:center;">
    <div id="payment-form" style="background:#fff; border-radius:12px; padding:30px 30px 40px 30px; width:400px; max-width:90%; opacity:0; transition:opacity 0.3s ease, transform 0.3s ease; transform: scale(0.95); position:relative; box-shadow:0 10px 25px rgba(0,0,0,0.2);">

        <!-- tombol close -->
        <button id="close-payment" type="button"
            style="
                position:absolute;
                top: 2px;
                left: 3px;
                border:none;
                background:#f3f4f6;
                border-radius:6px;
                width:30px;
                height:30px;
                display:flex;
                align-items:center;
                justify-content:center;
                cursor:pointer;
                transition: all 0.2s ease;
            "
            onmouseover="this.style.background='#ef4444'; this.style.color='#fff';"
            onmouseout="this.style.background='#f3f4f6'; this.style.color='#111';"
        >
            <i class="bi bi-x-lg"></i>
        </button>
        
        <h4 class="fw-bold mb-3" style="font-size:1.3rem; color:#111827;">Konfirmasi Pembayaran</h4>
        <p class="text-muted mb-4" style="font-size:0.85rem;">Pastikan data berikut sudah benar sebelum membayar.</p>

        <hr>

        <!-- Kursi & Penumpang -->
        <div style="margin-bottom:15px;">
            <strong style="font-size:0.95rem; color:#374151;">Kursi & Penumpang</strong>
            <ul style="padding-left: 20px; margin-top:5px; margin-bottom:0; color:#111827; font-size:0.9rem;">
                @foreach($kursi as $i => $s)
                    <li>Kursi {{ trim($s) }} : {{ $penumpang[$i] ?? '-' }}</li>
                @endforeach
            </ul>
        </div>

        <hr style="margin:15px 0;">

        <!-- Rute -->
        <div style="margin-bottom:15px; font-size: 20px; color:#111827; font-weight:600;">
           {{ $pemesanan->jadwal->rute->kota_asal }} → {{ $pemesanan->jadwal->rute->kota_tujuan }}
        </div>

        <!-- Tanggal & Jam sejajar -->
        <div style="display:flex; justify-content:space-between; margin-bottom:20px; font-size:0.9rem; color:#111827;">
            <div><strong>Tanggal:</strong> {{ \Carbon\Carbon::parse($pemesanan->jadwal->waktu)->format('d M Y') }}</div>
            <div><strong>Jam:</strong> {{ \Carbon\Carbon::parse($pemesanan->jadwal->waktu)->format('H:i') }} WIB</div>
        </div>

        <hr style="margin:15px 0;">

        <!-- Total Bayar & Tombol Bayar Sekarang sejajar -->
        <div style="display:flex; justify-content:space-between; align-items:center; margin-top:20px;">
            <div style="font-size: 15px; font-weight:600; color:#2563eb; text-align:center; margin-top: 5px;">
                <strong>Total Bayar</strong>
                <div style="font-size:20px; font-weight:700; color:#111827; margin-top:5px;">
                    Rp. {{ number_format($pemesanan->total_harga,0,',','.') }}
                </div>
            </div>
            <a href="{{ route('customer.ticket.qr', $pemesanan->kode_booking) }}"
            class="btn btn-primary"
            style="
                    font-size:0.85rem; 
                    padding:10px 25px; 
                    border-radius:8px;
                    font-weight:600;
                    transition: all 0.2s ease;
                    text-decoration:none;
                    display:inline-block;
            "
            onmouseover="this.style.background='#2563eb'; this.style.transform='scale(1.05)'; this.style.boxShadow='0 5px 15px rgba(0,0,0,0.3)';"
            onmouseout="this.style.background=''; this.style.transform='scale(1)'; this.style.boxShadow='none';"
            >
            Bayar Sekarang
            </a>
        </div>

    </div>
</div>


<!-- Alert Kadaluarasa waktu timer habis -->
<div id="expired-overlay" style="
    display:none; 
    position:fixed; 
    inset:0; 
    background:rgba(0,0,0,0.7); 
    z-index:9999; 
    justify-content:center; 
    align-items:center;
">
    <div style="
        background:#fff; 
        border-radius:12px; 
        padding:30px 20px; 
        width:350px; 
        max-width:90%; 
        text-align:center; 
        box-shadow:0 10px 25px rgba(0,0,0,0.3);
    ">
        <div style="font-size:3rem; color:#ef4444; margin-bottom:10px;">
            <i class="bi bi-exclamation-triangle-fill"></i>
        </div>
        <h3 style="color:#111827; margin-bottom:10px;">Waktu Pembayaran Habis</h3>
        <p style="color:#6b7280; font-size:0.9rem; margin-bottom:20px;">
            Pesanan tiket anda otomatis hangus. Silakan lakukan pemesanan baru.
        </p>
        <a href="{{ route('customer.ticket.index') }}" 
            style="
                display:inline-block; 
                background:#ef4444; 
                color:#fff; 
                padding:10px 20px; 
                border-radius:8px; 
                font-weight:600; 
                text-decoration:none;
                transition: background 0.3s, transform 0.2s;
            "
            onmouseover="this.style.background='#dc2626'; this.style.transform='scale(1.05)';"
            onmouseout="this.style.background='#ef4444'; this.style.transform='scale(1)';"
            >
            Kembali ke Beranda
        </a>

    </div>
</div>



<style>
    .page-bg {
        position: relative;
        min-height: 100vh;
        background: url("{{ asset('asset_customer/img/bepergian.jpg') }}") center/cover no-repeat;
        overflow: hidden;
    }

    .page-bg::before {
        content: "";
        position: absolute;
        inset: 0;
        background: inherit;
        filter: blur(6px);
        transform: scale(1.1); 
        z-index: 0;
    }

    .content-wrapper {
        position: relative;
        z-index: 1;
    }


    .info-row {
        display: flex;
        justify-content: space-between;
        padding: 6px 0;
        border-bottom: 1px dashed #e5e7eb;
    }

    .info-row:last-child {
        border-bottom: none;
    }

    .info-label {
        font-size: .75rem;
        text-transform: uppercase;
        letter-spacing: .08em;
        color: #6b7280;
    }

    .info-value {
        font-weight: 600;
        color: #111827;
    }



    .badge {
        font-size: .75rem;
        letter-spacing: .04em;
        border-radius: 8px;
        padding: 15px 10px 15px;
    }
    .badge i {
        font-size: .85rem;
    }


    .booking-code-box {
        text-align: right;
        background: #f9fafb;
        border: 2.5px dashed #d1d5db;
        border-radius: 12px;
        padding: 10px 14px;
        min-width: 180px;
    }
    .booking-label {
        font-size: .65rem;
        letter-spacing: .12em;
        margin-right: 90px;
        text-transform: uppercase;
        color: #6b7280;
    }
    .booking-code {
        font-size: 1.1rem;
        font-weight: 700;
        color: #111827;
        letter-spacing: .08em;
    }


    .seat-card {
        background: #f9fafb;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 12px 14px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .seat-left {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .seat-left i {
        font-size: 1.4rem;
        color: #2563eb;
    }
    .seat-no {
        font-weight: 600;
        color: #111827;
    }
    .seat-text {
        font-size: .7rem;
        color: #6b7280;
    }
    .seat-name {
        font-weight: 600;
        color: #374151;
    }



    .total-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: #2563eb;
        color: #fff;
        padding: 14px 18px;
        border-radius: 12px;
        margin-top: 12px;
    }

    .total-title {
        font-size: .85rem;
        font-weight: 600;
    }

    .total-sub {
        font-size: .7rem;
        opacity: .8;
    }

    .total-price {
        font-size: 1.4rem;
        font-weight: 800;
    }

</style>

<script>
    const expiredTime = {{ $expiredAt }};
    const countdownEl = document.getElementById("countdown");
    const timerBox = document.getElementById("payment-timer");
    const btnLanjut = document.getElementById('btn-lanjut');
    const expiredOverlay = document.getElementById('expired-overlay');
    const closePayment = document.getElementById('close-payment');
    const paymentOverlay = document.getElementById('payment-overlay');
    const paymentForm = document.getElementById('payment-form');

    closePayment.addEventListener('click', () => {
        paymentForm.style.opacity = 0;
        setTimeout(() => {
            paymentOverlay.style.display = 'none';
        }, 200);
    });

    paymentOverlay.addEventListener('click', (e) => {
        if (e.target === paymentOverlay) {
            paymentForm.style.opacity = 0;
            setTimeout(() => {
                paymentOverlay.style.display = 'none';
            }, 200);
        }
    });


    function showExpiredAlert() {
        // Nonaktifkan tombol lanjut
        btnLanjut.classList.add('disabled');
        btnLanjut.setAttribute('aria-disabled', 'true');

        // Tampilkan overlay
        expiredOverlay.style.display = 'flex';
    }

    function updateCountdown() {
        const now = new Date().getTime();
        const distance = expiredTime - now;

        if (distance <= 0) {
            countdownEl.innerHTML = "00:00";
            timerBox.classList.remove("alert-warning");
            timerBox.classList.add("alert-danger");
            timerBox.querySelector("strong").innerText = "Waktu Pembayaran Habis";
            timerBox.querySelector("small").innerText = "Pemesanan otomatis hangus.";

            // Tampilkan alert modal
            showExpiredAlert();
            return;
        }

        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((distance % (1000 * 60)) / 1000);
        countdownEl.innerHTML = String(minutes).padStart(2, '0') + ":" + String(seconds).padStart(2, '0');
    }

    if(countdownEl){
        setInterval(updateCountdown, 1000);
        updateCountdown();
    }

    // Tombol lanjut
    btnLanjut.addEventListener('click', e => {
        e.preventDefault();
        if (new Date().getTime() >= expiredTime) {
            showExpiredAlert();
            return;
        }
        document.getElementById('payment-overlay').style.display = 'flex';
        setTimeout(() => document.getElementById('payment-form').style.opacity = 1, 50);
    });

    function showSuccessModal(message) {

        const overlay = document.getElementById('successOverlay');
        const modal = document.getElementById('successModal');
        const text = document.getElementById('successMessage');

        text.innerHTML = message;

        overlay.style.display = 'flex';

        setTimeout(() => {
            modal.style.opacity = '1';
            modal.style.transform = 'scale(1)';
        }, 50);

        // auto close 3 detik
        setTimeout(() => {
            closeSuccessModal();
        }, 5000);
    }

    function closeSuccessModal() {

        const overlay = document.getElementById('successOverlay');
        const modal = document.getElementById('successModal');

        modal.style.opacity = '0';
        modal.style.transform = 'scale(0.8)';

        setTimeout(() => {
            overlay.style.display = 'none';
        }, 300);
    }

    // klik background untuk close
    document.getElementById('successOverlay').addEventListener('click', function(e) {
        if (e.target === this) {
            closeSuccessModal();
        }
    });


    setInterval(function(){

        fetch("/cek-status/{{ $pemesanan->id_pemesanan_tiket }}")
        .then(res => res.json())
        .then(data => {

            if(data.status === "lunas"){

                location.reload();

            }

        });

    },5000);
</script>

@if(session('success'))
<script>
document.addEventListener("DOMContentLoaded", function() {
    showSuccessModal("{{ session('success') }}");
});
</script>
@endif

@endsection
