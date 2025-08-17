<?php
session_start();

// Generate random bytes using PRNG
$randomBytes = random_bytes(16);

// Encode with Base64
$encoded = base64_encode($randomBytes);

// Truncate to 10 characters from the left
$captchaCode = substr($encoded, 0, 10);

// Store in session
$_SESSION['captcha'] = $captchaCode;

// Create image
$image = imagecreatetruecolor(200, 50);
$bgColor = imagecolorallocate($image, 255, 255, 255);  // White background
$textColor = imagecolorallocate($image, 0, 0, 0);      // Black text
imagefill($image, 0, 0, $bgColor);

// Add text to image using built-in font (with simple distortion via positioning)
$fontSize = 5;  // Built-in font size (1-5)
$x = 10;
for ($i = 0; $i < strlen($captchaCode); $i++) {
    $char = $captchaCode[$i];
    $y = rand(5, 30);  // Random vertical position for distortion
    imagestring($image, $fontSize, $x, $y, $char, $textColor);
    $x += 20;  // Spacing between characters
}

// Output image
header('Content-Type: image/png');
imagepng($image);
imagedestroy($image);
?>