<?php
include '../config.php';
$id = $_GET['id'];
$res = $conn->query("SELECT * FROM destinations WHERE id=$id");
$row = $res->fetch_assoc();

if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $wilayah = $_POST['wilayah'];
    $link = $_POST['link'];

    if($_FILES['image']['name'] != ""){
        $imgName = $_FILES['image']['name'];
        $tmpName = $_FILES['image']['tmp_name'];
        move_uploaded_file($tmpName, "../uploads/".$imgName);
        $conn->query("UPDATE destinations SET name='$name', wilayah='$wilayah', image='$imgName', link='$link' WHERE id=$id");
    } else {
        $conn->query("UPDATE destinations SET name='$name', wilayah='$wilayah', link='$link' WHERE id=$id");
    }

    header("Location: index.php");
}
?>

<link rel="stylesheet" href="admin.css">

<div class="container">
    <h1>Edit Destinasi</h1>
    <form method="POST" enctype="multipart/form-data">
        <input type="text" name="name" value="<?= $row['name'] ?>" required>
        <input type="text" name="wilayah" value="<?= $row['wilayah'] ?>" required>
        <input type="url" name="link" value="<?= $row['link'] ?>" required>
        <input type="file" name="image">
        <img src="../uploads/<?= $row['image'] ?>" width="100">
        <input type="submit" name="submit" value="Update Destinasi">
    </form>
</div>
