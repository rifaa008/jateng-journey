<?php
session_start();
include "../koneksi.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

// Ambil statistik
$jumlahUser = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS cnt FROM user"))['cnt'] ?? 0;
$jumlahWisata = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS cnt FROM wisata"))['cnt'] ?? 0;
$jumlahFavorit = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS cnt FROM favorit"))['cnt'] ?? 0;

// Ambil 6 destinasi terbaru (join kategori)
$sqlDest = "
  SELECT w.id_wisata, w.nama_wisata, w.lokasi, w.deskripsi, w.gambar, k.nama_kategori
  FROM wisata w
  LEFT JOIN kategori k ON w.id_kategori = k.id_kategori
  ORDER BY w.id_wisata DESC
  LIMIT 6
";
$resDest = mysqli_query($conn, $sqlDest);

// Ambil 6 user terbaru
$resUser = mysqli_query($conn, "SELECT id_user, nama, email, telepon FROM user ORDER BY id_user DESC LIMIT 6");

// menampilkan preview deskripsi
function preview($text, $len = 80) {
    $s = strip_tags($text);
    if (mb_strlen($s) <= $len) return htmlspecialchars($s);
    return htmlspecialchars(mb_substr($s,0,$len)) . '...';
}


$namaAdmin = $_SESSION['nama'] ?? 'Admin';
$initial = strtoupper(substr($namaAdmin,0,1));
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>Admin - Jateng Journey</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>
:root{
  --bg: #f6f9ff;
  --card: #ffffff;
  --accent: #2b5dcf; 
  --accent-2: #1e73e8;
  --accent-soft: rgba(43,93,207,0.08);
  --muted: #64748b;
  --radius: 12px;
}
*{box-sizing:border-box}
body{
  margin:0;
  font-family: 'Poppins', sans-serif;
  background: linear-gradient(180deg,#f8fbff 0%,var(--bg) 100%);
  color:#102a43;
}

.container { display:flex; min-height:100vh; }

.sidebar{
  width:260px;
  background:var(--card);
  border-right:1px solid rgba(15,23,42,0.04);
  padding:28px 20px;
  display:flex;
  flex-direction:column;
  gap:18px;
  position:fixed;
  left:0; top:0; bottom:0;
  box-shadow: 0 6px 20px rgba(16,42,67,0.03);
}
.brand{ display:flex; align-items:center; gap:12px; padding-bottom:8px; margin-bottom:6px; border-bottom:1px solid rgba(2,6,23,0.03); }
.logo{ width:44px; height:44px; border-radius:10px; background:linear-gradient(135deg,var(--accent),#69a1ff); display:flex; align-items:center; justify-content:center; color:white; font-weight:700; box-shadow:0 6px 18px rgba(43,93,207,0.12); font-size:16px; }
.brand h1{ font-size:16px; margin:0; font-weight:700; color:#0f1724; }
.brand small{ display:block; font-size:12px; color:var(--muted); }

/* nav */
.nav{ display:flex; flex-direction:column; gap:6px; margin-top:8px; }
.nav a{
  display:flex; align-items:center; gap:12px; padding:12px 12px; border-radius:10px; color:#102a43; text-decoration:none; font-weight:600; transition:all .18s ease; font-size:14px;
}
.nav a:hover{ background:var(--accent-soft); transform:translateX(6px); color:var(--accent-2);}
.nav a.active{ background:var(--accent-2); color:white; box-shadow:0 8px 20px rgba(43,93,207,0.12); transform:none; }

/* logout big */
.logout-btn{ margin-top:auto; display:block; padding:12px 14px; border-radius:12px; text-align:center; background:linear-gradient(90deg,var(--accent-2),#3f6fdc); color:white; font-weight:700; text-decoration:none; }

/* MAIN */
.main{
  flex:1; margin-left:260px; padding:28px 40px; overflow:auto;
}

/* TOPBAR */
.topbar{ display:flex; align-items:center; justify-content:space-between; gap:12px; margin-bottom:18px; }
.search{
  display:flex; align-items:center; gap:12px; background:var(--card); padding:10px 14px; border-radius:12px; box-shadow:0 6px 18px rgba(2,6,23,0.03);
  min-width:260px;
}
.search input{ border:0; outline:none; background:transparent; font-size:14px; width:300px; }
.profile{ display:flex; align-items:center; gap:14px; }
.profile .meta{ text-align:right; margin-right:6px; }
.profile .meta .name{ font-weight:700; }
.profile .meta .role{ font-size:12px; color:var(--muted); }
.avatar{
  width:48px; height:48px; border-radius:10px; background:linear-gradient(135deg,#dfefff,#eaf4ff); display:flex; align-items:center; justify-content:center; color:var(--accent-2); font-weight:700; font-size:18px;
}

/* GRID CARDS */
.grid{ display:grid; grid-template-columns: repeat(3, 1fr); gap:18px; margin-bottom:26px; }
.card{
  background:var(--card); padding:20px; border-radius:12px; box-shadow:0 10px 30px rgba(16,42,67,0.04); display:flex; align-items:center; justify-content:space-between;
}
.card .left{ display:flex; flex-direction:column; gap:6px; }
.card .title{ font-size:13px; color:var(--muted); font-weight:600; }
.card .value{ font-size:22px; font-weight:800; color:var(--accent-2); }

/* sections */
.section{ margin-top:8px; background:transparent; padding-top:6px; }
.section h3{ margin:0 0 12px 0; font-size:18px; }

/* table */
.table{ width:100%; border-collapse:collapse; background:var(--card); border-radius:10px; overflow:hidden; box-shadow:0 8px 20px rgba(2,6,23,0.03); }
.table thead tr{ background:linear-gradient(90deg,#f4f8ff,#ffffff); }
.table th, .table td{ padding:14px 16px; text-align:left; border-bottom:1px solid rgba(2,6,23,0.04); font-size:14px; vertical-align:top; }
.table tbody tr td { background:transparent; }
.table .empty{ text-align:center; color:var(--muted); padding:22px 0; }

/* action buttons */
.actions button{ margin-right:8px; padding:8px 12px; border-radius:10px; border:0; cursor:pointer; font-weight:700; }
.btn-edit{ background:#e6f0ff; color:var(--accent-2); }
.btn-delete{ background:#ffecec; color:#d64545; }

/* small helpers */
.desc { max-width:420px; color:#0f1724; }
.kelola-btn { padding:10px 14px; border-radius:10px; border:0; background:var(--accent-2); color:white; font-weight:700; float:right; }

/* responsive */
@media (max-width:1100px){
  .grid{ grid-template-columns: 1fr; }
  .search input{ width:140px; }
  .main{ padding:22px; margin-left:260px; }
}
@media (max-width:800px){
  .sidebar{ display:none; position:static; width:100%; height:auto; }
  .main{ margin-left:0; padding:18px; width:100%; }
}
</style>
</head>
<body>
<div class="container">
  <!-- SIDEBAR (visual identical to your screenshot) -->
  <aside class="sidebar">
    <div class="brand">
      <div class="logo">JJ</div>
      <div>
        <h1>Jateng Journey</h1>
        <small>Admin Panel</small>
      </div>
    </div>

    <nav class="nav">
      <a href="dashboard.php" class="<?= basename($_SERVER['PHP_SELF'])=='dashboard.php' ? 'active':'' ?>">Dashboard</a>
      <a href="users.php" class="<?= basename($_SERVER['PHP_SELF'])=='users.php' ? 'active':'' ?>">Users</a>
      <a href="destinasi.php" class="<?= basename($_SERVER['PHP_SELF'])=='destinasi.php' ? 'active':'' ?>">Destinasi</a>
      <a href="favorit.php" class="<?= basename($_SERVER['PHP_SELF'])=='favorit.php' ? 'active':'' ?>">Favorit</a>
    </nav>

    <a href="../auth/logout.php" class="logout-btn">Logout</a>
  </aside>

  <!-- MAIN -->
  <main class="main">
    <div class="topbar">
      <div class="search" role="search">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" style="opacity:.75"><path d="M21 21l-4.35-4.35" stroke="#7B8DAA" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path><circle cx="11" cy="11" r="6" stroke="#7B8DAA" stroke-width="1.5"></circle></svg>
        <input type="search" placeholder="Search..." />
      </div>

      <div class="profile" aria-hidden="true">
        <div class="meta">
          <div class="name">Halo, <?= htmlspecialchars($namaAdmin) ?></div>
          <div class="role">Administrator</div>
        </div>
        <div class="avatar"><?= htmlspecialchars($initial) ?></div>
      </div>
    </div>

    <h2 style="margin:0 0 18px 0; font-size:28px;">Dashboard</h2>

    <!-- cards -->
    <div class="grid">
      <div class="card">
        <div class="left">
          <div class="title">Jumlah User</div>
          <div class="value"><?= number_format($jumlahUser) ?></div>
        </div>
        <div class="icon" aria-hidden="true">👥</div>
      </div>

      <div class="card">
        <div class="left">
          <div class="title">Jumlah Destinasi</div>
          <div class="value"><?= number_format($jumlahWisata) ?></div>
        </div>
        <div class="icon" aria-hidden="true">📍</div>
      </div>

      <div class="card">
        <div class="left">
          <div class="title">Jumlah Favorit</div>
          <div class="value"><?= number_format($jumlahFavorit) ?></div>
        </div>
        <div class="icon" aria-hidden="true">⭐</div>
      </div>
    </div>

    <!-- Destinasi preview -->
    <div class="section">
      <h3>Destinasi</h3>

      <table class="table" role="table" aria-label="Destinasi terbaru">
        <thead>
          <tr>
            <th style="width:60px">No</th>
            <th>Nama</th>
            <th>Kategori</th>
            <th>Lokasi</th>
            <th style="width:180px">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php
          if ($resDest && mysqli_num_rows($resDest) > 0) {
            $no = 1;
            while ($d = mysqli_fetch_assoc($resDest)) {
              echo "<tr>";
              echo "<td>".$no."</td>";
              echo "<td>".htmlspecialchars($d['nama_wisata'])."</td>";
              echo "<td>".htmlspecialchars($d['nama_kategori'] ?? '-')."</td>";
              echo "<td>".htmlspecialchars($d['lokasi'])."</td>";
              echo "<td class='actions'>
                      <a href='edit_wisata.php?id=".$d['id_wisata']."'><button class='btn-edit'>Edit</button></a>
                      <a href='delete_wisata.php?id=".$d['id_wisata']."' onclick=\"return confirm('Hapus destinasi ini?')\"><button class='btn-delete'>Hapus</button></a>
                    </td>";
              echo "</tr>";
              $no++;
            }
          } else {
            echo "<tr><td colspan='5' class='empty'>Belum ada destinasi</td></tr>";
          }
          ?>
        </tbody>
      </table>

      <div style="margin-top:12px; text-align:right;">
        <a href="destinasi.php" class="kelola-btn">Kelola Destinasi</a>
      </div>
    </div>

    <!-- Users preview -->
    <div class="section" style="margin-top:28px;">
      <h3>Users</h3>

      <table class="table" role="table" aria-label="Users terbaru">
        <thead>
          <tr>
            <th style="width:60px">No</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Telepon</th>
            <th style="width:140px">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php
          if ($resUser && mysqli_num_rows($resUser) > 0) {
            $no = 1;
            while ($u = mysqli_fetch_assoc($resUser)) {
              echo "<tr>";
              echo "<td>".$no."</td>";
              echo "<td>".htmlspecialchars($u['nama'])."</td>";
              echo "<td>".htmlspecialchars($u['email'])."</td>";
              echo "<td>".htmlspecialchars($u['telepon'])."</td>";
              echo "<td class='actions'>
                      <a href='delete_user.php?id=".$u['id_user']."' onclick=\"return confirm('Hapus user ini?')\"><button class='btn-delete'>Hapus</button></a>
                    </td>";
              echo "</tr>";
              $no++;
            }
          } else {
            echo "<tr><td colspan='5' class='empty'>Belum ada user</td></tr>";
          }
          ?>
        </tbody>
      </table>

      <div style="margin-top:12px; text-align:right;">
        <a href="users.php" class="kelola-btn">Kelola Users</a>
      </div>
    </div>

  </main>
</div>
</body>
</html>
