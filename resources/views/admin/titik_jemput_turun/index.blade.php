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
</style>

<div class="w-full px-6 py-6 mx-auto">

  {{-- NAVBAR --}}
  <nav class="relative flex flex-wrap items-center justify-between px-0 py-2 mb-6 rounded-2xl shadow-sm">
    <div class="flex items-center justify-between w-full px-4 py-1 flex-wrap">

      <div>
        <ol class="flex flex-wrap pt-1 mr-12 bg-transparent rounded-lg sm:mr-16">
          <li class="text-sm text-white opacity-50">Pages</li>
          <li class="text-sm pl-2 capitalize text-white before:content-['/']">
            Titik Jemput Turun
          </li>
        </ol>
        <h6 class="mb-0 font-bold text-white capitalize">Manajemen Titik Jemput Turun</h6>
      </div>
      
      <div class="flex items-center gap-3 mt-2 sm:mt-0">

            <select id="filterKota"
                   style="margin-right:10px; height:40px;" class="px-3 py-2 text-sm border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="">Semua Kota</option>
                @foreach($rute as $r)
                <option value="{{ $r->kota_asal }}">{{ $r->kota_asal }}</option>
                @endforeach
            </select>

            <div class="relative w-56 md:w-64">
                <span class="absolute inset-y-0 left-0 flex items-center justify-center w-10 text-slate-400 pointer-events-none">
                <i class="fas fa-search"></i>
                </span>
                <input type="text"
                    id="searchTitikJemputTurun"
                    class="w-full pl-12 pr-3 py-2 text-sm border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500"
                    placeholder="Cari Titik Jemput Turun...">
            </div>
      </div>
    </div>
  </nav>

  <div class="relative flex flex-col bg-white shadow-soft-xl rounded-2xl">

    <div class="p-6 pb-0 mb-0 bg-white rounded-t-2xl border-b">
      <div class="flex items-center justify-between">
        <h6 class="mb-0">Data Titik Jemput Turun</h6>
        <a href="{{ url('/titik_jemput_turun/create') }}" class="inline-block px-4 py-2 text-xs font-bold text-white uppercase rounded-lg bg-blue-500 hover:bg-blue-600">
          + Tambah Titik Jemput Terun
        </a>
      </div>
    </div>

    <div class="flex-auto p-6 px-0 pt-0 pb-2">
      <div class="overflow-x-auto">
        <table class="items-center w-full mb-0 align-top text-slate-500">
          <thead>
            <tr>
              <th class="px-6 py-3 text-xs font-semibold text-left uppercase text-slate-400">#</th>
              <th class="px-6 py-3 text-xs font-semibold text-left uppercase text-slate-400 text-center">Kota</th>
              <th class="px-6 py-3 text-xs font-semibold text-left uppercase text-slate-400 text-center">Nama Titik </th>
              <th class="px-6 py-3 text-xs font-semibold text-left uppercase text-slate-400 text-center">Alamat</th>
              <th class="px-6 py-3 text-xs font-semibold text-center uppercase text-slate-400">Aksi</th>
            </tr>
          </thead>
          <tbody id="titikjemputturunTableBody">
            @forelse ($titik_jemput_turun as $data)
            <tr class="border-b">
                <td class="px-6 py-3 text-sm">{{ $loop->iteration }}</td>
                <td class="px-6 py-3 text-sm font-semibold text-slate-700 text-center">
                    {{ $data->rute->kota_asal }}
                </td>
                <td class="px-6 py-3 text-sm font-semibold text-slate-700">{{ $data->nama_titik }}</td>
                <td class="px-6 py-3 text-sm font-semibold text-slate-700">{{ $data->alamat }}</td>

                {{-- Aksi --}}
                <td class="px-6 py-3 text-sm text-center space-x-2">
                    <a href="{{ url('/titik_jemput_turun/edit/'.$data->id_titik_jemput_turun) }}" class="inline-flex items-center gap-1 px-3 py-1 text-xs font-semibold rounded-lg badge-edit hover:opacity-90 transition">
                        <i class="fa fa-edit"></i> Edit
                    </a>
                    <a href="{{ url('/titik_jemput_turun/destroy/'.$data->id_titik_jemput_turun) }}" class="inline-flex items-center gap-1 px-3 py-1 text-xs font-semibold rounded-lg badge-delete hover:opacity-90 transition"
                    onclick="return confirm('Yakin hapus data?')">
                        <i class="fa fa-trash"></i> Hapus
                    </a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="px-6 py-4 text-center text-slate-400">Data kosong</td>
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
        const searchInput = document.getElementById('searchTitikJemputTurun');
        const filterKota  = document.getElementById('filterKota');
        const tableBody  = document.getElementById('titikjemputturunTableBody');
        const rows = tableBody.getElementsByTagName('tr');

        function applyFilter() {
            const query = searchInput.value.toLowerCase();
            const kota  = filterKota.value.toLowerCase();

            Array.from(rows).forEach(row => {
            const rute = row.cells[1].textContent.toLowerCase(); 
            const nama = row.cells[2].textContent.toLowerCase(); 

            const matchKota = kota === '' || rute.includes(kota);
            const matchNama = nama.includes(query);

            if (matchKota && matchNama) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
            });
        }

        searchInput.addEventListener('input', applyFilter);
        filterKota.addEventListener('change', applyFilter);
    });
</script>



@endsection
