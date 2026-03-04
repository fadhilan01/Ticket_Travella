@extends('template.layout_admin')

@section('content')

<style>
  .badge-edit {
    background-color: #f59e0b !important;
    color: #ffffff !important;
  }

  .badge-delete {
    background-color: #ef4444 !important;
    color: #ffffff !important;
  }
  /* Tombol SweetAlert selalu kelihatan */
  .swal-btn-edit {
    background-color: #f59e0b;
    color: #fff;
    margin-left: 10px;
    padding: 8px 16px;
    border-radius: 8px;
    font-weight: 600;
    transition: all 0.2s ease;
  }

  .swal-btn-edit:hover {
    background-color: #d97706;
    transform: scale(1.05);
  }

  .swal-btn-delete {
    background-color: #ef4444;
    color: #fff;
    margin-left: 10px;
    padding: 8px 16px;
    border-radius: 8px;
    font-weight: 600;
    transition: all 0.2s ease;
  }

  .swal-btn-delete:hover {
    background-color: #dc2626;
    transform: scale(1.05);
  }

  .swal-btn-cancel {
    background-color: #6b7280;
    color: #fff;
    padding: 8px 16px;
    border-radius: 8px;
    font-weight: 600;
    transition: all 0.2s ease;
  }

  .swal-btn-cancel:hover {
    background-color: #4b5563;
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
            User
          </li>
        </ol>
        <h6 class="mb-0 font-bold text-white capitalize">Manajemen User</h6>
      </div>

      <div class="flex items-center mt-2 sm:mt-0">
        <div class="relative w-56 md:w-64">
          <span class="absolute inset-y-0 left-0 flex items-center justify-center w-10 text-slate-400 pointer-events-none">
            <i class="fas fa-search"></i>
          </span>
          <input type="text"
                 id="searchUser"
                 class="w-full pl-12 pr-3 py-2 text-sm border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500"
                 placeholder="Cari user...">
        </div>
      </div>

    </div>
  </nav>

  {{-- CARD --}}
  <div class="relative flex flex-col bg-white shadow-soft-xl rounded-2xl">

    <div class="p-6 pb-0 mb-0 bg-white rounded-t-2xl ">
      <div class="flex items-center justify-between">
        <h6 class="mb-0">Data User</h6>
        <a href="{{ url('/user/create') }}" class="inline-block px-4 py-2 text-xs font-bold text-white uppercase rounded-lg bg-blue-500 hover:bg-blue-600">
          + Tambah User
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
              <th class="px-6 py-3 text-xs font-semibold text-left uppercase text-slate-400">Nama</th>
              <th class="px-6 py-3 text-xs font-semibold text-left uppercase text-slate-400">Email</th>
              <th class="px-6 py-3 text-xs font-semibold text-left uppercase text-slate-400">Password</th>
              <th class="px-6 py-3 text-xs font-semibold text-left uppercase text-slate-400">Role</th>
              <th class="px-6 py-3 text-xs font-semibold text-center uppercase text-slate-400">Aksi</th>
            </tr>
          </thead>
          <tbody id="userTableBody">
            @forelse ($user as $data)
            <tr class="border-b">
              <td class="px-6 py-3 text-sm">{{ $loop->iteration }}</td>
              <td class="px-6 py-3 text-sm font-semibold text-slate-700">{{ $data->name }}</td>
              <td class="px-6 py-3 text-sm">{{ $data->email }}</td>
              <td class="px-6 py-3 text-sm max-w-xs truncate">{{ Str::limit($data->password, 8, '...') }}</td>
              @php
                $role = strtolower(trim($data->role));
                $color = $role === 'admin' ? '#22c55e' : '#3b82f6';
              @endphp
              <td class="px-6 py-3 text-sm">
                <span class="px-2 py-1 text-xs font-semibold text-white rounded" style="background-color: {{ $color }};">
                  {{ ucfirst($role) }}
                </span>
              </td>
              <td class="px-6 py-3 text-sm text-center space-x-2">
                <a href="{{ url('/user/edit/'.$data->id) }}"
                  class="inline-flex items-center gap-1 px-3 py-1 text-xs font-semibold rounded-lg badge-edit hover:opacity-90 transition"
                  onclick="event.preventDefault(); confirmEdit(this.href)">
                  <i class="fa fa-edit"></i> Edit
                </a>

                <a href="{{ url('/user/destroy/'.$data->id) }}"
                  class="inline-flex items-center gap-1 px-3 py-1 text-xs font-semibold rounded-lg badge-delete hover:opacity-90 transition"
                  onclick="event.preventDefault(); confirmDelete(this.href)">
                  <i class="fa fa-trash"></i> Hapus
                </a>
              </td>
            </tr>
            @empty
            <tr>
              <td colspan="6" class="px-6 py-4 text-center text-slate-400">Data kosong</td>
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
    const searchInput = document.getElementById('searchUser');
    const tableBody = document.getElementById('userTableBody');
    const rows = tableBody.getElementsByTagName('tr');

    searchInput.addEventListener('input', function() {
      const query = this.value.toLowerCase();

      Array.from(rows).forEach(row => {
        const name = row.cells[1].textContent.toLowerCase();
        const email = row.cells[2].textContent.toLowerCase();
        const role = row.cells[4].textContent.toLowerCase(); // ambil kolom role

        if (name.includes(query) || email.includes(query) || role.includes(query)) {
          row.style.display = '';
        } else {
          row.style.display = 'none';
        }
      });
    });
  });
  function confirmEdit(url) {
    Swal.fire({
      title: 'Edit Data?',
      text: 'Yakin ingin mengedit data user ini?',
      icon: 'question',
      showCancelButton: true,
      confirmButtonText: 'Ya, Edit',
      cancelButtonText: 'Batal',
      reverseButtons: true,
      customClass: {
        confirmButton: 'swal-btn-edit',
        cancelButton: 'swal-btn-cancel'
      },
      buttonsStyling: false
    }).then((result) => {
      if (result.isConfirmed) {
        window.location.href = url;
      }
    });
  }

  function confirmDelete(url) {
    Swal.fire({
      title: 'Hapus Data?',
      text: 'Data yang dihapus tidak bisa dikembalikan!',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Ya, Hapus',
      cancelButtonText: 'Batal',
      reverseButtons: true,
      customClass: {
        confirmButton: 'swal-btn-delete',
        cancelButton: 'swal-btn-cancel'
      },
      buttonsStyling: false
    }).then((result) => {
      if (result.isConfirmed) {
        window.location.href = url;
      }
    });
  }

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
