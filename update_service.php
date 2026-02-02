<?php
include 'db_admin.php';

$id          = $_POST['id'];
$title       = $_POST['title'];
$description = $_POST['description'];
$price       = $_POST['price'];
$facility_1  = $_POST['facility_1'];
$facility_2  = $_POST['facility_2'];
$link        = $_POST['link'];
$category    = $_POST['category'];
$oldImage    = $_POST['old_image'];

$imageName = $oldImage;

// Jika ada gambar baru diupload
if ($_FILES['image']['name']) {
    // Hapus gambar lama jika ada
    if ($oldImage && file_exists($oldImage)) {
        unlink($oldImage);
    }

    // Simpan gambar baru
    $imageName = "uploads/" . time() . "_" . basename($_FILES["image"]["name"]);
    move_uploaded_file($_FILES["image"]["tmp_name"], $imageName);
}

// Update data ke database
$query = "UPDATE services SET 
    title='$title',
    description='$description',
    price='$price',
    facility_1='$facility_1',
    facility_2='$facility_2',
    link='$link',
    category='$category',
    image='$imageName'
    WHERE id=$id";

mysqli_query($conn, $query);

// Redirect
header('Location: index.php');
exit();
?>
