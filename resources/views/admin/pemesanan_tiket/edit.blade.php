@extends('template.layout_admin')

@section('content')

<div class="w-full px-6 py-6 mx-auto">

  <nav class="relative flex flex-wrap items-center justify-between px-0 py-2 mb-6 rounded-2xl shadow-sm">
    <div class="flex items-center justify-between w-full px-4 py-1 flex-wrap">
      <div>
        <ol class="flex flex-wrap pt-1 mr-12 bg-transparent rounded-lg sm:mr-16">
          <li class="text-sm text-white opacity-50">Pages</li>
          <li class="text-sm pl-2 capitalize text-white before:content-['/']">Edit Pemesanan Tiket</li>
        </ol>
        <h6 class="mb-0 font-bold text-white capitalize">Form Edit Pemesanan Tiket</h6>
      </div>
    </div>
  </nav>

  <div class="relative flex flex-col bg-white shadow-soft-xl rounded-2xl">
    <div class="p-6 pb-0 mb-0 bg-white border-b-0 rounded-t-2xl">
      <h6 class="mb-0">Edit Data Pemesanan Tiket</h6>
      <p class="text-sm text-slate-500">Ubah data lalu simpan</p>
    </div>

    <div class="flex-auto p-6">
      <form action="{{ route('pemesanan_tiket.update', $pemesanan->id_pemesanan_tiket) }}" method="POST">
        @csrf

        {{-- Pengguna --}}
        <div class="mb-4">
          <label class="block mb-1 text-sm font-semibold text-slate-700">Pengguna</label>
          <select name="id_user" required class="w-full px-4 py-2 text-sm border rounded-lg">
            @foreach($users as $user)
              <option value="{{ $user->id }}" 
                {{ $pemesanan->id_user == $user->id ? 'selected' : '' }}>
                {{ $user->name }} ({{ $user->email }})
              </option>
            @endforeach
          </select>
        </div>

        {{-- Tiket / Jadwal --}}
        <div class="mb-4">
          <label class="block mb-1 text-sm font-semibold text-slate-700">Tiket</label>
          <select name="id_jadwal" required class="w-full px-4 py-2 text-sm border rounded-lg">
            @foreach($jadwals as $jadwal)
              <option value="{{ $jadwal->id_jadwal }}"
                {{ $pemesanan->id_jadwal == $jadwal->id_jadwal ? 'selected' : '' }}>
                {{ $jadwal->rute->kota_asal }} → {{ $jadwal->rute->kota_tujuan }} |
                {{ \Carbon\Carbon::parse($jadwal->tanggal)->format('d M Y') }} {{ $jadwal->waktu }} |
                Rp {{ number_format($jadwal->total_harga,0,',','.') }} |
                {{ $jadwal->kendaraan->nama_kendaraan }}
              </option>
            @endforeach
          </select>
        </div>

        {{-- Titik Jemput --}}
        <div class="mb-4">
          <label class="block mb-1 text-sm font-semibold text-slate-700">Titik Jemput & Turun</label>
          <select name="id_titik_jemput_turun" required class="w-full px-4 py-2 text-sm border rounded-lg">
            @foreach($titik as $t)
              <option value="{{ $t->id_titik_jemput_turun }}"
                {{ $pemesanan->id_titik_jemput_turun == $t->id_titik_jemput_turun ? 'selected' : '' }}>
                {{ $t->nama_titik }} - {{ $t->alamat }}
              </option>
            @endforeach
          </select>
        </div>

        {{-- Nama Penumpang --}}
        <div class="mb-4">
          <label class="block mb-1 text-sm font-semibold text-slate-700">Nama Penumpang</label>
          <input type="text" name="nama_penumpang" class="w-full px-4 py-2 border rounded-lg"
                 value="{{ $pemesanan->nama_penumpang }}" required>
        </div>

        {{-- Jumlah Tiket --}}
        <div class="mb-4">
          <label class="block mb-1 text-sm font-semibold text-slate-700">Jumlah Tiket Dipesan</label>
          <input type="number" name="jumlah_tiket_dipesan" class="w-full px-4 py-2 border rounded-lg"
                 value="{{ $pemesanan->jumlah_tiket_dipesan }}" required>
        </div>

        {{-- Nomor Kursi --}}
        <div class="mb-4">
          <label class="block mb-1 text-sm font-semibold text-slate-700">Nomor Kursi Dipilih</label>
          <input type="text" name="nomor_kursi_dipilih" class="w-full px-4 py-2 border rounded-lg"
                 value="{{ $pemesanan->nomor_kursi_dipilih }}" required>
        </div>

        {{-- Kode Booking --}}
        <div class="mb-4">
          <label class="block mb-1 text-sm font-semibold text-slate-700">Kode Booking</label>
          <input type="text" name="kode_booking" class="w-full px-4 py-2 border rounded-lg"
                 value="{{ $pemesanan->kode_booking }}" required>
        </div>

        {{-- Total Harga --}}
        <div class="mb-4">
          <label class="block mb-1 text-sm font-semibold text-slate-700">Total Harga</label>
          <input type="number" name="total_harga" class="w-full px-4 py-2 border rounded-lg"
                 value="{{ $pemesanan->total_harga }}" required>
        </div>

        {{-- Status --}}
        <div class="mb-4">
          <label class="block mb-1 text-sm font-semibold text-slate-700">Status</label>
          <select name="status" required class="w-full px-4 py-2 border rounded-lg">
            <option value="Pending" {{ $pemesanan->status == 'Pending' ? 'selected' : '' }}>Pending</option>
            <option value="Lunas" {{ $pemesanan->status == 'Lunas' ? 'selected' : '' }}>Lunas</option>
            <option value="Expired" {{ $pemesanan->status == 'Expired' ? 'selected' : '' }}>Expired</option>
            <option value="Batal" {{ $pemesanan->status == 'Batal' ? 'selected' : '' }}>Batal</option>
          </select>
        </div>

        {{-- Button --}}
        <div class="flex justify-end space-x-2">
          <a href="{{ route('pemesanan_tiket.index') }}" class="px-4 py-2 text-xs font-bold text-white bg-slate-500 rounded-lg">Kembali</a>
          <button type="submit" class="px-4 py-2 text-xs font-bold text-white bg-blue-500 rounded-lg">Update</button>
        </div>

      </form>
    </div>
  </div>
</div>

@endsection
