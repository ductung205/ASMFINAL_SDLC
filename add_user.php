<?php
include "connect.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT); // Luôn mã hóa mật khẩu
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    // Kiểm tra xem email đã tồn tại chưa
    $check_query = "SELECT Email FROM Users WHERE Email = ?";
    $stmt_check = mysqli_prepare($conn, $check_query);
    mysqli_stmt_bind_param($stmt_check, "s", $email);
    mysqli_stmt_execute($stmt_check);
    mysqli_stmt_store_result($stmt_check);

    if (mysqli_stmt_num_rows($stmt_check) > 0) {
        echo "Lỗi: Email đã tồn tại. <a href='manage_users.php'>Quay lại</a>.";
    } else {
        // Thêm người dùng mới vào cơ sở dữ liệu
        $insert_query = "INSERT INTO Users (FullName, Email, PasswordHash, PhoneNumber, Address) VALUES (?, ?, ?, ?, ?)";
        $stmt_insert = mysqli_prepare($conn, $insert_query);
        mysqli_stmt_bind_param($stmt_insert, "sssss", $fullname, $email, $password, $phone, $address);

        if (mysqli_stmt_execute($stmt_insert)) {
            // Thêm thành công, chuyển hướng về trang quản lý
            header("Location: manage_users.php");
            exit();
        } else {
            echo "Lỗi hệ thống: Không thể thêm người dùng. <a href='manage_users.php'>Quay lại</a>.";
        }
    }
} else {
    // Nếu không phải là POST request, chuyển hướng về trang quản lý
    header("Location: manage_users.php");
    exit();
}
?>