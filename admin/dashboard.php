<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

require_once "../config/database.php";

$data = mysqli_query($koneksi, "SELECT * FROM musik ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard Katalog Musik</title>

<style>
body{
    font-family: Arial, sans-serif;
    background:#f4f4f4;
    margin:0;
}

.header{
    background:#222;
    color:white;
    padding:20px;
    text-align:center;
}

.container{
    width:95%;
    margin:20px auto;
}

.btn{
    background:green;
    color:white;
    padding:10px 15px;
    text-decoration:none;
    border-radius:5px;
}

.logout{
    background:#dc3545;
}

table{
    width:100%;
    border-collapse:collapse;
    background:white;
    margin-top:20px;
}

th{
    background:#333;
    color:white;
}

th, td{
    padding:10px;
    border:1px solid #ddd;
    text-align:center;
}

img{
    width:80px;
    height:80px;
    object-fit:cover;
}

.edit{
    background:orange;
    color:white;
    padding:5px 10px;
    text-decoration:none;
    border-radius:4px;
}

.hapus{
    background:red;
    color:white;
    padding:5px 10px;
    text-decoration:none;
    border-radius:4px;
}
</style>

</head>
<body>

<div class="header">
    <h1>Dashboard Katalog Musik</h1>
</div>

<div class="container">

<a href="tambah.php" class="btn">+ Tambah Musik</a>
<a href="../index.php" class="btn">🏠 Home</a>
<a href="logout.php" class="btn logout">🚪 Logout</a>

<table>

<tr>
    <th>No</th>
    <th>Cover</th>
    <th>Judul</th>
    <th>Penyanyi</th>
    <th>Genre</th>
    <th>Tahun</th>
    <th>Musik</th>
    <th>Aksi</th>
</tr>

<?php if(mysqli_num_rows($data) > 0){ ?>

<?php
$no = 1;
while($d = mysqli_fetch_assoc($data)){
?>

<tr>

<td><?= $no++; ?></td>

<td>
    <img src="../uploads/<?= $d['gambar']; ?>" alt="cover">
</td>

<td><?= $d['judul_lagu']; ?></td>

<td><?= $d['penyanyi']; ?></td>

<td><?= $d['genre']; ?></td>

<td><?= $d['tahun']; ?></td>

<td>
    <audio controls>
        <source src="../uploads/<?= $d['file_musik']; ?>" type="audio/mpeg">
        Browser tidak mendukung audio.
    </audio>
</td>

<td>
    <a href="edit.php?id=<?= $d['id']; ?>" class="edit">Edit</a>

    <a href="hapus.php?id=<?= $d['id']; ?>"
       class="hapus"
       onclick="return confirm('Yakin hapus data?')">
       Hapus
    </a>
</td>

</tr>

<?php } ?>

<?php } else { ?>

<tr>
    <td colspan="8">Belum ada data musik</td>
</tr>

<?php } ?>

</table>

</div>

</body>
</html>