<?php
session_start();
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];
    $userCaptcha = $_POST['captcha'];

    if (!isset($_SESSION['captcha']) || $userCaptcha !== $_SESSION['captcha']) {
        header("Location: login.php?error=CAPTCHA tidak valid");
        exit;
    }

    unset($_SESSION['captcha']);

    $sql = "SELECT * FROM users WHERE username = '$username'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if (password_verify($password, $row['password'])) {
            $_SESSION['authenticated'] = true;
            $_SESSION['username'] = $username; // Simpan username untuk personalisasi
            header("Location: welcome.php");
            exit;
        } else {
            header("Location: login.php?error=Username atau password salah");
            exit;
        }
    } else {
        header("Location: login.php?error=Username atau password salah");
        exit;
    }
}

$conn->close();
?>