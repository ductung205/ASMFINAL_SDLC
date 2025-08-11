<?php
session_start();

// Nếu người dùng chưa đăng nhập, chuyển hướng đến trang login.html
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Trang chủ</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="form-container">
        <h2>Chào mừng, <?php echo htmlspecialchars($_SESSION['fullname']); ?>!</h2>
        <p>Bạn đã đăng nhập thành công.</p>
        <a href="logout.php">Đăng xuất</a>
    </div>
</body>
</html>
