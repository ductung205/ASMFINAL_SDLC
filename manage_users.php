<?php
session_start();
include "connect.php";

// 1. BẢO VỆ & XỬ LÝ FORM
// Yêu cầu đăng nhập, nếu không sẽ chuyển về trang login
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.html");
    exit();
}

// Xử lý LƯU người dùng (Thêm mới hoặc Cập nhật)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['save_user'])) {
    $user_id = $_POST['user_id'];
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $password = $_POST['password'];

    if (empty($user_id)) { // Nếu user_id trống -> THÊM MỚI
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $conn->prepare("INSERT INTO Users (FullName, Email, PhoneNumber, Address, PasswordHash) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $fullname, $email, $phone, $address, $hashed_password);
    } else { // Nếu có user_id -> CẬP NHẬT
        if (!empty($password)) {
            $hashed_password = password_hash($password, PASSWORD_BCRYPT);
            $stmt = $conn->prepare("UPDATE Users SET FullName=?, Email=?, PhoneNumber=?, Address=?, PasswordHash=? WHERE UserID=?");
            $stmt->bind_param("sssssi", $fullname, $email, $phone, $address, $hashed_password, $user_id);
        } else {
            $stmt = $conn->prepare("UPDATE Users SET FullName=?, Email=?, PhoneNumber=?, Address=? WHERE UserID=?");
            $stmt->bind_param("ssssi", $fullname, $email, $phone, $address, $user_id);
        }
    }
    $stmt->execute();
    header("Location: manage_users.php"); // Tải lại trang để thấy thay đổi
    exit();
}

// Xử lý XÓA người dùng
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $user_id_to_delete = $_GET['id'];
    if ($user_id_to_delete != $_SESSION['user_id']) {
        $stmt = $conn->prepare("DELETE FROM Users WHERE UserID = ?");
        $stmt->bind_param("i", $user_id_to_delete);
        $stmt->execute();
    }
    header("Location: manage_users.php");
    exit();
}

// 2. LẤY DỮ LIỆU ĐỂ HIỂN THỊ
$result = $conn->query("SELECT UserID, FullName, Email, PhoneNumber, Address FROM Users");
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý người dùng</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <div class="logo">Lew Food - Admin</div>
            <nav>
                <a href="shop.php">Cửa hàng</a> | 
                <a href="logout.php">Đăng xuất</a>
            </nav>
        </header>

        <main class="admin-main">
            <div class="form-container admin-form">
                <h2 id="form-title">Thêm / Chỉnh sửa Người Dùng</h2>
                <form method="POST" action="manage_users.php">
                    <input type="hidden" name="user_id" id="user_id">
                    <input type="text" name="fullname" id="fullname" placeholder="Họ tên" required>
                    <input type="email" name="email" id="email" placeholder="Email" required>
                    <input type="text" name="phone" id="phone" placeholder="Số điện thoại">
                    <input type="text" name="address" id="address" placeholder="Địa chỉ">
                    <input type="password" name="password" id="password" placeholder="Mật khẩu (bắt buộc khi thêm mới)">
                    <button type="submit" name="save_user" class="btn-primary">Lưu</button>
                    <button type="button" onclick="resetForm()" class="btn-secondary">Hủy</button>
                </form>
            </div>

            <h2>Danh sách người dùng</h2>
            <table class="user-table">
                <thead>
                    <tr>
                        <th>STT</th>
                        <th>Họ tên</th>
                        <th>Email</th>
                        <th>Số điện thoại</th>
                        <th>Địa chỉ</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $stt = 1;
                    while ($user = $result->fetch_assoc()) {
                        $user_json = htmlspecialchars(json_encode($user), ENT_QUOTES, 'UTF-8');
                        echo "<tr>";
                        echo "<td>" . $stt++ . "</td>";
                        echo "<td>" . htmlspecialchars($user['FullName']) . "</td>";
                        echo "<td>" . htmlspecialchars($user['Email']) . "</td>";
                        echo "<td>" . htmlspecialchars($user['PhoneNumber']) . "</td>";
                        echo "<td>" . htmlspecialchars($user['Address']) . "</td>";
                        echo "<td>
                                <button class='btn-edit' onclick='editUser(" . $user_json . ")'>Sửa</button>
                                <a href='manage_users.php?action=delete&id=" . $user['UserID'] . "' class='btn-delete' onclick='return confirm(\"Bạn chắc chắn muốn xóa?\");'>Xóa</a>
                              </td>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
        </main>
    </div>

    <script>
        const formTitle = document.getElementById('form-title');
        const userForm = document.querySelector('.admin-form form');
        const passwordField = document.getElementById('password');

        function editUser(user) {
            userForm.user_id.value = user.UserID;
            userForm.fullname.value = user.FullName;
            userForm.email.value = user.Email;
            userForm.phone.value = user.PhoneNumber;
            userForm.address.value = user.Address;
            passwordField.placeholder = "Để trống nếu không muốn đổi";
            passwordField.required = false;
            window.scrollTo(0, 0);
        }

        function resetForm() {
            userForm.reset();
            userForm.user_id.value = '';
            passwordField.placeholder = "Mật khẩu (bắt buộc khi thêm mới)";
            passwordField.required = true;
        }
    </script>
</body>
</html>