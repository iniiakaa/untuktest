<?php
include '../config.php';
$id = $_GET['id'];

// hapus gambar dulu
$res = $conn->query("SELECT image FROM destinations WHERE id=$id");
$row = $res->fetch_assoc();
if(file_exists("../uploads/".$row['image'])){
    unlink("../uploads/".$row['image']);
}

// hapus data
$conn->query("DELETE FROM destinations WHERE id=$id");
header("Location: index.php");
