

<div id="tg-wrapper" class="tg-wrapper tg-haslayout">
    <?php require 'view/partials/header.php'; ?>

    <main id="tg-main" class="tg-main tg-haslayout">
        <div class="tg-sectionspace tg-haslayout">
            <!-- view/dangnhap/login.php -->
            <div class="container" style="padding: 40px 15px; max-width: 480px;">
                <h3>Đăng nhập</h3>
                <form action="?controller=dangnhap&action=sLogin" method="POST">
                    <div class="form-group">
                        <label for="username">Username:</label>
                        <input type="text" name="username" id="username" class="form-control" placeholder="Nhập Username" required>
                    </div>
                    <div class="form-group">
                        <label for="password">Password:</label>
                        <input type="password" name="password" id="password" class="form-control" placeholder="Nhập Password" required>
                    </div>
                    <button type="submit" class="tg-btn tg-active">Đăng nhập</button>
                </form>
            </div>
        </div>
    </main>

    <?php require 'view/partials/footer.php'; ?>
</div>