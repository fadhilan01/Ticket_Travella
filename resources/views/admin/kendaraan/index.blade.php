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

  .swal2-styled.swal2-confirm {
      background-color: #f59f0a;
      color: white;
      font-weight: bold;
      border-radius: 8px;
      padding: 8px 20px;
      margin: 0 5px;
      border: none;
      box-shadow: 0 3px 6px rgba(255, 204, 19, 0.744);
      transition: 0.2s;
  }
  .swal2-styled.swal2-confirm:hover {
      background-color: #f5740a; 
      transform: scale(1.05);
  }

  .swal2-confirm-delete {
      background-color: #e73b3b; /* merah */
      color: white;
      font-weight: bold;
      border-radius: 8px;
      padding: 8px 20px;
      margin: 0 5px;
      border: none;
      box-shadow: 0 3px 6px rgba(0,0,0,0.1);
      transition: 0.2s;
  }
  .swal2-confirm-delete:hover {
      background-color: #8c1d1d; 
      transform: scale(1.05);
  }
  .swal2-cancel-custom {
    background-color: #6B7280; 
    color: white;
    font-weight: bold;
    border-radius: 8px;
    padding: 8px 20px;
    margin: 0 5px;
    border: none;
    box-shadow: 0 3px 6px rgba(0,0,0,0.2);
    transition: 0.2s;
  }
  .swal2-cancel-custom:hover {
      background-color: #4B5563;
      transform: scale(1.05);
  }

  .swal2-styled.swal2-cancel {
      background-color: #6B7280; 
      color: white;
      font-weight: bold;
      border-radius: 8px;
      padding: 8px 20px;
      margin: 0 5px;
      border: none;
      box-shadow: 0 3px 6px rgba(122, 121, 121, 0.648);
      transition: 0.2s;
  }
  .swal2-styled.swal2-cancel:hover {
    background-color: #4B5563; 
    transform: scale(1.05);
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

    <div class="p-6 pb-0 mb-0 bg-white rounded-t-2xl">
      <div class="flex items-center justify-between">
        <h6 class="mb-0">Data Kendaraan</h6>
        <a href="{{ url('/kendaraan/create') }}" class="inline-block px-4 py-2 text-xs font-bold text-white uppercase rounded-lg bg-blue-500 hover:bg-blue-600">
          + Tambah Kendaraan
        </a>
      </div>
      <hr style="border-top: 2px solid #85888d; margin-top:16px; margin-bottom: 2px;" />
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
                  <button 
                      class="inline-flex items-center gap-1 px-3 py-1 text-xs font-semibold rounded-lg badge-edit hover:opacity-90 transition edit-btn" 
                      data-url="{{ url('/kendaraan/edit/'.$data->id_kendaraan) }}">
                      <i class="fa fa-edit"></i> Edit
                  </button>

                  <button 
                      class="inline-flex items-center gap-1 px-3 py-1 text-xs font-semibold rounded-lg badge-delete hover:opacity-90 transition delete-btn" 
                      data-url="{{ url('/kendaraan/destroy/'.$data->id_kendaraan) }}">
                      <i class="fa fa-trash"></i> Hapus
                  </button>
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

    // Pencarian
    searchInput.addEventListener('input', function() {
        const query = this.value.toLowerCase();

        Array.from(rows).forEach(row => {
            const nama_kendaraan = row.cells[1].textContent.toLowerCase();
            const type_kendaraan = row.cells[2].textContent.toLowerCase();
            const jumlah_kursi = row.cells[3].textContent.toLowerCase();
            const harga = row.cells[4].textContent.toLowerCase();

            if (nama_kendaraan.includes(query) || type_kendaraan.includes(query) 
                || jumlah_kursi.includes(query) || harga.includes(query)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });

    // Tombol Edit
    document.querySelectorAll('.edit-btn').forEach(button => {
        button.addEventListener('click', function() {
            const url = this.dataset.url;
            Swal.fire({
                title: 'Edit Data?',
                text: "Anda yakin akan mengedit data inii!",
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ya, Edit!',
                cancelButtonText: 'Batal',
                buttonsStyling: true,
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Loading...',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                            window.location.href = url;
                        }
                    });
                }
            });
        });
    });

    document.querySelectorAll('.delete-btn').forEach(button => {
        button.addEventListener('click', function() {
            const url = this.dataset.url;
            Swal.fire({
                title: 'Yakin hapus data?',
                text: "Data yang dihapus tidak bisa dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                buttonsStyling: false,
                customClass: {
                    confirmButton: 'swal2-confirm-delete', 
                    cancelButton: 'swal2-cancel-custom'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Menghapus...',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                            window.location.href = url;
                        }
                    });
                }
            });
        });
    });
});
</script>

@if(session('success'))
<script>
  Swal.fire({
    icon: 'success',
    title: 'Berhasil!',
    text: '{{ session('success') }}',
    timer: 3000,
    showConfirmButton: false
  });
</script>
@endif

@endsection
