<div id="tg-wrapper" class="tg-wrapper tg-haslayout">
    <?php require_once 'view/particals/header.php'; ?>

    <main id="tg-main" class="tg-main tg-haslayout">
        <div class="tg-sectionspace tg-haslayout">
            <div class="container">
                <div class="row">
                    <div class="col-xs-12 col-sm-8 col-sm-offset-2 col-md-6 col-md-offset-3">
                        <h3>Đăng ký thành viên</h3>

                        <?php foreach (['success', 'error'] as $f) { ?>
                            <?php if (isset($_SESSION['FLASH'][$f])) { ?>
                                <div class="alert alert-<?php echo $f === 'success' ? 'success' : 'danger'; ?>">
                                    <?php display_flash_message($f);?>
                                </div>
                            <?php } ?>
                        <?php } ?>
                        
                        <form action="?controller=User&action=register" method="POST">
                            <div class="form-group">
                                <label for="username">Username:</label>
                                <input type="text" name="username" id="username" class="form-control" placeholder="Nhập Username" required>
                            </div>
                            <div class="form-group">
                                <label for="password">Password:</label>
                                <input type="password" name="password" id="password" class="form-control" placeholder="Nhập Password" required>
                            </div>
                            <button type="sumbit" class="tg-btn tg-active">Đăng ký</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <?php require_once 'view/partials/footer.php'; ?>
</div>