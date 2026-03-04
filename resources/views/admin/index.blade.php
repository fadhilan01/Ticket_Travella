@extends('template.layout_admin')

@section('content')

<style>

.dashboard-container{
    padding: 24px;
}

.dashboard-card{
    background: #fff;
    border-radius: 16px;
    padding: 18px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    transition: 0.25s;
    height: 100%;
}

.dashboard-card:hover{
    transform: translateY(-4px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.08);
}

.stat-icon{
    width:55px;
    height:55px;
    min-width: 60px;
    border-radius:12px;
    display:flex;
    align-items:center;
    justify-content:center;
    color:white;
    font-size:20px;
}

.stat-content{
    margin-left:15px;
    flex:1;
}

.bg-blue{
    background: linear-gradient(135deg,#3b82f6,#2563eb);
}

.bg-green{
    background: linear-gradient(135deg,#10b981,#059669);
}

.bg-orange{
    background: linear-gradient(135deg,#f59e0b,#d97706);
}

.bg-purple{
    background: linear-gradient(135deg,#6366f1,#4f46e5);
}

.bg-red{
    background: linear-gradient(135deg,#ef4444,#dc2626);
}

.stat-number{
    font-size:22px;
    font-weight:700;
    margin-bottom:2px;
}

.stat-label{
    font-size:13px;
    color:#6c757d;
}

.section-card{
    background:#fff;
    border-radius:16px;
    box-shadow:0 4px 12px rgba(0,0,0,0.05);
}

.dashboard-grid{
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
}

/* responsive mobile */
@media(max-width:768px){
    .dashboard-grid{
        grid-template-columns: 1fr;
    }
}
</style>


<div class="dashboard-container">
    <nav class="relative flex flex-wrap items-center justify-between px-0 py-2 mb-6 rounded-2xl shadow-sm">
      <div class="flex items-center justify-between w-full px-4 py-1 flex-wrap">

        <div>
          <ol class="flex flex-wrap pt-1 mr-12 bg-transparent rounded-lg sm:mr-16">
            <li class="text-sm text-white opacity-50">Pages</li>
            <li class="text-sm pl-2 capitalize text-white before:content-['/']">
              Dashboard
            </li>
          </ol>
          <h6 class="mb-0 font-bold text-white capitalize">Dashboard Admin</h6>
        </div>

      </div>
    </nav>

    {{-- STATISTIK --}}
    <div class="dashboard-grid ">

        {{-- USER --}}
        <div class="dashboard-card">
            <div class="flex items-center">

                <div class="stat-icon bg-blue">
                  <i class="bi bi-people-fill"></i>
                </div>

                <div class="stat-content">
                    <div class="stat-number">
                        {{ $totalUser }}
                    </div>
                    <div class="stat-label">
                        Total User
                    </div>
                </div>

            </div>
        </div>

        {{-- RUTE --}}
        <div class="dashboard-card">
            <div class="flex items-center">

                <div class="stat-icon" style="background:linear-gradient(135deg,#6366f1,#4338ca)">
                    <i class="bi bi-signpost-split-fill"></i>
                </div>

                <div class="stat-content">

                    <div class="stat-number">
                        {{ $totalRute }}
                    </div>

                    <div class="stat-label">
                        Total Rute
                    </div>

                </div>

            </div>
        </div>

        {{-- TITIK JEMPUT / TURUN --}}
        <div class="dashboard-card">
            <div class="flex items-center">

                <div class="stat-icon" style="background:linear-gradient(135deg,#14b8a6,#0f766e)">
                    <i class="bi bi-geo-alt-fill"></i>
                </div>

                <div class="stat-content">

                    <div class="stat-number">
                        {{ $totalTitik }}
                    </div>

                    <div class="stat-label">
                        Titik Jemput / Turun
                    </div>

                </div>

            </div>
        </div>

        {{-- JADWAL --}}
        <div class="dashboard-card">
            <div class="flex items-center">

                <div class="stat-icon bg-green">
                    <i class="bi bi-calendar-check-fill"></i>
                </div>

                <div class="stat-content">
                    <div class="stat-number">
                        {{ $totalJadwal }}
                    </div>
                    <div class="stat-label">
                        Total Jadwal
                    </div>
                </div>

            </div>
        </div>


        {{-- KENDARAAN --}}
        <div class="dashboard-card">
            <div class="flex items-center">

                <div class="stat-icon bg-orange">
                    <i class="bi bi-truck-front-fill"></i>
                </div>

                <div class="stat-content">
                    <div class="stat-number">
                        {{ $totalKendaraan }}
                    </div>
                    <div class="stat-label">
                        Total Kendaraan
                    </div>
                </div>

            </div>
        </div>


        {{-- PEMESANAN --}}
        <div class="dashboard-card">
            <div class="flex items-center">

                <div class="stat-icon bg-purple">
                    <i class="bi bi-ticket-perforated-fill"></i>
                </div>

                <div class="stat-content">
                    <div class="stat-number">
                        {{ $totalPemesanan }}
                    </div>
                    <div class="stat-label">
                        Total Pemesanan
                    </div>
                </div>

            </div>
        </div>


        {{-- PENDAPATAN --}}
        <div class="dashboard-card">
            <div class="flex items-center">

                <div class="stat-icon bg-red">
                    <i class="bi bi-cash-stack"></i>
                </div>

                <div class="stat-content">
                    <div class="stat-number">
                        Rp {{ number_format($totalPendapatan,0,',','.') }}
                    </div>
                    <div class="stat-label">
                        Total Pendapatan
                    </div>
                </div>

            </div>
        </div>

    </div>



    {{-- WELCOME --}}
    <div class="section-card mt-4">

        <div class="p-4 text-center">

            <h6 class="fw-bold mb-1">
                Selamat Datang di Sistem Admin Travel
            </h6>

            <small class="text-muted">
                Gunakan menu sidebar untuk mengelola sistem
            </small>

        </div>

    </div>



</div>

@endsection
