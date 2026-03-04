<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\Customer\AccountController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\KendaraanController;
use App\Http\Controllers\Pemesanan_TiketController;
use App\Http\Controllers\RuteController;
use App\Http\Controllers\SesiController;
use App\Http\Controllers\Titik_Jemput_TurunController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Customer\TicketController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Models\Pemesanan_Tiket;
use Illuminate\Support\Facades\Mail;

// Route::get('/', function () {
//     return view('template.layout_admin');
// });

Route::middleware(['guest'])->group(function () {
    Route::get('/', [SesiController::class, 'index'])->name('login');
    Route::post('/', [SesiController::class, 'login']);

    //bagian Registrasi
    Route::get('/register', [SesiController::class, 'registerPage'])->name('register');
    Route::post('/register', [SesiController::class, 'register']);
});
Route::get('/home', function() {
    return redirect('/admin');
});


Route::middleware('auth')->group(function(){
    Route::get('/admin', [AdminController::class, 'index']);
    Route::get('/dashboard', [AdminController::class, 'admin'])->middleware('userAkses:admin');
    Route::get('/customer', [AdminController::class, 'customer'])->middleware('userAkses:customer');

    //dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');

    //user
    Route::get('/user', [UserController::class, 'index']);
    Route::get('/user/create', [UserController::class, 'create']);
    Route::post('/user/store', [UserController::class, 'store']);
    Route::get('/user/edit/{id}', [UserController::class, 'edit']);
    Route::post('/user/update/{id}', [UserController::class, 'update']);
    Route::get('/user/destroy/{id}', [UserController::class, 'destroy']);

    //rute
    Route::get('/rute', [RuteController::class, 'index']);
    Route::get('/rute/create', [RuteController::class, 'create']);
    Route::post('/rute/store', [RuteController::class, 'store']);
    Route::post('/rute/reverse', [RuteController::class, 'reverse'])->name('rute.reverse')->middleware('auth');
    Route::get('/rute/edit/{id}', [RuteController::class, 'edit']);
    Route::post('/rute/update/{id}', [RuteController::class, 'update']);
    Route::get('/rute/destroy/{id}', [RuteController::class, 'destroy']);

    //kendaraan
    Route::get('/kendaraan', [KendaraanController::class, 'index']);
    Route::get('/kendaraan/create', [KendaraanController::class, 'create']);
    Route::post('/kendaraan/store', [KendaraanController::class, 'store']);
    Route::get('/kendaraan/edit/{id}', [KendaraanController::class, 'edit']);
    Route::post('/kendaraan/update/{id}', [KendaraanController::class, 'update']);
    Route::get('/kendaraan/destroy/{id}', [KendaraanController::class, 'destroy']);

    //jadwal
    Route::get('/jadwal', [JadwalController::class, 'index']);
    Route::get('/jadwal/create', [JadwalController::class, 'create']);
    Route::post('/jadwal/store', [JadwalController::class, 'store']);
    Route::get('/jadwal/edit/{id}', [JadwalController::class, 'edit']);
    Route::post('/jadwal/update/{id}', [JadwalController::class, 'update']);
    Route::get('/jadwal/destroy/{id}', [JadwalController::class, 'destroy']);

    //titik jemput turun
    Route::get('/titik_jemput_turun', [Titik_Jemput_TurunController::class, 'index']);
    Route::get('/titik_jemput_turun/create', [Titik_Jemput_TurunController::class, 'create']);
    Route::post('/titik_jemput_turun/store', [Titik_Jemput_TurunController::class, 'store']);
    Route::get('/titik_jemput_turun/edit/{id}', [Titik_Jemput_TurunController::class, 'edit']);
    Route::post('/titik_jemput_turun/update/{id}', [Titik_Jemput_TurunController::class, 'update']);
    Route::get('/titik_jemput_turun/destroy/{id}', [Titik_Jemput_TurunController::class, 'destroy']);

    //pemesanan tiket
    Route::get('/pemesanan_tiket', [Pemesanan_TiketController::class, 'index'])->name('pemesanan_tiket.index');
    Route::get('/pemesanan_tiket/create', [Pemesanan_TiketController::class, 'create'])->name('pemesanan_tiket.create');
    Route::post('/pemesanan_tiket/store', [Pemesanan_TiketController::class, 'store'])->name('pemesanan_tiket.store');
    Route::get('/pemesanan_tiket/edit/{id}', [Pemesanan_TiketController::class, 'edit'])->name('pemesanan_tiket.edit');
    Route::post('/pemesanan_tiket/update/{id}', [Pemesanan_TiketController::class, 'update'])->name('pemesanan_tiket.update');
    Route::get('/pemesanan_tiket/destroy/{id}', [Pemesanan_TiketController::class, 'destroy'])->name('pemesanan_tiket.destroy');
    Route::get('/pemesanan_tiket/konfirmasi/{id}', [Pemesanan_TiketController::class, 'konfirmasi'])->name('pemesanan_tiket.konfirmasi');

    //laporan
    Route::get('/laporan/penjualan-tiket', [LaporanController::class, 'penjualanBulananTiket'])->name('laporan.index');
    Route::get('/laporan/penjualan-tiket/cetak', [LaporanController::class, 'cetakPDF'])->name('laporan.cetak_pdf');
    
    Route::post('/logout', [SesiController::class, 'logout'])->name('logout');
});


Route::prefix('customer')->name('customer.')->group(function () {
    Route::get('/', function () { return view('customer.home.index'); })->name('home.index');

    Route::get('/ticket', [TicketController::class, 'index'])->name('ticket.index');
    Route::post('/ticket/jadwal', [TicketController::class, 'jadwal'])->name('ticket.jadwal');

    Route::get('/get-tujuan', [TicketController::class, 'getTujuan'])->name('getTujuan');
    Route::get('/pilih-kursi/{id_jadwal}', [TicketController::class, 'pilihKursi'])->name('ticket.pilih_kursi');
    Route::get('/detail-pesanan/{jadwal}', [TicketController::class, 'detail'])->name('ticket.detail');

    Route::post('/ticket/store', [TicketController::class, 'storeBooking'])->name('ticket.storeBooking');
    Route::get('/ticket/rincian/{id}', [TicketController::class, 'rincianTiket'])->name('ticket.rincian');
    Route::get('/ticket/qr/{kode}', [TicketController::class, 'qr'])->name('ticket.qr');

    Route::get('/riwayat-ticket', [TicketController::class, 'riwayat'])->name('ticket.riwayat');

    Route::get('/cek-status/{id}', function($id){

        $p = Pemesanan_Tiket::find($id);

        return response()->json([
        'status'=>$p->status
        ]);

    });
    Route::get('/eticket/{id}', [TicketController::class, 'eticket'])->name('ticket.eticket');
    Route::get('/eticket/download/{id}', [TicketController::class, 'downloadEticket'])->name('ticket.eticket_pdf');


    Route::get('/about', [TicketController::class, 'about'])->name('about.index');
    Route::get('/contact', [TicketController::class, 'contact'])->name('contact.index');
    Route::get('/outlet', [TicketController::class, 'outlet'])->name('outlet.index');

});


Route::middleware(['auth'])->group(function () {
    // Halaman akun
    Route::get('/account', [AccountController::class, 'index'])->name('customer.account');

    // Update password
    Route::post('/account/password', [AccountController::class, 'updatePassword'])->name('customer.account.password');
});









Route::get('/test-mail', function () {
    Mail::raw('Test email dari Travella 🚐', function ($message) {
        $message->to('test@test.com')
                ->subject('Test Email Travella');
    });

    return 'Email berhasil dikirim!';
});
