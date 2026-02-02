<?php
include 'db_admin.php';
session_start();

/* =========================
   PROSES SIMPAN (PALING ATAS)
   ========================= */
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // admin hanya input kondisi
    $kondisi    = $_POST['kondisi'] ?? 'Cerah';
    $updated_by = $_SESSION['username'] ?? 'admin';

    // simpan kondisi saja
    $stmt = $conn->prepare("
        INSERT INTO cuaca (kondisi, updated_at, updated_by)
        VALUES (?, NOW(), ?)
    ");

    $stmt->bind_param("ss", $kondisi, $updated_by);
    $stmt->execute();
    $stmt->close();

    // redirect setelah simpan
    header("Location: index.php");
    exit();
}

/* =========================
   AMBIL DATA TERAKHIR
   ========================= */
$kondisi_terpilih = "Cerah";

$result = $conn->query("
    SELECT kondisi 
    FROM cuaca 
    ORDER BY updated_at DESC 
    LIMIT 1
");

if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $kondisi_terpilih = $row['kondisi'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Admin Update Cuaca</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    font-family: Poppins, sans-serif;
    background: #f5f7fa;
}
.card {
    border-radius: 16px;
}
</style>
</head>

<body>
<div class="container vh-100 d-flex justify-content-center align-items-center">
    <div class="card shadow p-5" style="max-width:600px; width:100%;">

        <h4 class="text-center mb-4">🌤️ Update Cuaca</h4>

        <form method="POST">

            <!-- Kondisi -->
            <div class="mb-3">
                <label class="form-label">Kondisi Cuaca</label>
                <select name="kondisi" class="form-select" required>
                    <option value="Cerah" <?= $kondisi_terpilih=="Cerah"?"selected":"" ?>>Cerah ☀️</option>
                    <option value="Berawan" <?= $kondisi_terpilih=="Berawan"?"selected":"" ?>>Berawan ☁️</option>
                    <option value="Gerimis" <?= $kondisi_terpilih=="Gerimis"?"selected":"" ?>>Gerimis 🌦️</option>
                    <option value="Hujan" <?= $kondisi_terpilih=="Hujan"?"selected":"" ?>>Hujan 🌧️</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary w-100">
                Simpan Kondisi
            </button>
        </form>

        <a href="index.php" class="btn btn-light w-100 mt-2">Kembali</a>

    </div>
</div>
</body>
</html>
