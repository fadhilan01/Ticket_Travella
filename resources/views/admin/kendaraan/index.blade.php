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
            Kendaraan
          </li>
        </ol>
        <h6 class="mb-0 font-bold text-white capitalize">Manajemen Kendaraan</h6>
      </div>

      <div class="flex items-center mt-2 sm:mt-0">
        <div class="relative w-56 md:w-64">
          <span class="absolute inset-y-0 left-0 flex items-center justify-center w-10 text-slate-400 pointer-events-none">
            <i class="fas fa-search"></i>
          </span>
          <input type="text"
                 id="searchKendaraan"
                 class="w-full pl-12 pr-3 py-2 text-sm border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500"
                 placeholder="Cari Kendaraan...">
        </div>
      </div>

    </div>
  </nav>

  {{-- CARD --}}
  <div class="relative flex flex-col bg-white shadow-soft-xl rounded-2xl">

    <div class="p-6 pb-0 mb-0 bg-white rounded-t-2xl border-b">
      <div class="flex items-center justify-between">
        <h6 class="mb-0">Data Kendaraan</h6>
        <a href="{{ url('/kendaraan/create') }}" class="inline-block px-4 py-2 text-xs font-bold text-white uppercase rounded-lg bg-blue-500 hover:bg-blue-600">
          + Tambah Kendaraan
        </a>
      </div>
    </div>

    <div class="flex-auto p-6 px-0 pt-0 pb-2">
      <div class="overflow-x-auto">
        <table class="items-center w-full mb-0 align-top text-slate-500">
          <thead>
            <tr>
              <th class="px-6 py-3 text-xs font-semibold text-left uppercase text-slate-400">#</th>
              <th class="px-6 py-3 text-xs font-semibold text-left uppercase text-slate-400">Nama Kendaraan</th>
              <th class="px-6 py-3 text-xs font-semibold text-left uppercase text-slate-400">Type Kendaraan</th>
              <th class="px-6 py-3 text-xs font-semibold text-left uppercase text-slate-400">Jumlah Kursi</th>
              <th class="px-6 py-3 text-xs font-semibold text-left uppercase text-slate-400">Harga</th>
              <th class="px-6 py-3 text-xs font-semibold text-center uppercase text-slate-400">Aksi</th>
            </tr>
          </thead>
          <tbody id="kendaraanTableBody">
            @forelse ($kendaraan as $data)
            <tr class="border-b">
                <td class="px-6 py-3 text-sm">{{ $loop->iteration }}</td>
                <td class="px-6 py-3 text-sm font-semibold text-slate-700">{{ $data->nama_kendaraan }}</td>
                @php
                    $badgeStyles = [
                        'Ekonomi' => ['bg' => '#DBEAFE', 'text' => '#1D4ED8'],
                        'Bisnis' => ['bg' => '#DCFCE7', 'text' => '#166534'],
                        'Eksekutif'   => ['bg' => '#FEF9C3', 'text' => '#92400E'],
                    ];

                    $style = $badgeStyles[$data->type] ?? ['bg' => '#E5E7EB', 'text' => '#374151'];
                @endphp

                <td class="px-6 py-3 text-sm font-semibold text-slate-700">
                    <span style="
                        padding: 4px 10px;
                        border-radius: 999px;
                        font-size: 12px;
                        font-weight: bold;
                        background-color: {{ $style['bg'] }};
                        color: {{ $style['text'] }};
                    ">
                        {{ ucfirst($data->type) }}
                    </span>
                </td>

                <td class="px-6 py-3 text-sm">{{ $data->jumlah_kursi }}</td>
                <td class="px-6 py-3 text-sm">Rp {{ number_format($data->harga,0,',','.') }}</td>

                <td class="px-6 py-3 text-sm text-center space-x-2">
                    <a href="{{ url('/kendaraan/edit/'.$data->id_kendaraan) }}" class="inline-flex items-center gap-1 px-3 py-1 text-xs font-semibold rounded-lg badge-edit hover:opacity-90 transition">
                        <i class="fa fa-edit"></i> Edit
                    </a>
                    <a href="{{ url('/kendaraan/destroy/'.$data->id_kendaraan) }}" class="inline-flex items-center gap-1 px-3 py-1 text-xs font-semibold rounded-lg badge-delete hover:opacity-90 transition"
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
    const searchInput = document.getElementById('searchKendaraan');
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
