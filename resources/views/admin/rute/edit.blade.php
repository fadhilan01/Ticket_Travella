@extends('template.layout_admin')

@section('content')

<div class="w-full px-6 py-6 mx-auto font-sans">

    {{-- HEADER --}}
    <div class="mb-8">
        <h1 style="margin-bottom: -10px; " class="text-2xl font-extrabold text-slate-800 border-b-2 border-slate-300 pb-2">
            Edit Rute
        </h1>
        <p class="text-sm text-slate-500" style="color: aliceblue; margin-left: 2px;">
            Ubah data rute di bawah ini dengan informasi terbaru.
        </p>
    </div>

    {{-- FORM --}}
    <div class="bg-white p-6 rounded-xl shadow-md">
        <form action="{{ url('/rute/update/'.$rute->id_rute) }}" method="POST" class="space-y-6 font-medium text-slate-700">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <div>
                    <label class="block text-sm mb-1" for="kota_asal">Kota Asal</label>
                    <input type="text" name="kota_asal" id="kota_asal"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-1 focus:ring-blue-400 font-semibold"
                           value="{{ old('kota_asal', $rute->kota_asal) }}" required>
                </div>

                <div class="mt-4">
                    <label class="block text-sm mb-1" for="kota_tujuan">Kota Tujuan</label>
                    <input type="text" name="kota_tujuan" id="kota_tujuan"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-1 focus:ring-blue-400 font-semibold"
                           value="{{ old('kota_tujuan', $rute->kota_tujuan) }}" required>
                </div>

                <div class="mt-4">
                    <label class="block text-sm mb-1" for="harga">Harga</label>
                    <input type="number" name="harga" id="harga"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-1 focus:ring-blue-400 font-semibold"
                            value="{{ old('harga', $rute->harga) }}" required>
                </div>
            </div>

            <div class="flex justify-end space-x-3 mt-6">
                <a href="{{ url('/rute') }}"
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
