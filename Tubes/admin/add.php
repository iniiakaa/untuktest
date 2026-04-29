<?php
include '../config.php';

if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $wilayah = $_POST['wilayah'];
    $link = $_POST['link'];

    // upload gambar
    $imgName = $_FILES['image']['name'];
    $tmpName = $_FILES['image']['tmp_name'];
    move_uploaded_file($tmpName, "../uploads/".$imgName);

    $conn->query("INSERT INTO destinations (name, wilayah, image, link) VALUES ('$name','$wilayah','$imgName','$link')");
    header("Location: index.php");
}
?>

<link rel="stylesheet" href="admin.css">

<div class="container">
    <h1>Tambah Destinasi</h1>
    <form method="POST" enctype="multipart/form-data">
        <input type="text" name="name" placeholder="Nama Destinasi" required>
        <input type="text" name="wilayah" placeholder="Wilayah" required>
        <input type="url" name="link" placeholder="Link Destinasi" required>
        <input type="file" name="image" required>
        <input type="submit" name="submit" value="Tambah Destinasi">
    </form>
</div>
