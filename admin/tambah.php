<?php
require_once "../config/database.php";

$pesan = "";

if(isset($_POST['simpan'])){

    $judul_lagu = mysqli_real_escape_string($koneksi, $_POST['judul_lagu']);
    $penyanyi = mysqli_real_escape_string($koneksi, $_POST['penyanyi']);
    $genre = mysqli_real_escape_string($koneksi, $_POST['genre']);
    $tahun = mysqli_real_escape_string($koneksi, $_POST['tahun']);

    if(!is_dir("../uploads")){
        mkdir("../uploads", 0777, true);
    }

    $gambar = "";
    $file_musik = "";

    if(isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0){

        $gambar = time() . "_" . $_FILES['gambar']['name'];

        move_uploaded_file(
            $_FILES['gambar']['tmp_name'],
            "../uploads/" . $gambar
        );
    }

    if(isset($_FILES['file_musik']) && $_FILES['file_musik']['error'] == 0){

        $file_musik = time() . "_" . $_FILES['file_musik']['name'];

        move_uploaded_file(
            $_FILES['file_musik']['tmp_name'],
            "../uploads/" . $file_musik
        );
    }

    $query = "INSERT INTO musik
    (
        judul_lagu,
        penyanyi,
        genre,
        tahun,
        gambar,
        file_musik
    )
    VALUES
    (
        '$judul_lagu',
        '$penyanyi',
        '$genre',
        '$tahun',
        '$gambar',
        '$file_musik'
    )";

    if(mysqli_query($koneksi, $query)){

        echo "<script>
        alert('Data berhasil disimpan');
        window.location='dashboard.php';
        </script>";

        exit;

    }else{

        $pesan = "Error Database : " . mysqli_error($koneksi);

    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Tambah Musik</title>

<style>

body{
    font-family:Arial, sans-serif;
    background:#f4f4f4;
}

.container{
    width:500px;
    margin:30px auto;
    background:#fff;
    padding:20px;
    border-radius:10px;
    box-shadow:0 0 10px rgba(0,0,0,.1);
}

input{
    width:100%;
    padding:10px;
    margin-bottom:10px;
}

button{
    background:green;
    color:white;
    border:none;
    padding:10px 20px;
    cursor:pointer;
}

.error{
    background:#ffdddd;
    color:red;
    padding:10px;
    margin-bottom:15px;
}

</style>
</head>
<body>

<div class="container">

<h2>Tambah Musik</h2>

<?php if($pesan!=""){ ?>
<div class="error">
    <?= $pesan; ?>
</div>
<?php } ?>

<form method="POST" enctype="multipart/form-data">

<input
type="text"
name="judul_lagu"
placeholder="Judul Lagu"
required>

<input
type="text"
name="penyanyi"
placeholder="Penyanyi"
required>

<input
type="text"
name="genre"
placeholder="Genre">

<input
type="number"
name="tahun"
placeholder="Tahun">

<label>Cover Lagu</label>
<input
type="file" name="gambar" accept="image/*">

<label>File Musik (MP3)</label>
<input type="file" name="file_musik" accept=".mp3,audio/*">

<button
type="submit"
name="simpan">
Simpan
</button>

</form>

</div>

</body>
</html>