<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang chủ - Thư viện</title>
    <link rel="stylesheet" href="auth/auth.css">
</head>
<body>
    <header class="topbar">
        <a class="topbar-brand" href="index.php">Thư viện</a>
        <nav class="topbar-nav">
            <a href="index.php">Trang chủ</a>
            <a href="auth/login.php">Đăng nhập</a>
            <a href="auth/register.php">Đăng ký</a>
        </nav>
    </header>

    <main class="page-container">
        <section class="panel">
            <h2>Thông tin tài khoản</h2>

            <table class="info-table">
                <tr>
                    <th>Họ và tên</th>
                    <td>—</td>
                </tr>
                <tr>
                    <th>Tên đăng nhập</th>
                    <td>—</td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td>—</td>
                </tr>
                <tr>
                    <th>Phân quyền</th>
                    <td>—</td>
                </tr>
            </table>

            <div class="action-row">
                <a href="auth/login.php" class="btn btn-primary">Đăng nhập</a>
                <a href="auth/register.php" class="btn btn-outline">Đăng ký</a>
            </div>
        </section>
    </main>
</body>
</html>
