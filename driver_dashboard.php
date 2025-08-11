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
    <title>Trang tài xế</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <header>
        <div class="logo">Lew Food - Tài xế</div>
        <div class="header-icons">
            <a href="shop.php">Quay lại Shop</a>
            <a href="logout.php" title="Đăng xuất">Đăng xuất</a>
        </div>
    </header>

    <main class="admin-main">
        <h1>Bảng điều khiển của tài xế</h1>
        <div class="dashboard-grid">
            <div class="dashboard-panel">
                <h3>Đơn hàng mới gần bạn</h3>
                <div class="order-item">
                     <div class="order-details">
                        <h4>Đơn hàng #56789</h4>
                        <p>Từ: Quán Ăn Huế O Xuân - 2.1km</p>
                        <p>Đến: 123 Nguyễn Văn Cừ, P.1, Q.5</p>
                    </div>
                    <button class="btn btn-primary">Nhận đơn</button>
                </div>
                 <div class="order-item">
                     <div class="order-details">
                        <h4>Đơn hàng #56790</h4>
                        <p>Từ: Cơm Tấm Cali - 1.5km</p>
                        <p>Đến: 456 An Dương Vương, P.4, Q.5</p>
                    </div>
                    <button class="btn btn-primary">Nhận đơn</button>
                </div>
            </div>
            <div class="dashboard-panel">
                <h3>Đơn hàng đang giao</h3>
                 <div class="order-item">
                     <div class="order-details">
                        <h4>Đơn hàng #12345</h4>
                        <p>Trạng thái: <strong>Đã lấy hàng</strong></p>
                        <p>Giao đến: 789 Trần Hưng Đạo, P.7, Q.5</p>
                    </div>
                    <button class="btn btn-secondary">Cập nhật trạng thái</button>
                </div>
            </div>
             <div class="dashboard-panel full-width">
                <h3>Khu vực giao hàng (Bản đồ)</h3>
                <div class="map-placeholder">Đây là khu vực hiển thị bản đồ GPS</div>
            </div>
        </div>
    </main>
</div>
</body>
</html>