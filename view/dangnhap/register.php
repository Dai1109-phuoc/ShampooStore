<!-- view/dangnhap/register.php -->
<div class="container" style="padding: 40px 15px; max-width: 480px;">
    <h3>Đăng ký thành viên</h3>
    <form action="?controller=dangnhap&action=sendRegister" method="POST">
        <div class="form-group">
            <label for="username">Username:</label>
            <input type="text" name="username" id="username" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="password">Password:</label>
            <input type="password" name="password" id="password" class="form-control" required>
        </div>
        <button type="submit" class="tg-btn tg-active">Đăng ký</button>
    </form>
</div>