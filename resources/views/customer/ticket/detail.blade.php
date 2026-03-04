@extends('template.layout_customer')

@section('content')


<div class="bg-wrapper">
    <div id="toastContainer" class="toast-container-custom"></div>
    
    <div class="container" style="margin-top: 100px;">
        <div class="card shadow-lg border-0 rounded-4">
            <div class="card-body" style="border-radius: 10px; background: linear-gradient(150deg, #ed9ef6, #eef2f7);">
                <h4 class="fw-bold mb-4 text-center">Detail Pesanan Tiket Travel</h4>
                <br>
                <form id="bookingForm" action="{{ route('customer.ticket.storeBooking') }}" method="POST">
                @csrf
                    <input type="hidden" name="jadwal_id" value="{{ $jadwal->id_jadwal }}">
                    <input type="hidden" name="seats" value="{{ implode(',', $seats) }}">
                    <input type="hidden" name="pickup_id" id="pickupIdInput">
                    <input type="hidden" name="dropoff_id" id="dropoffIdInput">
                    <input type="hidden" name="total" value="{{ $total }}">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <div class="card shadow-lg border-0 rounded-4 p-4 h-100 w-100">
                                    
                                    <!-- RUTE -->
                                    <div class="mb-4 text-center">
                                        <div class="text-muted small mb-3">
                                            <p class="bagian-rute">Rute Perjalanan</p>
                                        </div>
                                        <div class="d-flex justify-content-center align-items-center gap-2">
                                            <span class="badge bg-primary px-3 py-2 rounded-pill fs-6">
                                                {{ $jadwal->rute->kota_asal }}
                                            </span>
                                            <i class="bi bi-arrow-right fs-5 text-muted"></i>
                                            <span class="badge bg-primary px-3 py-2 rounded-pill fs-6">
                                                {{ $jadwal->rute->kota_tujuan }}
                                            </span>
                                        </div>
                                    </div>

                                    <hr class="my-3">

                                    <!-- TANGGAL -->
                                    <div class="d-flex align-items-center mb-3">
                                        <i class="bi bi-calendar-event fs-3 text-primary me-3"></i>
                                        <div>
                                            <div class="text-muted small">Tanggal Berangkat</div>
                                            <div class="fw-bold fs-5">
                                                {{ \Carbon\Carbon::parse($jadwal->tanggal)->translatedFormat('d M Y') }}
                                            </div>
                                        </div>
                                    </div>

                                    <!-- JAM -->
                                    <div class="d-flex align-items-center">
                                        <i class="bi bi-clock fs-3 text-success me-3"></i>
                                        <div>
                                            <div class="text-muted small">Jam Keberangkatan</div>
                                            <div class="fw-bold fs-5">
                                                {{ \Carbon\Carbon::createFromFormat('H:i:s', $jadwal->waktu)->format('H.i') }} WIB
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>

                            <div class="col-md-6">
                                <p><strong>Kursi Dipilih</strong><br>
                                    @foreach($seats as $s)
                                    <div class="row align-items-center mb-3">
                                        <!-- Kiri: Seat -->
                                        <div class="col-md-6">
                                            <div class="seat-box d-flex align-items-center">
                                                <i class="bi bi-archive"></i>
                                                <span class="seat-label">Kursi {{ $s }}</span>
                                            </div>
                                        </div>

                                        <!-- Kanan: Nama Penumpang -->
                                        <div class="col-md-6" style="margin-top: -5px; margin-left: -190px;">
                                            <label class="fw-bold">Nama Penumpang {{ $s }}</label>
                                            <input type="text" name="nama_penumpang[]" class="form-control" placeholder="Mohon Di Isi ..." required>
                                        </div>
                                    </div>
                                    @endforeach
                                </p>

                                <div class="route-wrapper mb-4">
                                    <div class="route-line"></div>
                                    <div class="route-point" style="top: 0;"></div>
                                    <div class="route-point end"></div>

                                    <!-- ASAL -->
                                    <div class="mb-4">
                                        <p class="fw-semibold mb-1 text-primary" style="font-weight: 900;">{{ $jadwal->rute->kota_asal }}</p>
                                        <input type="text" id="pickupInput" class="form-control selector-input"
                                            placeholder="Pilih titik jemput" readonly onclick="openChooser('pickup')">
                                        <small id="alamatPickup" class="text-muted d-block mt-1"></small>
                                    </div>

                                    <!-- TUJUAN -->
                                    <div class="mb-3">
                                        <p class="fw-semibold mb-1 text-primary" style="font-weight: 900;">{{ $jadwal->rute->kota_tujuan }}</p>
                                        <input type="text" id="dropoffInput" class="form-control selector-input"
                                            placeholder="Turun di" readonly onclick="openChooser('dropoff')">
                                        <small id="alamatDropoff" class="text-muted d-block mt-1"></small>
                                    </div>
                                </div>

                                <!-- MODAL -->
                                <div class="modal fade" id="chooserModal" tabindex="-1">
                                    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                                        <div class="modal-content rounded-4">
                                        <div class="modal-header border-0">
                                            <h5 class="modal-title" id="chooserTitle">Pilih Lokasi</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body pt-0" id="chooserBody"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <hr>

                        {{-- DATA PEMESAN --}}
                        <div class="mb-4">
                            <div class="d-flex align-items-center mb-3" style="background-color: #e8e8e8; padding: 3px 15px; border-radius: 10px; width: fit-content;">
                                <div class="me-2">
                                    <i class="bi bi-person-circle fs-4 text-primary"></i>
                                </div>
                                <h5 class="fw-bold mb-0">Data Pemesan</h5>
                            </div>

                            <div class="row g-4">
                                <!-- Data Pemesan -->
                                <div class="col-md-6">
                                    <div class="card border-0 shadow-lg rounded-4">
                                        <div class="card-body p-4">
                                            <div class="mb-3">
                                                <div class="text-muted small fw-bold" style="font-weight: bold;">Akun Pemesan</div>
                                                <div class="fw-semibold fs-6" style="font-weight:bold; color: #111827;">
                                                    {{ auth()->user()->name ?? 'Guest' }}
                                                </div>
                                            </div>

                                            <div>
                                                <div class="text-muted small fw-bold" style="font-weight: bold;">Email</div>
                                                <div class="fw-semibold fs-6" style="color: #111827; font-style: italic;">
                                                    {{ auth()->user()->email ?? 'Guest' }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!--  Keterangan / Info -->
                                <div class="col-md-6">
                                    <div class="card border-0 shadow-lg rounded-4" style="background: linear-gradient(-5deg, #8ec5fc, #eef2f7);">
                                        <div class="card-body p-4">

                                            <div class="d-flex align-items-center mb-3">
                                                <i class="bi bi-info-circle-fill text-primary fs-5 me-2"></i>
                                                <h6 class="fw-bold mb-0">Keterangan Pemesanan</h6>
                                            </div>

                                            <p class="mb-3 text-muted small" style="font-weight: 500; font-family:'Lucida Sans', 'Lucida Sans Regular', 'Lucida Grande', 'Lucida Sans Unicode', Geneva, Verdana, sans-serif">
                                                Pastikan seluruh data sudah benar sebelum melanjutkan ke proses pembayaran.
                                            </p>

                                            <ul class="list-unstyled mb-0">
                                                <li class="d-flex align-items-center mb-2">
                                                    <i class="bi bi-check-circle-fill text-success me-2"></i>
                                                    <span>Nama & email sesuai akun</span>
                                                </li>
                                                <li class="d-flex align-items-center mb-2">
                                                    <i class="bi bi-check-circle-fill text-success me-2"></i>
                                                    <span>Periksa jadwal keberangkatan</span>
                                                </li>
                                                <li class="d-flex align-items-center">
                                                    <i class="bi bi-check-circle-fill text-success me-2"></i>
                                                    <span>Pastikan jumlah penumpang</span>
                                                </li>
                                            </ul>

                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <hr>

                        {{-- TOTAL --}}
                        <div class="card border-0 shadow-sm rounded-4 mt-4 total-glow">
                            <div class="card-body px-4 py-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="d-flex align-items-center">
                                        <i class="bi bi-receipt-cutoff fs-4 text-primary me-2"></i>
                                        <div>
                                            <div class="text-muted small" style="font-weight: bold; font-size: 20px;">Total Pembayaran</div>
                                        </div>
                                    </div>
                                    <div class="text-end">
                                        <div class="text-danger" style="font-weight: bold; font-size: 24px;">
                                            Rp {{ number_format($total, 0, ',', '.') }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div style="text-align: center; margin-top: 20px;">
                            <button type="submit" class="btn btn-success px-4 py-2" id="submitBtn">
                                Konfirmasi & Pesan
                            </button>
                        </div>

                </form>
                    
                </div>             
            </div>
        </div>
    </div>
</div>

<style>
    .total-glow {
        background: linear-gradient(135deg, #e0f2fe, #eef2f7);
        border: 1px solid rgba(59,130,246,.2);
    }
    .bg-wrapper {
        position: relative;
        min-height: 100vh;
        background: url('/asset_customer/img/bepergian.jpg') no-repeat center center/cover;
        display: flex;
        align-items: flex-start;
        justify-content: center;
        padding: 40px 0;
    }

    .bg-wrapper::before {
        content: "";
        position: absolute;
        inset: 0;
        background: rgba(255, 255, 255, 0.186);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        z-index: 0;
        pointer-events: none; /* ⬅️ PENTING */
    }


    }

    .bg-wrapper > .container {
        position: relative;
        z-index: 1;
    }



    .bagian-rute {
        font-size: 1.1rem;
        font-weight: 900;
        color: #4b5563;
    }

    .seat-box {
        width: 64px;
        height: 64px;
        background: linear-gradient(135deg, #198754, #20c997);
        color: #fff;
        border-radius: 12px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 2px;
        font-size: 0.75rem;
        box-shadow: 0 6px 16px rgba(0,0,0,0.2);
        transition: all 0.2s ease;
    }

    .seat-box i {
        font-size: 1.2rem;
    }

    .seat-label {
        font-weight: 600;
        letter-spacing: 0.3px;
    }

    .seat-box:hover {
        transform: translateY(-3px) scale(1.05);
        box-shadow: 0 10px 22px rgba(0,0,0,0.25);
    }





    /* style bagian titik jemput dan titik turun */
    .route-wrapper {
        position: relative;
        padding-left: 32px;
    }

    .route-line {
        position: absolute;
        left: 9.5px;
        top: 6px;
        bottom: 6px;
        width: 2px;
        height: 110px;
        background: linear-gradient(to bottom, #7e7fb4, #a78bfa);
        pointer-events: none;
    }

    .route-point {
        position: absolute;
        left: 2px;
        width: 16px;
        height: 16px;
        background: #6366f1;
        border-radius: 50%;
        pointer-events: none;
        margin-top: 5px
    }

    .route-point.end {
        background: #a78bfa;
        bottom: 0;
        margin-bottom: 63px;
    }

    .selector-input {
        background: #fff;
        border: 1.5px solid #e5e7eb;
        border-radius: 12px;
        padding: 14px 16px;
        font-weight: 500;
        cursor: pointer;
        position: relative;
        z-index: 5;
    }

    .selector-input:focus {
        outline: none;
        border-color: #6366f1;
        box-shadow: 0 0 0 2px rgba(99,102,241,.15);
    }

    .location-item {
        padding: 12px 10px;
        border-bottom: 1px solid #f1f1f1;
        cursor: pointer;
        transition: .15s ease;
    }

    .location-item:hover {
        background: #f8f9ff;
    }

    .location-title {
        font-weight: 600;
        color: #111827;
    }

    .location-address {
        font-size: .85rem;
        color: #0055ff;
    }

    /* style toast notification */
    .toast-container-custom {
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        z-index: 9999;
        display: flex;
        flex-direction: column;
        gap: 12px;
        align-items: center;
    }
    .toast-notif {
        display: flex;
        align-items: center;
        gap: 12px;
        background: rgba(30, 41, 59, 0.9);
        backdrop-filter: blur(12px);
        color: #fff;
        padding: 14px 20px;
        border-radius: 14px;
        min-width: 320px;
        font-weight: 500;
        box-shadow: 0 12px 30px rgba(0,0,0,0.25);

        /* Animasi */
        opacity: 0;
        transform: scale(0.8);
        animation: toastCenterIn 0.35s ease forwards,
                toastCenterOut 0.35s ease forwards 3s;
    }

    .toast-notif i {
        font-size: 1.3rem;
    }
    
    .bg-wrapper::before {
        pointer-events: none;
    }

    .modal-backdrop {
        z-index: 1999  !important;
    }

    .modal {
        z-index: 2000 !important;
    }


    .toast-error { border-left: 5px solid #ef4444; }
    .toast-success { border-left: 5px solid #22c55e; }

    @keyframes toastCenterIn {
        to {
            opacity: 1;
            transform: scale(1);
        }
    }

    @keyframes toastCenterOut {
        to {
            opacity: 0;
            transform: scale(0.85);
        }
    }

    /* Animasi masuk dari kanan */
    @keyframes slideIn {
        to { transform: translateX(0); opacity: 1; }
    }

    /* Animasi fade out */
    @keyframes fadeOut {
        to { opacity: 0; transform: translateX(120%); }
    }

    /* tombol YA */
    .swal-btn-ya {
        background-color: #16c222;
        color: white;
        padding: 8px 20px;
        border-radius: 8px;
        border: none;
        box-shadow: 0 4px 10px rgba(21, 157, 21, 0.906);
        transition: all 0.2s ease;
        margin-left: 5px;
    }

    .swal-btn-ya:hover {
        color: white;
        background-color: #15803d;
        box-shadow: 0 6px 16px rgba(22, 163, 74, 0.6);
        transform: translateY(-2px);
    }


    /* tombol TIDAK */
    .swal-btn-tidak {
        background-color: #dc2626;
        color: white;
        padding: 8px 20px;
        border-radius: 8px;
        border: none;
        box-shadow: 0 4px 10px rgba(220, 38, 38, 0.4);
        transition: all 0.2s ease;
    }

    .swal-btn-tidak:hover {
        color: white;
        background-color: #b91c1c;
        box-shadow: 0 6px 16px rgba(220, 38, 38, 0.6);
        transform: translateY(-2px);
    }
    .swal-btn-ya:active,
    .swal-btn-tidak:active {
        transform: scale(0.96);
    }
</style>

<script>
    const pickupList  = @json($titikJemput);
    const dropoffList = @json($titikTurun);
</script>

<script>
    function showToast(message, type = 'error') {
        const container = document.getElementById('toastContainer');
        const toast = document.createElement('div');

        toast.classList.add('toast-notif');
        toast.classList.add(type === 'success' ? 'toast-success' : 'toast-error');

        toast.innerHTML = `
            <i class="bi ${type === 'success' ? 'bi-check-circle-fill' : 'bi-x-circle-fill'}"></i>
            <span>${message}</span>
        `;

        container.appendChild(toast);

        setTimeout(() => {
            toast.remove();
        }, 3500);
    }


    // Validasi form
    document.getElementById('bookingForm').addEventListener('submit', function(e) {
        e.preventDefault(); // hentikan submit default

        let valid = true;
        let messages = [];

        document.querySelectorAll('input[name="nama_penumpang[]"]').forEach((input, idx) => {
            if (!input.value.trim()) {
                valid = false;
                messages.push(`Nama Penumpang ${idx + 1} belum diisi.`);
            }
        });

        if (!document.getElementById('pickupIdInput').value.trim()) {
            valid = false;
            messages.push('Titik Jemput belum dipilih.');
        }
        if (!document.getElementById('dropoffIdInput').value.trim()) {
            valid = false;
            messages.push('Titik Turun belum dipilih.');
        }

        if (!valid) {
            messages.forEach(msg => showToast(msg, 'error'));
            return;
        }

        // Tampilkan konfirmasi SweetAlert
        Swal.fire({
            title: 'Apakah Anda yakin ingin memesan tiket?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya',
            cancelButtonText: 'Tidak',
            reverseButtons: true,
            allowOutsideClick: false,

            buttonsStyling: false, // WAJIB supaya CSS custom jalan
            customClass: {
                confirmButton: 'btn swal-btn-ya',
                cancelButton: 'btn swal-btn-tidak'
            }

        }).then((result) => {
            if (result.isConfirmed) {
                const btn = document.getElementById('submitBtn');
                btn.disabled = true;
                btn.innerHTML = `<span class="spinner-border spinner-border-sm me-2"></span>Loading...`;
                document.getElementById('bookingForm').submit();
            }
        });
    });


    function showAlamatPickup(select) {
        const alamat = select.options[select.selectedIndex].dataset.alamat || '';
        document.getElementById('alamatPickup').innerText = alamat;
    }

    function showAlamatDropoff(select) {
        const alamat = select.options[select.selectedIndex].dataset.alamat || '';
        document.getElementById('alamatDropoff').innerText = alamat;
    }

    // scrip bagian titik jemput dan titik turun
    function openChooser(type) {
    const modal = new bootstrap.Modal(document.getElementById('chooserModal'));
    const title = document.getElementById('chooserTitle');
    const body  = document.getElementById('chooserBody');

    title.innerText = type === 'pickup' ? 'Naik dari' : 'Turun di';
    body.innerHTML = '';

    const data = type === 'pickup' ? pickupList : dropoffList;

    if (!data || data.length === 0) {
        body.innerHTML = `
            <div class="text-center text-muted py-4">
                <i class="bi bi-geo-alt fs-2 d-block mb-2"></i>
                <strong>${type === 'pickup' ? 'Belum ada titik jemput' : 'Belum ada titik turun'}</strong>
            </div>`;
        modal.show();
        return;
    }

    data.forEach(item => {
    body.innerHTML += `
        <div class="location-item"
            onclick="selectLocation('${type}','${item.nama_titik}','${item.alamat}', '${item.id_titik_jemput_turun}')">
            <div class="location-title">${item.nama_titik}</div>
            <div class="location-address">${item.alamat}</div>
        </div>`;
    });


        modal.show();
    }

    function selectLocation(type, nama, alamat, id) {
        if (type === 'pickup') {
            pickupInput.value = nama;
            alamatPickup.innerText = alamat;
            document.getElementById('pickupIdInput').value = id; // <-- id dikirim
        } else {
            dropoffInput.value = nama;
            alamatDropoff.innerText = alamat;
            document.getElementById('dropoffIdInput').value = id; // <-- id dikirim
        }
        bootstrap.Modal.getInstance(chooserModal).hide();
    }

</script>

@if(session('success'))
<script>
document.addEventListener("DOMContentLoaded", function() {
    showToast("{{ session('success') }}", "success");
});
</script>
@endif

@endsection
