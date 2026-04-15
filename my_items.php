<?php 
 require __DIR__ . '/../config/config.php'; 
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }

include 'header.php'; 

$stmt = $pdo->prepare("SELECT i.*, c.name as cat_name 
                       FROM items i 
                       JOIN categories c ON i.category_id = c.id 
                       WHERE i.user_id = ? 
                       ORDER BY i.created_at DESC");
$stmt->execute([$_SESSION['user_id']]);
$myitems = $stmt->fetchAll();
?>

<div class="container mt-4">
    <h2>Мои вещи</h2>
    <a href="add_item.php" class="btn btn-success mb-3">+ Добавить новую вещь</a>

    <div class="row">
        <?php foreach ($myitems as $item): ?>
        <div class="col-md-4 mb-4">
            <div class="card">
                <?php if ($item['image']): ?>
                    <img src="uploads/<?= htmlspecialchars($item['image']) ?>" class="card-img-top" style="height:180px;object-fit:cover;">
                <?php endif; ?>
                <div class="card-body">
                    <h5><?= htmlspecialchars($item['title']) ?></h5>
                    <p><?= $item['cat_name'] ?></p>
                    <span class="badge bg-<?= $item['status']=='available'?'success':'secondary' ?>">
                        <?= $item['status']=='available' ? 'Доступно' : 'Обменено' ?>
                    </span>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<?php include 'footer.php'; ?>