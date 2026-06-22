<?php
require_once "../config/database.php";

$id = $_GET['id'];

$data = mysqli_query($koneksi,
"SELECT * FROM musik WHERE id='$id'");

$d = mysqli_fetch_assoc($data);

if(file_exists("../uploads/".$d['gambar'])){
    unlink("../uploads/".$d['gambar']);
}

if(file_exists("../uploads/".$d['file_musik'])){
    unlink("../uploads/".$d['file_musik']);
}

mysqli_query($koneksi,
"DELETE FROM musik WHERE id='$id'");

header("Location: dashboard.php");
exit;
?>