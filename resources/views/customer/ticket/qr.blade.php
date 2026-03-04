@extends('template.layout_customer')

@section('content')

<style>
.bg-blur-wrapper {
    position: relative;
    min-height: 90vh;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
}

/* Background blur */
.bg-blur-wrapper::before {
    content: "";
    position: absolute;
    inset: 0;
    background: url('{{ asset("asset_customer/img/bepergian.jpg") }}') center center / cover no-repeat;
    filter: blur(12px);
    transform: scale(1.1);
    z-index: 1;
}

.bg-blur-wrapper::after {
    content: "";
    position: absolute;
    inset: 0;
    background: rgba(0,0,0,0.35);
    z-index: 2;
}

/* Card compact */
.payment-card {
    position: relative;
    z-index: 3;
    backdrop-filter: blur(10px);
    max-width: 380px;   /* batas lebar */
    width: 100%;
    margin: auto;
}

/* QR compact */
.qr-box {
    background: #f8f9fa;
    padding: 10px;
    border-radius: 14px;
    transition: 0.3s;
}

.qr-box img {
    max-width: 200px;  /* kecilkan QR */
}

.qr-box:hover {
    transform: scale(1.03);
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
}

/* Kurangi padding */
.card-body {
    padding: 20px 18px;
}

.card-header {
    padding: 12px;
}

.card-footer {
    padding: 12px;
}
</style>


<div class="bg-blur-wrapper">

    <div class="card border-0 shadow-lg rounded-4 payment-card " style="margin-top: 130px; margin-bottom: 90px;">

        <!-- Header -->
        <div class="card-header text-center bg-primary text-white rounded-top-4">
            <h5 class="mb-0 fw-bold text-white">
                Pembayaran QR
            </h5>
        </div>

        <!-- Body -->
        <div class="card-body text-center">

            <small class="text-muted">Kode Booking</small>
            <div class="fw-bold mb-2">
                {{ $pemesanan->kode_booking }}
            </div>

            <small class="text-muted">Total Pembayaran</small>
            <div class="fw-bold text-success fs-5 mb-3">
                Rp {{ number_format($pemesanan->total_harga,0,',','.') }}
            </div>

            <!-- QR -->
            <div class="qr-box d-inline-block mb-2">
                <img 
                    src="{{ asset('asset_customer/img/G182558324-0703A01-default.png') }}"
                    class="img-fluid"
                >
            </div>

            <small class="text-muted d-block mb-3">
                Scan QR menggunakan Mobile Banking / E-Wallet
            </small>

            <!-- Bukti pembayaran -->
            <div class="alert rounded-3 p-3 mt-3 text-center"
                style="background:#fff3cd; border-left:5px solid #dc3545;">

                <div class="fw-bold mb-2 text-danger" style="font-size:15px;">
                    <i class="bi bi-exclamation-triangle-fill me-1"></i>
                    WAJIB! Kirim Bukti Pembayaran
                </div>

                <small class="d-block mb-2">
                    Agar booking segera diproses, kirim bukti transfer ke:
                </small>

                <a href="https://wa.me/62882007812071?text=Halo,%20saya%20ingin%20mengirim%20bukti%20pembayaran%20dengan%20kode%20booking%20{{ $pemesanan->kode_booking }}"
                target="_blank"
                class="fw-bold text-dark text-decoration-none">

                    <i class="bi bi-whatsapp me-1 text-success"></i>
                    0882007812071
                </a>

            </div>


        </div>

        <!-- Footer -->
        <div class="card-footer text-center bg-white border-0">
            <span class="badge bg-warning text-dark px-3 py-2">
                Menunggu Pembayaran
            </span>
        </div>

    </div>

</div>

@endsection
