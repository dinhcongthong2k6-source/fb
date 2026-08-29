<?php
session_start();

// Kiểm tra nếu chưa đăng nhập thì không cho vào trang này
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Trang Quản Trị</title>
</head>
<body style="font-family: Arial; padding: 40px; text-align: center;">

    <h2>Chào mừng bạn, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
    <p>Bạn đã đăng nhập thành công vào hệ thống.</p>
    <br>
    <a href="logout.php">Đăng xuất</a>

</body>
</html>