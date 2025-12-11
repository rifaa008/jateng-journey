<?php
include 'koneksi.php';

// Ambil kategori untuk dropdown
$kategori = mysqli_query($conn, "SELECT * FROM kategori");

// SEARCH (benerin)
$search = isset($_GET['search']) ? $_GET['search'] : "";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jateng Journey | Home</title>

    <!-- Font & Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Poppins', sans-serif;
        }

        body{
            background:#f8f8f8;
        }

        /* ===== NAVBAR ===== */
        .navbar{
            position:absolute;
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

        /* Search */
        .nav-left input{
            background:rgba(255,255,255,0.25);
            border:1px solid rgba(255,255,255,0.45);
            border-radius:50px;
            padding:8px 20px;
            font-size:13px;
            width:230px;
            color:white;
            outline:none;
        }

        .nav-left input::placeholder{
            color:#eaeaea;
        }

        /* Menu Tengah */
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
            transition:.3s;
        }

        .nav-link:hover{
            color:#ffd700;
        }

        /* Dropdown */
        .dropdown{
            position:relative;
        }

        .dropbtn{
            background:none;
            border:none;
            cursor:pointer;
            color:white;
            font-size:14px;
            font-weight:500;
        }

        .dropbtn i{
            margin-left:5px;
        }

        .dropdown-content{
            display:none;
            position:absolute;
            top:35px;
            left:0;
            background:white;
            border-radius:12px;
            box-shadow:0 4px 15px rgba(0,0,0,0.2);
            min-width:170px;
            overflow:hidden;
            padding:8px 0;
            animation:fade .25s ease;
        }

        @keyframes fade{
            from{opacity:0; transform:translateY(5px);}
            to{opacity:1; transform:translateY(0);}
        }

        .dropdown-content a{
            display:block;
            padding:10px 14px;
            font-size:14px;
            color:#333;
            text-decoration:none;
            transition:.2s;
        }

        .dropdown-content a:hover{
            background:#f2f2f2;
        }

        .show { display:block !important; }

        /* Icons kanan */
        .nav-right{
            display:flex;
            align-items:center;
            gap:18px;
        }

        .nav-right i{
            font-size:18px;
            color:white;
            cursor:pointer;
            transition:.3s;
        }

        .nav-right i:hover{
            color:#ffd700;
        }

        /* ===== HERO ===== */
        .hero{
            height:100vh;
            background:url('uploads/background.jpg') center/cover no-repeat;
            position:relative;
            display:flex;
            justify-content:center;
            align-items:center;
            text-align:center;
            color:white;
        }

        .hero::after{
            content:'';
            position:absolute;
            inset:0;
            background:linear-gradient(
                rgba(0,0,0,0.25),
                rgba(0,0,0,0.55)
            );
        }

        .hero-content{
            z-index:2;
            max-width:650px;
        }

        .hero h1{
            font-size:45px;
            font-weight:600;
            margin-bottom:15px;
            color:white !important;
        }

        .hero p{
            font-size:15px;
            color:white !important;
            line-height:1.6;
            margin-bottom:25px;
        }

        .hero button{
            background:#ffd700;
            border:none;
            padding:10px 30px;
            border-radius:30px;
            font-size:14px;
            cursor:pointer;
            transition:.3s;
        }

        .hero button:hover{
            background:#ffcc00;
        }

        /* ===== ABOUT ===== */
        .about{
            display:flex;
            justify-content:center;
            align-items:center;
            gap:70px;
            padding:90px 120px;
            background:white;
        }

        .about img{
            width:420px;
            border-radius:50%;
            box-shadow:0 10px 25px rgba(0,0,0,0.15);
        }

        .about-text h2{
            font-size:28px;
            margin-bottom:14px;
            color:#222;
        }

        .about-text p{
            font-size:15px;
            line-height:1.7;
            color:#555;
        }

        /* ===== FOOTER ===== */
        .footer{
            background:#0d0d0d;
            color:#dcdcdc;
            padding:50px 80px 25px;
        }

        .footer-container{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
            gap:40px;
            margin-bottom:30px;
        }

        .footer-column h3,
        .footer-column h4{
            color:#ffd700;
            margin-bottom:12px;
        }

        .footer-column p{
            font-size:14px;
            color:#ccc;
            line-height:1.6;
        }

        .footer-column ul{
            list-style:none;
        }

        .footer-column ul li{
            margin-bottom:8px;
        }

        .footer-column ul li a{
            color:#ddd;
            text-decoration:none;
            font-size:14px;
        }

        .footer-column ul li a:hover{
            color:#ffd700;
        }

        .footer-socials{
            display:flex;
            gap:12px;
        }

        .footer-socials i{
            color:#ffd700;
            cursor:pointer;
            transition:.3s;
            font-size:18px;
        }

        .footer-socials i:hover{
            color:white;
        }

        .footer-bottom{
            border-top:1px solid rgba(255,255,255,0.1);
            text-align:center;
            padding-top:15px;
            font-size:13px;
            color:#bbb;
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
    <div class="nav-left">
        <form method="GET">
            <input type="text" name="search" placeholder="Search destination..." value="<?= $search ?>">
        </form>
    </div>

    <div class="nav-center">
        <a href="home.php" class="nav-link">Home</a>

        <div class="dropdown">
            <button class="dropbtn" onclick="toggleDropdown()">Category <i class="fa-solid fa-angle-down"></i></button>
            <div class="dropdown-content" id="dropdownMenu">
                <?php while($row = mysqli_fetch_assoc($kategori)): ?>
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

<!-- HERO -->
<section class="hero">
    <div class="hero-content">
        <h1>Jelajahi Pesona Jawa Tengah</h1>
        <p>Dari pantai hingga pegunungan, dari candi bersejarah 
         tradisi yang hidup, Jawa Tengah menghadirkan harmoni alam, 
        budaya, dan sejarah dalam satu perjalanan.” Siap menjelajah bersama Jateng Journey? </p>
        <button>Mulai Sekarang</button>
    </div>
</section>

<!-- ABOUT -->
<section class="about" id="about">
    <img src="uploads/logojateng.jpg">
    <div class="about-text">
        <h2>Tentang Jateng Journey</h2>
        <p>
            Jateng Journey hadir untuk memperkenalkan pesona Jawa Tengah
            dengan cara yang lebih dekat. Alam, budaya, sejarah, semua berpadu
            menciptakan perjalanan yang menghangatkan hati.
        </p>
    </div>
</section>

<!-- FOOTER -->
<footer class="footer">

    <div class="footer-container">

        <div class="footer-column">
            <h3>Jateng Journey</h3>
            <p>Menjelajahi pesona Jawa Tengah dalam satu perjalanan penuh makna.</p>
        </div>

        <div class="footer-column">
            <h4>Menu</h4>
            <ul>
                <li><a href="home.php">Home</a></li>
                <li><a href="#about">About</a></li>
                <li><a href="#">Category</a></li>
                <li><a href="favorit.php">Favorite</a></li>
            </ul>
        </div>

        <div class="footer-column">
            <h4>Hubungi Kami</h4>
            <p>Email: support@jatengjourney.com</p>
            <p>Whatsapp: +628123456789</p>
        </div>

        <div class="footer-column">
            <h4>Ikuti Kami</h4>
            <div class="footer-socials">
                <i class="fab fa-facebook"></i>
                <i class="fab fa-instagram"></i>
                <i class="fab fa-twitter"></i>
                <i class="fab fa-youtube"></i>
            </div>
        </div>

    </div>

    <div class="footer-bottom">
        © 2025 Jateng Journey — Designed with 💛 by Rifa
    </div>

</footer>

<script>
function toggleDropdown(){
    document.getElementById("dropdownMenu").classList.toggle("show");
}

window.onclick = function(e){
    if(!e.target.matches('.dropbtn') && !e.target.closest('.dropdown')){
        document.getElementById("dropdownMenu").classList.remove("show");
    }
}
</script>

</body>
</html>
