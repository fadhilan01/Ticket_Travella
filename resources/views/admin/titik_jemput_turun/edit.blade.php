@extends('template.layout_admin')

@section('content')

<div class="w-full px-6 py-6 mx-auto font-sans">

    <div class="mb-8">
        <h1 style="margin-bottom: -10px; " class="text-2xl font-extrabold text-slate-800 border-b-2 border-slate-300 pb-2">
            Edit Titik Jemput Turun
        </h1>
        <p class="text-sm text-slate-500" style="color: aliceblue; margin-left: 2px;">
            Ubah data titik jemput turun di bawah ini dengan informasi terbaru.
        </p>
    </div>

    {{-- FORM --}}
    <div class="bg-white p-6 rounded-xl shadow-md">
        <form id="editKendaraanForm" action="{{ url('/titik_jemput_turun/update/'.$titik_jemput_turun->id_titik_jemput_turun) }}" method="POST" class="space-y-6 font-medium text-slate-700">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <div>
                    <label class="block mb-1 text-sm font-semibold">Rute</label>
                    <select name="id_rute" class="w-full px-4 py-2 border rounded-lg" required>
                        @foreach($rute as $r)
                            <option value="{{ $r->id_rute }}"
                                {{ $titik_jemput_turun->id_rute == $r->id_rute ? 'selected' : '' }}>
                                {{ $r->kota_asal }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mt-4">
                    <label class="block text-sm mb-1" for="nama_titik">Titik Jemput / Turun</label>
                    <input type="text" name="nama_titik" id="nama_titik"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-1 focus:ring-blue-400 font-semibold"
                           value="{{ old('nama_titik', $titik_jemput_turun->nama_titik) }}" required>
                </div>

                <div class="mt-4">
                    <label class="block text-sm mb-1" for="alamat">Alamat</label>
                    <input type="text" name="alamat" id="alamat"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-1 focus:ring-blue-400 font-semibold"
                            value="{{ old('alamat', $titik_jemput_turun->alamat) }}" required>
                </div>
            </div>

            <div class="flex justify-end space-x-3 mt-6">
                <a href="{{ url('/titik_jemput_turun') }}"
                   style="margin-right: 15px" class="px-4 py-2 text-sm font-semibold text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300">
                   Batal
                </a>
                <button id="submitBtn" style="background-color: #5E72E4;" type="submit"
                        class="px-4 py-2 text-sm font-semibold text-white bg-blue-600 rounded-lg hover:bg-blue-700">
                    Simpan
                </button>
            </div>

        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('editKendaraanForm');

    form.addEventListener('submit', function(e) {
        e.preventDefault(); // hentikan submit default

        // Tampilkan konfirmasi SweetAlert
        Swal.fire({
            title: 'Apakah Anda yakin ingin menyimpan perubahan?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, Simpan',
            cancelButtonText: 'Batal',
            reverseButtons: true,
            customClass: {
                confirmButton: 'swal2-confirm-save',
                cancelButton: 'swal2-cancel-save'
            },
            buttonsStyling: false
        }).then((result) => {
            if(result.isConfirmed){
                // Tampilkan loading sebelum submit
                Swal.fire({
                    title: 'Menyimpan...',
                    text: 'Tunggu sebentar',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                        setTimeout(() => form.submit(), 300); // submit normal
                    }
                });
            }
        });
    });
});
</script>

<style>
.swal2-confirm-save {
    background-color: #32ca6a;
    color: white;
    font-weight: bold;
    border-radius: 8px;
    padding: 8px 20px;
    margin: 0 5px;
    border: none;
    box-shadow: 0 3px 6px rgba(47, 252, 190, 0.648);
    transition: 0.2s;
}
.swal2-confirm-save:hover {
    background-color: #1cb376;
    transform: scale(1.05);
}

.swal2-cancel-save {
    background-color: #6B7280;
    color: white;
    font-weight: bold;
    border-radius: 8px;
    padding: 8px 20px;
    margin: 0 5px;
    border: none;
    box-shadow: 0 3px 6px rgba(107, 114, 128, 0.4);
    transition: 0.2s;
}
.swal2-cancel-save:hover {
    background-color: #5A6268;
    transform: scale(1.05);
}
</style>


@endsection
