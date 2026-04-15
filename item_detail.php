<?php 
 require __DIR__ . '/../config/config.php'; 
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }

$item_id = (int)$_GET['id'];

$stmt = $pdo->prepare("SELECT i.*, u.id as owner_id, u.username, c.name as cat_name 
                       FROM items i 
                       JOIN users u ON i.user_id = u.id 
                       JOIN categories c ON i.category_id = c.id 
                       WHERE i.id = ? AND i.status = 'available'");
$stmt->execute([$item_id]);
$item = $stmt->fetch();

if (!$item) die("Вещь не найдена или уже обменена");

// Мои доступные вещи
$my_items = $pdo->prepare("SELECT id, title FROM items WHERE user_id = ? AND status = 'available'");
$my_items->execute([$_SESSION['user_id']]);
$my_items = $my_items->fetchAll();

// === Создание заявки ===
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['offered_item_id'])) {
    $offered_id = (int)$_POST['offered_item_id'];

    $stmt = $pdo->prepare("INSERT INTO exchange_requests 
        (from_user_id, to_user_id, offered_item_id, wanted_item_id, status) 
        VALUES (?, ?, ?, ?, 'pending')");
    
    $stmt->execute([$_SESSION['user_id'], $item['owner_id'], $offered_id, $item_id]);

    header("Location: requests.php?success=1");
    exit;
}
?>

<?php include 'header.php'; ?>

<div class="container mt-4">
    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success">Заявка успешно отправлена! Перейдите в <a href="requests.php">Мои заявки</a></div>
    <?php endif; ?>

    <div class="row">
        <div class="col-md-5">
            <?php if ($item['image']): ?>
                <img src="uploads/<?= htmlspecialchars($item['image']) ?>" class="img-fluid rounded" style="max-height:450px; object-fit:contain;">
            <?php endif; ?>
        </div>
        <div class="col-md-7">
            <h2><?= htmlspecialchars($item['title']) ?></h2>
            <p><strong>Категория:</strong> <?= $item['cat_name'] ?></p>
            <p><strong>Владелец:</strong> <?= htmlspecialchars($item['username']) ?></p>
            <hr>
            <p><?= nl2br(htmlspecialchars($item['description'])) ?></p>

            <h5 class="mt-4">Предложить обмен:</h5>
            <form method="POST">
                <select name="offered_item_id" class="form-select mb-3" required>
                    <option value="">— Выберите свою вещь —</option>
                    <?php foreach ($my_items as $m): ?>
                        <option value="<?= $m['id'] ?>"><?= htmlspecialchars($m['title']) ?></option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="btn btn-success btn-lg">Отправить заявку на обмен</button>
            </form>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>