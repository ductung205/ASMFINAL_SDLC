<?php
session_start();
include "connect.php";

// Yêu cầu đăng nhập
if (!isset($_SESSION['loggedin']) || !isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}
$user_id = $_SESSION['user_id'];

// Lấy thông tin các sản phẩm trong giỏ hàng của user
// Dùng JOIN để lấy cả thông tin sản phẩm (tên, giá, ảnh) từ bảng products
$query = "SELECT p.name, p.price, p.image_url, c.quantity, c.product_id
          FROM cart_items c
          JOIN products p ON c.product_id = p.id
          WHERE c.user_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$cart_items = [];
$total_price = 0;
while ($row = $result->fetch_assoc()) {
    $cart_items[] = $row;
    $total_price += $row['price'] * $row['quantity'];
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Giỏ hàng</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <header>
        <div class="logo">Lew Food</div>
        <div class="header-icons">
            <a href="shop.php">Tiếp tục mua sắm</a>
            <a href="logout.php">Đăng xuất</a>
        </div>
    </header>

    <main class="admin-main">
        <h1>Giỏ hàng của bạn</h1>
        <?php if (empty($cart_items)): ?>
            <p>Giỏ hàng của bạn đang trống.</p>
        <?php else: ?>
            <table class="user-table">
                <thead>
                    <tr>
                        <th colspan="2">Sản phẩm</th>
                        <th>Giá</th>
                        <th>Số lượng</th>
                        <th>Tạm tính</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cart_items as $item): ?>
                    <tr>
                        <td><img src="<?= htmlspecialchars($item['image_url']) ?>" alt="" style="width: 60px; height: 60px; object-fit: cover; border-radius: 5px;"></td>
                        <td><?= htmlspecialchars($item['name']) ?></td>
                        <td><?= number_format($item['price']) ?>đ</td>
                        <td><?= $item['quantity'] ?></td>
                        <td><?= number_format($item['price'] * $item['quantity']) ?>đ</td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <div class="cart-total">
                <h3>Tổng cộng: <strong><?= number_format($total_price) ?>đ</strong></h3>
                <button class="btn btn-primary">Tiến hành thanh toán</button>
            </div>
        <?php endif; ?>
    </main>
</div>
</body>
</html>