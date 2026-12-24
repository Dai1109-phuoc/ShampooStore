<div class="container" style="max-width: 420px; margin: 80px auto;">
    <div class="card">
        <div class="card-header">
            <h4 class="card-title text-center">Đăng nhập Quản trị</h4>
        </div>
        <div class="card-body">
            <?php if (isset($_SESSION['FLASH']['error'])) { ?>
                <div class="alert alert-danger"><?php display_flash_message('error'); ?></div>
            <?php } ?>
            <form method="POST" action="?controller=AdminUser&action=login">
                <div class="form-group">
                    <label for="username">Tài khoản:</label>
                    <input type="text" id="username" name="username" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="password">Mật khẩu:</label>
                    <input type="password" id="password" name="password" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary btn-block">Đăng nhập</button>
                <a href="index.php" class="btn btn-link btn-block">← Về trang chủ</a>
            </form>
        </div>
    </div>
</div>
