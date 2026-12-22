<?php
$tongTien = 0;
foreach ($_SESSION['cart'] as $value) {
    $tongTien += $value['price'] * $value['sl'];
}
?>
<style>
.province-picker {
    position: relative;
}
.province-trigger {
    display: flex;
    align-items: center;
    justify-content: space-between;
    width: 100%;
    height: auto;
    min-height: 40px;
    padding: 8px 12px;
    background: #fff;
    border: 1px solid #ccc;
    border-radius: 4px;
    color: #333;
    font-size: 14px;
    font-weight: 400;
    text-align: left;
    text-transform: none;
    cursor: pointer;
}
.province-trigger:focus {
    outline: none;
    border-color: #77b748;
}
.province-placeholder {
    color: #999;
}
.province-panel {
    display: none;
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    z-index: 999;
    margin-top: 4px;
    background: #fff;
    border: 1px solid #ccc;
    border-radius: 4px;
    box-shadow: 0 6px 18px rgba(0, 0, 0, 0.12);
}
.province-picker.open .province-panel {
    display: block;
}
.province-search-wrap {
    padding: 8px;
    border-bottom: 1px solid #eee;
}
.province-list {
    max-height: 220px;
    overflow-y: auto;
    padding: 4px 0;
}
.province-group-title {
    padding: 6px 12px;
    font-size: 12px;
    font-weight: 700;
    color: #5c9634;
    background: #f5f8f2;
    text-transform: uppercase;
}
.province-item {
    display: block;
    width: 100%;
    padding: 8px 12px;
    border: 0;
    background: transparent;
    color: #333;
    font-size: 14px;
    font-weight: 400;
    text-align: left;
    text-transform: none;
    cursor: pointer;
}
.province-item:hover {
    background: #eef6e7;
    color: #4e7e2b;
}
.province-item.active {
    background: #77b748;
    color: #fff;
    font-weight: 600;
}
.province-empty {
    padding: 12px;
    color: #888;
    font-size: 13px;
    text-align: center;
}
.province-error {
    display: none;
    margin-top: 5px;
    color: #a94442;
    font-size: 13px;
}
</style>

<div class="container" style="padding: 40px 15px; max-width: 480px;">
    <h3>Thanh toán sản phẩm</h3>

    <?php if (isset($_SESSION['FLASH']['error'])) { ?>
        <div class="alert alert-danger"><?php display_flash_message('error'); ?></div>
    <?php } ?>

    <p>Tổng tiền: <strong><?php echo number_format($tongTien, 0, ',', '.'); ?>đ</strong></p>

    <form id="checkout-form" action="?controller=Home&action=thanhToan" method="post">
        <div class="form-group">
            <label for="fullName">Họ và tên:</label>
            <input type="text" name="fullName" id="fullName" class="form-control" maxlength="50" autocomplete="off" pattern="[^0-9]+" title="Họ và tên không được chứa số" required>
        </div>

        <div class="form-group">
            <label for="address_detail">Địa chỉ nhà và phường/xã:</label>
            <input type="text" name="address_detail" id="address_detail" class="form-control" maxlength="70" placeholder="Ví dụ: 123 Nguyễn Huệ, Phường Bến Nghé" required>
        </div>

        <div class="form-group">
            <label for="province-trigger">Tỉnh / Thành phố:</label>
            <div class="province-picker" id="province-picker">
                <input type="hidden" name="province" id="province" value="">
                <button type="button" id="province-trigger" class="province-trigger">
                    <span id="province-label" class="province-placeholder">-- Chọn tỉnh / thành phố --</span>
                    <span>&#9662;</span>
                </button>
                <div class="province-panel" id="province-panel">
                    <div class="province-search-wrap">
                        <input type="text" id="province-search" class="form-control input-sm" placeholder="Tìm nhanh tỉnh / thành phố..." autocomplete="off">
                    </div>
                    <div class="province-list" id="province-list"></div>
                </div>
            </div>
            <div class="province-error" id="province-error">Vui lòng chọn tỉnh / thành phố.</div>
        </div>

        <div class="form-group">
            <label for="phone">Số điện thoại:</label>
            <input type="tel" name="phone" id="phone" class="form-control" inputmode="numeric" pattern="0[0-9]{9,10}" maxlength="11" placeholder="Ví dụ: 0901234567" title="Chỉ nhập 10-11 chữ số, bắt đầu bằng số 0" required>
        </div>

        <button type="submit" class="tg-btn tg-active">Thanh toán</button>
        <a href="?controller=Home&action=cartDetail" style="margin-left: 10px;">Quay lại giỏ hàng</a>
    </form>
</div>

