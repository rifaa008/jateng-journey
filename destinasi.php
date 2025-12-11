<?php 
include "../koneksi.php";

$sql = "SELECT destinasi.*, kategori.nama_kategori 
        FROM destinasi 
        JOIN kategori ON destinasi.id_kategori = kategori.id_kategori";

$query = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Destinasi Wisata</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f5f5f5;
        }

        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 230px;
            height: 100vh;
            background: #1e1e1e;
            color: white;
            padding: 20px;
        }

        .sidebar h2 {
            margin: 0 0 20px 0;
        }

        .sidebar ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .sidebar ul li {
            margin-bottom: 15px;
        }

        .sidebar ul li a {
            color: white;
            text-decoration: none;
            padding: 10px 12px;
            display: block;
            border-radius: 6px;
            transition: 0.3s;
        }

        .sidebar ul li a:hover,
        .sidebar ul li a.active {
            background: #3c6ffa;
        }

        .content {
            margin-left: 230px;
            padding: 30px;
        }

        .content h1 {
            margin-top: 0;
        }

        .destinasi-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .destinasi-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            transition: 0.3s;
        }

        .destinasi-card:hover {
            transform: translateY(-5px);
        }

        .destinasi-card img {
            width: 100%;
            height: 160px;
            object-fit: cover;
        }

        .destinasi-info {
            padding: 15px;
        }

        .destinasi-info h3 {
            margin: 0;
            font-size: 18px;
        }

        .kategori {
            font-size: 13px;
            color: #777;
            margin: 6px 0;
        }

        .deskripsi {
            font-size: 14px;
            color: #555;
            margin: 10px 0;
            height: 45px;
            overflow: hidden;
        }

        .btn-detail {
            display: inline-block;
            padding: 8px 12px;
            background: #3c6ffa;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-size: 14px;
            transition: 0.3s;
        }

        .btn-detail:hover {
            background: #1c4fd8;
        }
    </style>
</head>

<body>

<?php include "sidebar.php"; ?>

<div class="content">
    <h1>Daftar Destinasi Wisata</h1>

    <div class="destinasi-container">
        <?php while($row = mysqli_fetch_assoc($query)) { ?>
            <div class="destinasi-card">
                <img src="img/<?php echo $row['gambar']; ?>" alt="gambar">

                <div class="destinasi-info">
                    <h3><?php echo $row['nama_destinasi']; ?></h3>
                    <p class="kategori"><?php echo $row['nama_kategori']; ?></p>

                    <p class="deskripsi">
                        <?php echo substr($row['deskripsi'], 0, 100); ?>...
                    </p>

                    <a href="detail.php?id=<?php echo $row['id_destinasi']; ?>" 
                       class="btn-detail">Lihat Detail</a>
                </div>
            </div>
        <?php } ?>
    </div>
</div>

</body>
</html>
