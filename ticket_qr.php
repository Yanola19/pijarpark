<?php
include __DIR__ . '/db_admin.php';
include __DIR__ . '/../phpqrcode/qrlib.php';

if (!isset($_GET['code'])) {
    exit;
}

$code = mysqli_real_escape_string($conn, $_GET['code']);

$q = mysqli_query($conn, "SELECT * FROM tickets WHERE ticket_code='$code' LIMIT 1");
$data = mysqli_fetch_assoc($q);

if (!$data) {
    exit;
}

/* ISI QR DALAM BENTUK TEKS */
$qrData =
"🎟 TIKET PIJAR PARK\n\n" .
"Kode Tiket: {$data['ticket_code']}\n" .
"Nama: {$data['nama_pemesan']}\n" .
"Email: {$data['email']}\n\n" .
"Tanggal Pesan: {$data['tanggal_pesan']}\n" .
"Berlaku Sampai: {$data['berlaku_sampai']}\n" .
"Status Tiket: " . strtoupper($data['status']) . "\n\n" .
"FASILITAS:\n" .
"- Tiket Masuk\n" .
"- Parkir\n" .
"- Pijar Water Park\n" .
"- Taman Kelinci\n" .
"- Jeep Adventure\n" .
"- Outbound\n\n" .
"Lokasi:\nPijar Park Kudus";

header('Content-Type: image/png');
QRcode::png($qrData, false, QR_ECLEVEL_L, 4);
exit;
