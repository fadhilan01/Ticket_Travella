<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Travella E-Ticket</title>
</head>

<body style="margin:0;background:#eef2f7;font-family:'Segoe UI',Arial,sans-serif;">

<table width="100%" cellpadding="0" cellspacing="0" style="padding:40px 15px;">
<tr>
<td align="center">

<table width="640" cellpadding="0" cellspacing="0"
style="background:#ffffff;border-radius:14px;
overflow:hidden;
box-shadow:0 20px 45px rgba(0,0,0,0.06);">

<!-- HEADER -->
<tr>
<td style="
background:#0b1f3a;
padding:38px;
color:white;
text-align:center;">

<h1 style="margin:0;font-size:26px;letter-spacing:2px;">
TRAVELLA
</h1>

<p style="margin-top:6px;font-size:13px;opacity:.8;">
Official Electronic Ticket
</p>

</td>
</tr>

<!-- STATUS -->
<tr>
<td align="center" style="padding:35px 40px 15px;">

<h2 style="margin:0;color:#0b1f3a;">
Booking Confirmed
</h2>

<p style="margin-top:8px;color:#6b7280;font-size:14px;">
Pembayaran telah diterima dan tiket perjalanan Anda aktif.
</p>

</td>
</tr>

<!-- CUSTOMER -->
<tr>
<td style="padding:10px 50px 25px;">

<p style="font-size:15px;color:#111;">
Yth. <strong>{{ $pemesanan->user->name }}</strong>,
</p>

<p style="font-size:14px;color:#555;line-height:1.7;">
Terima kasih telah memilih Travella sebagai partner perjalanan Anda.
Berikut adalah detail reservasi perjalanan yang telah dikonfirmasi.
</p>

</td>
</tr>

<!-- BOARDING STYLE CARD -->
<tr>
<td style="padding:0 40px 30px;">

<table width="100%" cellpadding="14"
style="
border:1px solid #e5e7eb;
border-radius:12px;
font-size:14px;">

<tr style="background:#f9fafb;">
<td>Kode Booking</td>
<td align="right">
<strong style="letter-spacing:1px;">
{{ $pemesanan->kode_booking }}
</strong>
</td>
</tr>

<tr>
<td>Nama Penumpang</td>
<td align="right">
{{ $pemesanan->nama_penumpang }}
</td>
</tr>

<tr style="background:#f9fafb;">
<td>Nomor Kursi</td>
<td align="right">
{{ $pemesanan->nomor_kursi_dipilih }}
</td>
</tr>

<tr>
<td>Total Pembayaran</td>
<td align="right"
style="font-size:18px;
color:#0b1f3a;
font-weight:bold;">
Rp {{ number_format($pemesanan->total_harga,0,',','.') }}
</td>
</tr>

</table>

</td>
</tr>

<!-- CTA -->
<tr>
<td align="center" style="padding-bottom:35px;">

<a href="{{ route('customer.ticket.eticket_pdf', ['id' => $pemesanan->id_pemesanan_tiket]) }}"
target="_blank"
style="
background:#0b1f3a;
color:white;
text-decoration:none;
padding:15px 34px;
border-radius:6px;
font-size:14px;
font-weight:600;
letter-spacing:.5px;
display:inline-block;">
DOWNLOAD E-TICKET
</a>

</td>
</tr>

<!-- NOTICE -->
<tr>
<td style="padding:0 45px 35px;">

<div style="
background:#f4f6f9;
border-left:4px solid #0b1f3a;
padding:16px;
font-size:13px;
color:#555;
line-height:1.6;">

Mohon hadir minimal <strong>30 menit sebelum jadwal keberangkatan</strong>.
Tunjukkan E-Ticket kepada driver saat proses keberangkatan.

</div>

</td>
</tr>

<!-- FOOTER -->
<tr>
<td style="
background:#0f172a;
color:#cbd5e1;
text-align:center;
padding:30px;
font-size:12px;">

<strong style="color:white;">Travella Travel</strong><br>
Premium Shuttle Experience<br><br>

Customer Support<br>
0811-1234-0987<br><br>

© {{ date('Y') }} Travella. All rights reserved.

</td>
</tr>

</table>

</td>
</tr>
</table>

</body>
</html>