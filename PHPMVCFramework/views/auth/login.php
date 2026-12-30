<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập</title>
    <link rel="stylesheet" href="auth.css">
</head>
<body class="auth-page">
    <div class="auth-card">
        <h1>Đăng nhập</h1>

        <form method="post" action="">
            <div class="form-group">
                <label for="username">Tên đăng nhập hoặc email</label>
                <input type="text" id="username" name="username" required>
            </div>

            <div class="form-group">
                <label for="password">Mật khẩu</label>
                <input type="password" id="password" name="password" required>
            </div>

            <button type="submit" class="btn btn-primary btn-full">Đăng nhập</button>
        </form>

        <div class="auth-links">
            <div>Chưa có tài khoản? <a href="register.php">Đăng ký</a></div>
        </div>
    </div>
</body>
</html>
