@extends('template.layout_customer')

@section('content')
<style>
    .about-page{
    position:relative;
    z-index:1;
    }

    .card-premium, .shadow{transition:all .3s ease;}
    .card-premium:hover{transform:translateY(-5px);box-shadow:0 10px 20px rgba(0,0,0,0.3);} 
    .gold-hover:hover{color:#c9a227!important;}
        .fade-in{opacity:0;transform:translateY(20px);animation:fadeIn 1s forwards;}
        @keyframes fadeIn{to{opacity:1;transform:translateY(0);}}
        .gold-line{width:80px;height:4px;background:#c9a227;margin:15px auto;border-radius:2px;}
        .parallax{
            background-attachment:fixed;
            background-size:cover;
            background-position:center;
        }

    #hero-section .bg-layer {
        position: absolute;
        inset: 0;
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        transition: transform 1.2s cubic-bezier(0.45, 0, 0.25, 1);
    }

    #hero-section .bg-layer::before {
        content: "";
        position: absolute;
        inset: 0;
        background: rgba(151, 169, 206, 0.237);
    }

    #hero-section .bg-layer.active {
        transform: translateX(0);
        z-index: 2;
    }

    #hero-section .bg-layer.next {
        transform: translateX(-100%);
        z-index: 1;
    }

    #hero-section .bg-layer.slide-in {
        transform: translateX(0);
    }

    #hero-section .bg-layer.slide-out {
        transform: translateX(100%);
    }
</style>

