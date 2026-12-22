<div class="container" style="padding: 40px 15px;">
    <h2>Giỏ hàng</h2>

    <?php if (isset($_SESSION['FLASH']['success'])) { ?>
        <div class="alert alert-success"><?php display_flash_message('success'); ?></div>
    <?php } ?>

    <?php if (empty($_SESSION['cart'])) { ?>
        <p>Giỏ hàng đang trống.</p>
        <a class="tg-btn tg-active" href="index.php">Tiếp tục mua hàng</a>
    <?php } else { $tongTien = 0; ?>
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr><th>Ảnh</th><th>Sản phẩm</th><th>Giá</th><th>Số lượng</th><th>Thành tiền</th><th></th></tr>
                </thead>
                <tbody>
                <?php foreach ($_SESSION['cart'] as $key => $value) :
                    $thanhTien = $value['price'] * $value['sl'];
                    $tongTien += $thanhTien;
                ?>
                    <tr data-id="<?php echo htmlspecialchars($value['id']); ?>" data-price="<?php echo (int)$value['price']; ?>">
                        <td><img src="public/images/<?php echo htmlspecialchars($value['img']); ?>" alt="" style="width: 70px;"></td>
                        <td><?php echo htmlspecialchars($value['title']); ?></td>
                        <td><?php echo number_format($value['price'], 0, ',', '.'); ?>đ</td>
                        <td>
                            <input type="number" value="<?php echo $value['sl']; ?>" data-sl="<?php echo $value['sl']; ?>" min="1" max="99" autocomplete="off" class="form-control sl-input" style="width: 90px; margin: 0 auto;">
                        </td>
                        <td class="thanh-tien"><?php echo number_format($thanhTien, 0, ',', '.'); ?>đ</td>
                        <td>
                            <form action="?controller=Home&action=updateCart" method="post">
                                <input type="hidden" name="id" value="<?php echo htmlspecialchars($value['id']); ?>">
                                <input type="hidden" name="num-product" value="0">
                                <button type="submit" class="tg-btn">Xóa</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <h4 class="text-right">Tổng cộng: <strong id="tong-tien"><?php echo number_format($tongTien, 0, ',', '.'); ?>đ</strong></h4>
        <a class="tg-btn" href="index.php">Tiếp tục mua hàng</a>
        <a class="tg-btn" href="?controller=Home&action=deleteCart" onclick="return confirm('Xóa toàn bộ giỏ hàng?');">Xóa tất cả</a>
        <a class="tg-btn tg-active pull-right" id="btn-thanh-toan" href="?controller=Home&action=hoaDon">Thanh toán</a>

        <script>
        (function () {
            var dinhDang = new Intl.NumberFormat('vi-VN'); // 145000 -> 145.000
            var hangDoi = Promise.resolve(); // gửi lần lượt để số lượng cuối cùng luôn được lưu

            // Tính lại thành tiền từng dòng và tổng cộng
            function tinhTien() {
                var tong = 0;
                document.querySelectorAll('.sl-input').forEach(function (input) {
                    var dong = input.closest('tr');
                    var thanhTien = dong.dataset.price * input.dataset.sl;
                    dong.querySelector('.thanh-tien').textContent = dinhDang.format(thanhTien) + 'đ';
                    tong += thanhTien;
                });
                document.getElementById('tong-tien').textContent = dinhDang.format(tong) + 'đ';
            }

            // Lưu số lượng mới vào $_SESSION['cart'], không tải lại trang
            function luu(id, sl) {
                var data = new FormData();
                data.append('id', id);
                data.append('num-product', sl);
                hangDoi = hangDoi.then(function () {
                    return fetch('?controller=Home&action=updateCart', { method: 'POST', body: data, redirect: 'manual' });
                }).then(function (res) {
                    if (res.type !== 'opaqueredirect') throw new Error();
                }).catch(function () {
                    alert('Không lưu được số lượng, hãy tải lại trang.');
                });
            }

            document.querySelectorAll('.sl-input').forEach(function (input) {
                input.addEventListener('input', function () {
                    var sl = parseInt(input.value, 10);
                    if (!(sl >= 1)) return; // đang xóa ô để gõ số khác
                    if (sl > 99) input.value = sl = 99;
                    input.dataset.sl = sl;
                    tinhTien();
                    luu(input.closest('tr').dataset.id, sl);
                });
                input.addEventListener('change', function () {
                    input.value = input.dataset.sl; // bỏ trống hoặc nhập 0 thì trả lại số cũ
                });
            });

            // Đợi lưu xong mới sang trang thanh toán
            document.getElementById('btn-thanh-toan').addEventListener('click', function (e) {
                e.preventDefault();
                var url = this.href;
                hangDoi.then(function () { window.location.href = url; });
            });
        })();
        </script>
    <?php } ?>
</div>