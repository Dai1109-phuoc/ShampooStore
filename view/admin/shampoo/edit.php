<?php
$item = $item ?? [];
$isEdit = $isEdit ?? false;
$formErrors = $formErrors ?? [];
$categoryList = $categories ?? [];
$brands = $brandList ?? [];
$currentImage = $item["img"] ?? "";
$currentImagePath = "./public/images/" . $currentImage;
$formAction = "?controller=AdminShampoo&action=edit" . ($isEdit ? "&id=" . urlencode($item["shampoo_id"] ?? "") : "");
?>
<div class="wrapper">
    <?php include_once "./view/admin/menu.php"; ?>
    <div class="main-panel">
        <!-- Navbar -->
        <?php include_once "./view/admin/navbar.php"; ?>
        <!-- End Navbar -->
        <div class="content">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title"><?php echo $isEdit ? "Cập nhật sản phẩm" : "Thêm sản phẩm"; ?></h4>
                        </div>
                        <div class="card-body">
                            <?php if (!empty($formErrors)) { ?>
                                <div class="alert alert-danger">
                                    <?php foreach ($formErrors as $err) { ?>
                                        <div><?php echo htmlspecialchars($err); ?></div>
                                    <?php } ?>
                                </div>
                            <?php } ?>

                            <form method="POST" action="<?php echo $formAction; ?>" enctype="multipart/form-data">
                                <div class="table-responsive">
                                    <table class="table">
                                        <tr>
                                            <td style="width: 200px;"><label for="shampoo-id">Mã sản phẩm:</label></td>
                                            <td>
                                                <input type="text" id="shampoo-id" name="shampoo_id" class="form-control"
                                                       maxlength="15" required
                                                       value="<?php echo htmlspecialchars($item["shampoo_id"] ?? ""); ?>"
                                                       <?php if ($isEdit) echo "readonly"; ?>>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><label for="shampoo-name">Tên sản phẩm:</label></td>
                                            <td>
                                                <input type="text" id="shampoo-name" name="shampoo_name" class="form-control"
                                                       maxlength="250" required
                                                       value="<?php echo htmlspecialchars($item["shampoo_name"] ?? ""); ?>">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><label for="shampoo-price">Giá (VNĐ):</label></td>
                                            <td>
                                                <input type="number" min="1" step="1" id="shampoo-price" name="price"
                                                       class="form-control" required
                                                       value="<?php echo htmlspecialchars($item["price"] ?? ""); ?>">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><label for="shampoo-cat">Danh mục:</label></td>
                                            <td>
                                                <select id="shampoo-cat" name="cat_id" class="form-control" required>
                                                    <option value="">-- Chọn danh mục --</option>
                                                    <?php foreach ($categoryList as $cat) { ?>
                                                        <option value="<?php echo htmlspecialchars($cat["cat_id"]); ?>"
                                                            <?php if (($item["cat_id"] ?? "") === $cat["cat_id"]) echo "selected"; ?>>
                                                            <?php echo htmlspecialchars($cat["cat_name"]); ?>
                                                        </option>
                                                    <?php } ?>
                                                </select>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><label for="shampoo-brand">Thương hiệu:</label></td>
                                            <td>
                                                <select id="shampoo-brand" name="br_id" class="form-control" required>
                                                    <option value="">-- Chọn thương hiệu --</option>
                                                    <?php foreach ($brands as $br) { ?>
                                                        <option value="<?php echo htmlspecialchars($br["br_id"]); ?>"
                                                            <?php if (($item["br_id"] ?? "") === $br["br_id"]) echo "selected"; ?>>
                                                            <?php echo htmlspecialchars($br["br_name"]); ?>
                                                        </option>
                                                    <?php } ?>
                                                </select>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><label for="shampoo-image">Hình ảnh:</label></td>
                                            <td>
                                                <?php if ($isEdit && $currentImage !== "" && file_exists($currentImagePath)) { ?>
                                                    <div style="margin-bottom: 10px;">
                                                        <img src="public/images/<?php echo htmlspecialchars($currentImage); ?>"
                                                             alt="Ảnh hiện tại"
                                                             style="width: 80px; height: 80px; object-fit: cover; border-radius: 6px;">
                                                    </div>
                                                <?php } ?>
                                                <input type="file" id="shampoo-image" name="image" class="form-control" accept="image/*"
                                                       <?php if (!$isEdit) echo "required"; ?>>
                                                <small class="text-muted">
                                                    <?php echo $isEdit ? "Để trống nếu giữ ảnh cũ. " : ""; ?>jpg, png, gif, webp, tối đa 5 MB
                                                </small>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><label for="shampoo-desc">Mô tả:</label></td>
                                            <td>
                                                <textarea id="shampoo-desc" name="description" rows="4"
                                                          class="form-control"><?php echo htmlspecialchars($item["description"] ?? ""); ?></textarea>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="2">
                                                <input type="submit" value="Lưu" class="btn btn-success">
                                                <a href="?controller=AdminShampoo&action=index" class="btn btn-secondary">Quay lại</a>
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php include_once "./view/admin/footer.php"; ?>
    </div>
</div>
