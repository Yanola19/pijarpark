<?php
include __DIR__ . '/db_admin.php';

if (!isset($_GET['code'])) {
    exit('Kode tiket tidak ditemukan');
}

$code = mysqli_real_escape_string($conn, $_GET['code']);

$q = mysqli_query($conn, "SELECT * FROM tickets WHERE ticket_code='$code' LIMIT 1");
$tiket = mysqli_fetch_assoc($q);

if (!$tiket) {
    exit('Tiket tidak valid');
}

/* AUTO EXPIRED */
if (
    strtotime($tiket['berlaku_sampai']) < time() &&
    $tiket['status'] !== 'expired'
) {
    mysqli_query($conn, "
        UPDATE tickets 
        SET status='expired' 
        WHERE ticket_code='$code'
    ");
    $tiket['status'] = 'expired';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Detail Tiket Pijar Park</title>
<style>
body { font-family: Arial; background:#f4f6f8; }
.card {
    background:#fff;
    max-width:520px;
    margin:40px auto;
    padding:25px;
    border-radius:10px;
}
.status { font-weight:bold; }
.paid { color:#28a745; }
.unpaid { color:#f39c12; }
.expired { color:#e74c3c; }
button {
    padding:10px 16px;
    background:#28a745;
    color:#fff;
    border:none;
    border-radius:5px;
    cursor:pointer;
}
</style>
</head>
<body>

<div class="card">
<h2>🎟 Detail Tiket Pijar Park</h2>

<p><b>Nama:</b> <?= htmlspecialchars($tiket['nama_pemesan']) ?></p>
<p><b>Email:</b> <?= htmlspecialchars($tiket['email']) ?></p>
<p><b>Kode Tiket:</b> <?= $tiket['ticket_code'] ?></p>
<p><b>Tanggal Pesan:</b> <?= $tiket['tanggal_pesan'] ?></p>
<p><b>Berlaku Sampai:</b> <?= $tiket['berlaku_sampai'] ?></p>
<p><b>Harga:</b> Rp <?= number_format($tiket['harga'],0,',','.') ?></p>

<p>
<b>Status Pembayaran:</b>
<span class="status <?= $tiket['status_pembayaran']=='BERHASIL'?'paid':'unpaid' ?>">
    <?= $tiket['status_pembayaran'] ?>
</span>
</p>

<?php if ($tiket['lunas']) : ?>
<p><b>Waktu Lunas:</b> <?= $tiket['lunas'] ?></p>
<?php endif; ?>

<p>
<b>Status Tiket:</b>
<span class="status <?= $tiket['status']=='expired'?'expired':'paid' ?>">
    <?= strtoupper($tiket['status']) ?>
</span>
</p>

<hr>

<?php if ($tiket['status_pembayaran']=='BERHASIL' && $tiket['status']!='expired') : ?>

<h3>QR Code</h3>
<img src="ticket_qr.php?code=<?= $tiket['ticket_code'] ?>" width="200">
<p><i>Tunjukkan QR ini di pintu masuk</i></p>

<?php elseif ($tiket['status']=='expired') : ?>

<p class="expired"><b>Tiket sudah kedaluwarsa</b></p>

<?php else : ?>

<p><b>Menunggu pembayaran</b></p>

<form action="payment_dummy.php" method="post">
    <input type="hidden" name="code" value="<?= $tiket['ticket_code'] ?>">
    <button type="submit">Bayar Sekarang (Simulasi)</button>
</form>

<?php endif; ?>

</div>
</body>
</html>
