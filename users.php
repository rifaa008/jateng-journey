<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen User</title>
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: #f4f8ff;
        }
        .container {
            padding: 30px;
        }
        h2 {
            color: #1b4db0;
            margin-bottom: 20px;
        }
        .btn-add {
            background: #1b4db0;
            color: white;
            padding: 10px 16px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 0 8px rgba(0,0,0,0.05);
        }
        th, td {
            padding: 12px;
            border-bottom: 1px solid #eee;
            text-align: left;
        }
        th {
            background: #e8f0ff;
            color: #1b4db0;
            font-weight: 600;
        }
        .btn-edit {
            background: #ffc107;
            padding: 6px 12px;
            color: #000;
            text-decoration: none;
            border-radius: 4px;
            font-size: 13px;
        }
        .btn-delete {
            background: #d9534f;
            padding: 6px 12px;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            font-size: 13px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Manajemen User</h2>

    

    <?php
    include '../koneksi.php';
    $query = mysqli_query($conn, "SELECT * FROM user ORDER BY id_user ASC");
    ?>

    <table>
        <tr>
            <th>ID</th>
            <th>Username</th>
            <th>Email</th>
            <th>Telepon</th>
            <th>Role</th>
            <th>Aksi</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($query)) : ?>
        <tr>
            <td><?= $row['id_user']; ?></td>
            <td><?= $row['username']; ?></td>
            <td><?= $row['email']; ?></td>
            <td><?= $row['telepon']; ?></td>
            <td><?= $row['role']; ?></td>
            <td>
                
                <a class="btn-delete" href="delete_user.php?id=<?= $row['id_user']; ?>" onclick="return confirm('Yakin hapus user?')">Hapus</a>
            </td>
        </tr>
        <?php endwhile; ?>

    </table>
</div>

</body>
</html>
