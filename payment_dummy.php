<?php
// payment_dummy.php
include __DIR__ . '/db_admin.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ticket_order.php");
    exit;
}

if (!isset($_POST['code'])) {
    exit('Kode tiket tidak valid');
}

$code = mysqli_real_escape_string($conn, $_POST['code']);
$waktu_lunas = date('Y-m-d H:i:s');

// update pembayaran (simulasi berhasil)
$sql = "
    UPDATE tickets SET
        status_pembayaran = 'BERHASIL',
        lunas = '$waktu_lunas',
        status = 'aktif'
    WHERE ticket_code = '$code'
";

if (mysqli_query($conn, $sql)) {
    header("Location: ticket_detail.php?code=$code");
    exit;
} else {
    echo "Gagal memproses pembayaran dummy";
}
