<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Validasi password cocok
    if ($password !== $confirm_password) {
        header("Location: register.php?error=Password dan konfirmasi tidak cocok");
        exit;
    }

    // Cek apakah username sudah ada
    $check_sql = "SELECT * FROM users WHERE username = '$username'";
    $check_result = $conn->query($check_sql);
    if ($check_result->num_rows > 0) {
        header("Location: register.php?error=Username sudah terdaftar");
        exit;
    }

    // Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Insert ke database
    $insert_sql = "INSERT INTO users (username, password) VALUES ('$username', '$hashed_password')";
    if ($conn->query($insert_sql) === TRUE) {
        // Tambahkan delay 3 detik dan notifikasi
        sleep(3); // Delay 3 detik
        header("Location: register.php?success=Berhasil daftar dan silakan login");
        exit;
    } else {
        header("Location: register.php?error=Terjadi kesalahan: " . $conn->error);
        exit;
    }
}

$conn->close();
?>