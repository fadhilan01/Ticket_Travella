@extends('template.layout_customer')

@section('content')
<style>
    .about-page{position:relative;z-index:1;}

    #hero-section .bg-layer {
        position: absolute;
        inset: 0;
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        transform: translateX(0);
        opacity: 0;
        transition:
            transform 1.2s cubic-bezier(0.45, 0, 0.25, 1),
            opacity 1.2s ease;
        will-change: transform, opacity;
    }

    #hero-section .bg-layer.active {
        opacity: 1;
        z-index: 2;
        transform: translateX(0);
    }

    #hero-section .bg-layer.next {
        opacity: 0;
        z-index: 1;
        transform: translateX(100%);
    }

    #hero-section .bg-layer.slide-in {
        opacity: 1;
        transform: translateX(0);
        z-index: 3;
    }

    #hero-section .bg-layer.slide-out {
        opacity: 0;
        transform: translateX(-40%);
        z-index: 1;
    }

</style>

<div class="about-page">
    <section id="hero-section" style="position: relative; overflow: hidden; height: 450px; color: white; text-align: center;">
        <div class="bg-layer active"
            style="background-image: linear-gradient(hsla(0,0%,100%,0),hsla(226, 86%, 70%, 0.639)), url('{{ asset('asset_customer/img/Hiace_1.jpg') }}');">
        </div>
        <div class="bg-layer next"></div>

        <div class="container py-5 position-relative" style="z-index: 3;">
            <h1 class="display-4 fw-bold text-white" style="margin-top:150px;">Outlet Shuttle</h1>
            <p class="lead">Titik jemput & turun resmi (POOL)</p>
        </div>
    </section>

    {{-- 🔽 SECTION OUTLET CARD --}}
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row g-4">
                @foreach($outlets as $outlet)
                    <div class="col-md-4">
                        <div class="card shadow-sm h-100 border-0">
                            <div class="card-body text-center">
                                <div class="mb-3 fs-1 text-primary">
                                    <i class="bi bi-shop"></i>
                                </div>
                                <h5 class="fw-bold">{{ $outlet->nama_titik }}</h5>
                                <p class="text-muted small">{{ $outlet->alamat }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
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
        const next   = active === slides[0] ? slides[1] : slides[0];

        next.style.backgroundImage =
            `linear-gradient(hsla(0,0%,100%,0),hsla(226, 86%, 70%, 0.639)), url('${images[index]}')`;

        next.className = 'bg-layer next';
        void next.offsetWidth;

        active.classList.add('slide-out');
        next.classList.add('slide-in','active');

        setTimeout(() => {
            active.className = 'bg-layer next';
            next.className   = 'bg-layer active';
        }, 1200);

    }, 4000);
</script>

@endsection
