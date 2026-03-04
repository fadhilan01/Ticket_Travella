@extends('template.layout_customer')
@section('content')

        <div class="carousel-header">
                <div id="carouselId" class="carousel slide" data-bs-ride="carousel">
                    <ol class="carousel-indicators">
                        <li data-bs-target="#carouselId" data-bs-slide-to="0" class="active"></li>
                        <li data-bs-target="#carouselId" data-bs-slide-to="1"></li>
                        <li data-bs-target="#carouselId" data-bs-slide-to="2"></li>
                        <li data-bs-target="#carouselId" data-bs-slide-to="3"></li>
                    </ol>
                    <div class="carousel-inner" role="listbox">
                        <div class="carousel-item active">
                            <img src="{{ asset('asset_customer/img/Hiace_1.jpg')}}" class="img-fluid" alt="Image">
                            <div class="carousel-caption">
                                <div class="p-3" style="max-width: 900px;">
                                    <h4 class="text-white text-uppercase fw-bold mb-4 animate__animated animate__fadeInDown">
                                        Travel Nyaman & Aman
                                    </h4>
                                    <h1 class="display-2 text-capitalize text-white mb-4 animate__animated animate__fadeInUp animate__delay-1s">
                                        Pesan Tiket Travel Online – Cepat & Aman
                                    </h1>
                                    <p class="mb-5 fs-5 animate__animated animate__fadeInUp animate__delay-2s">
                                        Cari tiket travel antar kota? Travella bantu kamu pesan kursi secara online,
                                        praktis, aman, dan tanpa antre!                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Slide 2 -->
                        <div class="carousel-item">
                            <img src="{{ asset('asset_customer/img/Hiace_2.jpg')}}" class="img-fluid" alt="Image">
                            <div class="carousel-caption">
                                <div class="p-3" style="max-width: 900px;">
                                    <h4 class="text-white text-uppercase fw-bold mb-4 animate__animated animate__fadeInDown">
                                        Travel Pilihan Terbaik
                                    </h4>
                                    <h1 class="display-2 text-capitalize text-white mb-4 animate__animated animate__fadeInUp animate__delay-1s">
                                        Temukan Perjalanan Nyamanmu di Travella
                                    </h1>
                                    <p class="mb-5 fs-5 animate__animated animate__fadeInUp animate__delay-2s">
                                        Mau liburan, pulang kampung, atau perjalanan bisnis? 
                                        Travella siap mengantarmu dengan aman, cepat, dan penuh kenyamanan.
                                    </p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Slide 3 -->
                        <div class="carousel-item">
                            <img src="{{ asset('asset_customer/img/Hiace_3.jpg')}}" class="img-fluid" alt="Image">
                            <div class="carousel-caption">
                                <div class="p-3" style="max-width: 900px;">
                                    <h4 class="text-white text-uppercase fw-bold mb-4 animate__animated animate__fadeInDown">
                                        Saatnya Berangkat!
                                    </h4>
                                    <h1 class="display-2 text-capitalize text-white mb-4 animate__animated animate__fadeInUp animate__delay-1s">
                                        Naik Travella, Perjalanan Jadi Cerita Indah
                                    </h1>
                                    <p class="mb-5 fs-5 animate__animated animate__fadeInUp animate__delay-2s">
                                        Rindu jalan-jalan tanpa ribet? Travella siap menemani setiap langkah perjalananmu. 
                                        Duduk santai, nikmati perjalanan, dan biarkan kami yang mengurus sisanya.
                                    </p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Slide 4 -->
                        <div class="carousel-item">
                            <img src="{{ asset('asset_customer/img/Hiace_4.jpg')}}" class="img-fluid" alt="Image">
                            <div class="carousel-caption">
                                <div class="p-3" style="max-width: 900px;">
                                    <h4 class="text-white text-uppercase fw-bold mb-4 animate__animated animate__fadeInDown">
                                        Travel Andalan Kamu
                                    </h4>
                                    <h1 class="display-2 text-capitalize text-white mb-4 animate__animated animate__fadeInUp animate__delay-1s">
                                        Berangkat Nyaman, Sampai Tujuan Bahagia
                                    </h1>
                                    <p class="mb-5 fs-5 animate__animated animate__fadeInUp animate__delay-2s">
                                        Mau ke mana pun tujuannya, Travella siap mengantar dengan pelayanan terbaik. 
                                        Yuk, pesan tiketmu sekarang dan rasakan perjalanan tanpa khawatir!
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#carouselId" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon btn bg-primary" aria-hidden="false"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#carouselId" data-bs-slide="next">
                        <span class="carousel-control-next-icon btn bg-primary" aria-hidden="false"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                    
                </div>
                
                <section class="py-5 bg-light">
                    <div class="container">
                        <div class="text-center mb-5">
                            <h6 class="text-primary fw-bold text-uppercase">Layanan Kami</h6>
                            <h2 class="fw-bold display-6">Solusi Perjalanan Dalam Satu Platform</h2>
                            <p class="text-muted mt-2">Kami menghadirkan pengalaman perjalanan yang lebih cepat, lebih aman, dan lebih nyaman.</p>
                        </div>

                        <div class="row g-4">
                            <div class="col-lg-4 col-md-6">
                                <div class="service-card p-4 text-center bg-white shadow-sm rounded-4" style="border-radius: 10px">
                                    <div class="icon-box mb-4">
                                        <i class="fa fa-compass fa-3x text-primary"></i>
                                    </div>
                                    <h5 class="fw-bold mb-3">Kemudahan Pemesanan</h5>
                                    <p class="text-muted">Cukup beberapa klik untuk menemukan perjalanan dengan kebutuhanmu.</p>
                                </div>
                            </div>

                            <div class="col-lg-4 col-md-6">
                                <div class="service-card p-4 text-center bg-white shadow-sm rounded-4" style="border-radius: 10px">
                                    <div class="icon-box mb-4">
                                        <i class="fa fa-lock fa-3x text-primary"></i>
                                    </div>
                                    <h5 class="fw-bold mb-3">Pembayaran Aman</h5>
                                    <p class="text-muted">Transaksi cepat dan aman dengan berbagai metode terpercaya.</p>
                                </div>
                            </div>

                            <div class="col-lg-4 col-md-6">
                                <div class="service-card p-4 text-center bg-white shadow-sm rounded-4" style="border-radius: 10px">
                                    <div class="icon-box mb-4">
                                        <i class="fa fa-headset fa-3x text-primary"></i>
                                    </div>
                                    <h5 class="fw-bold mb-3">Support 24/7</h5>
                                    <p class="text-muted">Tim kami siap membantu kapan saja saat kamu membutuhkan bantuan.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>


                <section class="py-5 bg-white">
                    <div class="container">

                        <div class="text-center mb-5">
                            <h6 class="text-primary fw-bold text-uppercase">Fasilitas Armada</h6>
                            <h2 class="fw-bold">Kenyamanan Dalam Setiap Perjalanan</h2>
                            <p class="text-muted">Standar pelayanan premium untuk pengalaman terbaik Anda.</p>
                        </div>

                        <div class="row g-4">

                            <div class="col-lg-4 col-md-6">
                                <div class="facility-item">
                                    <i class="fa fa-chair" style="background-color: #8aff96b0"></i>
                                    <h6>Reclining Seat</h6>
                                    <p>Kursi ergonomis bisa direbahkan.</p>
                                </div>
                            </div>

                            <div class="col-lg-4 col-md-6">
                                <div class="facility-item">
                                    <i class="fa fa-snowflake" style="background-color: #ff8affb0"></i>
                                    <h6>Full AC</h6>
                                    <p>Suhu dingin merata di kabin.</p>
                                </div>
                            </div>

                            <div class="col-lg-4 col-md-6">
                                <div class="facility-item">
                                    <i class="fa fa-plug" style="background-color: #ea7c7caf"></i>
                                    <h6>USB Charge</h6>
                                    <p>Port charger di setiap kursi.</p>
                                </div>
                            </div>

                            <div class="col-lg-4 col-md-6">
                                <div class="facility-item">
                                    <i class="fa fa-suitcase" style="background-color: #f9ff8aac"></i>
                                    <h6>Bagasi Barang</h6>
                                    <p>Ruang bagasi aman & luas.</p>
                                </div>
                            </div>

                            <div class="col-lg-4 col-md-6">
                                <div class="facility-item">
                                    <i class="fa fa-broom" style="background-color:rgba(255, 195, 117, 0.674);"></i>
                                    <h6>Clean Trip</h6>
                                    <p>Armada bersih & steril.</p>
                                </div>
                            </div>

                            <div class="col-lg-4 col-md-6">
                                <div class="facility-item">
                                    <i class="fa fa-water" style="background-color: rgba(127, 255, 212, 0.696)"></i>
                                    <h6>Free mineral water</h6>
                                    <p>Minum gratis setiap trip.</p>
                                </div>
                            </div>
                            
                        </div>

                    </div>
                </section>


                <section class="py-5 bg-light">
                    <div class="container">
                        <div class="row align-items-center g-5">
                            <div class="col-lg-6">
                                <img src="{{ asset('asset_customer/img/destination-3.jpg') }}" class="img-fluid rounded-4 shadow" alt="">
                            </div>

                            <div class="col-lg-6">
                                <h6 class="text-primary fw-bold text-uppercase">Tentang Kami</h6>
                                <h2 class="fw-bold display-6">Menghubungkanmu Dengan Pengalaman Baru</h2>
                                <p class="text-muted mt-3">Travella adalah platform pemesanan tiket travel antar kota yang menghubungkan
                                    penumpang dengan armada terbaik di Indonesia. Pesan kursimu, bayar online, dan
                                    langsung berangkat tanpa ribet.
                                </p>

                                <div class="mt-4">
                                    <a href="{{ route('customer.about.index') }}" class="btn-clean">
                                        Pelajari Lebih Lanjut →
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
        </div>

        <style>
            .btn-clean {
                display: inline-block;
                padding: 14px 35px;
                border-radius: 50px;
                background-color: rgb(47, 120, 255);
                color: #ffffff;
                font-weight: 600;
                text-decoration: none;
                transition: all .3s ease;
            }

            .btn-clean:hover {
                background: #104390;
                color: #9f9e9e;
                transform: translateY(-3px);
            }
            .facility-item {
                text-align: center;
                padding: 30px 20px;
                border-radius: 15px;
                background: #fff;
                border: 1px solid #e5e7eb;
                box-shadow: 0 10px 20px #13367b59;
                transition: all .3s ease;
            }

            .facility-item i {
                font-size: 28px;
                color: #0d6efd;
                margin-bottom: 15px;
            }

            .facility-item h6 {
                font-weight: 600;
                margin-bottom: 8px;
            }

            .facility-item p {
                font-size: 14px;
                color: #6c757d;
                margin-bottom: 0;
            }

            .facility-item:hover {
                transform: translateY(-6px);
                box-shadow: 0 15px 30px rgba(52, 117, 213, 0.442);
            }

            .facility-item {
                display: flex;
                flex-direction: column;
                align-items: center;
            }

            .facility-item i {
                display: flex;
                align-items: center;
                justify-content: center;

                width: 55px;
                height: 55px;

                color: rgb(40, 92, 226);
                font-size: 22px;
                border-radius: 15px;
                background: #f8f9fa;

                transition: transform .4s ease;
            }

            .facility-item:hover i {
                transform: rotate(15deg) scale(1.1);
                transition: transform .4s cubic-bezier(0.25, 1, 0.5, 1);
            }   

            .service-card i {
                transition: transform .4s ease;
            }

            .service-card:hover i {
                transform: rotate(15deg) scale(1.1);
                transition: transform .4s cubic-bezier(0.25, 1, 0.5, 1);
            }   




            .service-card {
                transition: .3s ease;
                border: 1px solid transparent;
            }
            .service-card:hover {
                transform: translateY(-8px);
                border-color: #0d6efd20;
                box-shadow: 0 10px 25px rgba(0,0,0,0.08);
            }
            .dest-card img {
                transition: .4s ease;
            }
            .dest-card:hover img {
                transform: scale(1.15);
            }
            .dest-overlay {
                position: absolute;
                inset: 0;
                background: linear-gradient(to top, rgba(0,0,0,.7), transparent);
                opacity: 0;
                transition: .3s;
            }
            .dest-card:hover .dest-overlay {
                opacity: 1;
            }
        </style>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const carousel = document.querySelector('#carouselExample'); 

                carousel.addEventListener('slid.bs.carousel', function (e) {
                    const active = e.target.querySelector('.carousel-item.active');
                    const animatedEls = active.querySelectorAll('.animate__animated');

                    animatedEls.forEach(el => {
                    el.classList.remove('animate__fadeInUp','animate__fadeInDown');
                    void el.offsetWidth; // reset animation
                    el.classList.add('animate__fadeInUp');
                    });
                });
            });
        </script>

@endsection