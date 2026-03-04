@extends('template.layout_customer')
@section('content')

<style>
    body {
        background: linear-gradient(rgba(0,0,0,0.65), rgba(116, 114, 114, 0.361)),
        url("{{ asset('asset_customer/img/bepergian.jpg') }}") center/cover no-repeat fixed;
        font-family: 'Inter', sans-serif;
    }

    .card-custom {
        background: rgba(255,255,255,0.12);
        backdrop-filter: blur(10px);
        border-radius: 16px;
        padding: 35px 40px;
        max-width: 820px;
        margin: auto;
        border: 1px solid rgba(255,255,255,0.15);
        box-shadow: 0 10px 30px rgba(0,0,0,0.35);
    }

    h1 {
        letter-spacing: 0.5px;
    }

    .form-control, .form-select {
        border-radius: 10px;
        padding: 12px 14px;
        border: none;
        background: #f8f9fa;
        font-size: 15px;
    }

    .form-control:focus, .form-select:focus {
        box-shadow: 0 0 0 3px rgba(0,53,102,0.35);
    }

    label {
        color: #e5e7eb;
        font-weight: 500;
        margin-bottom: 6px;
    }

    .btn-blue {
        background: #003566;
        color: #fff;
        border-radius: 10px;
        padding: 12px 20px;
        font-weight: 600;
        transition: 0.25s ease;
    }

    .helper-box {
        border-top: 1px solid rgba(255,255,255,0.15);
        margin-top: 28px;
        padding-top: 18px;
        text-align: center;
        color: #e5e7eb;
    }

    .helper-box h5 {
        color: #facc15;
        letter-spacing: 1px;
    }

    #loadingOverlay {
        position: fixed;
        inset: 0;
        background: rgba(0,0,0,0.55);
        display: none;
        justify-content: center;
        align-items: center;
        z-index: 9999;
    }

    .spinner {
        width: 60px;
        height: 60px;
        border: 5px solid #fff;
        border-top: 5px solid #0d6efd;
        border-radius: 50%;
        animation: spin .8s linear infinite;
    }

    label {
        color: #d1d5db;
        font-weight: 600;
        font-size: 13px;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        margin-bottom: 6px;
    }

    .btn-blue {
        position: relative;
        overflow: hidden;
    }

    .btn-blue:hover::after {
        transform: translateX(100%);
    }

    .btn-blue:hover {
        background: #254cca;
        box-shadow: 0 0 20px rgba(215, 215, 215, 0.7);
        transform: translateY(-3px) scale(1.02);
    }

    @keyframes spin { to { transform: rotate(360deg); } }

    .btn-riwayat {
        background: rgba(255,255,255,0.15);
        color: #fff;
        border-radius: 10px;
        padding: 10px 16px;
        backdrop-filter: blur(6px);
        border: 1px solid rgba(255,255,255,0.2);
        transition: 0.25s;
    }

    .btn-riwayat:hover {
        background: #facc15;
        color: #000;
        transform: translateY(-2px);
    }

</style>

<div id="loadingOverlay">
    <div class="spinner"></div>
</div>

<div class="container position-relative" style="margin-top:120px; margin-bottom:80px;">

    <!-- Tombol Riwayat Tiket -->
    <div style="position:absolute; top:-10px; right:0;">
        <a href="{{ route('customer.ticket.riwayat') }}" class="btn btn-riwayat shadow-sm fw-semibold">
            <i class="bi bi-clock-history me-1"></i>
             Riwayat Tiket
        </a>
    </div>

    <h1 class="text-center fw-bold text-white mb-4">Pesan Tiket Travel</h1>

    <div class="card-custom">
        <form id="formJadwal" method="POST" action="{{ route('customer.ticket.jadwal') }}">
            @csrf

            <div class="row g-3">
                <div class="col-md-6">
                    <label>Kota Asal</label>
                    <select name="kota_asal" class="form-select" required>
                        <option value="" disabled selected>Pilih Kota Asal</option>
                        @foreach($kotaAsal as $asal)
                            <option value="{{ $asal }}">{{ $asal }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label>Kota Tujuan</label>
                    <select name="kota_tujuan" class="form-select" required>
                        <option value="" disabled selected>Pilih Kota Tujuan</option>
                    </select>
                </div>


                <div class="col-md-12">
                    <label>Tanggal Keberangkatan</label>
                    <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" class="form-control" required>
                </div>
            </div>

            <div class="d-grid mt-4">
                <button type="submit" class="btn btn-blue" id="btnCari">Cari Jadwal</button>
            </div>
        </form>

        <div class="helper-box">
            <p>Butuh bantuan?</p>
            <h5>Customer Service · 0811-8525-9843</h5>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.getElementById('formJadwal');
        const asalEl = form.querySelector('[name="kota_asal"]');
        const tujuanEl = form.querySelector('[name="kota_tujuan"]');
        const overlay = document.getElementById('loadingOverlay');
        const btn = document.getElementById('btnCari');

        asalEl.addEventListener('change', function () {
            const asal = this.value;
            tujuanEl.innerHTML = '<option value="" disabled selected>Loading...</option>';

            fetch("{{ url('/customer/get-tujuan') }}?asal=" + encodeURIComponent(asal))
                .then(res => res.json())
                .then(data => {
                    tujuanEl.innerHTML = '<option value="" disabled selected>Pilih Kota Tujuan</option>';

                    if (data.length === 0) {
                        tujuanEl.innerHTML = '<option value="" disabled selected>Tidak ada rute tersedia</option>';
                    }

                    data.forEach(t => {
                        const opt = document.createElement('option');
                        opt.value = t;
                        opt.textContent = t;
                        tujuanEl.appendChild(opt);
                    });
                });
        });

        btn.addEventListener('click', function () {
            overlay.style.display = 'flex';
        });

        form.addEventListener('invalid', function () {
            overlay.style.display = 'none';
        }, true);
    });
</script>





@endsection
