<?php
require_once "config/database.php";

$data = mysqli_query($koneksi, "SELECT * FROM musik ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Katalog Musik Saya</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial,sans-serif;
}

body{
    background:#121212;
    color:white;
}

/* HEADER */

header{
    background:linear-gradient(135deg,#1DB954,#1ed760);
    padding:30px;
    text-align:center;
    box-shadow:0 4px 15px rgba(0,0,0,.3);
}

header h1{
    font-size:35px;
}

/* MENU */

.menu{
    display:flex;
    justify-content:center;
    gap:20px;
    margin:30px 0;
    flex-wrap:wrap;
}

.btn-menu{
    text-decoration:none;
    color:white;
    background:linear-gradient(135deg,#1DB954,#1ed760);
    padding:15px 30px;
    border-radius:50px;
    font-weight:bold;
    transition:.3s;
    box-shadow:0 8px 25px rgba(29,185,84,.3);
}

.btn-menu:hover{
    transform:translateY(-5px);
}

/* STATS */

.stats{
    display:flex;
    justify-content:center;
    margin-bottom:30px;
}

.stat-box{
    background:#1e1e1e;
    padding:20px 40px;
    border-radius:15px;
    text-align:center;
    box-shadow:0 0 15px rgba(29,185,84,.3);
}

.stat-box h2{
    color:#1DB954;
    margin-bottom:5px;
}

/* SEARCH */

.search-box{
    text-align:center;
    margin-bottom:30px;
}

.search-box input{
    width:320px;
    max-width:90%;
    padding:12px 20px;
    border:none;
    border-radius:30px;
    outline:none;
    font-size:16px;
}

/* CONTAINER */

.container{
    width:90%;
    margin:auto;
}

/* GRID */

.grid{
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(300px,1fr));
    gap:25px;
}

/* CARD */

.card{
    background:#1e1e1e;
    border-radius:20px;
    overflow:hidden;
    border:1px solid rgba(255,255,255,.05);
    transition:.3s;
}

.card:hover{
    transform:translateY(-8px);
    box-shadow:0 15px 35px rgba(29,185,84,.3);
}

.cover{
    width:100%;
    height:250px;
    object-fit:cover;
    transition:.4s;
}

.card:hover .cover{
    transform:scale(1.05);
}

.content{
    padding:20px;
}

.judul{
    font-size:22px;
    margin-bottom:10px;
}

.info{
    color:#b3b3b3;
    margin-bottom:5px;
}

/* AUDIO */

audio{
    width:100%;
    margin-top:15px;
}

/* EMPTY STATE */

.empty{
    text-align:center;
    padding:80px;
    color:#999;
}

/* FOOTER */

footer{
    text-align:center;
    padding:20px;
    margin-top:40px;
    background:#1e1e1e;
}

/* MOBILE */

@media(max-width:768px){

    header h1{
        font-size:26px;
    }

    .grid{
        grid-template-columns:1fr;
    }

    .btn-menu{
        width:90%;
        text-align:center;
    }

}

</style>
</head>
<body>

<header>
    <h1>🎵 Katalog Musik Saya</h1>
</header>

<div class="menu">

    <a href="admin/dashboard.php" class="btn-menu">
        🎵 Tambah Musik
    </a>

    <a href="about.php" class="btn-menu">
        👤 About Me
    </a>

</div>

<div class="search-box">
    <input
        type="text"
        id="search"
        placeholder="🔍 Cari lagu atau penyanyi...">
</div>

<div class="container">

<?php if(mysqli_num_rows($data) > 0) : ?>

<div class="grid">

<?php while($d = mysqli_fetch_assoc($data)) : ?>

<div class="card">

    <img
        src="uploads/<?= htmlspecialchars($d['gambar']); ?>"
        alt="<?= htmlspecialchars($d['judul_lagu']); ?>"
        class="cover">

    <div class="content">

        <h2 class="judul">
            <?= htmlspecialchars($d['judul_lagu']); ?>
        </h2>

        <p class="info">
            🎤 <?= htmlspecialchars($d['penyanyi']); ?>
        </p>

        <p class="info">
            🎼 <?= htmlspecialchars($d['genre']); ?>
        </p>

        <p class="info">
            📅 <?= htmlspecialchars($d['tahun']); ?>
        </p>

        <audio controls>
            <source
                src="uploads/<?= htmlspecialchars($d['file_musik']); ?>"
                type="audio/mpeg">
            Browser tidak mendukung audio.
        </audio>

    </div>

</div>

<?php endwhile; ?>

</div>

<?php else : ?>

<div class="empty">
    <h2>🎵 Belum Ada Musik</h2>
    <p>Silakan tambahkan lagu terlebih dahulu.</p>
</div>

<?php endif; ?>

</div>

<footer>
    <p>&copy; 2026 Katalog Musik Saya</p>
</footer>

<script>

const search = document.getElementById('search');

search.addEventListener('keyup', function(){

    let keyword = this.value.toLowerCase();

    document.querySelectorAll('.card').forEach(function(card){

        let text = card.innerText.toLowerCase();

        card.style.display =
            text.includes(keyword)
            ? "block"
            : "none";

    });

});

</script>

</body>
</html>