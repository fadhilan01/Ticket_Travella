@extends('template.layout_admin')

@section('content')

<div class="w-full px-6 py-6 mx-auto">

  {{-- NAVBAR --}}
  <nav class="relative flex flex-wrap items-center justify-between px-0 py-2 mb-6 rounded-2xl shadow-sm">
    <div class="flex items-center justify-between w-full px-4 py-1 flex-wrap">
      <div>
        <h6 class="mb-0 font-bold text-white">Edit Jadwal</h6>
        <p class="text-sm text-white opacity-70">Perbarui data jadwal</p>
      </div>
    </div>
  </nav>

  {{-- CARD --}}
  <div class="bg-white shadow-soft-xl rounded-2xl p-6">

    <form action="{{ url('/jadwal/update/'.$jadwal->id_jadwal) }}" method="POST">
      @csrf

      <div class="mb-4">
        <label class="block mb-1 text-sm font-semibold">Rute</label>
        <select id="id_rute" name="id_rute" class="w-full px-4 py-2 border rounded-lg">
          @foreach($rute as $r)
            <option value="{{ $r->id_rute }}"
              data-harga="{{ $r->harga }}"
              {{ $jadwal->id_rute == $r->id_rute ? 'selected' : '' }}>
              {{ $r->kota_asal }} → {{ $r->kota_tujuan }}
            </option>
          @endforeach
        </select>
      </div>

      <div class="mb-4">
        <label class="block mb-1 text-sm font-semibold">Harga Rute</label>
        <input type="number" id="harga_rute" style="color: rgb(50, 100, 237)" class="font-bold w-full px-4 py-2 bg-gray-100 rounded-lg" readonly>
      </div>

      <div class="mb-4">
        <label class="block mb-1 text-sm font-semibold">Kendaraan</label>
        <select id="id_kendaraan" name="id_kendaraan" class="w-full px-4 py-2 border rounded-lg">
          @foreach($kendaraan as $k)
            <option value="{{ $k->id_kendaraan }}"
              data-kursi="{{ $k->jumlah_kursi }}"
              data-harga="{{ $k->harga }}"
              data-type="{{ $k->type }}"
              {{ $jadwal->id_kendaraan == $k->id_kendaraan ? 'selected' : '' }}>
              {{ $k->nama_kendaraan }}
            </option>
          @endforeach
        </select>
      </div>

      {{-- KURSI & HARGA KENDARAAN --}}
      <div class="grid grid-cols-2 gap-4">
          <div>
            <label class="block mb-1 text-sm font-semibold">Type</label>
            <input type="text" style="color: rgb(50, 100, 237)" id="type" class="font-bold w-full px-4 py-2 bg-gray-100 rounded-lg" readonly>
          </div>
          <div>
            <label class="block mb-1 text-sm font-semibold">Jumlah Kursi</label>
            <input type="number" style="color: rgb(50, 100, 237)" id="jumlah_kursi" class="font-bold w-full px-4 py-2 bg-gray-100 rounded-lg" readonly>
          </div>

          <div>
            <label class="block mb-1 text-sm font-semibold">Harga Kendaraan</label>
            <input type="number" style="color: rgb(50, 100, 237)" id="harga_kendaraan" class="font-bold w-full px-4 py-2 bg-gray-100 rounded-lg" readonly>
          </div>
      </div>

      <div class="mb-4 mt-4">
        <label class="block mb-1 text-sm font-semibold">Kursi Tersedia</label>
        <input type="number" name="jumlah_kursi_tersedia" value="{{ $jadwal->jumlah_kursi_tersedia }}" class="w-full px-4 py-2 border rounded-lg">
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

      <div class="grid grid-cols-2 gap-4">
        <div>
          <label class="block mb-1 text-sm font-semibold">Tanggal</label>
          <input type="date" name="tanggal" value="{{ $jadwal->tanggal }}" class="w-full px-4 py-2 border rounded-lg">
        </div>
        <div>
          <label class="block mb-1 text-sm font-semibold">Waktu</label>
          <input type="time" name="waktu" value="{{ $jadwal->waktu }}" class="w-full px-4 py-2 border rounded-lg">
        </div>
      </div>

      <div class="flex justify-end mt-6 gap-2">
        <a href="{{ url('/jadwal') }}" class="mr-2 px-4 py-2 text-xs font-bold text-white bg-slate-500 rounded-lg">Batal</a>
        <button type="button" id="btn-update" class="px-4 py-2 text-xs font-bold text-white bg-blue-500 rounded-lg">Update</button>
      </div>

    </form>

  </div>
</div>

<style>
/* Custom style tombol SweetAlert2 */
.swal2-confirm {
    background-color: #2563eb !important; /* biru */
    color: #fff !important;
    font-weight: 600;
    padding: 0.5rem 1.5rem;
    border-radius: 0.5rem;
    box-shadow: 0 4px 6px rgba(65, 177, 247, 0.728);
}
.swal2-confirm:hover {
    background-color: #1e40af !important; /* biru gelap */
    transform: scale(1.05);
    transition: background-color 0.3s, transform 0.3s;

}

.swal2-cancel {
    background-color: #ef4444 !important; /* merah */
    color: #fff !important;
    font-weight: 600;
    padding: 0.5rem 1.5rem;
    border-radius: 0.5rem;
    box-shadow: 0 4px 6px rgba(239, 68, 68, 0.728);
}
.swal2-cancel:hover {
    background-color: #b91c1c !important; /* merah gelap */
    transform: scale(1.05);
    transition: background-color 0.3s, transform 0.3s;
}
</style>

<script>
function formatRupiah(angka) {
  return 'Rp ' + angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
  }

  function hitungTotal() {
    let rute = parseInt(document.getElementById('harga_rute').value) || 0;
    let ken  = parseInt(document.getElementById('harga_kendaraan').value) || 0;
    let total = rute + ken;

    document.getElementById('total_harga').value = total;
    document.getElementById('total_harga_display').value = formatRupiah(total);
  }

  function loadRute() {
    const id_rute = document.getElementById('id_rute');
    const harga_rute = document.getElementById('harga_rute');

    let opt = id_rute.options[id_rute.selectedIndex];
    harga_rute.value = opt.dataset.harga || 0;

    hitungTotal();
  }

  function loadKendaraan() {
    const id_kendaraan = document.getElementById('id_kendaraan');
    const type = document.getElementById('type');
    const jumlah_kursi = document.getElementById('jumlah_kursi');
    const harga_kendaraan = document.getElementById('harga_kendaraan');

    let opt = id_kendaraan.options[id_kendaraan.selectedIndex];

    type.value = opt.dataset.type || '';
    jumlah_kursi.value = opt.dataset.kursi || 0;
    harga_kendaraan.value = opt.dataset.harga || 0;

    hitungTotal();
  }


  document.getElementById('id_rute').addEventListener('change', loadRute);
  document.getElementById('id_kendaraan').addEventListener('change', loadKendaraan);

  // 🔥 Saat pertama kali load edit page
  loadRute();
  loadKendaraan();



  const btnUpdate = document.getElementById('btn-update');
  const form = btnUpdate.closest('form'); // ambil form parent

  btnUpdate.addEventListener('click', function(e) {
    e.preventDefault(); // hentikan submit otomatis

    Swal.fire({
      title: 'Apakah Anda yakin?',
      text: "Data jadwal akan diperbarui!",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Ya, perbarui!',
      cancelButtonText: 'Batal',
      reverseButtons: true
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
    })
  });
</script>


@endsection