<script>
        // Chặn nhập và dán chữ số ở ô họ và tên (giữ nguyên con trỏ và Backspace)
    var nameInput = document.getElementById('fullName');

    function cleanName() {
        var raw = nameInput.value;
        var cleaned = raw.replace(/[0-9]/g, '');
        if (raw !== cleaned) {
            var pos = typeof nameInput.selectionStart === 'number' ? nameInput.selectionStart : cleaned.length;
            var removedBefore = raw.slice(0, pos).replace(/[^0-9]/g, '').length;
            nameInput.value = cleaned;
            if (typeof nameInput.setSelectionRange === 'function') {
                var newPos = Math.max(0, Math.min(cleaned.length, pos - removedBefore));
                nameInput.setSelectionRange(newPos, newPos);
            }
        }
    }

    nameInput.addEventListener('input', function (e) {
        if (e.isComposing) return;
        cleanName();
    });

    nameInput.addEventListener('compositionend', cleanName);

    nameInput.addEventListener('paste', function (e) {
        var cd = e.clipboardData || window.clipboardData;
        if (!cd) return;
        var pasted = cd.getData('text');
        if (/[0-9]/.test(pasted)) {
            e.preventDefault();
            var noDigits = pasted.replace(/[0-9]/g, '');
            var start = this.selectionStart;
            var end = this.selectionEnd;
            var next = (this.value.slice(0, start) + noDigits + this.value.slice(end)).slice(0, 50);
            this.value = next;
            var newPos = Math.min(next.length, start + noDigits.length);
            this.setSelectionRange(newPos, newPos);
        }
    });

(function () {
    // 1. Chặn nhập và dán ký tự chữ / ký tự đặc biệt ở ô số điện thoại
    var phoneInput = document.getElementById('phone');
    phoneInput.addEventListener('input', function () {
        this.value = this.value.replace(/\D/g, '').slice(0, 11);
    });

    // 2. Danh sách 34 tỉnh/thành phố Việt Nam (theo phương án sáp nhập 2025)
    var groups = [
        {
            label: 'Thành phố trực thuộc Trung ương',
            items: [
                'Thành phố Hà Nội',
                'Thành phố Hồ Chí Minh',
                'Thành phố Hải Phòng',
                'Thành phố Đà Nẵng',
                'Thành phố Cần Thơ',
                'Thành phố Huế'
            ]
        },
        {
            label: 'Tỉnh',
            items: [
                'Tỉnh An Giang',
                'Tỉnh Bắc Ninh',
                'Tỉnh Cà Mau',
                'Tỉnh Cao Bằng',
                'Tỉnh Đắk Lắk',
                'Tỉnh Điện Biên',
                'Tỉnh Đồng Nai',
                'Tỉnh Đồng Tháp',
                'Tỉnh Gia Lai',
                'Tỉnh Hà Tĩnh',
                'Tỉnh Hưng Yên',
                'Tỉnh Khánh Hòa',
                'Tỉnh Lai Châu',
                'Tỉnh Lạng Sơn',
                'Tỉnh Lào Cai',
                'Tỉnh Lâm Đồng',
                'Tỉnh Nghệ An',
                'Tỉnh Ninh Bình',
                'Tỉnh Phú Thọ',
                'Tỉnh Quảng Ngãi',
                'Tỉnh Quảng Ninh',
                'Tỉnh Quảng Trị',
                'Tỉnh Sơn La',
                'Tỉnh Tây Ninh',
                'Tỉnh Thái Nguyên',
                'Tỉnh Thanh Hóa',
                'Tỉnh Tuyên Quang',
                'Tỉnh Vĩnh Long'
            ]
        }
    ];

    var picker = document.getElementById('province-picker');
    var trigger = document.getElementById('province-trigger');
    var labelEl = document.getElementById('province-label');
    var hiddenInput = document.getElementById('province');
    var searchInput = document.getElementById('province-search');
    var listEl = document.getElementById('province-list');
    var errorEl = document.getElementById('province-error');
    var form = document.getElementById('checkout-form');

    function boDau(str) {
        return str.toLowerCase()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .replace(/đ/g, 'd');
    }

    function renderList(keyword) {
        var key = boDau((keyword || '').trim());
        listEl.innerHTML = '';
        var found = 0;

        groups.forEach(function (group) {
            var matched = group.items.filter(function (name) {
                return key === '' || boDau(name).indexOf(key) !== -1;
            });
            if (matched.length === 0) return;

            var title = document.createElement('div');
            title.className = 'province-group-title';
            title.textContent = group.label;
            listEl.appendChild(title);

            matched.forEach(function (name) {
                var item = document.createElement('button');
                item.type = 'button';
                item.className = 'province-item' + (hiddenInput.value === name ? ' active' : '');
                item.textContent = name;
                item.addEventListener('click', function () {
                    hiddenInput.value = name;
                    labelEl.textContent = name;
                    labelEl.classList.remove('province-placeholder');
                    errorEl.style.display = 'none';
                    closePanel();
                });
                listEl.appendChild(item);
                found++;
            });
        });

        if (found === 0) {
            var empty = document.createElement('div');
            empty.className = 'province-empty';
            empty.textContent = 'Không tìm thấy tỉnh / thành phố phù hợp.';
            listEl.appendChild(empty);
        }
    }

    function openPanel() {
        picker.classList.add('open');
        searchInput.value = '';
        renderList('');
        setTimeout(function () { searchInput.focus(); }, 0);
    }

    function closePanel() {
        picker.classList.remove('open');
    }

    trigger.addEventListener('click', function () {
        if (picker.classList.contains('open')) {
            closePanel();
        } else {
            openPanel();
        }
    });

    searchInput.addEventListener('input', function () {
        renderList(this.value);
    });

    document.addEventListener('click', function (e) {
        if (!picker.contains(e.target)) {
            closePanel();
        }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closePanel();
        }
    });

    // Bắt buộc chọn tỉnh/thành phố (input hidden không tự chạy HTML5 required)
    form.addEventListener('submit', function (e) {
        if (hiddenInput.value === '') {
            e.preventDefault();
            errorEl.style.display = 'block';
            openPanel();
            trigger.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    });
})();
</script>
