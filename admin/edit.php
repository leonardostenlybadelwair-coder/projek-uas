<?php
require_once "../config/database.php";

$id = $_GET['id'];

$data = mysqli_query($koneksi, "SELECT * FROM musik WHERE id='$id'");
$d = mysqli_fetch_assoc($data);

if(isset($_POST['update'])){

    $judul_lagu = $_POST['judul_lagu'];
    $penyanyi = $_POST['penyanyi'];
    $genre = $_POST['genre'];
    $tahun = $_POST['tahun'];

    $gambar = $d['gambar'];
    $file_musik = $d['file_musik'];

    if($_FILES['gambar']['name'] != ""){
        $gambar = $_FILES['gambar']['name'];
        move_uploaded_file(
            $_FILES['gambar']['tmp_name'],
            "../uploads/".$gambar
        );
    }

    if($_FILES['file_musik']['name'] != ""){
        $file_musik = $_FILES['file_musik']['name'];
        move_uploaded_file(
            $_FILES['file_musik']['tmp_name'],
            "../uploads/".$file_musik
        );
    }

    mysqli_query($koneksi,"UPDATE musik SET
        judul_lagu='$judul_lagu',
        penyanyi='$penyanyi',
        genre='$genre',
        tahun='$tahun',
        gambar='$gambar',
        file_musik='$file_musik'
        WHERE id='$id'
    ");

    header("Location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Musik</title>

<style>
body{
    font-family:Arial;
    background:#f4f4f4;
}

.container{
    width:500px;
    margin:30px auto;
    background:white;
    padding:20px;
    border-radius:10px;
}

input{
    width:100%;
    padding:10px;
    margin-bottom:10px;
}

button{
    background:orange;
    color:white;
    border:none;
    padding:10px 20px;
}
</style>

</head>
<body>

<div class="container">

<h2>Edit Musik</h2>

<form method="POST" enctype="multipart/form-data">

<input type="text"
name="judul_lagu"
value="<?= $d['judul_lagu']; ?>"
required>

<input type="text"
name="penyanyi"
value="<?= $d['penyanyi']; ?>"
required>

<input type="text"
name="genre"
value="<?= $d['genre']; ?>">

<input type="number"
name="tahun"
value="<?= $d['tahun']; ?>">

<p>Cover Saat Ini</p>
<img src="../uploads/<?= $d['gambar']; ?>"
width="100">

<input type="file" name="gambar">

<p>Musik Saat Ini</p>
<audio controls>
<source src="../uploads/<?= $d['file_musik']; ?>">
</audio>

<input type="file" name="file_musik">

<br><br>

<button type="submit" name="update">
Update
</button>

</form>

</div>

</body>
</html>