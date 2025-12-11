<div class="sidebar">
    <h2>Admin Panel</h2>

    <a href="dashboard.php" 
       class="<?= basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : '' ?>">
       Dashboard
    </a>

    <a href="users.php" 
       class="<?= basename($_SERVER['PHP_SELF']) == 'users.php' ? 'active' : '' ?>">
       Manajemen User
    </a>

    <a href="destinasi.php" 
       class="<?= basename($_SERVER['PHP_SELF']) == 'destinasi.php' ? 'active' : '' ?>">
       Manajemen Destinasi
    </a>

    <a href="logout.php" style="color:red;">Logout</a>
</div>
