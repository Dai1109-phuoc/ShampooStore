<?php
// Menu: Trang chủ + các danh mục lấy từ database (chỉ danh mục chưa bị xóa)
require_once 'model/ModelCategory.php';
$navCats = (new ModelCategory())->getCategories()->fetchAll(PDO::FETCH_ASSOC);
$navController = is_string($_GET['controller'] ?? null) ? $_GET['controller'] : 'Home';
$navAction = is_string($_GET['action'] ?? null) ? $_GET['action'] : 'index';
$navCatId = is_string($_GET['id'] ?? null) ? $_GET['id'] : '';
$onHome = strcasecmp($navController, 'Home') === 0 && $navAction === 'index';
?>
<ul>
    <li class="<?php echo $onHome ? 'active' : ''; ?>">
        <a href="index.php">Trang chủ</a>
    </li>
    <?php foreach ($navCats as $cat) {
        $isActive = $navAction === 'category' && $navCatId === (string)$cat['cat_id'];
    ?>
        <li class="<?php echo $isActive ? 'active' : ''; ?>">
            <a href="?controller=Home&action=category&id=<?php echo urlencode($cat['cat_id']); ?>"><?php echo htmlspecialchars($cat['cat_name'], ENT_QUOTES, 'UTF-8'); ?></a>
        </li>
    <?php } ?>
</ul>
