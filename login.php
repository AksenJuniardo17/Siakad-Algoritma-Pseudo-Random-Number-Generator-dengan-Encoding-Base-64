<?php session_start(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login dengan CAPTCHA</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .password-container {
            position: relative;
        }
        .toggle-password {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            font-size: 16px;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h2>Form Login</h2>
        <?php if (isset($_GET['error'])): ?>
            <p class="error"><?php echo htmlspecialchars($_GET['error']); ?></p>
        <?php endif; ?>
        <form action="process_login.php" method="POST">
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" required>
            
            <div class="password-container">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>
                <span class="toggle-password" onclick="togglePassword('password')">👁️</span>
            </div>
            
            <label for="captcha">CAPTCHA:</label>
            <img src="captcha.php" alt="Gambar CAPTCHA">
            <input type="text" id="captcha" name="captcha" required>
            
            <button type="submit">Login</button>
            <p>Sudah punya akun? <a href="register.php">register di sini</a>.</p>
        </form>
    </div>
    <script>
        function togglePassword(fieldId) {
            const password = document.getElementById(fieldId);
            const toggle = document.querySelector(`.toggle-password[onclick="togglePassword('${fieldId}')"]`);
            if (password.type === "password") {
                password.type = "text";
                toggle.textContent = "👁️‍🗨️"; // Mata terbuka
            } else {
                password.type = "password";
                toggle.textContent = "👁️"; // Mata tertutup
            }
        }
    </script>
</body>
</html>