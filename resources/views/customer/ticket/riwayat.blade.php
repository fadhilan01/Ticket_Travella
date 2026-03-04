@extends('template.layout_customer')

@section('content')

<div class="container" style="margin-top:120px; margin-bottom:80px;">
    <h1 class="text-center fw-bold text-white mb-5">Riwayat Tiket</h1>

    <div class="row g-4">
        @forelse($tickets as $data)
            <div class="col-md-6 col-lg-4">

                @php
                    $status = strtolower($data->status);
                    $expiredTime = $data->created_at->copy()->addMinutes(30);
                    $isExpired = ($status === 'expired') || 
                                ($status === 'pending' && now()->gte($expiredTime));
                @endphp

                <div class="ticket-card {{ $isExpired ? 'card-disabled' : '' }}">

                    <!-- Header -->
                    <div class="ticket-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <span class="booking-code">{{ $data->kode_booking }}</span>
                            </div>

                            @php
                                $status = strtolower($data->status);
                                $expiredTime = \Carbon\Carbon::parse($data->created_at)->addMinutes(30);
                                $isExpired = $status === 'pending' && now()->greaterThanOrEqualTo($expiredTime);
                            @endphp


                            <div class="d-flex flex-column align-items-end">

                                @if($status === 'pending')

                                    @if(!$isExpired)

                                        <div class="countdown text-warning fw-bold mb-1"
                                            style="font-size: 11px;"
                                            data-expired="{{ $expiredTime->timestamp }}">
                                            Sisa waktu: <span class="timer"></span>
                                        </div>

                                        <span class="badge-status badge-pending">
                                            PENDING
                                        </span>

                                    @else
                                        <span class="badge-status badge-expired">
                                            EXPIRED
                                        </span>
                                    @endif

                                @else

                                    <span class="badge-status badge-{{ $status }}">
                                        {{ strtoupper($status) }}
                                    </span>

                                @endif

                            </div>

                        </div>

                        <!-- Route -->
                        <div class="route-section">
                            <div class="city">
                                <small>KEBERANGKATAN</small>
                                <h4>{{ $data->jadwal->rute->kota_asal }}</h4>

                                <div class="fw-lg" style="font-size: 13px; margin-top: -5px;">
                                    {{ $data->pickup->nama_titik ?? '-' }}
                                </div>
                            </div>

                            <div class="bus-icon">
                                <i class="bi bi-bus-front-fill"></i>
                            </div>

                            <div class="city text-end">
                                <small>TUJUAN</small>
                                <h4>{{ $data->jadwal->rute->kota_tujuan }}</h4>

                                <div class="fw-lg" style="font-size: 13px; margin-top: -5px;">
                                    {{ $data->dropoff->nama_titik ?? '-' }}
                                </div>
                            </div>
                        </div>

                        <hr class="divider">

                        <!-- Date & Time -->
                        <div class="datetime-section">
                            <div>
                                <small>TANGGAL</small>
                                <p style="color: black;">{{ \Carbon\Carbon::parse($data->jadwal->tanggal)->format('d M Y') }}</p>
                            </div>

                            <div>
                                <small>JAM</small>
                                <p style="color: black;">{{ \Carbon\Carbon::createFromFormat('H:i:s', $data->jadwal->waktu)->format('H:i') }} WIB</p>
                            </div>
                        </div>
                    </div>

                    <!-- Footer -->
                    <div class="ticket-footer">
                        <div>
                            <small>TOTAL BAYAR</small>
                            <br>
                            <strong style="font-size: 20px;">Rp {{ number_format($data->total_harga,0,',','.') }}</strong>
                        </div>

                        @if(!$isExpired)
                        <a href="{{ route('customer.ticket.rincian', $data->id_pemesanan_tiket) }}" 
                        class="btn-detail">
                            DETAIL TIKET
                        </a>
                        @endif
                    </div>
                    
                    @if($isExpired)
                        <div class="expired-overlay">
                            EXPIRED
                        </div>
                    @endif
                </div>

            </div>
        @empty
            <div class="col-12 text-center">
                <p class="text-white fs-5">Belum ada tiket yang dipesan.</p>
            </div>
        @endforelse
    </div>
</div>


<style>

