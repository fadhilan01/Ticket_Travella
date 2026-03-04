@extends('template.layout_admin')

@section('content')

<div class="w-full px-6 py-6 mx-auto">

  {{-- NAVBAR --}}
  <nav class="relative flex flex-wrap items-center justify-between px-0 py-2 mb-6 mx-0 transition-all ease-in shadow-none duration-250 rounded-2xl lg:flex-nowrap lg:justify-start" navbar-main>
    <div class="flex items-center justify-between w-full px-4 py-1 mx-auto flex-wrap-inherit">

      <div>
        <ol class="flex flex-wrap pt-1 mr-12 bg-transparent rounded-lg sm:mr-16">
          <li class="text-sm leading-normal text-white opacity-50">Pages</li>
          <li class="text-sm pl-2 capitalize leading-normal text-white before:float-left before:pr-2 before:text-white before:content-['/']">
            User
          </li>
        </ol>
        <h6 class="mb-0 font-bold text-white capitalize">Tambah User</h6>
      </div>

    </div>
  </nav>

  {{-- CARD FORM --}}
  <div class="relative flex flex-col min-w-0 break-words bg-white border-0 shadow-soft-xl rounded-2xl bg-clip-border">

    <div class="p-6 pb-0 mb-0 bg-white border-b-0 rounded-t-2xl">
      <h6 class="mb-0">Form Tambah User</h6>
      <p class="text-sm text-slate-500">Isi data user dengan benar</p>
    </div>

    <div class="flex-auto p-6">
      <form action="{{ url('/user/store') }}" method="POST">
        @csrf

        {{-- Nama --}}
        <div class="mb-4">
          <label class="block mb-1 text-sm font-semibold text-slate-700">Nama</label>
          <input type="text" name="name"
            class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            placeholder="Masukkan nama" required>
        </div>

        {{-- Email --}}
        <div class="mb-4">
          <label class="block mb-1 text-sm font-semibold text-slate-700">Email</label>
          <input type="email" name="email"
            class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            placeholder="Masukkan email" required>
        </div>

        {{-- Password --}}
        <div class="mb-4">
          <label class="block mb-1 text-sm font-semibold text-slate-700">Password</label>
          <input type="password" name="password"
            class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            placeholder="Masukkan password" required>
        </div>

        {{-- Role --}}
        <div class="mb-6">
          <label class="block mb-1 text-sm font-semibold text-slate-700">Role</label>
          <select name="role"
            class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
            <option value="">-- Pilih Role --</option>
            <option value="admin">Admin</option>
            <option value="customer">Customer</option>
          </select>
        </div>

        {{-- BUTTON --}}
        <div class="flex justify-end space-x-2">
          <a href="{{ url('/user') }}"
            style="margin-right: 12px" class="px-4 py-2 text-xs font-bold text-white uppercase rounded-lg bg-slate-500 hover:bg-slate-600">
            Kembali
          </a>

          <button type="submit"
            class="px-4 py-2 text-xs font-bold text-white uppercase rounded-lg bg-blue-500 hover:bg-blue-600">
            Simpan
          </button>
        </div>

      </form>
    </div>
  </div>
</div>
@if(session('success'))
<script>
  Swal.fire({
    icon: 'success',
    title: 'Berhasil!',
    text: '{{ session('success') }}',
    timer: 2000,
    showConfirmButton: false
  });
</script>
@endif

@endsection
