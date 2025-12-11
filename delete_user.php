<?php
include "../koneksi.php";

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Hapus user berdasarkan id_user
    $query = mysqli_query($conn, "DELETE FROM user WHERE id_user = '$id'");

    if ($query) {
        echo "
            <script>
                alert('User berhasil dihapus!');
                window.location.href = 'users.php';
            </script>
        ";
    } else {
        echo "
            <script>
                alert('Gagal menghapus user!');
                window.location.href = 'users.php';
            </script>
        ";
    }
} else {
    header("Location: users.php");
    exit;
}
?>
