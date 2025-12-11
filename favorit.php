<?php
session_start();
include 'koneksi.php';

$id_user = $_SESSION['id_user'] ?? null;

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

// Ambil data wisata favorit jika user login
$fav = null;
if ($id_user) {
    $fav = mysqli_query($conn, "
        SELECT wisata.* FROM favorit 
        JOIN wisata ON favorit.id_wisata = wisata.id_wisata
        WHERE favorit.id_user = '$id_user'
    ");
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Favorit | Jateng Journey</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
/* ========== NAVBAR COPY DARI HOME.PHP ========== */
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins', sans-serif;
}
.navbar{
    position:fixed;
    top:0;
    left:0;
    width:100%;
    padding:12px 80px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    z-index:20;
    backdrop-filter:blur(10px);
    background:rgba(255,255,255,0.15);
}
.nav-left input{
    background:rgba(255,255,255,0.25);
    border:1px solid rgba(255,255,255,0.45);
    border-radius:50px;
    padding:8px 20px;
    font-size:13px;
    width:230px;
    color:white;
}
.nav-left input::placeholder{
    color:#eaeaea;
}
.nav-center{
    display:flex;
    align-items:center;
    gap:25px;
}
.nav-link{
    color:white;
    text-decoration:none;
    font-size:14px;
    font-weight:500;
}
.nav-right i{
    font-size:18px;
    color:white;
    cursor:pointer;
}

/* Dropdown */
.dropdown{ position:relative; }
.dropbtn{
    background:none;
    border:none;
    cursor:pointer;
    color:white;
    font-size:14px;
    font-weight:500;
}
.dropdown-content{
    display:none;
    position:absolute;
    top:35px;
    background:white;
    border-radius:10px;
    min-width:170px;
    box-shadow:0 4px 15px rgba(0,0,0,0.2);
}
.dropdown-content a{
    display:block;
    padding:10px;
    font-size:14px;
    color:#333;
}
.dropdown-content a:hover{
    background:#f2f2f2;
}
.show{ display:block !important; }

/* ========== FAVORIT PAGE STYLE ========== */
.fav-container{
    padding:130px 80px;
}
.fav-title{
    font-size:28px;
    font-weight:600;
    margin-bottom:25px;
}
.fav-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:25px;
}
.card{
    background:white;
    border-radius:12px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
    overflow:hidden;
}
.card img{
    width:100%;
    height:170px;
    object-fit:cover;
}
.card-body{
    padding:15px;
}
.card-body h4{
    font-size:17px;
    margin-bottom:6px;
}
.card-body p{
    font-size:14px;
    color:#555;
}
.remove-fav{
    display:inline-block;
    margin-top:10px;
    color:#d9534f;
    font-size:13px;
}
</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar">
    <div class="nav-left">
        <input type="text" placeholder="Search destination...">
    </div>

    <div class="nav-center">
        <a href="home.php" class="nav-link">Home</a>

        <div class="dropdown">
            <button class="dropbtn" onclick="toggleDropdown()">Category <i class="fa-solid fa-angle-down"></i></button>
            <div class="dropdown-content" id="dropdownMenu">
                <?php
                $kategori = mysqli_query($conn, "SELECT * FROM kategori");
                while($row = mysqli_fetch_assoc($kategori)): ?>
                    <a href="kategori.php?id=<?= $row['id_kategori']; ?>">
                        <?= $row['nama_tampilan']; ?>
                    </a>
                <?php endwhile; ?>
            </div>
        </div>
    </div>

    <div class="nav-right">
        <a href="favorit.php"><i class="fa-regular fa-heart"></i></a>

        <?php if(!isset($_SESSION['login'])) { ?>
            <a href="login.php"><i class="fa fa-user"></i></a>
        <?php } else { ?>
            <a href="profile.php"><i class="fa fa-user-circle"></i></a>
        <?php } ?>
    </div>
</nav>

<!-- FAVORIT CONTENT -->
<div class="fav-container">
    <div class="fav-title">Daftar Favorit Kamu ❤</div>

    <div class="fav-grid">

        <?php if(!$id_user): ?>
            <p style="font-size:15px;">Login dulu untuk melihat daftar favoritmu.</p>

        <?php elseif(mysqli_num_rows($fav) == 0): ?>
            <p>Belum ada destinasi yang kamu favoritkan.</p>

        <?php else: ?>
            <?php while($w = mysqli_fetch_assoc($fav)): ?>
            <div class="card">
                <img src="uploads/<?= $w['gambar']; ?>">
                <div class="card-body">
                    <h4><?= $w['nama_wisata']; ?></h4>
                    <p><?= substr($w['deskripsi'],0,80); ?>...</p>

                    <a class="remove-fav" href="favorite_action.php?id=<?= $w['id_wisata']; ?>">
                        <i class="fa-solid fa-trash"></i> Hapus
                    </a>
                </div>
            </div>
            <?php endwhile; ?>
        <?php endif; ?>

    </div>
</div>

<script>
function toggleDropdown(){
    document.getElementById("dropdownMenu").classList.toggle("show");
}
</script>

</body>
</html>
