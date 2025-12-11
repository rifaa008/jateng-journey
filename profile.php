<?php
session_start();
include 'config.php';

// kalau belum login → tendang ke login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$id = $_SESSION['user_id'];
$data = mysqli_query($conn, "SELECT * FROM user WHERE id = '$id'");
$user = mysqli_fetch_assoc($data);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Profile</title>

    <style>
        body {
            margin: 0; padding: 0;
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #b9dbff, #d4e9ff);
            height: 100vh;
            display: flex; justify-content: center; align-items: center;
        }

        .profile-container {
            background: #ffffff;
            width: 430px;
            padding: 40px 35px;
            border-radius: 25px;
            text-align: center;
            box-shadow: 0 10px 25px rgba(0,0,0,0.13);
            animation: fadeIn .4s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(8px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .profile-img {
            width: 110px; height: 110px;
            border-radius: 50%;
            background: #d8ecff;
            display: flex; justify-content: center; align-items: center;
            margin: 0 auto 20px auto;
            box-shadow: 0 0 0 4px #e8f3ff, 0 6px 18px rgba(0,0,0,0.15);
        }

        .profile-img img {
            width: 65px;
            opacity: 0.9;
        }

        h2 {
            font-size: 26px;
            color: #2c62d6;
            font-weight: 600;
            margin-bottom: 5px;
        }

        p {
            color: #444;
            font-size: 15px;
            margin-bottom: 22px;
        }

        .info-box {
            background: #f5f9ff;
            padding: 12px 18px;
            border-radius: 12px;
            text-align: left;
            margin-bottom: 14px;
            border: 1.5px solid #d2e6ff;
        }

        .info-box span {
            font-size: 14px;
            color: #777;
        }

        .info-value {
            font-size: 15px;
            font-weight: 500;
            color: #333;
        }

        .logout-btn {
            width: 100%;
            padding: 12px;
            background: #ff6b6b;
            border: none;
            border-radius: 12px;
            color: white;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 15px;
            transition: 0.2s;
        }

        .logout-btn:hover {
            background: #e94545;
        }

        .back-home {
            margin-top: 12px;
            display: inline-block;
            color: #2c62d6;
            font-size: 14px;
            text-decoration: none;
            font-weight: 600;
        }

        .back-home:hover { text-decoration: underline; }
    </style>
</head>
<body>

<div class="profile-container">

    <div class="profile-img">
        <img src="img/profile.svg">
    </div>

    <h2><?= $user['nama'] ?></h2>
    <p>Welcome to your profile!</p>

    <div class="info-box">
        <span>Email</span><br>
        <div class="info-value"><?= $user['email'] ?></div>
    </div>

    <div class="info-box">
        <span>User ID</span><br>
        <div class="info-value"><?= $user['id'] ?></div>
    </div>

    <div class="info-box">
    <span>Phone</span><br>
    <div class="info-value"><?= $user['telepon'] ?></div>
</div>

    <form method="POST" action="logout.php">
        <button class="logout-btn" type="submit">Logout</button>
    </form>

    <a href="home.php" class="back-home">← Back to Home</a>

</div>

</body>
</html>
