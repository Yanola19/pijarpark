<?php
include __DIR__ . '/db_admin.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ticket_order.php");
    exit;
}

// ambil data
$nama  = mysqli_real_escape_string($conn, $_POST['nama_pemesan']);
$email = mysqli_real_escape_string($conn, $_POST['email']);

// waktu
$tanggal_pesan   = date('Y-m-d H:i:s');
$berlaku_sampai  = date('Y-m-d H:i:s', strtotime('+24 hours'));

// harga tiket (dummy)
$harga = 100000;

// generate ticket code harian
$tanggal = date('Ymd');

$q = mysqli_query($conn, "
    SELECT COUNT(*) AS total 
    FROM tickets 
    WHERE DATE(tanggal_pesan) = CURDATE()
");
$d = mysqli_fetch_assoc($q);
$urutan = $d['total'] + 1;

$ticket_code = "PJR-$tanggal-" . str_pad($urutan, 4, '0', STR_PAD_LEFT);

// status awal (belum bayar)
$status_tiket       = 'aktif';
$status_pembayaran  = 'MENUNGGU PEMBAYARAN';
$lunas              = NULL;

// simpan ke database
$sql = "INSERT INTO tickets 
(
    ticket_code,
    nama_pemesan,
    email,
    tanggal_pesan,
    berlaku_sampai,
    status,
    harga,
    status_pembayaran,
    lunas
) VALUES (
    '$ticket_code',
    '$nama',
    '$email',
    '$tanggal_pesan',
    '$berlaku_sampai',
    '$status_tiket',
    '$harga',
    '$status_pembayaran',
    NULL
)";

if (mysqli_query($conn, $sql)) {
    header("Location: ticket_detail.php?code=$ticket_code");
    exit;
} else {
    echo "Gagal membuat tiket: " . mysqli_error($conn);
}
