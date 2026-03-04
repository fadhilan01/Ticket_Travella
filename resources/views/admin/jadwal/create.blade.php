@extends('template.layout_admin')

@section('content')

<div class="w-full px-6 py-6 mx-auto">

  {{-- NAVBAR --}}
  <nav class="relative flex flex-wrap items-center justify-between px-0 py-2 mb-6 mx-0 transition-all ease-in shadow-none duration-250 rounded-2xl lg:flex-nowrap lg:justify-start">
    <div class="flex items-center justify-between w-full px-4 py-1 mx-auto flex-wrap-inherit">
      <div>
        <ol class="flex flex-wrap pt-1 mr-12 bg-transparent rounded-lg sm:mr-16">
          <li class="text-sm leading-normal text-white opacity-50">Pages</li>
          <li class="text-sm pl-2 capitalize leading-normal text-white before:float-left before:pr-2 before:text-white before:content-['/']">
            Jadwal
          </li>
        </ol>
        <h6 class="mb-0 font-bold text-white capitalize">Tambah Jadwal</h6>
      </div>
    </div>
  </nav>

  {{-- CARD FORM --}}
  <div class="relative flex flex-col min-w-0 break-words bg-white border-0 shadow-soft-xl rounded-2xl bg-clip-border">

    <div class="p-6 pb-0 mb-0 bg-white border-b-0 rounded-t-2xl">
      <h6 class="mb-0">Form Tambah Jadwal</h6>
      <p class="text-sm text-slate-500">Isi data jadwal dengan benar</p>
    </div>

    <div class="flex-auto p-6">
        <form id="createForm" action="{{ url('/jadwal/store') }}" method="POST">
            @csrf

            <div class="mb-4">
            <label class="block mb-1 text-sm font-semibold text-slate-700">Rute</label>
            <select id="id_rute" name="id_rute" required
                class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg">
                <option value="">-- Pilih Rute --</option>
                @foreach($rute as $r)
                <option value="{{ $r->id_rute }}" data-harga="{{ $r->harga }}">
                    {{ $r->kota_asal }} → {{ $r->kota_tujuan }}
                </option>
                @endforeach
            </select>
            </div>

            <div id="wrap_harga_rute" class="mb-4 hidden">
                <label class="block mb-1 text-sm font-semibold">Harga Rute</label>
                <input type="number" id="harga_rute"
                    style="color: rgb(50, 100, 237)" class="font-semibold w-full px-4 py-2 border rounded-lg bg-gray-100 text-blue-600" readonly>
            </div>

            <div class="mb-4">
            <label class="block mb-1 text-sm font-semibold text-slate-700">Kendaraan</label>
            <select id="id_kendaraan" name="id_kendaraan" required
                class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg">
                <option value="">-- Pilih Kendaraan --</option>
                @foreach($kendaraan as $k)
                <option value="{{ $k->id_kendaraan }}"
                    data-type="{{ $k->type }}"
                    data-kursi="{{ $k->jumlah_kursi }}"
                    data-harga="{{ $k->harga }}">
                    {{ $k->nama_kendaraan }}
                </option>
                @endforeach
            </select>
            </div>
            
            <div id="wrap_type" class="mb-4 hidden">
                <label class="block mb-1 text-sm font-semibold">Type</label>
                <input type="text" id="type"
                   style="color: rgb(50, 100, 237)" class="font-semibold w-full px-4 py-2 border rounded-lg bg-gray-100" readonly>
            </div>

            <div id="wrap_jumlah_kursi" class="mb-4 hidden">
                <label class="block mb-1 text-sm font-semibold">Jumlah Kursi</label>
                <input type="number" id="jumlah_kursi"
                   style="color: rgb(50, 100, 237)" class="font-semibold w-full px-4 py-2 border rounded-lg bg-gray-100" readonly>
            </div>


            <div id="wrap_harga_kendaraan" class="mb-4 hidden">
                <label class="block mb-1 text-sm font-semibold">Harga Kendaraan</label>
                <input type="number" id="harga_kendaraan"
                   style="color: rgb(50, 100, 237)" class="font-semibold w-full px-4 py-2 border rounded-lg bg-gray-100" readonly>
            </div>

            <div class="mb-4">
                <label class="block mb-1 text-sm font-semibold">Jumlah Kursi Tersedia</label>
                <input type="number" id="jumlah_kursi_tersedia" name="jumlah_kursi_tersedia"
                    class="w-full px-4 py-2 border rounded-lg" readonly>
            </div>

            <div class="mb-6">
                <label class="block mb-2 text-sm font-semibold text-slate-700">Total Harga</label>

                <div class="relative">
                    <input type="text" id="total_harga_display"
                    class="w-full pl-10 pr-4 py-3 text-lg font-bold text-green-700 border-2 border-green-400 rounded-xl bg-green-50 shadow-md focus:outline-none"
                    value="Rp 0" readonly>
                </div>

                <input type="hidden" id="total_harga">
            </div>

            <div class="mb-4">
            <label class="block mb-1 text-sm font-semibold">Tanggal</label>
            <input type="date" name="tanggal" required class="w-full px-4 py-2 border rounded-lg">
            </div>

            <div class="mb-4">
            <label class="block mb-1 text-sm font-semibold">Waktu</label>
            <input type="time" name="waktu" required class="w-full px-4 py-2 border rounded-lg">
            </div>

            <div class="flex justify-end space-x-2">
            <a href="{{ url('/jadwal') }}" class="mr-2 px-4 py-2 text-xs font-bold text-white bg-slate-500 rounded-lg">Kembali</a>
            <button id="submitBtn" type="button" class="px-4 py-2 text-xs font-bold text-white bg-blue-500 rounded-lg">Simpan</button>
            </div>

        </form>

    </div>

  </div>

