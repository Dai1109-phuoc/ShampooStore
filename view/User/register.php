<div id="tg-wrapper" class="tg-wrapper tg-haslayout">
    <?php require_once 'view/partials/header.php'; ?>

    <main id="tg-main" class="tg-main tg-haslayout">
        <div class="tg-sectionspace tg-haslayout">
            <div class="container">
                <div class="row">
                    <div class="col-xs-12 col-sm-8 col-sm-offset-2 col-md-6 col-md-offset-3">
                        <h3>Đăng ký thành viên</h3>

                        <?php foreach (['success', 'error'] as $f) { ?>
                            <?php if (isset($_SESSION['FLASH'][$f])) { ?>
                                <div class="alert alert-<?php echo $f === 'success' ? 'success' : 'danger'; ?>">
                                    <?php display_flash_message($f); ?>
                                </div>
                            <?php } ?>
                        <?php } ?>

                        <form id="register-form" action="?controller=User&action=register" method="POST">
                            <div class="form-group">
                                <label for="email">Email:</label>
                                <input type="email"
                                       name="email"
                                       id="email"
                                       class="form-control"
                                       maxlength="50"
                                       placeholder="Ví dụ: nguyenvana@gmail.com"
                                       value="<?php echo htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                                       required>
                            </div>

                            <div class="form-group">
                                <label for="password">Mật khẩu:</label>
                                <input type="password"
                                       name="password"
                                       id="password"
                                       class="form-control"
                                       autocomplete="new-password"
                                       placeholder="Nhập mật khẩu"
                                       required>
                            </div>

                            <div class="form-group">
                                <label for="fullname">Họ và tên:</label>
                                <input type="text"
                                       name="fullname"
                                       id="fullname"
                                       class="form-control"
                                       maxlength="50"
                                       autocomplete="off"
                                       pattern="[^0-9]+"
                                       placeholder="Ví dụ: Nguyễn Văn A"
                                       value="<?php echo htmlspecialchars($_POST['fullname'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                                       required>
                            </div>

                            <div class="form-group">
                                <label for="address">Địa chỉ:</label>
                                <input type="text"
                                       name="address"
                                       id="address"
                                       class="form-control"
                                       maxlength="100"
                                       placeholder="Ví dụ: 123 Nguyễn Huệ, TP.HCM"
                                       value="<?php echo htmlspecialchars($_POST['address'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                                       required>
                            </div>

                            <div class="form-group">
                                <label for="phone">Số điện thoại:</label>
                                <input type="tel"
                                       name="phone"
                                       id="phone"
                                       class="form-control"
                                       inputmode="numeric"
                                       autocomplete="off"
                                       pattern="0[0-9]{9,10}"
                                       maxlength="11"
                                       placeholder="Ví dụ: 0901234567"
                                       value="<?php echo htmlspecialchars($_POST['phone'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                                       required>
                            </div>

                            <button type="submit" class="tg-btn tg-active">Đăng ký</button>
                            <a href="?controller=User&action=login" style="margin-left: 10px;">Đã có tài khoản? Đăng nhập</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <?php require_once 'view/partials/footer.php'; ?>
</div>

<script>
(function () {
    var emailInput = document.getElementById('email');
    var passwordInput = document.getElementById('password');
    var nameInput = document.getElementById('fullname');
    var addressInput = document.getElementById('address');
    var phoneInput = document.getElementById('phone');

    function sanitizeKeepCursor(input, removeRegex, maxLen) {
        var raw = input.value;
        var cleaned = raw.replace(removeRegex, '');
        if (typeof maxLen === 'number') {
            cleaned = cleaned.slice(0, maxLen);
        }
        if (raw !== cleaned) {
            var pos = typeof input.selectionStart === 'number' ? input.selectionStart : cleaned.length;
            var matches = raw.slice(0, pos).match(removeRegex);
            var offset = matches ? matches.join('').length : 0;
            input.value = cleaned;
            if (typeof input.setSelectionRange === 'function') {
                var newPos = Math.max(0, Math.min(cleaned.length, pos - offset));
                input.setSelectionRange(newPos, newPos);
            }
        }
    }

    function bindPasteFilter(input, removeRegex, maxLen) {
        input.addEventListener('paste', function (e) {
            var cd = e.clipboardData || window.clipboardData;
            if (!cd) return;
            var pasted = cd.getData('text');
            var clean = pasted.replace(removeRegex, '');
            if (clean !== pasted) {
                e.preventDefault();
                var start = this.selectionStart;
                var end = this.selectionEnd;
                var next = (this.value.slice(0, start) + clean + this.value.slice(end)).slice(0, maxLen);
                this.value = next;
                var newPos = Math.min(next.length, start + clean.length);
                this.setSelectionRange(newPos, newPos);
            }
        });
    }

    function cleanName() { sanitizeKeepCursor(nameInput, /[0-9]/g, 50); }
    function cleanPhone() { sanitizeKeepCursor(phoneInput, /\D/g, 11); }

    nameInput.addEventListener('input', function (e) {
        if (e.isComposing) return;
        cleanName();
    });
    nameInput.addEventListener('compositionend', cleanName);
    bindPasteFilter(nameInput, /[0-9]/g, 50);

    phoneInput.addEventListener('input', cleanPhone);
    bindPasteFilter(phoneInput, /\D/g, 11);

    function setVietnameseValidation(el, emptyMsg, invalidMsg, checkTypeMismatch) {
        el.addEventListener('invalid', function () {
            this.setCustomValidity('');
            if (this.validity.valueMissing) {
                this.setCustomValidity(emptyMsg);
            } else if (checkTypeMismatch && this.validity.typeMismatch && invalidMsg) {
                this.setCustomValidity(invalidMsg);
            } else if (this.validity.patternMismatch && invalidMsg) {
                this.setCustomValidity(invalidMsg);
            }
        });
        el.addEventListener('input', function () {
            this.setCustomValidity('');
        });
    }

    setVietnameseValidation(emailInput, 'Vui lòng nhập email.', 'Email không đúng định dạng.', true);
    setVietnameseValidation(passwordInput, 'Vui lòng nhập mật khẩu.');
    setVietnameseValidation(nameInput, 'Vui lòng nhập họ và tên.', 'Họ và tên không được chứa chữ số.');
    setVietnameseValidation(addressInput, 'Vui lòng nhập địa chỉ.');
    setVietnameseValidation(phoneInput, 'Vui lòng nhập số điện thoại.', 'Số điện thoại phải gồm 10-11 chữ số và bắt đầu bằng số 0.');
})();
</script>
