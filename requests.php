<?php 
 require __DIR__ . '/../config/config.php'; 

if (!isset($_SESSION['user_id'])) { 
    header('Location: login.php'); 
    exit; 
}

// === ОБРАБОТКА ПРИНЯТИЯ / ОТКЛОНЕНИЯ (ДО вывода HTML) ===
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $action = $_GET['action'];

    if ($action === 'accept') {
        $pdo->prepare("UPDATE exchange_requests SET status = 'accepted' WHERE id = ? AND to_user_id = ?")
            ->execute([$id, $_SESSION['user_id']]);
    } elseif ($action === 'reject') {
        $pdo->prepare("UPDATE exchange_requests SET status = 'rejected' WHERE id = ? AND to_user_id = ?")
            ->execute([$id, $_SESSION['user_id']]);
    }
    
    header("Location: requests.php");
    exit;
}

// === Теперь подключаем шапку ===
include 'header.php'; 

// Получаем заявки
$stmt = $pdo->prepare("
    SELECT r.*, 
           i_wanted.title as wanted_title,
           i_offered.title as offered_title,
           u_from.username as from_username,
           u_to.username as to_username
    FROM exchange_requests r
    JOIN items i_wanted ON r.wanted_item_id = i_wanted.id
    JOIN items i_offered ON r.offered_item_id = i_offered.id
    JOIN users u_from ON r.from_user_id = u_from.id
    JOIN users u_to ON r.to_user_id = u_to.id
    WHERE r.from_user_id = ? OR r.to_user_id = ?
    ORDER BY r.created_at DESC
");
$stmt->execute([$_SESSION['user_id'], $_SESSION['user_id']]);
$requests = $stmt->fetchAll();
?>

<div class="container mt-4">
    <h2>Мои заявки на обмен</h2>

    <?php if (empty($requests)): ?>
        <div class="alert alert-info">У вас пока нет заявок.</div>
    <?php else: ?>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Дата</th>
                    <th>Я хочу</th>
                    <th>Мне предлагают</th>
                    <th>Собеседник</th>
                    <th>Статус</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($requests as $r): ?>
                <tr>
                    <td><?= $r['created_at'] ?></td>
                    <td><?= htmlspecialchars($r['wanted_title']) ?></td>
                    <td><?= htmlspecialchars($r['offered_title']) ?></td>
                    <td><?= htmlspecialchars($r['from_username'] ?: $r['to_username']) ?></td>
                    <td>
                        <span class="badge bg-<?= $r['status']=='pending' ? 'warning' : ($r['status']=='accepted' ? 'success' : 'danger') ?>">
                            <?= $r['status'] ?>
                        </span>
                    </td>
                    <td>
                        <a href="chat.php?request_id=<?= $r['id'] ?>" class="btn btn-sm btn-primary">Чат</a>
                        
                        <?php if ($r['to_user_id'] == $_SESSION['user_id'] && $r['status'] == 'pending'): ?>
                            <a href="requests.php?action=accept&id=<?= $r['id'] ?>" class="btn btn-sm btn-success">Принять</a>
                            <a href="requests.php?action=reject&id=<?= $r['id'] ?>" class="btn btn-sm btn-danger">Отклонить</a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>