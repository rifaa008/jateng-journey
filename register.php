<?php
include 'koneksi.php';

if (isset($_POST['register'])) {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $telepon = $_POST['telepon'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $query = "INSERT INTO user (nama, email, telepon, password) 
              VALUES ('$nama', '$email', '$telepon', '$password')";
    mysqli_query($conn, $query);

    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register</title>

<style>
    body {
        margin: 0;
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(135deg, #b9dbff, #d4e9ff);
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .register-box {
        width: 420px;
        background: #ffffff;
        padding: 35px;
        border-radius: 25px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        text-align: center;
    }

    h2 {
        font-size: 26px;
        font-weight: 600;
        margin-bottom: 20px;
        color: #2b5dcf;
    }

    input {
        width: 100%;
        padding: 12px;
        border-radius: 12px;
        border: 1.8px solid #c9ddff;
        margin-bottom: 15px;
        font-size: 14px;
        background: #f8fbff;
        transition: 0.2s;
    }

    input:focus {
        border-color: #2b5dcf;
        box-shadow: 0 0 6px rgba(43,93,207,0.4);
        background: #ffffff;
        outline: none;
    }

    button {
        width: 100%;
        padding: 12px;
        background: #2b5dcf;
        border: none;
        border-radius: 12px;
        color: white;
        font-size: 15px;
        cursor: pointer;
        font-weight: 600;
        transition: 0.2s;
    }

    button:hover {
        background: #1948a8;
    }

    a {
        text-decoration: none;
        color: #2b5dcf;
        font-size: 14px;
        margin-top: 12px;
        display: inline-block;
    }

</style>
</head>
<body>

<div class="register-box">
    <h2>Create Account</h2>

    <form method="POST">
        <input type="text" name="nama" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email Address" required>
        <input type="text" name="telepon" placeholder="Phone Number" required>
        <input type="password" name="password" placeholder="Password" required>

        <button type="submit" name="register">Register</button>

        <a href="login.php">Already have an account? Login</a>
    </form>
</div>

</body>
</html>
