
<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="utf-8">
        <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('apple-icon.png') }}" />
        <link rel="icon" type="image/png" href="{{ asset('logo_travel.png') }}" />
        <title>Travella Tiket</title>
        <meta content="width=device-width, initial-scale=1.0" name="viewport">
        <meta content="" name="keywords">
        <meta content="" name="description">

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Jost:wght@500;600&family=Roboto&display=swap" rel="stylesheet"> 

        <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css"/>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

        <link href="{{ asset('asset_customer/lib/owlcarousel/assets/owl.carousel.min.css')}}" rel="stylesheet">
        <link href="{{ asset('asset_customer/lib/lightbox/css/lightbox.min.css')}}" rel="stylesheet">

        <link href="{{ asset('asset_customer/css/bootstrap.min.css')}}" rel="stylesheet">
        <link href="{{ asset('asset_customer/css/style.css')}}" rel="stylesheet">


        
        <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700;800&display=swap" rel="stylesheet">

        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;900&display=swap" rel="stylesheet">

        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

        <!-- Toast Notification -->
       <div id="toastContainer" class="toast-container-custom"></div>
        
       <!-- SweetAlert2 CSS & JS -->
        <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    </head>

    <body>

        <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
            <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
                <span class="sr-only">Loading...</span>
            </div>
        </div>
        
        <div class="container-fluid bg-primary px-5 d-none d-lg-block">
            <div class="row gx-0">
                <div class="col-lg-8 text-center text-lg-start mb-2 mb-lg-0">
                    <div class="d-inline-flex align-items-center" style="height: 45px;">
                        <a class="btn btn-sm btn-outline-light btn-sm-square rounded-circle me-2" href=""><i class="fab fa-twitter fw-normal"></i></a>
                        <a class="btn btn-sm btn-outline-light btn-sm-square rounded-circle me-2" href=""><i class="fab fa-facebook-f fw-normal"></i></a>
                        <a class="btn btn-sm btn-outline-light btn-sm-square rounded-circle me-2" href=""><i class="fab fa-linkedin-in fw-normal"></i></a>
                        <a class="btn btn-sm btn-outline-light btn-sm-square rounded-circle me-2" href="https://www.instagram.com/farrel_fadh?igsh=MTh4NGtxb3B3MzByOQ=="><i class="fab fa-instagram fw-normal"></i></a>
                        <a class="btn btn-sm btn-outline-light btn-sm-square rounded-circle" href=""><i class="fab fa-youtube fw-normal"></i></a>
                    </div>
                </div>
                <div class="col-lg-4 text-center text-lg-end">
                    <div class="d-inline-flex align-items-center gap-2" style="height: 45px;">

                        <!-- LOGIN (guest) -->
                        @guest
                            <a href="{{ route('login') }}" 
                            class="btn btn-outline-light btn-sm d-flex align-items-center gap-1">
                                <i class="bi bi-box-arrow-in-right"></i>
                                <span>Login</span>
                            </a>
                        @endguest

                        <!-- Pusat Akun (user login) -->
                        @auth
                            <a href="{{ route('customer.account') }}" 
                            class="btn btn-outline-light btn-sm d-flex align-items-center gap-1">
                                <i class="fas fa-user-alt"></i>
                                <span>Pusat Akun</span>
                            </a>
                        @endauth

                        <!-- My Dashboard Dropdown -->
                        <div class="dropdown">
                            <a href="#" class="btn btn-outline-light btn-sm dropdown-toggle d-flex align-items-center gap-1" 
                            data-bs-toggle="dropdown">
                                <i class="fa fa-home"></i>
                                <span>My Dashboard</span>
                            </a>
                            <div class="dropdown-menu dropdown-menu-end rounded">
                                <a href="#" class="dropdown-item"><i class="fas fa-user-alt me-2"></i> My Profile</a>
                                <a href="#" class="dropdown-item"><i class="fas fa-comment-alt me-2"></i> Inbox</a>
                                <a href="#" class="dropdown-item"><i class="fas fa-bell me-2"></i> Notifications</a>
                                <a href="#" class="dropdown-item"><i class="fas fa-cog me-2"></i> Account Settings</a>
                               
                            </div>
                        </div>

                    </div>

                </div>
            </div>
        </div>

        <div class="container-fluid position-relative p-0">
            <nav class="navbar navbar-expand-lg navbar-light px-4 px-lg-5 py-3 py-lg-0">
                <a href="" class="navbar-brand p-0">
                    <h1 class="m-0 d-flex align-items-center">
                        <img src="{{ asset('asset_customer/img/frrl.ico') }}" 
                        alt="Logo"
                        style="height:700px; width:auto; border-radius:50%; object-fit:cover; margin-right:8px; ">
                        Travella
                    </h1>
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                    <span class="fa fa-bars"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarCollapse">
                    <div class="navbar-nav ms-auto py-0">
                        <a href="{{ route('customer.home.index') }}" class="nav-item nav-link ">Home</a>
                       <a href="{{ route('customer.ticket.index') }}" class="nav-item nav-link">Tiket Travel</a>
                        <a href="{{ route('customer.outlet.index') }}" class="nav-item nav-link">Outlet Shuttle</a>
                        <a href="{{ route('customer.about.index') }}" class="nav-item nav-link">About</a>
                        <a href="{{ route('customer.contact.index') }}" class="nav-item nav-link">Contact</a>
                    </div>
                </div>
            </nav>

        </div>



        <div class="w-100 p-0 m-0">
            @yield('content')
        </div>


        <footer class="footer-travella">
            <div class="container py-5">
                <div class="row gy-5">
                    <div class="col-lg-4 col-md-6">
                        <div class="d-flex align-items-center mb-3">
                            <div class="rounded-circle overflow-hidden me-2 logo-hover" 
                                style="width:45px; height:45px; background-color: rgba(255,255,255,0.25);">
                                <img src="{{ asset('asset_customer/img/frrl.ico') }}" alt="Frrl Logo" 
                                    style="width:100%; height:100%; object-fit:cover;">
                            </div>

                            <h3 class="fw-bold text-white m-0" style="letter-spacing: 1px;">Travella</h3>
                        </div>

                        <p class="text-light opacity-75 mb-3" style="max-width: 340px;">
                            Temukan dunia bersama <strong>Travella</strong> — mitra perjalanan terpercaya untuk pengalaman terbaik Anda.
                        </p>
                        <a href="{{ route('customer.home.index') }}" class="btn btn-outline-light btn-sm rounded-pill px-4 py-2">
                            Jelajahi Sekarang
                        </a>
                    </div>

                    <div class="col-lg-2 col-md-6">
                        <h6 class="fw-semibold text-uppercase text-white mb-3 position-relative footer-heading">Navigasi</h6>
                        <ul class="list-unstyled">
                            <li><a href="{{ route('customer.home.index') }}" class="footer-link">Beranda</a></li>
                            <li><a href="#" class="footer-link">Tiket Travel</a></li>
                            <li><a href="#" class="footer-link">Tentang Kami</a></li>
                            <li><a href="#" class="footer-link">Kontak</a></li>
                        </ul>
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <h6 class="fw-semibold text-uppercase text-white mb-3 position-relative footer-heading">Layanan Kami</h6>
                        <ul class="list-unstyled text-light">
                            <li><i class="bi bi-check2-circle text-success me-2"></i>Private Travel</li>
                            <li><i class="bi bi-check2-circle text-success me-2"></i>Custom Travel</li>
                            <li><i class="bi bi-check2-circle text-success me-2"></i>Corporate Travel</li>
                            <li><i class="bi bi-check2-circle text-success me-2"></i>Event & Outbound</li>
                        </ul>
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <h6 class="fw-semibold text-uppercase text-white mb-3 position-relative footer-heading">Hubungi Kami</h6>
                        <ul class="list-unstyled text-light small mb-3">
                            <li class="mb-2"><i class="bi bi-telephone-fill me-2 text-info"></i>+62 812 3555 7999</li>
                            <li class="mb-2"><i class="bi bi-envelope-fill me-2 text-info"></i>Travella@gmail.com</li>
                            <li><i class="bi bi-geo-alt-fill me-2 text-info"></i>Jl. Karangsari No. 01, Pati</li>
                        </ul>
                        <div class="d-flex gap-3">
                            <a href="#" class="social-link"><i class="bi bi-facebook"></i></a>
                            <a href="#" class="social-link"><i class="bi bi-instagram"></i></a>
                            <a href="#" class="social-link"><i class="bi bi-tiktok"></i></a>
                            <a href="#" class="social-link"><i class="bi bi-youtube"></i></a>
                        </div>
                    </div>
                </div>

                <hr class="mt-5 mb-3 border-light opacity-25">

                <div class="text-center text-light small mt-4 pt-3" style="letter-spacing:.5px;">
                    © {{ date('Y') }} <strong>Travella</strong> • All Rights Reserved. 
                    Designed By <a class="text-white fw-bold" href="https://htmlcodex.com">Farreel F.</a> • 
                    Distributed By <a class="text-white fw-bold" href="https://themewagon.com">ThemeWagon</a>
                </div>
 
            </div>
        </footer>

        <style>
            .footer-travella {
                background: radial-gradient(circle at top left, #1c3b8280 0%, #0d1b4c 80%);
                color: #ffffff;
                position: relative;
                overflow: hidden;
            }

            .footer-travella::before {
                content: "";
                position: absolute;
                top: -50%;
                left: -50%;
                width: 200%;
                height: 200%;
                background: url("{{ asset('asset_customer/img/bckgnd.jpg') }}");
                opacity: 0.08;
                transform: rotate(15deg);
                pointer-events: none; 
            }

            .footer-travella .footer-heading::after {
                content: "";
                position: absolute;
                bottom: -6px;
                left: 0;
                width: 45px;
                height: 3px;
                background-color: #0dcaf0;
                border-radius: 2px;
            }

            .footer-travella .footer-link {
                display: inline-block;
                color: rgba(255,255,255,0.85);
                text-decoration: none;
                transition: all 0.3s ease;
                padding: 3px 0;
            }

            .footer-travella .footer-link:hover {
                color: #0dcaf0;
                padding-left: 6px;
            }

            .footer-travella .social-link {
                color: #ffffff;
                font-size: 1.4rem;
                transition: all 0.3s ease;
            }
            .footer-travella .social-link:hover {
                color: #0dcaf0;
                transform: scale(1.25) rotate(5deg);
            }

            .footer-travella hr {
                border-color: rgba(255,255,255,0.2);
            }

            .logo-hover {
                transition: transform 0.3s ease, box-shadow 0.3s ease;
                cursor: pointer;
            }

            .logo-hover:hover {
                transform: scale(1.2);
                box-shadow: 0 0 15px rgba(13, 202, 240, 0.6);
            }

            @media (max-width: 768px) {
                .footer-travella {
                    text-align: center;
                }
                .footer-travella .social-link {
                    font-size: 1.6rem;
                }
            }
        </style>


        <a href="#" class="btn btn-primary btn-primary-outline-0 btn-md-square back-to-top"><i class="fa fa-arrow-up"></i></a>   

        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
        <script src="{{ asset('asset_customer/lib/easing/easing.min.js')}}"></script>
        <script src="{{ asset('asset_customer/lib/waypoints/waypoints.min.js')}}"></script>
        <script src="{{ asset('asset_customer/lib/owlcarousel/owl.carousel.min.js')}}"></script>
        <script src="{{ asset('asset_customer/lib/lightbox/js/lightbox.min.js')}}"></script>
        

        <script src="{{ asset('asset_customer/js/main.js')}}"></script>
    </body>

</html>