</div>
<script>
    function formatRupiah(angka) {
    return 'Rp ' + angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }

    function hitungTotal() {
    let rute = parseInt(document.getElementById('harga_rute').value) || 0;
    let kendaraan = parseInt(document.getElementById('harga_kendaraan').value) || 0;
    let total = rute + kendaraan;

    document.getElementById('total_harga').value = total;
    document.getElementById('total_harga_display').value = formatRupiah(total);
    }

    // === EVENT RUTE ===
    document.getElementById('id_rute').addEventListener('change', function() {
    let harga = this.options[this.selectedIndex].dataset.harga || 0;
    document.getElementById('harga_rute').value = harga;

    // tampilkan harga rute
    document.getElementById('wrap_harga_rute').classList.remove('hidden');

    hitungTotal();
    });

    document.getElementById('id_kendaraan').addEventListener('change', function() {
    let type = this.options[this.selectedIndex].dataset.type || '';
    let kursi = this.options[this.selectedIndex].dataset.kursi || 0;
    let harga = this.options[this.selectedIndex].dataset.harga || 0;

    document.getElementById('type').value = type;
    document.getElementById('jumlah_kursi').value = kursi;
    document.getElementById('harga_kendaraan').value = harga;
    document.getElementById('jumlah_kursi_tersedia').value = kursi;

    document.getElementById('wrap_type').classList.remove('hidden');
    document.getElementById('wrap_jumlah_kursi').classList.remove('hidden');
    document.getElementById('wrap_harga_kendaraan').classList.remove('hidden');

    hitungTotal();
    });
</script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('createForm');
    const submitBtn = document.getElementById('submitBtn');

    submitBtn.addEventListener('click', function() {
        Swal.fire({
            title: 'Apakah Anda yakin ingin menambahkan jadwal?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, Tambah',
            cancelButtonText: 'Batal',
            reverseButtons: true,
            buttonsStyling: false,
            customClass: {
                confirmButton: 'swal2-confirm-save',
                cancelButton: 'swal2-cancel-save'
            }
        }).then((result) => {
            if(result.isConfirmed){
                Swal.fire({
                    title: 'Menyimpan...',
                    allowOutsideClick: false,
                    didOpen: () => Swal.showLoading()
                });

                setTimeout(() => form.submit(), 100);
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
    margin-left: 8px;
    border-radius: 8px;
    padding: 8px 20px;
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
