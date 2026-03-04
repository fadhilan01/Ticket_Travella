<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>E-Tiket Travella</title>
<style>

body {
    font-family: DejaVu Sans, sans-serif;
    font-size: 12px;
}

.ticket {
    border: 3px solid #0d47a1;
    border-radius: 14px;
    padding: 30px;
    position: relative;
}

.header {
    text-align: center;
    border-bottom: 2px dashed #90caf9;
    padding-bottom: 15px;
    margin-bottom: 20px;
}

.company {
    font-size: 22px;
    font-weight: bold;
    letter-spacing: 2px;
    color: #0d47a1;
}

.subtitle {
    font-size: 11px;
    color: #555;
}

.title {
    font-size: 15px;
    font-weight: bold;
    margin-top: 5px;
    color: #1565c0;
}

.section {
    margin-bottom: 18px;
}

.label {
    font-weight: bold;
    width: 150px;
    color: #0d47a1;
}

.table-info td {
    padding: 6px 0;
}

.route-box {
    background: #e3f2fd;
    padding: 15px;
    border-radius: 10px;
    border: 1px solid #90caf9;
}

.route-city {
    font-size: 17px;
    font-weight: bold;
    color: #0d47a1;
}

.total-box {
    margin-top: 18px;
    padding: 12px;
    border: 2px solid #1565c0;
    border-radius: 8px;
    background: #f1f8ff;
}

.total {
    font-size: 15px;
    font-weight: bold;
    color: #0d47a1;
}

.footer {
    margin-top: 25px;
    border-top: 2px dashed #90caf9;
    padding-top: 12px;
    font-size: 10px;
    text-align: center;
    color: #555;
}
 
.watermark {
    position: absolute;
    top: -1%;
    left: -15%;
    opacity: 0.15;
}

.watermark img {
    width: 900px;
}

.icon {
    font-size: 13px;
}

.paid-sticker{
    position: absolute;
    top: 20px;
    right: 20px;
    background: #2e7d32;
    color: white;
    padding: 6px 15px;
    font-weight: bold;
    border-radius: 6px;
}

/* BOOKING TITLE */
.booking-title{
    font-size:11px;
    font-weight:bold;
    color:#555;
    margin-bottom:5px;
}

/* BOOKING BOX */
.booking-code{
    display:inline-block;
    border:2px dashed #0d47a1;
    padding:8px 20px;
    font-size:16px;
    font-weight:bold;
    letter-spacing:3px;
    border-radius:6px;
    color:#0d47a1;
    background:#e3f2fd;
}

/* TABLE STYLE */
.section td{
    padding:6px 4px;
}

/* LABEL */
.label{
    font-weight:bold;
    color:#0d47a1;
    width:22%;
}

/* VALUE */
.value{
    width:28%;
}

/* RIGHT SIDE ALIGN */
.right{
    padding-left:20px;
}
</style>
</head>
<body>

<div class="ticket">
    <div class="paid-sticker">
        LUNAS
    </div>

    <div class="watermark">
        <img src="{{ public_path('logo_travel.png') }}">
    </div>

    <div class="header">
        <table width="100%">
            <tr>
                <td width="15%" align="right">
                    <img src="{{ public_path('frrl.ico') }}" 
                        style="width:70px; border-radius:50%;">
                </td>
                <td width="85%" align="left">
                    <div class="company">PT. TRAVELLA SAT SET</div>
                    <div class="subtitle">
                        Jl. Semarang Raya No.5 Gayamsari, Semarang
                    </div>
                    <div class="title">E-TICKET BOARDING PASS</div>
                </td>
            </tr>
        </table>
    </div>

    <table width="100%" class="section">

        <!-- BOOKING -->
        <tr>
            <td colspan="4" style="padding-bottom:10px;">
                <div class="booking-title">KODE BOOKING</div>

                <div class="booking-code">
                    {{ $pemesanan->kode_booking }}
                </div>
            </td>
        </tr>

        <!-- ROW 1 -->
        <tr>
            <td class="label">Nama Penumpang</td>
            <td class="value">
                {{ $pemesanan->nama_penumpang }}
            </td>

            <td class="label right">Tanggal Berangkat</td>
            <td class="value">
                {{ \Carbon\Carbon::parse($pemesanan->jadwal->tanggal)->format('d M Y') }}
            </td>
        </tr>

        <!-- ROW 2 -->
        <tr>
            <td class="label">Jam Keberangkatan</td>
            <td class="value">
                {{ $pemesanan->jadwal->waktu }} WIB
            </td>

            <td class="label right">Nomor Kursi</td>
            <td class="value">
                {{ $pemesanan->nomor_kursi_dipilih }}
            </td>
        </tr>

    </table>

    <div class="route-box section">
        <div class="route-city">
            {{ $pemesanan->jadwal->rute->kota_asal }}
            →
            {{ $pemesanan->jadwal->rute->kota_tujuan }}
        </div>
        <br>
        <div><strong>Titik Jemput:</strong> {{ $pickup->nama_titik }}</div>
        <div><strong>Titik Turun:</strong> {{ $dropoff->nama_titik }}</div>
    </div>

    <div class="total-box">
        <table width="100%">
            <tr>
                <td>Harga / Tiket</td>
                <td align="right">
                    Rp {{ number_format($pemesanan->jadwal->total_harga,0,',','.') }}
                </td>
            </tr>
            <tr>
                <td class="total">Total Bayar</td>
                <td align="right" class="total">
                    Rp {{ number_format($pemesanan->total_harga,0,',','.') }}
                </td>
            </tr>
        </table>
    </div>

    <div class="footer">
        Tiket tidak dapat direfund.<br>
        Datang 30 menit sebelum keberangkatan.<br>
        Customer Service: 0811-1234-0987
    </div>

</div>

</body>
</html>