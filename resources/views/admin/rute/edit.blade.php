@extends('template.layout_admin')

@section('content')

<div class="w-full px-6 py-6 mx-auto font-sans">

    {{-- HEADER --}}
    <div class="mb-8">
        <h1 style="margin-bottom: -10px; " class="text-2xl font-extrabold text-white border-b-2 border-slate-300 pb-2">
            Edit Rute
        </h1>
        <p class="text-sm text-white ml-1">
            Ubah data rute di bawah ini dengan informasi terbaru.
        </p>
    </div>

    {{-- FORM --}}
    <div class="bg-white p-6 rounded-xl shadow-md">
        <form id="editRuteForm" action="{{ url('/rute/update/'.$rute->id_rute) }}" method="POST" class="space-y-6 font-medium text-slate-700">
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
                <button id="submitBtn" type="submit"
                    class="px-4 py-2 text-sm font-semibold text-white bg-blue-500 hover:bg-blue-400 rounded-lg shadow-md">
                    Simpan
                </button>
            </div> 
        </form>
    </div>
</div>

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


<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {

    const form = document.getElementById('editRuteForm');
    const submitBtn = form.querySelector('button[type="submit"]');

    form.addEventListener('submit', function(e) {

        e.preventDefault();

        Swal.fire({
            title: 'Simpan Perubahan?',
            text: 'Pastikan data rute sudah benar.',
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

                Swal.fire({
                    title: 'Menyimpan...',
                    text: 'Tunggu sebentar',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    didOpen: () => {

                        Swal.showLoading();

                        submitBtn.disabled = true;
                        submitBtn.innerHTML = 'Menyimpan...';

                        setTimeout(() => {
                            form.submit();
                        }, 300);

                    }
                });

            }

        });

    });

});
</script>




@endsection
