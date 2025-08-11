<?php
session_start();
// Bảo vệ trang, yêu cầu đăng nhập
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đơn hàng của tôi</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
     <header>
        <div class="logo">Lew Food</div>
        <div class="header-icons">
            <a href="shop.php">Quay lại Shop</a>
            <a href="logout.php" title="Đăng xuất">Đăng xuất</a>
        </div>
    </header>

    <main class="admin-main">
        <h1>Đơn hàng của tôi</h1>
        <nav class="category-tabs">
            <a href="#" class="active">Đang giao</a>
            <a href="#">Đã giao</a>
            <a href="#">Đã hủy</a>
        </nav>

        <div class="order-list">
            <div class="order-item">
                <img src="images/anh1.jpeg" alt="Ảnh món ăn">
                <div class="order-details">
                    <h4>Đơn hàng #12345 - <strong>Đang trên đường giao</strong></h4>
                    <p>Gồm: Đùi gà chiên mật ong tỏi, Trà Tắc Khổng Lồ...</p>
                    <p>Ngày đặt: 25/07/2025</p>
                </div>
                <div class="order-total">
                    <span>Tổng cộng</span>
                    <strong>155.000đ</strong>
                </div>
                <button class="btn btn-primary">Theo dõi đơn</button>
            </div>

             <div class="order-item">
                <img src="images/anh6.jpg" alt="Ảnh món ăn">
                <div class="order-details">
                    <h4>Đơn hàng #12344 - <strong>Tài xế đang lấy hàng</strong></h4>
                    <p>Gồm: Set gà rán và khoai tây</p>
                     <p>Ngày đặt: 25/07/2025</p>
                </div>
                <div class="order-total">
                    <span>Tổng cộng</span>
                    <strong>85.000đ</strong>
                </div>
                 <button class="btn btn-secondary" disabled>Chờ xác nhận</button>
            </div>
            </div>
    </main>
</div>
</body>
</html>