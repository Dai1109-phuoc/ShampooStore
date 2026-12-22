<?php
$shampoos = $result ?? [];
$uploadBase = "./public/uploads/shampoo/";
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
                            <h4 class="card-title">Danh sách dầu gội</h4>
                            <a href="?controller=AdminShampoo&action=edit" class="btn btn-primary pull-right">
                                Thêm mới
                            </a>
                        </div>
                        <div class="card-body">
                            <?php if (isset($_SESSION["FLASH"]["success"])) { ?>
                                <div class="alert alert-success">
                                    <?php display_flash_message("success"); ?>
                                </div>
                            <?php } ?>
                            <?php if (isset($_SESSION["FLASH"]["error"])) { ?>
                                <div class="alert alert-danger">
                                    <?php display_flash_message("error"); ?>
                                </div>
                            <?php } ?>

                            <div class="table-responsive">
                                <table class="table">
                                    <thead class="text-primary">
                                        <th>Ảnh</th>
                                        <th>Tên sản phẩm</th>
                                        <th>Giá</th>
                                        <th>Danh mục</th>
                                        <th>Hành động</th>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($shampoos as $item) { ?>
                                            <?php
                                            $id = $item["id"] ?? "";
                                            $imgFile = $item["image"] ?? "";
                                            $imgPath = $uploadBase . $imgFile;
                                            $hasImage = $imgFile !== "" && file_exists($imgPath);
                                            ?>
                                            <tr>
                                                <td>
                                                    <?php if ($hasImage) { ?>
                                                        <img src="<?php echo htmlspecialchars($imgPath); ?>"
                                                             alt="<?php echo htmlspecialchars($item["name"] ?? ""); ?>"
                                                             style="width: 60px; height: 60px; object-fit: cover; border-radius: 6px;">
                                                    <?php } else { ?>
                                                        <span>Không có ảnh</span>
                                                    <?php } ?>
                                                </td>
                                                <td><?php echo htmlspecialchars($item["name"] ?? ""); ?></td>
                                                <td>
                                                    <?php
                                                    $priceVal = $item["price"] ?? 0;
                                                    echo function_exists("formatCurrency")
                                                        ? formatCurrency($priceVal)
                                                        : number_format((float)$priceVal, 0, ",", ".") . " đ";
                                                    ?>
                                                </td>
                                                <td><?php echo htmlspecialchars($item["cat_name"] ?? ""); ?></td>
                                                <td>
                                                    <a class="btn btn-warning btn-sm"
                                                       href="?controller=AdminShampoo&action=edit&id=<?php echo urlencode($id); ?>">
                                                        Sửa
                                                    </a>
                                                    <a class="btn btn-danger btn-sm"
                                                       href="?controller=AdminShampoo&action=delete&id=<?php echo urlencode($id); ?>"
                                                       onclick="return confirm('Bạn có chắc muốn xóa sản phẩm này?');">
                                                        Xóa
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php include_once "./view/admin/footer.php"; ?>
    </div>
</div>