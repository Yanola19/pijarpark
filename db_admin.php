<?php
$servername = "localhost";
$username = "root";  // Sesuaikan dengan database kamu
$password = "";      // Jika ada password MySQL, isi di sini
$database = "pijarpark"; // Ganti dengan nama database yang sesuai

$conn = new mysqli($servername, $username, $password, $database);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Cek apakah admin sudah ada di database
$sql_check = "SELECT id FROM admin WHERE username = 'admin'";
$result = $conn->query($sql_check);

if ($result->num_rows == 0) {
    // Jika admin belum ada, tambahkan akun admin
    $hashed_password = password_hash("AdminP!j4r", PASSWORD_DEFAULT);
    $sql_insert = "INSERT INTO admin (username, password, role) VALUES ('admin', '$hashed_password', 1)";
    
    if ($conn->query($sql_insert) === TRUE) {
        echo "✅ Admin berhasil ditambahkan!";
    } else {
        echo "❌ Error: " . $conn->error;
    }
}
?>
