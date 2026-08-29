<?php
session_start();

// Kiểm tra xem dữ liệu có được gửi bằng phương thức POST không
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Lấy dữ liệu người dùng nhập từ Form
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Tài khoản và mật khẩu mẫu cố định để kiểm tra
    $user_chuand = "admin@gmail.com";
    $pass_chuand = "123456";

    // So sánh dữ liệu nhập vào với dữ liệu mẫu
    if ($username === $user_chuand && $password === $pass_chuand) {
        
        // Tạo phiên làm việc (Session) cho người dùng
        $_SESSION['loggedin'] = true;
        $_SESSION['username'] = $username;

        // Chuyển hướng sang trang cá nhân (dashboard)
        header("Location: dashboard.php");
        exit;
    } else {
        echo "<h3>Tài khoản hoặc mật khẩu không chính xác!</h3>";
        echo "<a href='index.php'>Quay lại đăng nhập</a>";
    }
} else {
    // Nếu truy cập trực tiếp vào login.php thì đẩy về trang index.php
    header("Location: index.php");
    exit;
}
?>