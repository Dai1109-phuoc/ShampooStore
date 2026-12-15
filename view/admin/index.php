<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['check']) || $_SESSION['check'] !== 'admin') {
    echo 'Bạn không phải Admin';
    return;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản trị ShampooStore - Paper Dashboard 2</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Nếu bạn đã chép CSS của Paper Dashboard 2 vào public/ thì nhúng thêm link CSS tại đây -->
</head>
<body>
    <div style="display: flex; min-height: 100vh; font-family: Arial, sans-serif;">
        <!-- Sidebar điều hướng -->
        <aside style="width: 240px; background: #212120; color: #fff; padding: 20px;">
            <h3>ShampooStore Admin</h3>
            <p>Xin chào, <strong><?php echo htmlspecialchars($_SESSION['check']); ?></strong></p>
            <hr>
            <ul style="list-style: none; padding: 0; line-height: 2;">
                <li><a href="index.php?controller=Admin&action=index" style="color: #fff; text-decoration: none;">Tổng quan</a></li>
                <li><a href="index.php?controller=AdminCategory&action=index" style="color: #fff; text-decoration: none;">Quản lý Danh mục</a></li>
                <li><a href="index.php?controller=Admin&action=products" style="color: #fff; text-decoration: none;">Quản lý Sản phẩm</a></li>
                <li><a href="index.php" style="color: #6bd098; text-decoration: none;">← Về trang chủ</a></li>
                <li><a href="index.php?controller=dangnhap&action=logout" style="color: #ef8157; text-decoration: none;">Đăng xuất</a></li>
            </ul>
        </aside>

        <!-- Khu vực nội dung chính -->
        <main style="flex: 1; padding: 24px; background: #f4f3ef;">
            <h2>Bảng điều khiển quản trị</h2>
            <p>Chào mừng bạn đã vào khu vực quản trị <strong>ShampooStore</strong>.</p>
        </main>
    </div>
</body>
</html>