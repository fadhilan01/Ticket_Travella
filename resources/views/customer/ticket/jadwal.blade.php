@extends('template.layout_customer')

@section('content')
<div id="bannerCarousel" class="carousel slide mb-5 position-relative" data-bs-ride="carousel">
    <div class="carousel-inner rounded-4 shadow overflow-hidden" style="border-radius: 0px 0px 10px 10px; margin-top:0px;">

        <div class="carousel-item active">
            <img src="{{ asset('asset_customer/img/Hiace_1.jpg') }}" style="height: 350px;" class="d-block w-100 banner-img" alt="Banner 1">
        </div>

        <div class="carousel-item">
            <img src="{{ asset('asset_customer/img/Hiace_2.jpg') }}" style="height: 350px;" class="d-block w-100 banner-img" alt="Banner 2">
        </div>

        <div class="carousel-item">
            <img src="{{ asset('asset_customer/img/Hiace_3.jpg') }}" style="height: 350px;" class="d-block w-100 banner-img" alt="Banner 3">
        </div>

    </div>

    {{-- OVERLAY TOMBOL + INFO TIKET --}}
    <div class="banner-overlay d-flex flex-column justify-content-center align-items-center text-center px-3">
        {{-- Tombol Ubah Pencarian --}}
        <a href="{{ route('customer.ticket.index') }}" class="btn banner-search-btn fw-bold px-4 py-2 mb-3">
            <i class="bi bi-search me-2"></i> Ubah Pencarian Tiket
        </a>

        {{-- Info tiket terakhir dipilih user --}}
        @if($jadwals->count())
            @php $first = $jadwals->first(); @endphp
            <div class="ticket-summary text-white">
                <div class="route-title fw-bold fs-5 mb-1">
                    <i class="bi bi-geo-alt-fill me-2"></i>
                    <span class="city">{{ $first->rute->kota_asal }}</span>
                    <i class="bi bi-arrow-right mx-2"></i>
                    <span class="city">{{ $first->rute->kota_tujuan }}</span>
                </div>
                <div class="date-text fs-6 opacity-75">
                    <i class="bi bi-calendar-event me-1"></i>
                    {{ \Carbon\Carbon::parse($first->tanggal)->locale('id')->translatedFormat('l, d F Y') }}
                </div>
            </div>
        @endif
    </div>
</div>

<section class="bg-page">
    <div class="container" style="margin-top: -50px; margin-bottom: 200px;">
        <br>
        <h2 class="text-center text-white mb-4 fw-semibold">
            Pilih Jadwal Keberangkatan
        </h2>

        {{-- bagian tiketnya --}}
        <div class="row">
        @forelse($jadwals as $jadwal)
        <div class="col-md-6 col-sm-12 mb-4">

            @if($jadwal->jumlah_kursi_tersedia > 0)
                {{-- Jika masih ada kursi, bisa diklik --}}
                <a href="{{ route('customer.ticket.pilih_kursi', $jadwal->id_jadwal) }}" class="text-decoration-none">
            @endif

            <div class="jadwal-item p-3 bg-white rounded shadow-sm d-flex align-items-center ticket-card 
                {{ $jadwal->jumlah_kursi_tersedia == 0 ? 'ticket-full' : '' }}">

                {{-- STIKER FULL --}}
                @if($jadwal->jumlah_kursi_tersedia == 0)
                    <div class="badge-full">
                        FULL
                    </div>
                @endif                    

                    <div class="jadwal-left text-white">
                        <div class="jam-title">
                            <i class="bi bi-alarm me-1"></i> JAM
                        </div>
                        <div class="jam-time">
                            <span class="jam-text">
                                {{ \Carbon\Carbon::createFromFormat('H:i:s', $jadwal->waktu)->format('H.i') }}
                            </span>
                            <span class="jam-wib">WIB</span>
                        </div>
                        <div class="badge-type mt-3">
                            <i class="bi bi-postage-fill me-1"></i>
                            {{ strtoupper($jadwal->kendaraan->type) }}
                        </div>
                    </div>
                    <div class="jadwal-mid flex-grow-1 px-3">
                        <div class="harga">Rp {{ number_format($jadwal->total_harga,0,',',',') }}</div>
                        <div class="armada">
                            <i class="bi bi-bus-front me-1"></i>
                            {{ $jadwal->kendaraan->nama_kendaraan }} • {{ $jadwal->kendaraan->jumlah_kursi }} Seat
                        </div>
                        <div class="rute">
                            <i class="bi bi-geo-alt-fill me-2"></i>
                            {{ $jadwal->rute->kota_asal }}
                            <i class="bi bi-arrow-right-short mx-3"></i>
                            {{ $jadwal->rute->kota_tujuan }}
                        </div>
                        <div class="fasilitas mt-3">
                            <span><i class="bi bi-check-circle-fill me-1"></i>Clean</span>
                            <span><i class="bi bi-snow me-1"></i>AC</span>
                            <span><i class="bi bi-usb-symbol me-1"></i>USB</span>
                            <span><i class="bi bi-briefcase-fill me-1"></i>Bagasi</span>
                            @if(str_contains(strtolower($jadwal->kendaraan->type), 'eksekutif'))
                                <div >
                                    <span><i class="bi bi-tv me-1"></i>TV</span>
                                    <span><i class="bi bi-egg-fried me-1"></i>Snack</span>
                                </div>
                                
                            @endif
                        </div>
                    </div>
                    <div class="jadwal-right text-center">
                        <div class="seat-badge">
                            {{ $jadwal->jumlah_kursi_tersedia }}
                        </div>
                        <small class="text-purple fw-bold">Seat tersedia</small>
                    </div>
                </div>

                @if($jadwal->jumlah_kursi_tersedia > 0)
                    </a>
                @endif

            </div>
        @empty
            <div class="col-12 text-center py-5" style="margin-top: 100px;">
                <i class="bi bi-exclamation-octagon-fill" style="font-size: 60px; color: #ff3907ac; margin-bottom: 20px;"></i>
                <h4 class="text-white fw-bold">Maaf, tidak ada jadwal yang tersedia.</h4>
                <p class="text-white-50">Silakan ubah pencarian atau cek jadwal lain.</p>
            </div>
        @endforelse

        </div>


    </div>