<div class="about-page">
    <section id="hero-section"
        style="position: relative; overflow: hidden; height: 450px; color: white; text-align: center;">

        <div class="bg-layer active"
            style="background-image: linear-gradient(hsla(0, 0%, 100%, 0.00),hsla(206, 79%, 53%, 0.37)), url('{{ asset('asset_customer/img/balii.jpg') }}');">
        </div>
        <div class="bg-layer next"></div>

        <div class="container py-5 position-relative" style="z-index: 3;">
            <h1 class="display-4 fw-bold text-uppercase" style="margin-top: 150px; color: white;">About</h1>
            <p class="lead">Kami siap membantu perjalanan terbaik Anda.</p>
        </div>
    </section>

    <section class="py-5 bg-light">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <img src="{{ asset('asset_customer/img/breadcrumb-bg.jpg') }}" class="img-fluid rounded shadow" alt="Travela">
                </div>
                <div class="col-lg-6">
                    <h2 class="fw-bold" style="color:#0a1a37;">Siapa Kami?</h2>
                    <p class="text-muted">Travela adalah penyedia layanan perjalanan profesional yang berkomitmen memberikan pengalaman wisata terbaik yang nyaman, aman, dan berkesan. Dengan jaringan global dan layanan berkelas, kami hadir untuk memenuhi kebutuhan perjalanan pribadi, keluarga, maupun korporat.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5" style="background:#ffffff;">
        <div class="container text-center">
            <h2 class="fw-bold mb-4" style="color:#0a1a37;">Visi & Misi</h2>
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="p-4 shadow rounded h-100">
                        <h5 class="fw-bold" style="color:#c9a227;">Visi</h5>
                        <p class="text-muted">Menjadi perusahaan travel terpercaya dan pilihan utama dengan layanan premium berstandar internasional.</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-4 shadow rounded h-100">
                        <h5 class="fw-bold" style="color:#c9a227;">Misi</h5>
                        <ul class="text-muted text-start">
                            <li>Menyediakan pelayanan perjalanan yang berkelas dan profesional.</li>
                            <li>Memberikan pengalaman perjalanan yang aman, nyaman, dan berkesan.</li>
                            <li>Menghadirkan kemudahan melalui inovasi teknologi.</li>
                            <li>Membangun hubungan jangka panjang dengan pelanggan.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5 text-white" style="background:#0a1a37;">
        <div class="container text-center" style="text-align: center;">
            <div class="row g-4 justify-content-center text-center">
                <div class="col-md-3">
                    <h2 class="fw-bold" style="color: white;">10+</h2>
                    <p>Cabang Resmi</p>
                </div>
                <div class="col-md-3">
                    <h2 class="fw-bold" style="color: white;">50K+</h2>
                    <p>Pelanggan Puas</p>
                </div>
                <div class="col-md-3">
                    <h2 class="fw-bold" style="color: white;">24/7</h2>
                    <p>Layanan Support</p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5 bg-light">
        <div class="container text-center">
            <h2 class="fw-bold mb-4" style="color:#0a1a37;">Nilai Perusahaan</h2>
            <div class="row g-4">
                <div class="col-md-3"><div class="p-4 shadow rounded h-100"><h5 style="color:#c9a227;" class="fw-bold">Integritas</h5><p class="text-muted">Kejujuran adalah dasar pelayanan kami.</p></div></div>
                <div class="col-md-3"><div class="p-4 shadow rounded h-100"><h5 style="color:#c9a227;" class="fw-bold">Profesional</h5><p class="text-muted">Tim berpengalaman siap membantu kapan saja.</p></div></div>
                <div class="col-md-3"><div class="p-4 shadow rounded h-100"><h5 style="color:#c9a227;" class="fw-bold">Kepuasan</h5><p class="text-muted">Kami fokus pada kebutuhan pelanggan.</p></div></div>
                <div class="col-md-3"><div class="p-4 shadow rounded h-100"><h5 style="color:#c9a227;" class="fw-bold">Keamanan</h5><p class="text-muted">Setiap perjalanan nyaman dan terpercaya.</p></div></div>
            </div>
        </div>
    </section>

    <section class="py-5" style="background:#ffffff;">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold" style="color:#0a1a37;">Kenapa Memilih Travela?</h2>
                <p class="text-muted">Kami menghadirkan layanan travel dan trip yang memadukan profesionalisme, kenyamanan, dan pengalaman terbaik.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4"><div class="p-4 shadow rounded h-100"><h5 class="fw-bold" style="color:#c9a227;">Layanan Premium</h5><p class="text-muted">Pelayanan ramah, cepat, dan profesional.</p></div></div>
                <div class="col-md-4"><div class="p-4 shadow rounded h-100"><h5 class="fw-bold" style="color:#c9a227;">Harga Transparan</h5><p class="text-muted">Tanpa biaya tersembunyi, aman dan jelas.</p></div></div>
                <div class="col-md-4"><div class="p-4 shadow rounded h-100"><h5 class="fw-bold" style="color:#c9a227;">Berpengalaman</h5><p class="text-muted">Ribuan pelanggan puas mempercayakan perjalanan kepada kami.</p></div></div>
            </div>
        </div>
    </section>

    <section class="py-5 bg-light">
        <div class="container text-center">
            <h2 class="fw-bold mb-4" style="color:#0a1a37;">Tim Profesional Kami</h2>
            <div class="row g-4">
                <div class="col-md-3">
                    <div class="p-3 text-center">
                        <img src="{{ asset('asset_customer/img/frrl.ico') }}" 
                            class="rounded-circle mb-3 mx-auto d-block" 
                            width="130" height="130" 
                            style="object-fit: cover; object-position: center;">
                        <h6 class="fw-bold">Farrell F.</h6>
                        <p class="text-muted small">Head of Operation</p>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="p-3 text-center">
                        <img src="{{ asset('asset_customer/img/frrl.ico') }}" 
                            class="rounded-circle mb-3 mx-auto d-block" 
                            width="130" height="130" 
                            style="object-fit: cover; object-position: center;">
                        <h6 class="fw-bold">Farrell F.</h6>
                        <p class="text-muted small">Head of Operation</p>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="p-3 text-center">
                        <img src="{{ asset('asset_customer/img/frrl.ico') }}" 
                            class="rounded-circle mb-3 mx-auto d-block" 
                            width="130" height="130" 
                            style="object-fit: cover; object-position: center;">
                        <h6 class="fw-bold">Fadhilan</h6>
                        <p class="text-muted small">Travel Consultant</p>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="p-3 text-center">
                        <img src="{{ asset('asset_customer/img/frrl.ico') }}" 
                            class="rounded-circle mb-3 mx-auto d-block" 
                            width="130" height="130" 
                            style="object-fit: cover; object-position: center;">
                        <h6 class="fw-bold">Fadhilan</h6>
                        <p class="text-muted small">Travel Consultant</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5 text-white text-center" style="background:linear-gradient(rgba(10,20,40,0.9),rgba(10,20,40,0.9)),url('img/travel-bg.jpg') center/cover no-repeat;">
        <div class="container">
            <h2 class="fw-bold mb-3" style="color: white;">Siap Memulai Perjalanan Bersama Travela?</h2>
            <p class="mb-4">Nikmati layanan travel profesional dengan pengalaman terbaik dan harga jujur.</p>
            <a href="#" class="btn btn-lg" style="background:#c9a227;color:#0a1a37;font-weight:bold;">Hubungi Kami</a>
        </div>
    </section>

</div>

<script>
    const images = [
        "{{ asset('asset_customer/img/Hiace_1.jpg') }}",
        "{{ asset('asset_customer/img/Hiace_2.jpg') }}",
        "{{ asset('asset_customer/img/Hiace_3.jpg') }}",
        "{{ asset('asset_customer/img/Hiace_4.jpg') }}"
    ];

    let index = 0;
    const slides = document.querySelectorAll('#hero-section .bg-layer');

    setInterval(() => {
        index = (index + 1) % images.length;
        const active = slides[0].classList.contains('active') ? slides[0] : slides[1];
        const next = active === slides[0] ? slides[1] : slides[0];

        next.style.backgroundImage =
            `linear-gradient(hsla(0, 0%, 100%, 0.00),hsla(206, 79%, 53%, 0.37)), url('${images[index]}')`;

        next.className = 'bg-layer next';
        void next.offsetWidth;
  
        active.classList.add('slide-out');
        next.classList.add('slide-in', 'active');

        setTimeout(() => {
            active.className = 'bg-layer next';
            next.className = 'bg-layer active';
        }, 1200);
    }, 4000);
</script>

@endsection