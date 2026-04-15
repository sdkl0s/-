<?php  require __DIR__ . '/../config/config.php'; ?>
<?php include 'header.php'; 

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$category = isset($_GET['category']) ? (int)$_GET['category'] : 0;

$sql = "SELECT i.*, u.username, c.name as cat_name 
        FROM items i 
        JOIN users u ON i.user_id = u.id 
        JOIN categories c ON i.category_id = c.id 
        WHERE i.status = 'available'";

if ($search) $sql .= " AND (i.title LIKE ? OR i.description LIKE ?)";
if ($category) $sql .= " AND i.category_id = ?";

$sql .= " ORDER BY i.created_at DESC";

$stmt = $pdo->prepare($sql);

if ($search && $category) $stmt->execute(["%$search%", "%$search%", $category]);
elseif ($search) $stmt->execute(["%$search%", "%$search%"]);
elseif ($category) $stmt->execute([$category]);
else $stmt->execute();
$items = $stmt->fetchAll();
?>

<div class="container mt-4">
    <h2>Все вещи для обмена</h2>

    <!-- Поиск и фильтр -->
    <form method="GET" class="row g-3 mb-4">
        <div class="col-md-6">
            <input type="text" name="search" class="form-control" placeholder="Поиск по названию..." value="<?= htmlspecialchars($search) ?>">
        </div>
        <div class="col-md-4">
            <select name="category" class="form-select">
                <option value="0">Все категории</option>
                <?php
                $cats = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();
                foreach ($cats as $c): ?>
                    <option value="<?= $c['id'] ?>" <?= $category == $c['id'] ? 'selected' : '' ?>><?= $c['name'] ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary w-100">Найти</button>
        </div>
    </form>

    <div class="row">
        <?php foreach ($items as $item): ?>
        <div class="col-md-4 mb-4">
            <div class="card card-item h-100">
                <?php if ($item['image']): ?>
                    <img src="uploads/<?= htmlspecialchars($item['image']) ?>" class="card-img-top" style="height: 200px; object-fit: cover;">
                <?php endif; ?>
                <div class="card-body">
                    <h5><?= htmlspecialchars($item['title']) ?></h5>
                    <p class="text-muted small"><?= $item['cat_name'] ?> • <?= $item['username'] ?></p>
                    <p class="card-text"><?= mb_substr(htmlspecialchars($item['description']), 0, 100) ?>...</p>
                    <a href="item_detail.php?id=<?= $item['id'] ?>" class="btn btn-success">Предложить обмен</a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<?php include 'footer.php'; ?>