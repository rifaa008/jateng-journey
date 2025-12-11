<?php
include 'koneksi.php';

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM destinasi WHERE id_kategori = $id");
$kategori = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM kategori WHERE id_kategori = $id"));
?>

<!DOCTYPE html>
<html>
<head>
<title><?= $kategori['nama_tampilan']; ?></title>
<style>
body { font-family: Arial; background:#f5f5f5; margin:0; padding:20px; }

.card {
    width: 280px;
    background: white;
    padding: 10px;
    border-radius: 10px;
    margin: 15px;
    display: inline-block;
    box-shadow: 0 3px 8px rgba(0,0,0,0.2);
}

.card img {
    width: 100%;
    height: 160px;
    border-radius: 10px;
    object-fit: cover;
}

</style>
</head>

<body>

<h2><?= $kategori['nama_tampilan']; ?></h2>

<?php while($d = mysqli_fetch_assoc($data)) { ?>
<div class="card">
    <img src="uploads/<?= $d['gambar']; ?>">
    <h3><?= $d['nama_destinasi']; ?></h3>
</div>
<?php } ?>

</body>
</html>
