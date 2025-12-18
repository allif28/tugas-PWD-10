<?php
session_start();

if (!isset($_SESSION['level']) || $_SESSION['level'] != 0) {
    header("Location: ../auth/login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Halaman Admin</title>
    <link rel="stylesheet" href="../auth/style.css">
</head>
<body>
<div class="login-container">
    <h2>Halaman Admin</h2>
    <p>Selamat datang, <?php echo $_SESSION['username']; ?> (Admin)</p>
    <a class="logout" href="../auth/logout.php">Logout</a>
</div>
</body>
</html>
