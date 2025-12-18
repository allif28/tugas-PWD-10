<?php
session_start();

if (!isset($_SESSION['level']) || $_SESSION['level'] != 1) {
    header("Location: ../auth/login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Halaman User</title>
    <link rel="stylesheet" href="../auth/style.css">
</head>
<body>
<div class="login-container">
    <h2>Halaman User</h2>
    <p>Selamat datang, <?php echo $_SESSION['username']; ?> (User)</p>
    <a class="logout" href="../auth/logout.php">Logout</a>
</div>
</body>
</html>
