@extends('template.layout_admin')

@section('content')

<div class="w-full px-6 py-6 mx-auto font-sans">

    {{-- HEADER --}}
    <div class="mb-8">
        <h1 class="text-2xl font-extrabold text-slate-800 border-b-2 border-slate-300 pb-2">
            Edit Kendaraan
        </h1>
        <p class="text-sm text-slate-500" style="color: aliceblue;">
            Ubah data kendaraan di bawah ini dengan informasi terbaru.
        </p>
    </div>

    {{-- FORM --}}
    <div class="bg-white p-6 rounded-xl shadow-md">
        <form id="editKendaraanForm" action="{{ url('/kendaraan/update/'.$kendaraan->id_kendaraan) }}" method="POST" class="space-y-6 font-medium text-slate-700">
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
                    <label class="block text-sm mb-1" for="jumlah_kursi">Jumlah Kursi</label>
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
                   class="px-4 py-2 text-sm font-semibold text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300">
                    Batal
                </a>
                <button id="submitBtn" type="submit" style="margin-left: 5px;"
                    class="px-4 py-2 text-sm font-semibold text-white bg-blue-500 hover:bg-blue-400 rounded-lg shadow-md">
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
