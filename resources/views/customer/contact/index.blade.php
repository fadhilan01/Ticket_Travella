@extends('template.layout_customer')
@section('content')

<style>
    .icon-circle {
        width: 60px;
        height: 60px;
        background-color: #c9a227;
        color: #0a1a37;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        font-size: 24px;
        margin-bottom: 15px;
        transition: all 0.3s ease;
    }

    .contact-card:hover .icon-circle {
        transform: scale(1.1);
        background-color: #125fefff;
        color: #c9a227;
    }

    .contact-card {
        background: #fff;
        border-radius: 12px;
        transition: all 0.3s ease;
    }

    .contact-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(240, 201, 70, 0.87);
    }

    .form-control:focus {
        border-color: #c9a227;
        box-shadow: 0 0 0 0.2rem rgba(201, 162, 39, 0.25);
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
        background: rgba(10, 20, 40, 0.11);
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

<section id="hero-section"
    style="position: relative; overflow: hidden; height: 450px; color: white; text-align: center;">
    
    <div class="bg-layer active"
        style="background-image: linear-gradient(hsla(224, 100%, 69%, 0.155),hsla(208, 87%, 63%, 0.37)), url('{{ asset('asset_customer/img/balii.jpg') }}');">
    </div>
    <div class="bg-layer next"></div>

    <div class="container py-5 position-relative" style="z-index: 3;">
        <h1 class="display-4 fw-bold text-uppercase" style="margin-top: 150px; color: white;">Contact</h1>
        <p class="lead">Kami siap membantu perjalanan terbaik Anda.</p>
    </div>
</section>

<section class="py-5 bg-light">
    <div class="container">
        <div class="row text-center">
            <div class="col-md-3">
                <div class="contact-card p-4 h-100">
                    <div class="icon-circle mx-auto"><i class="bi bi-telephone-fill"></i></div>
                    <h5 class="fw-bold mb-2" style="color:#0a1a37;">Telepon</h5>
                    <p class="text-muted mb-0"><a href="tel:+6281234567890" class="text-muted text-decoration-none">+62 812-5555-8777</a></p>
                </div>
            </div>

            <div class="col-md-3">
                <div class="contact-card p-4 h-100">
                    <div class="icon-circle mx-auto"><i class="bi bi-envelope-fill"></i></div>
                    <h5 class="fw-bold mb-2" style="color:#0a1a37;">Email</h5>
                    <p class="text-muted mb-0"><a href="mailto:info@travela.com" class="text-muted text-decoration-none">Travella@gmail.com</a></p>
                </div>
            </div>

            <div class="col-md-3">
                <div class="contact-card p-4 h-100">
                    <div class="icon-circle mx-auto"><i class="bi bi-instagram"></i></div>
                    <h5 class="fw-bold mb-2" style="color:#0a1a37;">Instagram</h5>
                    <p class="text-muted mb-0"><a href="https://www.instagram.com/travela.id" target="_blank" class="text-muted text-decoration-none">@travela.id</a></p>
                </div>
            </div>

            <div class="col-md-3">
                <div class="contact-card p-4 h-100">
                    <div class="icon-circle mx-auto"><i class="bi bi-geo-alt-fill"></i></div>
                    <h5 class="fw-bold mb-2" style="color:#0a1a37;">Alamat</h5>
                    <p class="text-muted mb-0">Jl. Karangsari No. 01, Pati</p>
                </div>
            </div>
        </div>
    </div>
</section>


<section class="py-5">
    <div class="container">
        <div class="row g-4 align-items-stretch">

            <div class="col-lg-5">
                <div class="p-4 bg-light rounded shadow-sm h-100">
                    <h4 class="fw-bold mb-4" style="color:#0a1a37;">Kirim Pesan</h4>
                    <form>
                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control" placeholder="Nama Anda">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" placeholder="Email Anda">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Pesan</label>
                            <textarea class="form-control" rows="4" placeholder="Tulis pesan Anda..."></textarea>
                        </div>
                        <button type="submit" class="btn text-white w-100" style="background:#c9a227;">Kirim Sekarang</button>
                    </form>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="ratio ratio-16x9 rounded shadow-sm h-100">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d661.4308091017497!2d110.94564007673688!3d-6.5082909073580755!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e712f1d7cad1c5d%3A0x2da09f2ac16a389b!2sANAPHALIS%20JAVANICA!5e0!3m2!1sid!2sid!4v1762092656883!5m2!1sid!2sid"
                        width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>

        </div>
    </div>
</section>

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
            `linear-gradient(hsla(224, 62%, 58%, 0.24),hsla(208, 87%, 63%, 0.37)), url('${images[index]}')`;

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
