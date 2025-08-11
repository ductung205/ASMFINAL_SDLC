<?php
include "connect.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    // Kiểm tra email đã tồn tại chưa
    $stmt_check = $conn->prepare("SELECT Email FROM Users WHERE Email = ?");
    $stmt_check->bind_param("s", $email);
    $stmt_check->execute();
    $stmt_check->store_result();

    if ($stmt_check->num_rows > 0) {
        echo "Email đã tồn tại. Vui lòng chọn email khác. <a href='register.html'>Thử lại</a>.";
    } else {
        $stmt_insert = $conn->prepare("INSERT INTO Users (FullName, Email, PasswordHash, PhoneNumber, Address) VALUES (?, ?, ?, ?, ?)");
        $stmt_insert->bind_param("sssss", $fullname, $email, $password, $phone, $address);

        if ($stmt_insert->execute()) {
            // Đăng ký thành công, chuyển đến trang đăng nhập
            header("Location: login.html");
            exit();
        } else {
            echo "Lỗi hệ thống: Không thể thêm người dùng.";
        }
    }
}
?>