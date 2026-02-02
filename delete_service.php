<?php
include 'db_admin.php';
$id = $_GET['id'];

// Ambil nama file gambar
$result = mysqli_query($conn, "SELECT image FROM services WHERE id=$id");
$data = mysqli_fetch_assoc($result);

if ($data['image'] && file_exists("uploads/{$data['image']}")) {
  unlink("uploads/{$data['image']}"); // Hapus file dari folder
}

mysqli_query($conn, "DELETE FROM services WHERE id=$id");
header('Location: index.php');
?>
