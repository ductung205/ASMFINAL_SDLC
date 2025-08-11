<?php
session_start();
include "connect.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password_input = $_POST['password'];

    $stmt = $conn->prepare("SELECT UserID, FullName, PasswordHash FROM Users WHERE Email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows == 1) {
        $stmt->bind_result($user_id, $fullname, $password_hash_from_db);
        $stmt->fetch();

        if (password_verify($password_input, $password_hash_from_db)) {
            // Đăng nhập thành công, lưu session
            $_SESSION['loggedin'] = true;
            $_SESSION['user_id'] = $user_id;
            $_SESSION['fullname'] = $fullname;

            // Chuyển hướng đến trang cửa hàng
            header("Location: shop.php");
            exit();
        } else {
            echo "Sai mật khẩu. <a href='login.html'>Thử lại</a>.";
        }
    } else {
        echo "Email không tồn tại. <a href='login.html'>Thử lại</a>.";
    }
    $stmt->close();
}
?>