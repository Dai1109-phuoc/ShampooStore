<?php
    $category = $result ?? [];
    $isEdit = isset($result["cat_id"]);
    $formAction = "?controller=AdminCategory&action=edit" . ($isEdit ? "&id=" . urlencode($category["cat_id"]) : "");
?>
<div class="wrapper ">
    <?php include_once "./view/admin/menu.php" ?>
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
                            <form method="POST" action="<?php echo $formAction; ?>">
                                <div class="table-responsive">
                                    <table class="table">
                                        <tr>
                                            <td><label for="cat-id">Mã danh mục: </label></td>
                                            <td>
                                                <input
                                                    value="<?php echo htmlspecialchars($result["cat_id"] ?? ""); ?>"
                                                    type="text"
                                                    id="cat-id"
                                                    name="cat_id"
                                                    class="form-control"
                                                    <?php if ($isEdit) echo "readonly"; ?>>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><label for="cat-name">Tên danh mục: </label></td>
                                            <td>
                                                <input
                                                    value="<?php echo htmlspecialchars($result["cat_name"] ?? ""); ?>"
                                                    type="text"
                                                    id="cat-name"
                                                    name="cat_name"
                                                    class="form-control">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="2"><input type="submit" value="Lưu" class="btn btn-success"></td>
                                        </tr>
                                    </table>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php include_once "./view/admin/footer.php" ?>
    </div>
</div>