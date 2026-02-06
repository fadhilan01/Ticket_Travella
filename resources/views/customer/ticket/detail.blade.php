@extends('template.layout_customer')

@section('content')
<div class="container mt-5 mb-5">
    <div class="card shadow-lg border-0 rounded-4">
        <div class="card-body">

            <h4 class="fw-bold mb-4 text-center">Detail Pesanan Travel</h4>

            {{-- INFO PERJALANAN --}}
            <div class="row mb-3">
                <div class="col-md-6">
                    <p><strong>Rute</strong><br>
                        {{ $jadwal->rute->kota_asal }} → {{ $jadwal->rute->kota_tujuan }}
                    </p>
                    <p><strong>Tanggal Berangkat</strong><br>
                        {{ \Carbon\Carbon::parse($jadwal->tanggal)->translatedFormat('d M Y') }}
                    </p>
                    <p><strong>Jam Keberangkatan</strong><br>
                        {{ \Carbon\Carbon::createFromFormat('H:i:s', $jadwal->waktu)->format('H.i') }} WIB
                    </p>
                </div>

                <div class="col-md-6">
                    <p><strong>Seat Dipilih</strong><br>
                        @foreach($seats as $s)
                            <span class="badge bg-success me-1">Kursi {{ $s }}</span>
                        @endforeach
                    </p>

<div class="mb-4">

    <p class="fw-bold mb-2">Titik Penjemputan dan Turun</p>

    {{-- TITIK JEMPUT --}}
    <div class="mb-3">
        <p class="fw-semibold text-primary mb-1">
            <i class="bi bi-circle-fill me-2"></i> {{ $jadwal->rute->kota_asal }}
        </p>

        <select id="pickup" name="pickup" class="form-select" onchange="showAlamatPickup(this)" required>
            <option value="">Pilih Titik Jemput</option>
            @foreach($titikJemput as $t)
                <option value="{{ $t->id_titik_jemput_turun }}" data-alamat="{{ $t->alamat }}">
                    {{ $t->nama_titik }}
                </option>
            @endforeach
        </select>

        <small id="alamatPickup" class="text-muted d-block mt-1"></small>
    </div>

    {{-- TITIK TURUN --}}
    <div class="mb-3">
        <p class="fw-semibold text-primary mb-1">
            <i class="bi bi-geo-alt-fill me-2"></i> {{ $jadwal->rute->kota_tujuan }}
        </p>

        <select id="dropoff" name="dropoff" class="form-select" onchange="showAlamatDropoff(this)" required>
            <option value="">Turun di</option>
            @foreach($titikTurun as $t)
                <option value="{{ $t->id_titik_jemput_turun }}" data-alamat="{{ $t->alamat }}">
                    {{ $t->nama_titik }}
                </option>
            @endforeach
        </select>

        <small id="alamatDropoff" class="text-muted d-block mt-1"></small>
    </div>

</div>





                </div>
            </div>

            <hr>

            {{-- DATA PEMESAN --}}
            <h5 class="fw-bold">Data Pemesan</h5>
            <div class="row">
                <div class="col-md-6">
                    <p><strong>Nama Akun Pemesan</strong><br>
                        {{ auth()->user()->name ?? 'Guest' }}
                        <br>
                        <strong>{{ auth()->user()->email ?? 'Guest' }}</strong>
                    </p>
                </div>
                <div class="col-md-6">
                    <p><strong>Nama Penumpang</strong><br>
                        <input type="text" name="nama_penumpang" class="form-control" required>
                    </p>
                </div>
            </div>

            <hr>

            {{-- TOTAL --}}
            <div class="d-flex justify-content-between align-items-center">
                <h5>Total Bayar</h5>
                <h5 class="text-primary fw-bold">
                    Rp {{ number_format($total, 0, ',', '.') }}
                </h5>
            </div>

            <div class="text-center mt-4">
                <form action="#" method="POST">
                    @csrf
                    <input type="hidden" name="jadwal_id" value="{{ $jadwal->id_jadwal }}">
                    <input type="hidden" name="seats" value="{{ implode(',', $seats) }}">
                    <button type="submit" class="btn btn-success px-4 py-2">
                        Konfirmasi & Pesan
                    </button>
                </form>
            </div>

        </div>
    </div>
</div>
<script>
    function showAlamatPickup(select) {
        const alamat = select.options[select.selectedIndex].dataset.alamat || '';
        document.getElementById('alamatPickup').innerText = alamat;
    }

    function showAlamatDropoff(select) {
        const alamat = select.options[select.selectedIndex].dataset.alamat || '';
        document.getElementById('alamatDropoff').innerText = alamat;
    }
</script>
@endsection
