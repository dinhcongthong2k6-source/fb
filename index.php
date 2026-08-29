<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng Nhập</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: Arial, sans-serif; }
        body { background-color: #ffffff; display: flex; justify-content: center; align-items: center; min-height: 100vh; }
        .container { width: 100%; max-width: 360px; padding: 20px; text-align: center; }
        .logo-svg { width: 72px; height: 72px; margin: 0 auto 30px auto; display: block; }
        .input-group { margin-bottom: 12px; }
        .input-group input { width: 100%; padding: 14px 16px; border: 1px solid #cccccc; border-radius: 12px; font-size: 15px; outline: none; }
        .input-group input:focus { border-color: #0066cc; }
        .btn-submit { width: 100%; padding: 12px; background-color: #0066cc; color: #ffffff; border: none; border-radius: 20px; font-size: 16px; font-weight: bold; cursor: pointer; margin-top: 8px; }
        .forgot-link { display: inline-block; margin-top: 16px; color: #333333; text-decoration: none; font-size: 14px; font-weight: bold; }
    </style>
</head>
<body>

    <div class="container">
        <svg class="logo-svg" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M20.182 36V19.579h5.511l.825-6.4h-6.336v-4.086c0-1.853.515-3.116 3.172-3.116h3.389V.256C26.156.178 24.135 0 21.782 0c-4.912 0-8.274 2.998-8.274 8.505v4.674H7.955v6.4h5.553V36h6.674z" fill="#0866FF"/>
        </svg>

        <!-- Trỏ action đến file login.php để xử lý dữ liệu -->
        <form action="login.php" method="POST">
            <div class="input-group">
                <input type="text" name="username" placeholder="Tên đăng nhập hoặc Email" required>
            </div>
            <div class="input-group">
                <input type="password" name="password" placeholder="Mật khẩu" required>
            </div>
            <button type="submit" class="btn-submit">Đăng nhập</button>
        </form>

        <a href="#" class="forgot-link">Quên mật khẩu?</a>
    </div>

</body>
</html>