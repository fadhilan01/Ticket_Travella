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

  <nav class="relative flex flex-wrap items-center justify-between px-0 py-2 mb-6 rounded-2xl shadow-sm">
    <div class="flex items-center justify-between w-full px-4 py-1 flex-wrap">

      <div>
        <ol class="flex flex-wrap pt-1 mr-12 bg-transparent rounded-lg sm:mr-16">
          <li class="text-sm text-white opacity-50">Pages</li>
          <li class="text-sm pl-2 capitalize text-white before:content-['/']">
            Jadwal
          </li>
        </ol>
        <h6 class="mb-0 font-bold text-white capitalize">Manajemen Jadwal</h6>
      </div>

      <div class="flex items-center gap-3 mt-2 sm:mt-0">
        <select id="filterRute" style="height: 42px;" class="mr-2 px-3 py-2 text-sm border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500">
            <option value="">Semua Rute</option>
            @php
              $ruteUnik = $jadwal->map(function($j){
                  return $j->rute->kota_asal.' → '.$j->rute->kota_tujuan;
              })->unique();
            @endphp

            @foreach($ruteUnik as $rute)
                <option value="{{ $rute }}">{{ $rute }}</option>
            @endforeach
        </select>

        <div class="relative w-56 md:w-64">
          <span class="absolute inset-y-0 left-0 flex items-center justify-center w-10 text-slate-400 pointer-events-none">
            <i class="fas fa-search"></i>
          </span>
          <input type="text"
                id="searchJadwal"
                class="w-full pl-12 pr-3 py-2 text-sm border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500"
                placeholder="Cari Jadwal...">
        </div>
      </div>
  </nav>

  {{-- CARD --}}
  <div class="relative flex flex-col bg-white shadow-soft-xl rounded-2xl">

    <div class="p-6 pb-0 mb-0 bg-white rounded-t-2xl">
      <div class="flex items-center justify-between">
        <h6 class="mb-0">Data Jadwal</h6>
        <a href="{{ url('/jadwal/create') }}" class="inline-block px-4 py-2 text-xs font-bold text-white uppercase rounded-lg bg-blue-500 hover:bg-blue-600">
          + Tambah Jadwal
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
              <th class="px-6 py-3 text-xs font-semibold text-left uppercase text-slate-400">Nama Rute</th>
              <th class="px-6 py-3 text-xs font-semibold text-left uppercase text-slate-400">Harga Rute</th>
              <th class="px-6 py-3 text-xs font-semibold text-left uppercase text-slate-400">Nama Kendaraan</th>
              <th class="px-6 py-3 text-xs font-semibold text-left uppercase text-slate-400">Type Kendaraan</th>
              <th class="px-6 py-3 text-xs font-semibold text-left uppercase text-slate-400">Kursi Kendaraan</th>
              <th class="px-6 py-3 text-xs font-semibold text-left uppercase text-slate-400">Harga Kendaraan</th>
              <th class="px-6 py-3 text-xs font-semibold text-left uppercase text-slate-400">Tanggal</th>
              <th class="px-6 py-3 text-xs font-semibold text-left uppercase text-slate-400">Waktu</th>
              <th class="px-6 py-3 text-xs font-semibold text-left uppercase text-slate-400">Jumlah Kursi Tersedia</th>
              <th class="px-6 py-3 text-xs font-semibold text-left uppercase text-slate-400">Total Harga</th>
              <th class="px-6 py-3 text-xs font-semibold text-center uppercase text-slate-400">Aksi</th>
            </tr>
          </thead>
          <tbody id="jadwalTableBody">
            @forelse ($jadwal as $data)
            <tr class="border-b hover:bg-slate-50 transition">
                <td class="px-6 py-3 text-sm">{{ $loop->iteration }}</td>

                <td class="px-6 py-3 text-sm font-semibold text-slate-700 text-center">
                  {{ $data->rute->kota_asal }} → {{ $data->rute->kota_tujuan }}
                </td>
                <td class="px-6 py-3 text-sm text-center">
                  <span class="px-2 py-1 text-xs font-bold text-blue-700 bg-blue-100 rounded-full">
                    Rp {{ number_format($data->rute->harga,0,',','.') }}
                  </span>
                </td>
                <td class="px-6 py-3 text-sm font-semibold text-slate-700 text-center">
                  {{ $data->kendaraan->nama_kendaraan }}
                </td>

                @php
                    $type = $data->kendaraan->type;

                    $badge = match($type) {
                        'Ekonomi' => ['bg' => '#DBEAFE', 'text' => '#1D4ED8'],
                        'Bisnis' => ['bg' => '#DCFCE7', 'text' => '#166534'],
                        'Eksekutif'   => ['bg' => '#FEF9C3', 'text' => '#92400E'],
                        default => ['bg' => '#E5E7EB', 'text' => '#374151'],
                    };
                @endphp

                <td class="px-6 py-3 text-sm font-semibold text-slate-700 text-center">
                    <span style="
                        padding: 4px 12px;
                        border-radius: 999px;
                        font-size: 12px;
                        font-weight: bold;
                        background-color: {{ $badge['bg'] }};
                        color: {{ $badge['text'] }};
                        display: inline-block;
                        min-width: 60px;
                        text-align: center;
                    ">
                        {{ ucfirst($type) }}
                    </span>
                </td>

                <td class="px-6 py-3 text-sm text-center font-bold text-indigo-600">
                  {{ $data->kendaraan->jumlah_kursi }}
                </td>
                <td class="px-6 py-3 text-sm text-center">
                  <span class="px-2 py-1 text-xs font-bold text-purple-700 bg-purple-100 rounded-full">
                    Rp {{ number_format($data->kendaraan->harga,0,',','.') }}
                  </span>
                </td>
                <td class="px-6 py-3 text-sm text-slate-600 text-center">
                  {{ \Carbon\Carbon::parse($data->tanggal)->format('d M Y') }}
                </td>
                <td class="px-6 py-3 text-sm text-slate-600 text-center">
                  {{ $data->waktu }}
                </td>
                <td class="px-6 py-3 text-sm font-bold text-center text-green-600">
                  {{ $data->jumlah_kursi_tersedia }}
                </td>
                <td class="px-6 py-4 text-center">
                  <span style="color: rgb(66, 131, 228)" class="text-xl font-bold text-green-600">
                    Rp {{ number_format($data->total_harga,0,',','.') }}
                  </span>
                </td>


                <td class="px-6 py-3 text-sm text-center space-x-2">
                    <a href="{{ url('/jadwal/edit/'.$data->id_jadwal) }}"
                      class="edit-btn inline-flex items-center gap-1 px-3 py-1 text-xs font-semibold rounded-lg badge-edit hover:opacity-90 transition">
                      <i class="fa fa-edit"></i> Edit
                    </a>

                    <form action="{{ url('/jadwal/destroy/'.$data->id_jadwal) }}" method="POST" style="display:inline;" class="form-delete">
                        @csrf
                        <button type="button" class=" delete-btn inline-flex items-center gap-1 px-3 py-1 text-xs font-semibold rounded-lg badge-delete hover:opacity-90 transition">
                            <i class="fa fa-trash"></i> Hapus
                        </button>
                    </form>
                </td>

            </tr>
            @empty
            <tr>
              <td colspan="11" class="px-6 py-6 text-center font-semibold text-slate-400">
                Data kosong
              </td>
            </tr>
            @endforelse
          </tbody>


        </table>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
  document.addEventListener('DOMContentLoaded', function () {
      const searchInput = document.getElementById('searchJadwal');
      const filterRute  = document.getElementById('filterRute');
      const tableBody  = document.getElementById('jadwalTableBody');
      const rows       = tableBody.querySelectorAll('tr');

      function filterTable() {
          const search = searchInput.value.toLowerCase();
          const rute   = filterRute.value.toLowerCase();

          rows.forEach(row => {
              const textRute = row.cells[1]?.textContent.toLowerCase() || '';
              const textAll  = row.textContent.toLowerCase();

              const matchSearch = textAll.includes(search);
              const matchRute   = rute === '' || textRute.includes(rute);

              row.style.display = (matchSearch && matchRute) ? '' : 'none';
          });
      }

      searchInput.addEventListener('input', filterTable);
      filterRute.addEventListener('change', filterTable);
  });




    // Tombol Edit
    document.querySelectorAll('.edit-btn').forEach(button => {
      button.addEventListener('click', function() {
          const url = this.getAttribute('href');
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
            const form = this.closest('form');
            const url = form.action;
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
                            setTimeout(() => {
                                window.location.href = url;
                            }, 200); 
                        }
                    });
                }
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