</section>

<style>
    .ticket-full {
        position: relative;
        cursor: not-allowed;
        overflow: hidden;
    }

    .ticket-full::before {
        content: "";
        position: absolute;
        inset: 0;
        background:
            repeating-linear-gradient(
                135deg,
                rgba(255,255,255,0.15),
                rgba(255,255,255,0.15) 10px,
                rgba(0,0,0,0.05) 10px,
                rgba(0,0,0,0.05) 20px
            );
        backdrop-filter: blur(2px);
        z-index: 5;
    }

    .ticket-full * {
        filter: grayscale(60%);
    }

    .ticket-full:hover {
        transform: none !important;
        box-shadow: none !important;
        border: none !important;
    }

    .badge-full {
        position: absolute;
        top: 18px;
        right: -40px;
        background: linear-gradient(45deg, #dc3545, #ff6b6b);
        color: white;
        font-weight: bold;
        font-size: 14px;
        padding: 6px 50px;
        transform: rotate(45deg);
        letter-spacing: 2px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.3);
        z-index: 20;
    }

    .banner-overlay {
        position: absolute;
        inset: 0;
        background: rgba(0,0,0,0.35); 
        backdrop-filter: blur(4px);
        z-index: 2;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        padding: 15px;
    }

    .banner-search-btn {
        background: rgba(255,255,255,0.15);
        color: #fff;
        border: 1px solid rgba(255,255,255,0.6);
        border-radius: 30px;
        font-size: 18px;
        transition: all 0.3s;
        margin-top: 100px;
    }

    .banner-search-btn:hover {
        background: rgba(255,255,255,0.3);
        color: #fff;
    }

    .ticket-summary .route-title {
        text-shadow: 0 2px 6px rgba(0,0,0,0.4);
    }

    .ticket-summary .date-text {
        text-shadow: 0 2px 6px rgba(0,0,0,0.4);
    }

    .ticket-summary {
    color: #fff;
    text-shadow: 0 2px 6px rgba(0,0,0,0.4);
    }

    .route-title {
        font-size: 22px;
        font-weight: 700;
        letter-spacing: 0.4px;
    }

    .route-title .city {
        margin: 0 4px;
    }

    .date-text {
        font-size: 14px;
        opacity: 0.85;
    }



.bg-page {
    background: linear-gradient(180deg, #6f42c1 0%, #ede9fe 80%);
    min-height: 100vh;
    padding-bottom: 0px;
}

.banner-img {
    height: 260px;
    object-fit: cover;
}

.ticket-card {
    cursor: pointer;
    transition: all 0.3s ease; /* transisi lebih smooth */
    border-radius: 16px;
    position: relative;
    z-index: 1;
}

.ticket-card:hover {
    transform: translateY(-6px) scale(1.02);
    box-shadow: 0 20px 40px rgba(111, 66, 193, 0.3); /* bayangan lebih dalam */
    border: 1px solid #6f42c1;
    z-index: 2; /* supaya bayangan tidak tertutup elemen lain */
}


/* ==== STYLE LAMA KAMU ==== */
.jam-title {
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 1px;
    opacity: 0.85;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 4px;
}
.jam-time {
    display: flex;
    align-items: baseline;
    justify-content: center;
    gap: 6px;
}
.jam-text {
    font-size: 26px;
    font-weight: 800;
    line-height: 1;
}
.jam-wib {
    font-size: 19px;
    opacity: 0.85;
    font-weight: bold;
}
.badge-type {
    background: rgba(255,255,255,0.25);
    border: 1px solid rgba(255,255,255,0.4);
    border-radius: 10px;
    padding: 5px 11px;
    font-size: 11px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 4px;
}
.jadwal-item {
    border-radius: 16px;
}
.jadwal-left {
    background: linear-gradient(135deg, #6f42c1, #845ef7);
    border-radius: 14px;
    padding: 23px 10px;
    width: 120px;
    text-align: center;
}
.harga {
    font-size: 30px;
    font-weight: 700;
    font-family: 'Poppins', sans-serif;
    color: #6f42c1;
}
.armada {
    margin-top: 8px;
    font-weight: 600;
    font-size: 16px;
    color: #555;
}
.rute {
    font-size: 14px;
    font-weight: 600;
    margin-top: 2px;
}
.fasilitas span {
    font-size: 13px;
    margin-right: 10px;
    color: #666;
}
.jadwal-right {
    width: 90px;
}
.seat-badge {
    background: #6f42c1;
    color: white;
    width: 42px;
    height: 42px;
    line-height: 42px;
    border-radius: 50%;
    font-weight: bold;
    margin: auto;
}
.text-purple {
    color: #6f42c1;
    font-size: 12px;
}
.fasilitas span i,
.armada i,
.rute i {
    font-size: 17px;
    color: #6f42c1;
}
</style>

@endsection
