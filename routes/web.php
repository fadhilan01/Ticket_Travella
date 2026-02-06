<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\KendaraanController;
use App\Http\Controllers\Pemesanan_TiketController;
use App\Http\Controllers\RuteController;
use App\Http\Controllers\SesiController;
use App\Http\Controllers\Titik_Jemput_TurunController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Customer\TicketController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('template.layout_admin');
// });

Route::middleware(['guest'])->group(function () {
    Route::get('/', [SesiController::class, 'index'])->name('login');
    Route::post('/', [SesiController::class, 'login']);
});
Route::get('/home', function() {
    return redirect('/admin');
});


Route::middleware('auth')->group(function(){
    Route::get('/admin', [AdminController::class, 'index']);
    Route::get('/admin/admin', [AdminController::class, 'admin'])->middleware('userAkses:admin');
    Route::get('/admin/customer', [AdminController::class, 'customer'])->middleware('userAkses:customer');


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

    Route::post('/logout', [SesiController::class, 'logout'])->name('logout');
});


Route::prefix('customer')->name('customer.')->group(function () {
    Route::get('/', function () { return view('customer.home.index'); })->name('home.index');

    Route::get('/ticket', [TicketController::class, 'index'])->name('ticket.index');
    Route::post('/ticket/jadwal', [TicketController::class, 'jadwal'])->name('ticket.jadwal');

    //sementara tidak berguna
    Route::get('/ticket/checkout/{id}', [TicketController::class, 'checkout'])->name('ticket.checkout');
    Route::post('/ticket/store', [TicketController::class, 'store'])->name('ticket.store');
    Route::get('/ticket/download', [TicketController::class, 'downloadTickets'])->name('ticket.download');
    Route::get('/ticket/invoice/{id}', [TicketController::class, 'invoice'])->name('ticket.invoice');

    Route::get('/get-tujuan', [TicketController::class, 'getTujuan'])->name('getTujuan');
    Route::get('/pilih-kursi/{id_jadwal}', [TicketController::class, 'pilihKursi'])->name('ticket.pilih_kursi');
    Route::get('/detail-pesanan/{jadwal}', [TicketController::class, 'detail'])->name('ticket.detail');



});


