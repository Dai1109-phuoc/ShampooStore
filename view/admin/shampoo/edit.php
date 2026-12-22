<?php
$item = $result ?? [];
$categoryList = $categories ?? [];
$isEdit = !empty($item["id"]);
$formAction = "?controller=AdminShampoo&action=edit" . ($isEdit ? "&id=" . urlencode($item["id"]) : "");
$currentImage = $item["image"] ?? "";
$currentImagePath = "./public/uploads/shampoo/" . $currentImage;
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
                            <h4 class="card-title">
                                <?php echo $isEdit ? "Cập nhật" : "Thêm mới"; ?>
                            </h4>
                        </div>
                        <div class="card-body">
                            <?php if (isset($_SESSION["FLASH"]["error"])) { ?>
                                <div class="alert alert-danger">
                                    <?php display_flash_message("error"); ?>
                                </div>
                            <?php } ?>

                            <form method="POST" action="<?php echo $formAction; ?>" enctype="multipart/form-data">
                                <div class="table-responsive">
                                    <table class="table">
                                        <tr>
                                            <td style="width: 200px;"><label for="shampoo-name">Tên sản phẩm:</label></td>
                                            <td>
                                                <input type="text"
                                                       id="shampoo-name"
                                                       name="name"
                                                       class="form-control"
                                                       value="<?php echo htmlspecialchars($item["name"] ?? ""); ?>">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><label for="shampoo-price">Giá:</label></td>
                                            <td>
                                                <input type="number"
                                                       step="any"
                                                       id="shampoo-price"
                                                       name="price"
                                                       class="form-control"
                                                       value="<?php echo htmlspecialchars($item["price"] ?? ""); ?>">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><label for="shampoo-cat">Danh mục:</label></td>
                                            <td>
                                                <select id="shampoo-cat" name="cat_id" class="form-control">
                                                    <option value="">-- Chọn danh mục --</option>
                                                    <?php foreach ($categoryList as $cat) { ?>
                                                        <?php
                                                        $catId = $cat["cat_id"] ?? "";
                                                        $selected = ((string)$catId === (string)($item["cat_id"] ?? "")) ? "selected" : "";
                                                        ?>
                                                        <option value="<?php echo htmlspecialchars($catId); ?>" <?php echo $selected; ?>>
                                                            <?php echo htmlspecialchars($cat["cat_name"] ?? ""); ?>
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
                                                        <img src="<?php echo htmlspecialchars($currentImagePath); ?>"
                                                             alt="Ảnh hiện tại"
                                                             style="width: 80px; height: 80px; object-fit: cover; border-radius: 6px;">
                                                    </div>
                                                <?php } ?>
                                                <input type="file"
                                                       id="shampoo-image"
                                                       name="image"
                                                       class="form-control"
                                                       accept="image/*">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><label for="shampoo-desc">Mô tả:</label></td>
                                            <td>
                                                <textarea id="shampoo-desc"
                                                          name="description"
                                                          rows="4"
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