/* Background */
body {
    background: url('/asset_customer/img/bepergian.jpg') center/cover no-repeat fixed;
    position: relative;
    min-height: 100vh;
    font-family: 'Poppins', sans-serif;
}

body::before {
    content: '';
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.5);
    z-index: -1;
}

.ticket-card {
    position: relative;
    border-radius: 24px;
    overflow: hidden;
    background: white;
    box-shadow: 0 20px 40px rgba(0,0,0,0.25);
    transition: 0.3s ease;
}

.ticket-card:hover {
    transform: translateY(-6px);
}

.ticket-card::before,
.ticket-card::after {
    content: "";
    position: absolute;
    width: 40px;
    height: 40px;
    background: #00000050;
    border-radius: 50%;
    top: 55%;
    transform: translateY(-50%);
    z-index: 2;
}

.ticket-card::before {
    left: -20px;
}

.ticket-card::after {
    right: -20px;
}

/* HEADER */
.ticket-header {
    padding: 25px;
    background: #f8f9fa;
}

.booking-code {
    font-weight: 700;
    font-size: 1.1rem;
}

.route-section {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 20px;
}

.route-section .city small {
    color: #dc3545;
    font-weight: 600;
    font-size: 0.75rem;
}

.route-section .city h4 {
    margin: 4px 0;
    font-weight: 700;
}

.route-section .city span {
    font-size: 0.85rem;
    color: #6c757d;
}

.bus-icon {
    font-size: 28px;
}

.divider {
    margin: 20px 0;
    border-top: 2px dashed #ddd;
}

/* DATE TIME */
.datetime-section {
    display: flex;
    justify-content: space-between;
}

.datetime-section small {
    color: #6c757d;
    font-weight: 600;
    font-size: 0.75rem;
}

.datetime-section p {
    margin: 0;
    font-weight: 600;
}

/* FOOTER */
.ticket-footer {
    background: #0f172a;
    color: white;
    padding: 20px 25px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.ticket-footer small {
    font-size: 0.75rem;
    opacity: 0.8;
}

.ticket-footer h5 {
    margin: 0;
    font-size: 1.4rem;
    font-weight: 700;
}

.btn-detail {
    border: 2px solid #dc3545;
    padding: 8px 18px;
    border-radius: 30px;
    text-decoration: none;
    color: white;
    font-weight: 600;
    transition: 0.3s;
}

.btn-detail:hover {
    background: #dc3545;
}

/* STATUS */
.badge-status {
    padding: 6px 14px;
    font-size: 0.75rem;
    font-weight: 600;
    border-radius: 14px;
    text-transform: uppercase;
}

.badge-lunas   { background-color: #22c55e; color: white; }
.badge-pending { background-color: #facc15; color: #000; }
.badge-expired { background-color: #ef4444; color: white; }
.badge-batal   { background-color: #3b82f6; color: white; }

.card-disabled {
    opacity: 0.6;
    pointer-events: none;
}

h1 {
    font-size: 2.5rem;
    letter-spacing: 2px;
}


/* Card disable effect */
.card-disabled {
    pointer-events: none;
    filter: blur(1.5px);
    opacity: 0.8;
}

/* Sticker expired */
.expired-overlay {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%) rotate(-25deg);
    font-size: 38px;
    font-weight: 800;
    color: rgba(255, 0, 0, 0.15);
    border: 4px solid rgba(255, 0, 0, 0.25);
    padding: 10px 30px;
    border-radius: 12px;
    letter-spacing: 3px;
    z-index: 10;
    pointer-events: none;
}
</style>

<script>
    //buat timer di atas status pending
    document.querySelectorAll('.countdown').forEach(function(el){

        let expiredTime = parseInt(el.dataset.expired) * 1000;

        function updateTimer() {
            let now = new Date().getTime();
            let distance = expiredTime - now;

            if (distance <= 0) {
                el.innerHTML = "Waktu habis";
                return;
            }

            let minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            let seconds = Math.floor((distance % (1000 * 60)) / 1000);

            el.querySelector('.timer').innerHTML =
                minutes.toString().padStart(2,'0') + ":" +
                seconds.toString().padStart(2,'0');
        }

        updateTimer();
        setInterval(updateTimer, 1000);
    });
</script>
@endsection