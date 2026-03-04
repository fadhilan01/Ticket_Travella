<!--

=========================================================
* Argon Dashboard 2 Tailwind - v1.0.1
=========================================================

* Product Page: https://www.creative-tim.com/product/argon-dashboard-tailwind
* Copyright 2022 Creative Tim (https://www.creative-tim.com)

* Coded by www.creative-tim.com

=========================================================

* The above copyright notice and this permission notice shall be included in all copies or substantial portions of the Software.
-->
<!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('assets_admin/img/apple-icon.png') }}" />
    <link rel="icon" type="image/png" href="{{ asset('assets_admin/img/frrl.ico') }}" />
    <title>Tampilan ADmin</title>
    <!--     Fonts and icons     -->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet" />
    <!-- Font Awesome Icons -->
    <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
    <!-- Nucleo Icons -->
    <link href="{{ asset('assets_admin/css/nucleo-icons.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets_admin/css/nucleo-svg.css') }}" rel="stylesheet" />
    <!-- Popper -->
    <script src="https://unpkg.com/@popperjs/core@2"></script>
    <!-- Main Styling -->
    <link href="{{ asset('assets_admin/css/argon-dashboard-tailwind.css?v=1.0.1') }}" rel="stylesheet" />



    {{-- //tambahan --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  </head>

  <body class="m-0 font-sans text-base antialiased font-normal dark:bg-slate-900 leading-default bg-gray-50 text-slate-500">
    <div class="absolute w-full bg-blue-500 dark:hidden min-h-75"></div>
    <!-- sidenav  -->
    <aside class="fixed inset-y-0 flex-wrap items-center justify-between block w-full p-0 my-4 overflow-y-auto antialiased transition-transform duration-200 -translate-x-full bg-white border-0 shadow-xl dark:shadow-none dark:bg-slate-850 max-w-64 ease-nav-brand z-990 xl:ml-6 rounded-2xl xl:left-0 xl:translate-x-0" aria-expanded="false">
      <div class="h-19">
        <i class="absolute top-0 right-0 p-4 opacity-50 cursor-pointer fas fa-times dark:text-white text-slate-400 xl:hidden" sidenav-close></i>
        <a class="block px-8 py-6 m-0 text-sm whitespace-nowrap dark:text-white text-slate-700" target="_blank">
          <img src="{{ asset('asset_customer/img/logo_travel.png') }}" class="inline h-full max-w-full transition-all duration-200 dark:hidden ease-nav-brand max-h-8" style="border-radius: 20px;" alt="main_logo" />
          <img src="{{ asset('asset_customer/img/logo_travel.png') }}" class="hidden h-full max-w-full transition-all duration-200 dark:inline ease-nav-brand max-h-8" style="border-radius: 20px;" alt="main_logo" />
          <span class="ml-1 font-semibold transition-all duration-200 ease-nav-brand">Admin Ticket Travel</span>
        </a>
      </div>

      <hr class="h-px mt-0 bg-transparent bg-gradient-to-r from-transparent via-black/40 to-transparent dark:bg-gradient-to-r dark:from-transparent dark:via-white dark:to-transparent" />

      <div class="items-center block w-auto max-h-screen overflow-auto h-100 grow basis-full">
        <ul class="flex flex-col pl-0 mb-0">
          <li class="mt-0.5 w-full">
            <a class="py-2.7 bg-blue-500/13 dark:text-white dark:opacity-80 text-sm ease-nav-brand my-0 mx-2 flex items-center whitespace-nowrap rounded-lg px-4 font-semibold text-slate-700 transition-colors" href="{{ url('/dashboard') }}">
              <div class="mr-2 flex h-8 w-8 items-center justify-center rounded-lg bg-center stroke-0 text-center xl:p-2.5">
                <i class="relative top-0 text-sm leading-normal text-blue-500 ni ni-tv-2"></i>
              </div>
              <span class="ml-1 duration-300 opacity-100 pointer-events-none ease">Dashboard</span>
            </a>
          </li>

          <li class="mt-0.5 w-full">
            <a href="{{ url('/user') }}"
            class="py-2.7 text-sm ease-nav-brand my-0 mx-2 flex items-center whitespace-nowrap px-4 transition-colors rounded-lg
            hover:bg-blue-500/10 hover:text-blue-500
            {{ request()->is('user*') ? 'bg-blue-500/13 text-blue-500 font-semibold' : 'text-slate-700 dark:text-white dark:opacity-80' }}">
              <div class="mr-2 flex h-8 w-8 items-center justify-center rounded-lg bg-center stroke-0 text-center xl:p-2.5">
                <i class="relative top-0 text-sm leading-normal text-amber-500 ni ni-single-02"></i>
              </div>
              <span class="ml-1 duration-300 opacity-100 pointer-events-none ease">User</span>
            </a>
          </li>

          <li class="mt-0.5 w-full">
            <a href="{{ url('/rute') }}"
              class="py-2.7 text-sm ease-nav-brand my-0 mx-2 flex items-center whitespace-nowrap px-4 transition-colors rounded-lg
              hover:bg-blue-500/10 hover:text-blue-500
              {{ request()->is('rute*') ? 'bg-blue-500/13 text-blue-500 font-semibold' : 'text-slate-700 dark:text-white dark:opacity-80' }}">
              <div class="mr-2 flex h-8 w-8 items-center justify-center rounded-lg bg-center stroke-0 text-center xl:p-2.5">
                <i class="relative top-0 text-sm leading-normal text-orange-500 ni ni-map-big"></i>
              </div>
              <span class="ml-1 duration-300 opacity-100 pointer-events-none ease">Rute</span>
            </a>
          </li>

          <li class="mt-0.5 w-full">
          <a href="{{ url('/kendaraan') }}"
            class="py-2.7 text-sm ease-nav-brand my-0 mx-2 flex items-center whitespace-nowrap px-4 transition-colors rounded-lg
            hover:bg-blue-500/10 hover:text-blue-500
            {{ request()->is('kendaraan*') ? 'bg-blue-500/13 text-blue-500 font-semibold' : 'text-slate-700 dark:text-white dark:opacity-80' }}">
              <div class="mr-2 flex h-8 w-8 items-center justify-center rounded-lg bg-center stroke-0 text-center xl:p-2.5">
                <i style="color: #10B981;" class="relative top-0 text-sm leading-normal ni ni-bus-front-12"></i>
              </div>
              <span class="ml-1 duration-300 opacity-100 pointer-events-none ease">Kendaraan</span>
            </a>
          </li>

          <li class="mt-0.5 w-full">
            <a href="{{ url('/jadwal') }}"
              class="py-2.7 text-sm ease-nav-brand my-0 mx-2 flex items-center whitespace-nowrap px-4 transition-colors rounded-lg
              hover:bg-blue-500/10 hover:text-blue-500
              {{ request()->is('jadwal*') ? 'bg-blue-500/13 text-blue-500 font-semibold' : 'text-slate-700 dark:text-white dark:opacity-80' }}">
              <div class="mr-2 flex h-8 w-8 items-center justify-center rounded-lg bg-center stroke-0 text-center xl:p-2.5">
                <i style="color: #e2cc24;" class="relative top-0 text-sm leading-normal text-amber-500 ni ni-calendar-grid-58"></i>
              </div>
              <span class="ml-1 duration-300 opacity-100 pointer-events-none ease">Jadwal</span>
            </a>
          </li>
          
          <li class="mt-0.5 w-full">
            <a href="{{ url('/titik_jemput_turun') }}"
              class="py-2.7 text-sm ease-nav-brand my-0 mx-2 flex items-center whitespace-nowrap px-4 transition-colors rounded-lg
              hover:bg-blue-500/10 hover:text-blue-500
              {{ request()->is('titik_jemput_turun*') ? 'bg-blue-500/13 text-blue-500 font-semibold' : 'text-slate-700 dark:text-white dark:opacity-80' }}">
              <div class="mr-2 flex h-8 w-8 items-center justify-center rounded-lg bg-center stroke-0 text-center xl:p-2.5">
                <i style="color: #249ce2;" class="relative top-0 text-sm leading-normal text-amber-500 ni ni-pin-3"></i>
              </div>
              <span class="ml-1 duration-300 opacity-100 pointer-events-none ease">Titik Jemput Turun</span>
            </a>
          </li>

          <li class="mt-0.5 w-full">
            <a href="{{ url('/pemesanan_tiket') }}"
              class="py-2.7 text-sm ease-nav-brand my-0 mx-2 flex items-center whitespace-nowrap px-4 transition-colors rounded-lg
              hover:bg-blue-500/10 hover:text-blue-500
              {{ request()->is('pemesanan_tiket*') ? 'bg-blue-500/13 text-blue-500 font-semibold' : 'text-slate-700 dark:text-white dark:opacity-80' }}">
              <div class="mr-2 flex h-8 w-8 items-center justify-center rounded-lg bg-center stroke-0 text-center xl:p-2.5">
                <i style="color: #ec4cac;" class="relative top-0 text-sm leading-normal text-amber-500 ni ni-app"></i>
              </div>
              <span class="ml-1 duration-300 opacity-100 pointer-events-none ease">Data Pemesanan</span>
            </a>
          </li>

          <li class="mt-0.5 w-full">
              <a href="{{ route('laporan.index') }}"
                  class="py-2.7 text-sm ease-nav-brand my-0 mx-2 flex items-center whitespace-nowrap px-4 transition-colors rounded-lg
                  hover:bg-blue-500/10 hover:text-blue-500
                  {{ request()->routeIs('laporan.index') ? 'bg-blue-500/13 text-blue-500 font-semibold' : 'text-slate-700 dark:text-white dark:opacity-80' }}">

                  <div class="mr-2 flex h-8 w-8 items-center justify-center rounded-lg">
                      <i class="bi bi-file-bar-graph"></i>
                  </div>

                  <span class="ml-1">
                      Laporan Tiket Bulanan
                  </span>

              </a>
          </li>



















          @auth
          <li class="mt-0.5 w-full">
              <a href="#" onclick="logoutConfirm(event)"
                class="py-2.7 text-sm ease-nav-brand my-0 mx-2 flex items-center whitespace-nowrap px-4 transition-colors rounded-lg hover:bg-red-500/10">
                  <div class="mr-2 flex h-8 w-8 items-center justify-center rounded-lg bg-center stroke-0 text-center xl:p-2.5">
                      <i class="relative top-0 text-sm leading-normal text-red-500 ni ni-button-power"></i>
                  </div>
                  <span class="ml-1 duration-300 opacity-100 pointer-events-none ease">Logout</span>
              </a>

              <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                  @csrf
              </form>
          </li>
          @endauth
          <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
          <script>
            function logoutConfirm(event) {
                event.preventDefault();

                Swal.fire({
                    title: 'Keluar dari aplikasi?',
                    text: "Pastikan Anda telah menyimpan semua data sebelum keluar.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, keluar!',
                    cancelButtonText: 'Batal',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        document.getElementById('logout-form').submit();
                    }
                });
            }
          </script>

          <style>
            /* Tombol Confirm */
            .swal2-confirm {
                background-color: #e3342f !important;
                color: #ffffff !important;
                border: none !important;
                padding: 8px 16px !important;
                border-radius: 8px !important;
            }

            /* Tombol Cancel */
            .swal2-cancel {
                background-color: #6c757d !important;
                color: #ffffff !important;
                border: none !important;
                padding: 8px 16px !important;
                border-radius: 8px !important;
            }

            /* Hover effect */
            .swal2-confirm:hover {
                background-color: #cc1f1a !important;
            }

            .swal2-cancel:hover {
                background-color: #5a6268 !important;
            }
          </style>






        </ul>
      </div>

      <!-- <div class="mx-4">
        <p class="invisible hidden text-gray-800 text-red-500 text-red-600 text-blue-500 bg-gray-500/30 bg-cyan-500/30 bg-emerald-500/30 bg-orange-500/30 bg-red-500/30 after:bg-gradient-to-tl after:from-zinc-800 after:to-zinc-700 dark:bg-gradient-to-tl dark:from-slate-750 dark:to-gray-850 after:from-blue-700 after:to-cyan-500 after:from-orange-500 after:to-yellow-500 after:from-green-600 after:to-lime-400 after:from-red-600 after:to-orange-600 after:from-slate-600 after:to-slate-300 text-emerald-500 text-cyan-500 text-slate-400"></p>
        <div class="relative flex flex-col min-w-0 break-words bg-transparent border-0 shadow-none rounded-2xl bg-clip-border" sidenav-card>
          <img class="w-1/2 mx-auto" src="{{ asset('assets_admin/img/illustrations/icon-documentation.svg') }}" alt="sidebar illustrations" />
          <div class="flex-auto w-full p-4 pt-0 text-center">
            <div class="transition-all duration-200 ease-nav-brand">
              <h6 class="mb-0 dark:text-white text-slate-700">Need help?</h6>
              <p class="mb-0 text-xs font-semibold leading-tight dark:text-white dark:opacity-60">Please check our docs</p>
            </div>
          </div>
        </div>
        <a href="https://www.creative-tim.com/learning-lab/tailwind/html/quick-start/argon-dashboard/" target="_blank" class="inline-block w-full px-8 py-2 mb-4 text-xs font-bold leading-normal text-center text-white capitalize transition-all ease-in rounded-lg shadow-md bg-slate-700 bg-150 hover:shadow-xs hover:-translate-y-px">Documentation</a>
       
        <a class="inline-block w-full px-8 py-2 text-xs font-bold leading-normal text-center text-white align-middle transition-all ease-in bg-blue-500 border-0 rounded-lg shadow-md select-none bg-150 bg-x-25 hover:shadow-xs hover:-translate-y-px" href="https://www.creative-tim.com/product/argon-dashboard-pro-tailwind?ref=sidebarfree" target="_blank">Upgrade to pro</a>
      </div> -->
    </aside>

    <!-- end sidenav -->


  <main class="relative h-full max-h-screen transition-all duration-200 ease-nav-brand xl:ml-68 rounded-xl">
      @yield('content')
  </main>



  </body>
  <!-- plugin for charts  -->
  <script src="{{ asset('assets_admin/js/plugins/chartjs.min.js') }}" async></script>
  <!-- plugin for scrollbar  -->
  <script src="{{ asset('assets_admin/js/plugins/perfect-scrollbar.min.js') }}" async></script>
  <!-- main script file  -->
  <script src="{{ asset('assets_admin/js/argon-dashboard-tailwind.js?v=1.0.1') }}" async></script>
</html>
