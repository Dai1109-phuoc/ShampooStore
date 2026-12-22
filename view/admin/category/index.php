<?php
$categories = $result ?? [];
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
                            <h4 class="card-title">Danh mục dầu gội</h4>
                            <a href="?controller=AdminCategory&action=edit" class="btn btn-primary pull-right">Thêm mới</a>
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
                                        <th>Mã danh mục</th>
                                        <th>Tên danh mục</th>
                                        <th>Hành động</th>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($categories as $category) { ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($category["cat_id"]); ?></td>
                                                <td><?php echo htmlspecialchars($category["cat_name"]); ?></td>
                                                <td>
                                                    <a class="btn btn-warning btn-sm"
                                                       href="?controller=AdminCategory&action=edit&id=<?php echo urlencode($category["cat_id"]); ?>">
                                                        Sửa
                                                    </a>
                                                    <a class="btn btn-danger btn-sm"
                                                       href="?controller=AdminCategory&action=delete&id=<?php echo urlencode($category["cat_id"]); ?>"
                                                       onclick="return confirm('Bạn có chắc muốn xóa danh mục này?');">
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