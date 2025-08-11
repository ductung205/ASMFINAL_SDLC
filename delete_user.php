<?php
session_start();
include "connect.php";

// Yêu cầu đăng nhập
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.html");
    exit();
}

// Kiểm tra xem ID có được cung cấp không
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $user_id_to_delete = $_GET['id'];
    
    // Ngăn admin tự xóa tài khoản của mình
    if (isset($_SESSION['user_id']) && $user_id_to_delete == $_SESSION['user_id']) {
        echo "Bạn không thể tự xóa tài khoản của mình. <a href='manage_users.php'>Quay lại</a>";
        exit();
    }

    // Chuẩn bị và thực thi câu lệnh xóa
    $query = "DELETE FROM Users WHERE UserID = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $user_id_to_delete);

    if (mysqli_stmt_execute($stmt)) {
        // Xóa thành công, chuyển hướng
        header("Location: manage_users.php");
        exit();
    } else {
        echo "Lỗi: Không thể xóa người dùng. <a href='manage_users.php'>Quay lại</a>";
    }
} else {
    // Nếu không có ID, chuyển hướng về trang quản lý
    header("Location: manage_users.php");
    exit();
}
?>