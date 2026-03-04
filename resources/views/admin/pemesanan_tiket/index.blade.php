@extends('template.layout_admin')

@section('content')

<style>
  .badge-edit {
    background-color: #f59e0b; 
    color: white;
  }
  .badge-delete {
    background-color: #ef4444; 
    color: white;
  }  
  .badge-balik {
    background-color: #4bd832; 
    color: white;
  }

  .badge-lunas   { background-color: #22c55e; color: white; }
  .badge-pending { background-color: #eab308; color: white; }
  .badge-expired { background-color: #ef4444; color: white; }
  .badge-batal   { background-color: #3b82f6; color: white; }

  .badge-status {
    padding: 4px 10px;
    font-size: 0.75rem;
    font-weight: 600;
    border-radius: 9px;
    display: inline-block;
    text-transform: capitalize;
  }
  .badge-gray {
    background-color: #e5e7eb;
    color: #374151;
  }

  .badge-seat {
    background-color: #2563eb;
    color: white;
    border-radius: 6px;
    padding: 2px 6px;
    font-size: 11px;
    font-weight: bold;
    display: inline-flex;
    align-items: center;
    gap: 3px;
  }

  .badge-location {
    background-color: #f3f4f6;
    border-radius: 6px;
    padding: 6px;
    margin-bottom: 4px;
  }

  .btn-edit {
    background-color: #f59e0b;
    color: white;
    padding: 5px 10px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 600;
    margin-right: 4px;
  }

  .btn-edit:hover {
    background-color: #d97706;
  }

  .btn-delete {
    background-color: #ef4444;
    color: white;
    padding: 5px 10px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 600;
  }

  .btn-delete:hover {
    background-color: #dc2626;
  }

  .btn-konfirmasi {
    background-color: #22c55e;
    color: white;
    margin-right: 4px;
    padding: 5px 10px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 600;
  }

  .btn-konfirmasi:hover {
    background-color: #16a34a;
  }

  .spinner {
    width: 40px;
    height: 40px;
    border: 4px solid #e5e7eb;
    border-top: 4px solid #22c55e;
    border-radius: 50%;
    animation: spin 0.8s linear infinite;
    margin: auto;
  }

  @keyframes spin {
      to { transform: rotate(360deg); }
  }
</style>

<div class="w-full px-6 py-6 mx-auto">

  <nav class="relative flex flex-wrap items-center justify-between px-0 py-2 mb-6 rounded-2xl shadow-sm">
    <div class="flex items-center justify-between w-full px-4 py-1 flex-wrap">

      <div>
        <ol class="flex flex-wrap pt-1 mr-12 bg-transparent rounded-lg sm:mr-16">
          <li class="text-sm text-white opacity-50">Pages</li>
          <li class="text-sm pl-2 capitalize text-white before:content-['/']">
            Data Pemesanan Tiket
          </li>
        </ol>
        <h6 class="mb-0 font-bold text-white capitalize">Data Pemesanan Tiket</h6>
      </div>

      <div class="flex items-center mt-2 sm:mt-0">
        <div class="relative w-56 md:w-64">
          <span class="absolute inset-y-0 left-0 flex items-center justify-center w-10 text-slate-400 pointer-events-none">
            <i class="fas fa-search"></i>
          </span>
          <input type="text"
                 id="searchPemesananTiket"
                 class="w-full pl-12 pr-3 py-2 text-sm border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500"
                 placeholder="Cari Data...">
        </div>
      </div>

    </div>
  </nav>

  <div class="relative flex flex-col bg-white shadow-soft-xl rounded-2xl">

    <div class="p-6 pb-0 mb-0 bg-white rounded-t-2xl">
      <div class="flex items-center justify-between">
        <h6 class="mb-0">Data Pemesanan Tiket</h6>
        <a href="{{ url('/pemesanan_tiket/create') }}" class="inline-block px-4 py-2 text-xs font-bold text-white uppercase rounded-lg bg-blue-500 hover:bg-blue-600">
          + Tambah Data
        </a>
      </div>
      <hr style="border-top: 2px solid #85888d; margin-top:16px; margin-bottom: 2px;" />
    </div>

    <div class="flex-auto p-6 px-0 pt-0 pb-2">
      <div class="overflow-x-auto">
        <table class="items-center w-full mb-0 align-top text-slate-500">
          <thead class="bg-gray-50">
            <tr>
                <th class="px-4 py-3 text-center text-xs font-bold uppercase">No</th>
                <th class="px-4 py-3 text-left text-xs font-bold uppercase">Akun Pemesan</th>
                <th class="px-4 py-3 text-left text-xs font-bold uppercase">Tiket</th>
                <th class="px-4 py-3 text-left text-xs font-bold uppercase">Titik Jemput & Turun</th>
                <th class="px-4 py-3 text-left text-xs font-bold uppercase">Penumpang & Kursi</th>
                <th class="px-4 py-3 text-center text-xs font-bold uppercase">Jumlah Tiket</th>
                <th class="px-4 py-3 text-center text-xs font-bold uppercase">Kode Booking</th>
                <th class="px-4 py-3 text-right text-xs font-bold uppercase">Total Harga</th>
                <th class="px-4 py-3 text-center text-xs font-bold uppercase">Status</th>
                <th class="px-4 py-3 text-center text-xs font-bold uppercase">Aksi</th>
            </tr>
          </thead>

          <tbody id="kendaraanTableBody">
            @forelse ($pemesanan_tiket as $data)
            <tr class="border-b hover:bg-gray-50">

              <td class="px-4 py-3 text-center">
                  {{ $loop->iteration }}
              </td>

              {{-- AKUN PEMESAN --}}
              <td class="px-4 py-3">
                  <div class="font-semibold text-slate-700">
                      {{ $data->user->name }}
                  </div>
                  <div class="text-xs text-gray-500">
                      {{ $data->user->email }}
                  </div>
              </td>

              {{-- TIKET --}}
              <td class="px-4 py-3">
                  <div class="flex flex-col gap-1 text-xs">

                      {{-- BADGE RUTE --}}
                      <span style="background: #db2cee;" class="badge-status text-white text-center font-semibold">
                          {{ $data->jadwal->rute->kota_asal }}
                          →
                          {{ $data->jadwal->rute->kota_tujuan }}
                      </span>

                      {{-- BADGE DETAIL --}}
                      <span class="badge-status badge-gray text-left mt-1">

                          <div class="flex items-center gap-2">
                              <i class="fas fa-calendar-alt text-gray-500 w-4"></i>
                              <span style="margin-left: 10px;">
                                  {{ \Carbon\Carbon::parse($data->jadwal->tanggal)->format('d M Y') }}
                              </span>
                          </div>

                          <div class="flex items-center gap-2">
                              <i class="fas fa-clock text-gray-500 w-4"></i>
                              <span style="margin-left: 10px;">
                                  {{ $data->jadwal->waktu }}
                              </span>
                          </div>

                          <div class="flex items-center gap-2">
                              <i class="fas fa-car text-gray-500 w-4"></i>
                              <span style="margin-left: 10px;">
                                  {{ $data->jadwal->kendaraan->nama_kendaraan }}
                              </span>
                          </div>

                          <div class="flex items-center gap-2">
                              <i class="fas fa-tag text-gray-500 w-4"></i>
                              <span style="margin-left: 10px;">
                                  {{ $data->jadwal->kendaraan->type ?? '-' }}
                              </span>
                          </div>

                          <div class="flex items-center gap-2 font-semibold text-green-600">
                              <i class="fas fa-money-bill-wave w-4"></i>
                              <span style="margin-left: 10px;">
                                  Rp {{ number_format($data->jadwal->total_harga,0,',','.') }} / tiket
                              </span>
                          </div>
                      </span>
                  </div>
              </td>



              {{-- TITIK JEMPUT & TURUN --}}
              @php
                $ids = explode(',', $data->id_titik_jemput_turun);
                $pickup = \App\Models\Titik_Jemput_Turun::find($ids[0] ?? null);
                $dropoff = \App\Models\Titik_Jemput_Turun::find($ids[1] ?? null);
              @endphp

              <td class="px-4 py-3 text-xs">
                <div class="badge-location">
                    <div style="background: #22c55e; color: white; margin-bottom: 5px;" class="badge-status font-semibold text-green-600 flex items-center gap-1">
                        <i class="fas fa-map-marker-alt"></i>
                        Jemput
                    </div>
                    <div class="font-semibold">
                        {{ $pickup?->nama_titik }}
                    </div>
                    <div class="text-gray-500">
                        {{ $pickup?->alamat }}
                    </div>
                </div>

                <div class="badge-location">
                    <div style="background: #ef4444; color: white; margin-bottom: 5px;" class="badge-status font-semibold text-red-600 flex items-center gap-1">
                        <i class="fas fa-flag-checkered"></i>
                        Turun
                    </div>
                    <div class="font-semibold">
                        {{ $dropoff?->nama_titik }}
                    </div>
                    <div class="text-gray-500">
                        {{ $dropoff?->alamat }}
                    </div>
                </div>
              </td>


              {{-- PENUMPANG & KURSI --}}
            <td class="px-4 py-3 text-xs">
                @php
                $penumpang = explode(',', $data->nama_penumpang);
                $kursi = explode(',', $data->nomor_kursi_dipilih);
                @endphp

                @foreach($penumpang as $i => $nama)
                <div class="flex items-center gap-2 mb-1">
                    <span class="badge-seat">
                        <i class="fas fa-archive"></i>
                        {{ $kursi[$i] ?? '-' }}
                    </span>
                    <span class="font-medium font-semibold" style="margin-left: 3px;">
                        {{ $nama }}
                    </span>
                </div>
                @endforeach

              </td>


              {{-- JUMLAH --}}
              <td class="px-4 py-3 text-center font-semibold">
                  {{ $data->jumlah_tiket_dipesan }}
              </td>

              {{-- KODE BOOKING --}}
              <td class="px-4 py-3 text-center font-mono text-blue-600">
                  {{ $data->kode_booking }}
              </td>

              {{-- TOTAL --}}
              <td class="px-4 py-3 text-right font-semibold text-green-600 text-lg">
                  Rp {{ number_format($data->total_harga,0,',','.') }}
              </td>

              {{-- STATUS --}}
              <td class="px-4 py-3 text-center">
                  @if(strtolower($data->status) === 'pending')
                      <div class="text-xs text-red-500 font-semibold mb-1 countdown"
                          data-created="{{ $data->created_at->timestamp }}">
                          30:00
                      </div>
                  @endif

                  <span class="badge-status badge-{{ strtolower($data->status) }}">
                      {{ $data->status }}
                  </span>
              </td>

              {{-- AKSI --}}
              <td class="px-4 py-3 text-center">
                <div class="flex justify-center gap-2">

                  {{-- tombol konfirmasi --}}
                  @if(strtolower($data->status) == 'pending')
                    <a href="javascript:void(0)"
                      class="btn-konfirmasi"
                      onclick="konfirmasiTF('{{ url('/pemesanan_tiket/konfirmasi/'.$data->id_pemesanan_tiket) }}')">
                      <i class="fas fa-check"></i> Konfirmasi TF
                    </a>
                  @endif

                  <a href="{{ url('/pemesanan_tiket/edit/'.$data->id_pemesanan_tiket) }}"
                    class="btn-edit">
                    <i class="fas fa-edit"></i> Edit
                  </a>

                  <a href="javascript:void(0)"
                    class="btn-delete"
                    onclick="hapusData('{{ url('/pemesanan_tiket/destroy/'.$data->id_pemesanan_tiket) }}')">
                    <i class="fas fa-trash"></i> Hapus
                  </a>
                </div>
              </td>


            </tr>
            @empty
            <tr>
            <td colspan="10" class="text-center py-6 text-gray-400">
            Tidak ada data
            </td>
            </tr>
            @endforelse

          </tbody>

        </table>
      </div>
    </div>

  </div>

</div>

<script>
  function hapusData(url) {

      const overlay = document.createElement("div");
      overlay.style.position = "fixed";
      overlay.style.inset = "0";
      overlay.style.background = "rgba(0,0,0,0.4)";
      overlay.style.display = "flex";
      overlay.style.justifyContent = "center";
      overlay.style.alignItems = "center";
      overlay.style.zIndex = "9999";

      const box = document.createElement("div");
      box.style.background = "#fff";
      box.style.padding = "20px 25px";
      box.style.borderRadius = "10px";
      box.style.textAlign = "center";
      box.style.width = "300px";
      box.style.boxShadow = "0 5px 20px rgba(0,0,0,0.2)";

      box.innerHTML = `
          <h3 style="margin-bottom:10px;font-weight:bold;color:#ef4444;">
              Hapus Data
          </h3>
          <p style="margin-bottom:20px;">
              Yakin ingin menghapus data ini?
          </p>
          <button id="btnTidak"
              style="margin-right:8px;padding:6px 12px;border:none;border-radius:6px;background:#e5e7eb;">
              Tidak
          </button>
          <button id="btnYa"
              style="padding:6px 12px;border:none;border-radius:6px;background:#ef4444;color:white;">
              Ya
          </button>
      `;

      overlay.appendChild(box);
      document.body.appendChild(overlay);

      document.getElementById("btnTidak").onclick = function() {
          document.body.removeChild(overlay);
      };

      document.getElementById("btnYa").onclick = function() {
          document.body.removeChild(overlay);
          document.getElementById("loadingOverlay").style.display = "flex";

          setTimeout(function(){
              window.location.href = url;
          }, 800);
      };
  }


  document.addEventListener('DOMContentLoaded', function() {
      const searchInput = document.getElementById('searchPemesananTiket');
      const tableBody = document.getElementById('kendaraanTableBody');
      const rows = tableBody.getElementsByTagName('tr');

      searchInput.addEventListener('input', function() {
          const query = this.value.toLowerCase();

          Array.from(rows).forEach(row => {

              // Ambil seluruh isi text dalam baris
              const rowText = row.textContent.toLowerCase();

              if (rowText.includes(query)) {
                  row.style.display = '';
              } else {
                  row.style.display = 'none';
              }

          });
      });
  });

  function konfirmasiTF(url) {
    const overlay = document.createElement("div");
    overlay.style.position = "fixed";
    overlay.style.top = "0";
    overlay.style.left = "0";
    overlay.style.width = "100%";
    overlay.style.height = "100%";
    overlay.style.background = "rgba(0,0,0,0.4)";
    overlay.style.display = "flex";
    overlay.style.justifyContent = "center";
    overlay.style.alignItems = "center";
    overlay.style.zIndex = "9999";

    const box = document.createElement("div");
    box.style.background = "#fff";
    box.style.padding = "25px";
    box.style.borderRadius = "12px";
    box.style.textAlign = "center";
    box.style.width = "320px";
    box.style.boxShadow = "0 10px 25px rgba(0,0,0,0.2)";

    box.innerHTML = `
        <h3 style="font-weight:bold;margin-bottom:10px;">
            Konfirmasi Pembayaran
        </h3>
        <p style="margin-bottom:20px;">
            Yakin ingin konfirmasi pembayaran transfer ini?
        </p>
        <div style="display:flex;justify-content:center;gap:10px;">
            <button id="batalTF" 
                style="padding:6px 14px;border:none;border-radius:6px;background:#e5e7eb;">
                Batal
            </button>
            <button id="yaTF" 
                style="padding:6px 14px;border:none;border-radius:6px;background:#22c55e;color:white;">
                Ya, Konfirmasi
            </button>
        </div>
    `;

    overlay.appendChild(box);
    document.body.appendChild(overlay);

    document.getElementById("batalTF").onclick = function() {
        document.body.removeChild(overlay);
    };

    document.getElementById("yaTF").onclick = function() {

        document.body.removeChild(overlay); // tutup modal konfirmasi
        document.getElementById("loadingOverlay").style.display = "flex";

        setTimeout(function(){
            window.location.href = url;
        }, 1000);
    };
  }
  
  //timer di status
  document.addEventListener("DOMContentLoaded", function () {
      const countdownElements = document.querySelectorAll('.countdown');

      countdownElements.forEach(function (element) {
          const createdAt = new Date(element.dataset.created * 1000);
          const endTime = new Date(createdAt.getTime() + 30 * 60 * 1000);

          function updateTimer() {
              const now = new Date();
              const diff = endTime - now;

              if (diff <= 0) {
                  element.innerHTML = "Waktu Habis";
                  element.classList.remove("text-red-500");
                  element.classList.add("text-gray-500");
                  return;
              }

              const minutes = Math.floor(diff / 60000);
              const seconds = Math.floor((diff % 60000) / 1000);

              element.innerHTML =
                  String(minutes).padStart(2, '0') + ":" +
                  String(seconds).padStart(2, '0');
          }

          updateTimer();
          setInterval(updateTimer, 1000);
      });
  });
</script>

@if(session('success'))
<script>
  Swal.fire({
    icon: 'success',
    title: 'Berhasil!',
    text: '{{ session('success') }}',
    timer: 3000,
    showConfirmButton: false
  });
</script>
@endif


<div id="loadingOverlay" 
     style="
        display:none;
        position:fixed;
        inset:0;
        background:rgba(0,0,0,0.4);
        justify-content:center;
        align-items:center;
        z-index:9999;
     ">
    <div style="
        background:white;
        padding:30px 40px;
        border-radius:12px;
        text-align:center;
        box-shadow:0 5px 20px rgba(0,0,0,0.2);
    ">
        <div class="spinner"></div>
        <div style="margin-top:15px;font-weight:600;">
            Memproses...
        </div>
    </div>
</div>

@endsection
