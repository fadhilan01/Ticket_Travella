@extends('template.layout_admin')

@section('content')

<div class="w-full px-6 py-6 mx-auto font-sans">

    {{-- HEADER --}}
    <div class="mb-8">
        <h1 style="margin-bottom: -10px; " class="text-2xl font-extrabold text-slate-800 border-b-2 border-slate-300 pb-2">
            Edit Kendaraan
        </h1>
        <p class="text-sm text-slate-500" style="color: aliceblue; margin-left: 2px;">
            Ubah data kendaraan di bawah ini dengan informasi terbaru.
        </p>
    </div>

    {{-- FORM --}}
    <div class="bg-white p-6 rounded-xl shadow-md">
        <form action="{{ url('/kendaraan/update/'.$kendaraan->id_kendaraan) }}" method="POST" class="space-y-6 font-medium text-slate-700">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <div>
                    <label class="block text-sm mb-1" for="nama_kendaraan">Nama Kendaraan</label>
                    <input type="text" name="nama_kendaraan" id="nama_kendaraan"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-1 focus:ring-blue-400 font-semibold"
                           value="{{ old('nama_kendaraan', $kendaraan->nama_kendaraan) }}" required>
                </div>

                <div class="mt-2">
                    <label class="block text-sm mb-1" for="type">Type</label>
                    <select name="type" id="type"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-1 focus:ring-blue-400 font-semibold">
                        <option value="Ekonomi" {{ $kendaraan->type == 'Ekonomi' ? 'selected' : '' }}>Ekonomi</option>
                        <option value="Bisnis" {{ $kendaraan->type == 'Bisnis' ? 'selected' : '' }}>Bisnis</option>
                        <option value="Eksekutif" {{ $kendaraan->type == 'Eksekutif' ? 'selected' : '' }}>Eksekutif</option>
                    </select>
                </div>

                <div class="mt-4">
                    <label class="block text-sm mb-1" for="email">Jumlah Kursi</label>
                    <input type="number" name="jumlah_kursi" id="jumlah_kursi"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-1 focus:ring-blue-400 font-semibold"
                           value="{{ old('jumlah_kursi', $kendaraan->jumlah_kursi) }}" required>
                </div>

                <div class="mt-4">
                    <label class="block text-sm mb-1" for="harga">Harga</label>
                    <input type="number" name="harga" id="harga"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-1 focus:ring-blue-400 font-semibold"
                            value="{{ old('harga', $kendaraan->harga) }}" required>
                </div>
            </div>

            <div class="flex justify-end space-x-3 mt-6">
                <a href="{{ url('/kendaraan') }}"
                   style="margin-right: 15px" class="px-4 py-2 text-sm font-semibold text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300">
                   Batal
                </a>
                <button style="background-color: #5E72E4;" type="submit"
                        class="px-4 py-2 text-sm font-semibold text-white bg-blue-600 rounded-lg hover:bg-blue-700">
                    Simpan
                </button>
            </div>

        </form>
    </div>

</div>

@endsection
