@extends('template.layout_customer')

@section('content')
<div class="account-container">
    <h2 class="mb-4 fw-bold text-white text-center" style="margin-top: 100px;">Pusat Akun</h2>

    <div class="row">
        <!-- Sidebar kiri: avatar & nama/email -->
        <div class="col-md-4 mb-3">
            <div class="card text-center shadow-custom">
                <div class="card-body">
                    <img 
                        src="{{ Auth::user()->avatar ?? asset('asset_customer/img/icon-orang.jpg') }}" 
                        class="rounded-circle mb-3" 
                        width="100" 
                        height="100" 
                        alt="Avatar"
                    >
                    <h5 class="card-title fw-bold">{{ $user->name }}</h5>
                    <p class="text-muted">{{ $user->email }}</p>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="mt-3 text-center">
                        @csrf
                        <button type="button" id="logout-button" class="logout-btn">
                            <i class="bi bi-box-arrow-right me-2"></i> Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Sidebar kanan / Main Menu -->
        <div class="col-md-8 mb-3">
            <div class="card shadow-custom">
                <div class="card-header fw-bold">
                    Menu Akun
                </div>
                <div class="card-body">
                    <!-- Nav Tabs -->
                    <ul class="nav nav-tabs mb-3" id="accountTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="info-tab" 
                                    data-bs-toggle="tab" data-bs-target="#info" type="button" role="tab">
                                Informasi
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="password-tab" 
                                    data-bs-toggle="tab" data-bs-target="#password" type="button" role="tab">
                                Ubah Password
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="privacy-tab" 
                                    data-bs-toggle="tab" data-bs-target="#privacy" type="button" role="tab">
                                Kebijakan Privasi
                            </button>
                        </li>
                    </ul>

                    <!-- Tab Content -->
                    <div class="tab-content" id="accountTabContent">
                        <!-- Informasi Akun -->
                        <div class="tab-pane fade show active" id="info" role="tabpanel">
                            <p><strong>Nama:</strong> {{ $user->name }}</p>
                            <p><strong>Email:</strong> {{ $user->email }}</p>
                        </div>

                        <!-- Ubah Password -->
                        <div class="tab-pane fade" id="password" role="tabpanel">
                            @if(session('success'))
                                <div class="alert alert-success">{{ session('success') }}</div>
                            @endif

                            <form action="{{ route('customer.account.password') }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label for="new_password" class="form-label fw-bold">Password Baru</label>
                                    <input type="password" name="new_password" class="form-control" 
                                           placeholder="Masukkan password baru" required>
                                    @error('new_password')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="new_password_confirmation" class="form-label fw-bold">
                                        Konfirmasi Password Baru
                                    </label>
                                    <input type="password" name="new_password_confirmation" class="form-control" 
                                           placeholder="Konfirmasi password baru" required>
                                </div>
                                <button type="submit" class="btn btn-primary w-100">Simpan Password</button>
                            </form>
                        </div>

                        <!-- Kebijakan Privasi -->
                        <div class="tab-pane fade" id="privacy" role="tabpanel">
                            <h5 class="fw-bold mb-3">Kebijakan Privasi</h5>
                            <p class="mb-2">
                                Kami berkomitmen untuk menjaga kerahasiaan dan keamanan setiap informasi
                                pribadi pelanggan, termasuk data identitas, kontak, dan aktivitas
                                penggunaan layanan. Data hanya digunakan untuk keperluan yang sah, 
                                tanpa membiarkan pihak ketiga mengakses tanpa izin, serta dilindungi 
                                dengan prosedur dan teknologi keamanan yang ketat agar privasi pelanggan
                                tetap terlindungi sepenuhnya.
                            </p>
                            <p>
                                Privasi pelanggan adalah prioritas utama kami. Setiap informasi pribadi yang diberikan,
                                termasuk data identitas, alamat, kontak, dan preferensi pengguna, digunakan
                                hanya untuk tujuan yang sah terkait layanan. Data tidak akan dibagikan kepada
                                pihak ketiga tanpa persetujuan eksplisit. Kami juga menerapkan standar keamanan
                                dan prosedur perlindungan data yang ketat untuk mencegah akses, penggunaan, atau
                                pengungkapan yang tidak sah, sehingga pelanggan dapat merasa aman dan nyaman
                                dalam setiap interaksi dengan layanan kami.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const logoutBtn = document.getElementById('logout-button');
    logoutBtn.addEventListener('click', function(e) {
        e.preventDefault();
        Swal.fire({
            title: 'Konfirmasi Logout',
            text: "Apakah Anda yakin ingin keluar?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Logout',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('logout-form').submit();
            }
        });
    });
</script>

<style>
/* Container dengan background blur */
.account-container {
    position: relative;
    padding: 40px 20px;
    border-radius: 1px;
    height: 100%;
    overflow: hidden;
    background: url('{{ asset("asset_customer/img/bepergian.jpg") }}') center/cover no-repeat;
}

/* Blur pseudo-element */
.account-container::before {
    content: '';
    position: absolute;
    inset: 0;
    backdrop-filter: blur(8px); /* blur modern */
    background-color: rgba(0,0,0,0.25); /* gelap transparan supaya teks terbaca */
    z-index: 0;
}

/* Konten di atas blur */
.account-container > .row, h2 {
    position: relative;
    z-index: 1;
}

/* Card shadow & transparan */
.card {
    background: rgba(255,255,255,0.85);
    box-shadow: 0 10px 20px rgba(0,0,0,0.2);
    border-radius: 15px;
}

/* Logout button */
.logout-btn {
    background: linear-gradient(135deg, #ef4444, #dc2626);
    color: #fff;
    font-weight: 600;
    border: none;
    border-radius: 50px;
    padding: 10px 25px;
    font-size: 16px;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 4px 6px rgba(0,0,0,0.15);
    display: inline-flex;
    align-items: center;
    justify-content: center;
}
.logout-btn i { font-size: 18px; }
.logout-btn:hover {
    transform: scale(1.05);
    box-shadow: 0 8px 15px rgba(0,0,0,0.25);
    background: linear-gradient(135deg, #dc2626, #b91c1c);
}
</style>
@endsection
