<?php
session_start();
include "connect.php";

// Yêu cầu người dùng phải đăng nhập
if (!isset($_SESSION['loggedin']) || !isset($_SESSION['user_id'])) {
    // Nếu chưa đăng nhập, có thể chuyển hướng về trang login hoặc báo lỗi
    echo "Bạn cần đăng nhập để thêm sản phẩm vào giỏ hàng.";
    exit();
}

// Chỉ xử lý nếu có product_id được gửi lên
if (isset($_POST['product_id']) && is_numeric($_POST['product_id'])) {
    $product_id = $_POST['product_id'];
    $user_id = $_SESSION['user_id'];

    // Kiểm tra xem sản phẩm đã có trong giỏ hàng của user này chưa
    $stmt = $conn->prepare("SELECT id, quantity FROM cart_items WHERE user_id = ? AND product_id = ?");
    $stmt->bind_param("ii", $user_id, $product_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Nếu đã có -> Cập nhật số lượng, tăng thêm 1
        $cart_item = $result->fetch_assoc();
        $new_quantity = $cart_item['quantity'] + 1;
        
        $update_stmt = $conn->prepare("UPDATE cart_items SET quantity = ? WHERE id = ?");
        $update_stmt->bind_param("ii", $new_quantity, $cart_item['id']);
        $update_stmt->execute();
    } else {
        // Nếu chưa có -> Thêm mới vào giỏ hàng với số lượng là 1
        $insert_stmt = $conn->prepare("INSERT INTO cart_items (user_id, product_id, quantity) VALUES (?, ?, 1)");
        $insert_stmt->bind_param("ii", $user_id, $product_id);
        $insert_stmt->execute();
    }

    // Sau khi xử lý xong, quay trở lại trang shop
    header("Location: shop.php");
    exit();
} else {
    // Nếu không có product_id, quay về trang shop
    header("Location: shop.php");
    exit();
}
?>