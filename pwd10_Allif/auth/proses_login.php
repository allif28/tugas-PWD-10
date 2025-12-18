<?php
session_start();
require_once __DIR__ . '/../classes/User.php';

$user = new User();

$username = $_POST['username'];
$password = $_POST['password'];

$data = $user->login($username, $password);

if ($data) {
    $_SESSION['username'] = $data['username'];
    $_SESSION['level'] = $data['level'];

    if ($data['level'] == 0) {
        header("Location: ../admin/halamanA.php");
    } else {
        header("Location: ../user/halamanB.php");
    }
    exit;
} else {
    echo "<p style='color:red; text-align:center; margin-top:20px;'>Login gagal! Username atau password salah.</p>";
}
