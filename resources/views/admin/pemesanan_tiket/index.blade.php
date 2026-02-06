@extends('template.layout_admin')

@section('content')

<style>
  .badge-edit {
    background-color: #f59e0b; 
    color: white;
  }
  .badge-delete {
    background-color: #ef4444; 
    color: white;
  }  
  .badge-balik {
    background-color: #4bd832; 
    color: white;
  }

  .badge-lunas   { background-color: #22c55e; color: white; }
  .badge-pending { background-color: #eab308; color: white; }
  .badge-expired { background-color: #ef4444; color: white; }
  .badge-batal   { background-color: #3b82f6; color: white; }

  .badge-status {
    padding: 4px 10px;
    font-size: 0.75rem;
    font-weight: 600;
    border-radius: 9999px;
    display: inline-block;
    text-transform: capitalize;
  }

</style>

<div class="w-full px-6 py-6 mx-auto">

  <nav class="relative flex flex-wrap items-center justify-between px-0 py-2 mb-6 rounded-2xl shadow-sm">
    <div class="flex items-center justify-between w-full px-4 py-1 flex-wrap">

      <div>
        <ol class="flex flex-wrap pt-1 mr-12 bg-transparent rounded-lg sm:mr-16">
          <li class="text-sm text-white opacity-50">Pages</li>
          <li class="text-sm pl-2 capitalize text-white before:content-['/']">
            Data Pemesanan Tiket
          </li>
        </ol>
        <h6 class="mb-0 font-bold text-white capitalize">Data Pemesanan Tiket</h6>
      </div>

      <div class="flex items-center mt-2 sm:mt-0">
        <div class="relative w-56 md:w-64">
          <span class="absolute inset-y-0 left-0 flex items-center justify-center w-10 text-slate-400 pointer-events-none">
            <i class="fas fa-search"></i>
          </span>
          <input type="text"
                 id="searchPemesananTiket"
                 class="w-full pl-12 pr-3 py-2 text-sm border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500"
                 placeholder="Cari Data...">
        </div>
      </div>

    </div>
  </nav>

  <div class="relative flex flex-col bg-white shadow-soft-xl rounded-2xl">

    <div class="p-6 pb-0 mb-0 bg-white rounded-t-2xl border-b">
      <div class="flex items-center justify-between">
        <h6 class="mb-0">Data Pemesanan Tiket</h6>
        <a href="{{ url('/pemesanan_tiket/create') }}" class="inline-block px-4 py-2 text-xs font-bold text-white uppercase rounded-lg bg-blue-500 hover:bg-blue-600">
          + Tambah Data
        </a>
      </div>
    </div>

    <div class="flex-auto p-6 px-0 pt-0 pb-2">
      <div class="overflow-x-auto">
        <table class="items-center w-full mb-0 align-top text-slate-500">
          <thead>
            <tr>
              <th class="px-6 py-3 text-xs font-semibold text-left uppercase text-slate-400">#</th>
              {{-- dari user --}}
              <th class="px-6 py-3 text-xs font-semibold text-left uppercase text-slate-400">Nama Pengguna</th>
              <th class="px-6 py-3 text-xs font-semibold text-left uppercase text-slate-400">Email Pengguna</th>
              
              {{-- dari jadwal --}}
              <th class="px-6 py-3 text-xs font-semibold text-left uppercase text-slate-400">Tiket</th>

              {{-- dari titik jemput --}}
              <th class="px-6 py-3 text-xs font-semibold text-left uppercase text-slate-400">Nama Titik Jemput & Turun</th>

              <th class="px-6 py-3 text-xs font-semibold text-left uppercase text-slate-400">Nama Penumpang</th>
              <th class="px-6 py-3 text-xs font-semibold text-left uppercase text-slate-400">Jumlah Tiket Di Pesan</th>
              <th class="px-6 py-3 text-xs font-semibold text-left uppercase text-slate-400">Nomor Kursi Di Pilih</th>
              <th class="px-6 py-3 text-xs font-semibold text-left uppercase text-slate-400">Kode Booking</th>
              <th class="px-6 py-3 text-xs font-semibold text-left uppercase text-slate-400">Total Harga</th>
              <th class="px-6 py-3 text-xs font-semibold text-left uppercase text-slate-400">Status</th>

              <th class="px-6 py-3 text-xs font-semibold text-center uppercase text-slate-400">Aksi</th>
            </tr>
          </thead>
          <tbody id="kendaraanTableBody">
            @forelse ($pemesanan_tiket as $data)
            <tr class="border-b">
                <td class="px-6 py-3 text-sm">{{ $loop->iteration }}</td>

                {{-- User --}}
                <td class="px-6 py-3 text-sm font-semibold text-slate-700">{{ $data->user->name }}</td>
                <td class="px-6 py-3 text-sm font-semibold text-slate-700">{{ $data->user->email }}</td>

                {{-- Tiket --}}
                <td class="px-6 py-3 text-sm font-semibold text-slate-700">
                    <div class="flex flex-col gap-1">
                        <span class="px-2 py-1 text-xs font-semibold text-white bg-blue-500 rounded-full text-center">
                        {{ $data->jadwal->rute->kota_asal }} → {{ $data->jadwal->rute->kota_tujuan }}
                        </span>
                        <span class="px-2 py-1 text-xs font-semibold text-white bg-green-500 rounded-full text-center">
                        {{ \Carbon\Carbon::parse($data->jadwal->tanggal)->format('d M Y') }} {{ $data->jadwal->waktu }}
                        </span>
                        <span class="px-2 py-1 text-xs font-semibold text-white bg-purple-500 rounded-full text-center">
                        Rp {{ number_format($data->total_harga,0,',','.') }}
                        </span>
                        <span class="px-2 py-1 text-xs font-semibold text-white bg-orange-500 rounded-full text-center">
                        {{ $data->jadwal->kendaraan->nama_kendaraan }}
                        </span>
                    </div>
                </td>

                {{-- Titik Jemput --}}
                <td class="px-6 py-3 text-sm font-semibold text-slate-700">{{ $data->titikJemput->nama_titik }} - {{ $data->titikJemput->alamat }}</td>

                {{-- Tiket --}}
                <td class="px-6 py-3 text-sm font-semibold text-slate-700">{{ $data->nama_penumpang }}</td>
                <td class="px-6 py-3 text-sm">{{ $data->jumlah_tiket_dipesan }}</td>
                <td class="px-6 py-3 text-sm">{{ $data->nomor_kursi_dipilih }}</td>
                <td class="px-6 py-3 text-sm">{{ $data->kode_booking }}</td>
                <td class="px-6 py-3 text-sm font-semibold text-slate-700">Rp {{ number_format($data->total_harga,0,',','.') }}</td>
                <td class="px-6 py-3 text-sm">
                  <span class="badge-status badge-{{ strtolower($data->status) }}">
                    {{ ucfirst($data->status) }}
                  </span>
                </td>


                {{-- Aksi --}}
                <td class="text-center">
                    <a href="{{ url('/pemesanan_tiket/edit/'.$data->id_pemesanan_tiket) }}" class="badge-edit px-3 py-1 rounded-lg">Edit</a>
                    <a href="{{ url('/pemesanan_tiket/destroy/'.$data->id_pemesanan_tiket) }}" class="badge-delete px-3 py-1 rounded-lg"
                    onclick="return confirm('Yakin hapus data?')">Hapus</a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="13" class="text-center text-slate-400">Data kosong</td>
            </tr>
            @endforelse

        </tbody>

        </table>
      </div>
    </div>

  </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchPemesananTiket');
    const tableBody = document.getElementById('kendaraanTableBody');
    const rows = tableBody.getElementsByTagName('tr');

    searchInput.addEventListener('input', function() {
        const query = this.value.toLowerCase();

        Array.from(rows).forEach(row => {
            const nama_kendaraan = row.cells[1].textContent.toLowerCase();
            const jumlah_kursi = row.cells[2].textContent.toLowerCase();
            const harga = row.cells[3].textContent.toLowerCase(); // kolom harga sekarang benar

            if (nama_kendaraan.includes(query) || jumlah_kursi.includes(query) || harga.includes(query)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });
});
</script>


@endsection
