<?php
session_start();
include 'koneksi.php';

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $pw = $_POST['password'];

    $cek = mysqli_query($conn, "SELECT * FROM user WHERE email='$email'");
    $data = mysqli_fetch_assoc($cek);

    if ($data) {

        // Jika password masih plaintext di database
        if ($pw === $data['password']) {

            // Auto ubah ke password_hash agar aman
            $newHash = password_hash($pw, PASSWORD_DEFAULT);
            mysqli_query($conn, "UPDATE user SET password='$newHash' WHERE id_user=".$data['id_user']);

            // Login berhasil
            $_SESSION['user_id'] = $data['id_user'];
            $_SESSION['nama'] = $data['nama'];

            header("Location: home.php");
            exit;
        }

        // Jika sudah hashed
        if (password_verify($pw, $data['password'])) {
            $_SESSION['user_id'] = $data['id_user'];
            $_SESSION['nama'] = $data['nama'];

            header("Location: home.php");
            exit;
        }
    }

    // Jika gagal
    $error = "Email atau password salah!";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>

<style>
    body {
        margin: 0;
        padding: 0;
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(135deg, #b9dbff, #d4e9ff);
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .login-box {
        width: 420px;
        background: #ffffff;
        padding: 35px;
        border-radius: 25px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        text-align: center;
    }

    h2 {
        font-size: 28px;
        font-weight: 600;
        margin-bottom: 20px;
        color: #2b5dcf;
    }

    .input-group {
        text-align: left;
        margin-bottom: 18px;
    }

    .input-group label {
        font-size: 14px;
        color: #333;
        font-weight: 500;
    }

    .input-group input {
        width: 100%;
        padding: 12px;
        border-radius: 12px;
        border: 1.8px solid #c9ddff;
        font-size: 15px;
        background: #f6faff;
        margin-top: 5px;
        transition: .2s;
    }

    .input-group input:focus {
        border-color: #2a5fd6;
        background: #ffffff;
        box-shadow: 0 0 6px rgba(59,130,246,0.4);
        outline: none;
    }

    .btn {
        width: 100%;
        padding: 13px;
        background: #2b5dcf;
        color: white;
        border-radius: 12px;
        border: none;
        cursor: pointer;
        font-size: 16px;
        font-weight: 600;
        transition: .2s;
    }

    .btn:hover {
        background: #1948a8;
    }

    .error {
        color: red;
        font-size: 14px;
        margin-bottom: 10px;
    }

    .auth-link a {
        color: #2b5dcf;
        text-decoration: none;
        font-weight: 600;
    }
</style>

</head>
<body>

<div class="login-box">
    <h2>Login</h2>

    <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>

    <form method="POST">

        <div class="input-group">
            <label>Email</label>
            <input type="email" name="email" required>
        </div>

        <div class="input-group">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>

        <button type="submit" name="login" class="btn">Login</button>

        <p class="auth-link">
            Don't have an account?
            <a href="register.php">Create one</a>
        </p>

    </form>
</div>

</body>
</html>
