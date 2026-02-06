@extends('template.layout_admin')

@section('content')

<div class="w-full px-6 py-6 mx-auto">

  <nav class="relative flex flex-wrap items-center justify-between px-0 py-2 mb-6 rounded-2xl shadow-sm">
    <div class="flex items-center justify-between w-full px-4 py-1 flex-wrap">

      <div>
        <ol class="flex flex-wrap pt-1 mr-12 bg-transparent rounded-lg sm:mr-16">
          <li class="text-sm text-white opacity-50">Pages</li>
          <li class="text-sm pl-2 capitalize text-white before:content-['/']">Tambah Pemesanan Tiket</li>
        </ol>
        <h6 class="mb-0 font-bold text-white capitalize">Form Tambah Pemesanan Tiket</h6>
      </div>

    </div>
  </nav>

  <div class="relative flex flex-col bg-white shadow-soft-xl rounded-2xl">

    <div class="p-6 pb-0 mb-0 bg-white border-b-0 rounded-t-2xl">
      <h6 class="mb-0">Isi Form Pemesanan Tiket</h6>
      <p class="text-sm text-slate-500">Pastikan data benar sebelum disimpan</p>
    </div>

    <div class="flex-auto p-6">
      <form action="{{ url('/pemesanan_tiket/store') }}" method="POST">
        @csrf

        {{-- Pilih Pengguna --}}
        <div class="mb-4">
          <label class="block mb-1 text-sm font-semibold text-slate-700">Pengguna</label>
          <select name="id_user" required
            class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            <option value="">-- Pilih Pengguna --</option>
            @foreach($users as $user)
              <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
            @endforeach
          </select>
        </div>

        {{-- Pilih Jadwal (Tiket) --}}
        <div class="mb-4">
          <label class="block mb-1 text-sm font-semibold text-slate-700">Tiket</label>
          <select name="id_jadwal" required
            class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">
            <option value="">-- Pilih Tiket --</option>
            @foreach($jadwals as $jadwal)
              <option value="{{ $jadwal->id_jadwal }}">
                {{ $jadwal->rute->kota_asal }} → {{ $jadwal->rute->kota_tujuan }} | 
                {{ \Carbon\Carbon::parse($jadwal->tanggal)->format('d M Y') }} {{ $jadwal->waktu }} | 
                Rp {{ number_format($jadwal->total_harga,0,',','.') }} | 
                {{ $jadwal->kendaraan->nama_kendaraan }}
              </option>
            @endforeach
          </select>
        </div>

        {{-- Pilih Titik Jemput & Turun --}}
        <div class="mb-4">
          <label class="block mb-1 text-sm font-semibold text-slate-700">Titik Jemput & Turun</label>
          <select name="id_titik_jemput_turun" required
            class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
            <option value="">-- Pilih Titik --</option>
            @foreach($titik as $t)
              <option value="{{ $t->id_titik_jemput_turun }}">
                {{ $t->nama_titik }} - {{ $t->alamat }}
              </option>
            @endforeach
          </select>
        </div>

        {{-- Nama Penumpang --}}
        <div class="mb-4">
          <label class="block mb-1 text-sm font-semibold text-slate-700">Nama Penumpang</label>
          <input type="text" name="nama_penumpang"
            class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            placeholder="Masukkan nama penumpang" required>
        </div>

        {{-- Jumlah Tiket Dipesan --}}
        <div class="mb-4">
          <label class="block mb-1 text-sm font-semibold text-slate-700">Jumlah Tiket Dipesan</label>
          <input type="number" name="jumlah_tiket_dipesan"
            class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            placeholder="Masukkan jumlah tiket" required>
        </div>

        {{-- Nomor Kursi Dipilih --}}
        <div class="mb-4">
          <label class="block mb-1 text-sm font-semibold text-slate-700">Nomor Kursi Dipilih</label>
          <input type="text" name="nomor_kursi_dipilih"
            class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            placeholder="Contoh: A1, A2" required>
        </div>

        {{-- Kode Booking --}}
        <div class="mb-4">
          <label class="block mb-1 text-sm font-semibold text-slate-700">Kode Booking</label>
          <input type="text" name="kode_booking"
            class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            placeholder="Masukkan kode booking" required>
        </div>

        {{-- Total Harga --}}
        <div class="mb-4">
          <label class="block mb-1 text-sm font-semibold text-slate-700">Total Harga</label>
          <input type="number" name="total_harga"
            class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            placeholder="Masukkan total harga" required>
        </div>

        {{-- Status --}}
        <div class="mb-4">
          <label class="block mb-1 text-sm font-semibold text-slate-700">Status</label>
          <select name="status" required
            class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">
            <option value="">-- Pilih Status --</option>
            <option value="Pending">Pending</option>
            <option value="Lunas">Lunas</option>
            <option value="Expired">Expired</option>
            <option value="Batal">Batal</option>
          </select>
        </div>

        {{-- BUTTON --}}
        <div class="flex justify-end space-x-2">
          <a href="{{ url('/pemesanan_tiket') }}" class="px-4 py-2 text-xs font-bold text-white rounded-lg bg-slate-500 hover:bg-slate-600">Kembali</a>
          <button type="submit" class="px-4 py-2 text-xs font-bold text-white rounded-lg bg-blue-500 hover:bg-blue-600">Simpan</button>
        </div>

      </form>
    </div>

  </div>

</div>

@endsection
