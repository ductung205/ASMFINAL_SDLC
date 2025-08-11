<?php
session_start();
include "connect.php";

// Bảo vệ trang, yêu cầu đăng nhập
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.html");
    exit();
}

// 1. Lấy danh sách TẤT CẢ các danh mục để hiển thị
$categories_result = mysqli_query($conn, "SELECT * FROM categories");

// 2. Lọc sản phẩm theo danh mục được chọn từ URL
$selected_category = isset($_GET['category']) ? $_GET['category'] : 'all';
$products_result = null;

if ($selected_category == 'all') {
    // Nếu không chọn danh mục nào, lấy tất cả sản phẩm
    $products_result = mysqli_query($conn, "SELECT * FROM products");
} else {
    // Nếu có chọn, lọc sản phẩm theo danh mục đó
    $stmt = $conn->prepare("SELECT * FROM products WHERE category = ?");
    $stmt->bind_param("s", $selected_category);
    $stmt->execute();
    $products_result = $stmt->get_result();
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lew Food</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <header>
        <div class="logo">Lew Food</div>
        <div class="header-icons">
            <a href="my_orders.php" title="Đơn hàng của tôi">Đơn hàng</a>
            <a href="driver_dashboard.php" title="Dành cho tài xế">Dành cho tài xế</a>
            <a href="manage_users.php" title="Quản lý">⚙️ Quản lý</a> 
            <a href="cart.php" title="Giỏ hàng">🛒 Giỏ hàng</a>
            <a href="logout.php" title="Đăng xuất">Đăng xuất</a>
        </div>
    </header>

    <nav class="category-tabs with-images">
        <a href="shop.php" class="<?= ($selected_category == 'all') ? 'active' : '' ?>">
            <img src="images/categories/all.png" alt="Tất cả">
            <span>Tất cả</span>
        </a>
        <?php
        // Hiển thị các danh mục lấy từ database
        if ($categories_result) {
            while ($cat = mysqli_fetch_assoc($categories_result)) {
                $is_active = ($selected_category == $cat['name']) ? 'active' : '';
                echo '<a href="shop.php?category=' . urlencode($cat['name']) . '" class="' . $is_active . '">';
                echo '  <img src="' . htmlspecialchars($cat['image_url']) . '" alt="' . htmlspecialchars($cat['name']) . '">';
                echo '  <span>' . htmlspecialchars($cat['name']) . '</span>';
                echo '</a>';
            }
        }
        ?>
    </nav>

    <main>
        <div class="product-grid">
            <?php
            // Hiển thị các sản phẩm đã được lọc
            if ($products_result && mysqli_num_rows($products_result) > 0) {
                 while ($product = mysqli_fetch_assoc($products_result)) {
                    echo '<div class="product-card">';
                    echo '    <img src="' . htmlspecialchars($product['image_url']) . '" alt="' . htmlspecialchars($product['name']) . '">';
                    echo '    <h3>' . htmlspecialchars($product['name']) . '</h3>';
                    echo '    <p class="price">' . number_format($product['price']) . 'đ</p>';
                    
                    // Form để thêm sản phẩm vào giỏ hàng
                    echo '    <form action="cart_handler.php" method="POST">';
                    echo '        <input type="hidden" name="product_id" value="' . $product['id'] . '">';
                    echo '        <button type="submit" class="btn btn-primary">THÊM VÀO GIỎ</button>';
                    echo '    </form>';

                    echo '    <button class="btn btn-secondary">MUA NGAY</button>';
                    echo '</div>';
                }
            } else {
                echo '<p>Không tìm thấy sản phẩm nào trong danh mục này.</p>';
            }
            ?>
        </div>
    </main>
</div>
</body>
</html>