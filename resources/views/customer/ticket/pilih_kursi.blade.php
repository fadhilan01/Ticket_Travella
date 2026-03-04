@extends('template.layout_customer')

@section('content')
<style>
    body { background: linear-gradient(180deg, #5d2abb 0%, #ede9fe 30%);    }

    .main-content {
        background: white;
        margin-top: 100px;
        border-radius: 8px;
        padding: 20px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        margin-bottom:20px;
    }

    .seat-layout { display: flex; flex-direction: column; align-items: center; gap: 15px; }

    .seat {
        width: 120px; height: 90px;
        border-radius: 12px;
        background-color: #f8f9fa;
        border: 2px solid #ccc;
        display: flex; flex-direction: column;
        align-items: center; justify-content: center;
        font-weight: bold; font-size: 18px;
        cursor: pointer;
        transition: all 0.2s ease;
        box-shadow: 0 3px 6px rgba(0,0,0,0.1);
        position: relative;
    }

    .seat img { width: 25px; margin-bottom: 3px; }

    .seat.kosong:hover { background-color: #e9ecef; transform: scale(1.05); }

    .seat.dipilih {
        background-color: #198754;
        color: white;
        transform: scale(1.1);
        box-shadow: 0 0 12px rgba(25, 135, 84, 0.6);
    }

    .seat.dipesan {
        background-color: #dc3545;
        color: white;
        cursor: not-allowed;
        box-shadow: none;
    }

    .driver-seat {
        background-color: #6f42c1;
        color: white;
        font-size: 25px;
        display: flex; align-items: center;
        justify-content: center;
        flex-direction: column;
        width: 120px; height: 90px;
        border-radius: 12px;
        box-shadow: 0 3px 6px rgba(0,0,0,0.15);
    }

    .legend { display: flex; justify-content: center; gap: 20px; margin-top: 20px; }

    .legend-item { display: flex; align-items: center; gap: 8px; }
    .legend-color { width: 20px; height: 20px; border-radius: 5px; }

    /*  HIACE COMMUTER  */
    .hiace-commuter {
        display: grid;
        grid-template-columns: repeat(5, 140px);
        grid-auto-rows: 95px;
        gap: 10px;
        justify-content: center;
        margin-left: 180px;
        margin-top: 30px;
    }

    /* Row 1 */
    .c1 { grid-column: 1; grid-row: 1; }
    .c2 { grid-column: 2; grid-row: 1; }
    .cD { grid-column: 4; grid-row: 1; }

    /* Row 2 */
    .c3 { grid-column: 2; grid-row: 2; }
    .c4 { grid-column: 3; grid-row: 2; }
    .c5 { grid-column: 4; grid-row: 2; }

    /* Row 3 */
    .c6 { grid-column: 2; grid-row: 3; }
    .c7 { grid-column: 3; grid-row: 3; }
    .c8 { grid-column: 4; grid-row: 3; }

    /* Row 4 */
    .c9  { grid-column: 2; grid-row: 4; }
    .c10 { grid-column: 3; grid-row: 4; }
    .c11 { grid-column: 4; grid-row: 4; }

    /* Row 5 */
    .c12 { grid-column: 1; grid-row: 5; }
    .c13 { grid-column: 2; grid-row: 5; }
    .c14 { grid-column: 3; grid-row: 5; }
    .c15 { grid-column: 4; grid-row: 5; }

    /* HIACE PREMIO */
    .hiace-premio {
        display: grid;
        grid-template-columns: repeat(4, 140px);
        grid-auto-rows: 95px;
        gap: 10px;
        justify-content: center;
        margin-left: 180px;
        margin-top: 30px;
    }

    /* Row 1 */
    .p1 { grid-column: 1; grid-row: 1; }
    .p2 { grid-column: 2; grid-row: 1; }
    .pD { grid-column: 3; grid-row: 1; }

    /* Row 2 */
    .p3 { grid-column: 2; grid-row: 2; }
    .p4 { grid-column: 3; grid-row: 2; }

    /* Row 3 */
    .p5 { grid-column: 2; grid-row: 3; }
    .p6 { grid-column: 3; grid-row: 3; }

    /* Row 4 */
    .p7 { grid-column: 1; grid-row: 4; }
    .p8 { grid-column: 2; grid-row: 4; }
    .p9 { grid-column: 3; grid-row: 4; }

    /* HIACE LUXURY*/
    .hiace-luxury {
        display: grid;
        grid-template-columns: repeat(4, 140px);
        grid-auto-rows: 95px;
        gap: 10px;
        justify-content: center;
        margin-left: 180px;
        margin-top: 30px;
    }

    /* Driver */
    .lD { grid-column: 3; grid-row: 1; }

    /* Row 2 */
    .l1 { grid-column: 2; grid-row: 2; }
    .l2 { grid-column: 3; grid-row: 2; }

    /* Row 3 */
    .l3 { grid-column: 1; grid-row: 3; }
    .l4 { grid-column: 3; grid-row: 3; }

    /* Row 4 */
    .l5 { grid-column: 1; grid-row: 4; }
    .l6 { grid-column: 2; grid-row: 4; }
    .l7 { grid-column: 3; grid-row: 4; }

    .bi bi-archive {
        rotate: 45deg;
    }

    .badge-rp {
        width: 115.5px;
        height: 30px;
        background-color: #269fea;
        border-radius: 0px 0px 10px 10px;
        margin-top: 1px;
        padding: 8px 10px 0px 25px;
        color: white;
        font-size: 11px;
    }

    @media (max-width:800px) {
        .hiace-c-grid, .hiace-grid {
            grid-template-columns: repeat(4, 100px);
            grid-auto-rows: 90px;
            gap: 12px;
        }
        .seat, .driver-seat { width: 100px; height: 72px; }
    }
</style>

@php
    $type = strtolower(trim($jadwal->kendaraan->type ?? ''));
    $totalHarga = (int)($jadwal->rute->harga ?? 0) + (int)($jadwal->kendaraan->harga ?? 0);
@endphp


<div class="container main-content">
<div class="card border-0 shadow-lg rounded-4 overflow-hidden">
    <div class="card-body">
        <div class="d-flex align-items-center mb-3">
            <div class="me-3 text-primary fs-4">
                <i class="bi bi-geo-alt-fill"></i>
            </div>
            <div>
                <h5 class="fw-bold mb-0">
                    {{ $jadwal->rute->kota_asal }}
                    <i class="bi bi-arrow-right mx-2 text-muted"></i>
                    {{ $jadwal->rute->kota_tujuan }}
                </h5>
                <small class="text-muted">Rute Perjalanan</small>
            </div>
        </div>

        <div class="row text-sm">
            <div class="col-6 mb-2">
                <i class="bi bi-calendar-event text-secondary me-1"></i>
                <span class="text-muted">Tanggal</span><br>
                <b>{{ \Carbon\Carbon::parse($jadwal->tanggal)->translatedFormat('d M Y') }}</b>
            </div>
            <div class="col-6 mb-2">
                <i class="bi bi-clock text-secondary me-1"></i>
                <span class="text-muted">Jam</span><br>
                <b>{{ \Carbon\Carbon::createFromFormat('H:i:s', $jadwal->waktu)->format('H.i') }} WIB</b>
            </div>
            <div class="col-6">
                <i class="bi bi-truck-front text-secondary me-1"></i>
                <span class="text-muted">Mobil</span><br>
                <b>{{ $jadwal->kendaraan->nama_kendaraan }}</b>
            </div>
            <div class="col-6">
                <i class="bi bi-tags text-secondary me-1"></i>
                <span class="text-muted">Tipe</span><br>
                <b>{{ $jadwal->kendaraan->type }}</b>
            </div>
        </div>
    </div>
</div>
    <hr>
    <h5 class="text-center mb-3 mt-4 fw-bold">Layout Seat {{ $jadwal->kendaraan->nama_kendaraan }} {{ $jadwal->kendaraan->type }} ({{ count($kursi) }} Seat)</h5>

    <div class="seat-layout">
        @if(str_contains($type,'ekonomi'))
        <div class="hiace-commuter">
            @foreach($kursi as $k)
                <div class="seat {{ $k->status }} c{{ $k->nomor_kursi }}" data-seat="{{ $k->nomor_kursi }}" data-harga="{{ $jadwal->total_harga }}">
                    <i class="bi bi-archive"></i> {{ $k->nomor_kursi }}
                    <div class="badge-rp">
                        <span>Rp. {{ number_format($jadwal->total_harga, 0, ',', '.') }}</b></span>
                    </div>
                </div>
            @endforeach
            <div class="driver-seat cD"><i class="bi bi-universal-access-circle"></i></div>
        </div>

        @elseif(str_contains($type,'bisnis'))
        <div class="hiace-premio">
            @foreach($kursi as $k)
                <div class="seat {{ $k->status }} p{{ $k->nomor_kursi }}" data-seat="{{ $k->nomor_kursi }}" data-harga="{{ $jadwal->total_harga }}">
                    <i class="bi bi-archive"></i> {{ $k->nomor_kursi }}
                    <div class="badge-rp">
                        <span>Rp. {{ number_format($jadwal->total_harga, 0, ',', '.') }}</b></span>
                    </div>
                </div>
            @endforeach
            <div class="driver-seat pD"><i class="bi bi-universal-access-circle"></i></div>
        </div>

        @elseif(str_contains($type,'eksekutif'))
        <div class="hiace-luxury">
            @foreach($kursi as $k)
                <div class="seat {{ $k->status }} l{{ $k->nomor_kursi }}" data-seat="{{ $k->nomor_kursi }}" data-harga="{{ $jadwal->total_harga }}">
                    <i class="bi bi-archive"></i> {{ $k->nomor_kursi }}
                    <div class="badge-rp">
                        <span>Rp. {{ number_format($jadwal->total_harga, 0, ',', '.') }}</b></span>
                    </div>
                </div>
            @endforeach
            <div class="driver-seat lD"><i class="bi bi-universal-access-circle"></i></div>
        </div>
        @else
            <div class="alert alert-danger text-center">Layout seat belum tersedia</div>
        @endif
    </div>


    <div class="text-center mt-4">
        <button id="checkoutBtn" class="btn btn-danger px-4 py-2" disabled>
            Pesan Sekarang <i class="fa fa-arrow-right ms-2"></i>
        </button>
    </div>

    <div class="legend">
        <div class="legend-item"><div class="legend-color" style="background:#dc3545;"></div> Sudah Dipesan</div>
        <div class="legend-item"><div class="legend-color" style="background:#198754;"></div> Dipilih</div>
        <div class="legend-item"><div class="legend-color" style="background:#f8f9fa; border:1px solid #ccc;"></div> Tersedia</div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const seats = document.querySelectorAll('.seat.kosong, .seat.dipilih');
        const checkoutBtn = document.getElementById('checkoutBtn');
        let selectedSeats = [];

        seats.forEach(seat => {
            seat.addEventListener('click', function() {
                if (this.classList.contains('dipesan')) return;

                const seatNumber = this.dataset.seat;
                const total_harga = Number(this.dataset.harga);

                if (this.classList.contains('dipilih')) {
                    this.classList.remove('dipilih');
                    selectedSeats = selectedSeats.filter(s => s.seat !== seatNumber);
                } else {
                    if (selectedSeats.length >= 4) {
                        alert("Maksimal hanya boleh memilih 4 kursi.");
                        return;
                    }
                    this.classList.add('dipilih');
                    selectedSeats.push({ seat: seatNumber, total_harga });
                }

                checkoutBtn.disabled = selectedSeats.length === 0;

                if (selectedSeats.length > 0) {
                    const total = selectedSeats.reduce((sum, s) => sum + Number(s.total_harga), 0);
                    checkoutBtn.innerHTML = `Pesan Sekarang (Total: Rp ${total.toLocaleString('id-ID')}) <i class="fa fa-arrow-right ms-2"></i>`;
                } else {
                    checkoutBtn.innerHTML = `Pesan Sekarang <i class="fa fa-arrow-right ms-2"></i>`;
                }
            });
        });

        const baseUrl = "{{ route('customer.ticket.detail', $jadwal->id_jadwal) }}";

        checkoutBtn.addEventListener('click', function() {
            @if(!Auth::check())
                // Kalau belum login, arahkan ke login dengan redirect ke halaman ini
                const currentUrl = window.location.href;
                window.location.href = "{{ route('login') }}?redirect=" + encodeURIComponent(currentUrl);
            @else
                // Kalau sudah login, lanjut ke detail tiket
                if (selectedSeats.length > 0) {
                    const seatQuery = selectedSeats.map(s => s.seat).join(',');
                    window.location.href = baseUrl + `?seat=${seatQuery}`;
                }
            @endif
        });
    });
</script>


@endsection
