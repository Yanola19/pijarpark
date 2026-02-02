<?php
include 'db_admin.php';
$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM services WHERE id=$id"));

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul = $_POST['judul'];
    $deskripsi = $_POST['deskripsi'];
    $harga = $_POST['harga'];
    $fasilitas1 = $_POST['fasilitas1'];
    $fasilitas2 = $_POST['fasilitas2'];
    $link = $_POST['link'];
    $category_id = $_POST['category_id'];

    if ($_FILES['gambar']['name'] != '') {
        $gambar = 'img/' . basename($_FILES['gambar']['name']);
        move_uploaded_file($_FILES['gambar']['tmp_name'], $gambar);
    } else {
        $gambar = $data['image'];
    }

    $update = "UPDATE services SET 
        title='$judul',
        description='$deskripsi',
        price='$harga',
        facility_1='$fasilitas1',
        facility_2='$fasilitas2',
        link='$link',
        category='$category_id',
        image='$gambar'
        WHERE id=$id";

    if (mysqli_query($conn, $update)) {
        echo "<script>alert('Data berhasil diupdate!'); window.location='index.php';</script>";
    } else {
        echo "Gagal update: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Tempat</title>
  <link rel="icon" href="img/logo1.png">
  <style>
    body {
      background: url('img/bg7.jpg') no-repeat center center fixed;
      background-size: cover;
      font-family: sans-serif;
      margin: 0;
      padding: 0;
      display: flex;
      justify-content: center;
      /* hapus align-items dan height biar fleksibel */
      overflow-y: auto;
    }

    .container {
      background: rgba(6, 59, 2, 0.2);
      backdrop-filter: blur(10px);
      padding: 30px;
      border-radius: 10px;
      margin: 60px auto; /* kasih jarak dari atas */
      width: 95%;
      max-width: 700px;
      color: white;
    }

    h1 {
      text-align: center;
      margin-bottom: 25px;
      font-size: 28px;
    }

    form {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 20px;
    }
    .form-group {
      display: flex;
      flex-direction: column;
    }
    label {
      font-weight: bold;
      margin-bottom: 5px;
    }
    input[type="text"], textarea, input[type="file"] {
      padding: 10px;
      border-radius: 8px;
      border: none;
      font-size: 14px;
    }
    textarea {
      resize: vertical;
    }
    .form-footer {
      grid-column: span 2;
      display: flex;
      flex-direction: column;
      align-items: center;
    }
    img.preview {
      max-width: 300px;
      height: auto;
      border-radius: 10px;
      margin-bottom: 15px;
    }
    button {
      background-color: orange;
      color: white;
      padding: 10px 25px;
      border: none;
      border-radius: 8px;
      font-weight: bold;
      cursor: pointer;
    }
    button:hover {
      background-color: darkorange;
    }

    @media(max-width: 768px) {
      form {
        grid-template-columns: 1fr;
      }
    }
  </style>

</head>
<body>
  <div class="container">
    <h1>Beneran Mau Diubah??</h1>
    <form method="post" enctype="multipart/form-data">
      <div class="form-group">
        <label>Judul:</label>
        <input type="text" name="judul" value="<?= htmlspecialchars($data['title']) ?>" required>
      </div>
      <div class="form-group">
        <label>Harga:</label>
        <input type="text" name="harga" value="<?= htmlspecialchars($data['price']) ?>" required>
      </div>
      <div class="form-group">
        <label>Deskripsi:</label>
        <textarea name="deskripsi" rows="4"><?= htmlspecialchars($data['description']) ?></textarea>
      </div>
      <div class="form-group">
        <label>Link Halaman Detail:</label>
        <input type="text" name="link" value="<?= htmlspecialchars($data['link']) ?>" required>
      </div>
      <div class="form-group">
        <label>Category ID:</label>
        <input type="text" name="category_id" value="<?= htmlspecialchars($data['category']) ?>" required>
      </div>
      <div class="form-group">
        <label>Ganti Gambar (opsional):</label>
        <input type="file" name="gambar">
      </div>
      <div class="form-group">
        <label>Fasilitas 1:</label>
        <input type="text" name="fasilitas1" value="<?= htmlspecialchars($data['facility_1']) ?>" required>
      </div>
      <div class="form-group">
        <label>Fasilitas 2:</label>
        <input type="text" name="fasilitas2" value="<?= htmlspecialchars($data['facility_2']) ?>" required>
      </div>

      <div class="form-footer">
        <img class="preview" src="<?= htmlspecialchars($data['image']) ?>" alt="Gambar Saat Ini">
        <button type="submit">Update Data</button>
      </div>
    </form>
  </div>

</body>
</html>
