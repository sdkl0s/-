<?php  
require __DIR__ . '/../config/config.php';

if (!isset($_SESSION['user_id'])) { 
    header('Location: login.php'); 
    exit; 
}

$request_id = isset($_GET['request_id']) ? (int)$_GET['request_id'] : 0;

if ($request_id == 0) {
    die("Ошибка: ID заявки не передан");
}

// Проверяем доступ к заявке
$stmt = $pdo->prepare("SELECT * FROM exchange_requests WHERE id = ?");
$stmt->execute([$request_id]);
$request = $stmt->fetch();

if (!$request) {
    die("Заявка не найдена");
}

if ($request['from_user_id'] != $_SESSION['user_id'] && $request['to_user_id'] != $_SESSION['user_id']) {
    die("У вас нет доступа к этому чату");
}

// 📩 Отправка сообщения (XSS + очистка)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['message'])) {

    $message = trim($_POST['message']);

    // 🔐 защита от XSS (очистка входа)
    $message = htmlspecialchars($message, ENT_QUOTES, 'UTF-8');

    $receiver_id = ($request['from_user_id'] == $_SESSION['user_id']) 
        ? $request['to_user_id'] 
        : $request['from_user_id'];

    $stmt = $pdo->prepare("
        INSERT INTO messages (exchange_request_id, sender_id, receiver_id, message) 
        VALUES (?, ?, ?, ?)
    ");

    $stmt->execute([
        $request_id,
        $_SESSION['user_id'],
        $receiver_id,
        $message
    ]);
}

// 📥 Получаем сообщения
$stmt = $pdo->prepare("
    SELECT m.*, u.username 
    FROM messages m 
    JOIN users u ON m.sender_id = u.id 
    WHERE m.exchange_request_id = ? 
    ORDER BY m.created_at ASC
");
$stmt->execute([$request_id]);
$messages = $stmt->fetchAll();
?>

<?php include 'header.php'; ?>

<div class="container mt-4">
    <h4>Чат по заявке №<?= htmlspecialchars($request_id) ?></h4>

    <div class="border p-3 mb-3 bg-light" style="height: 450px; overflow-y: scroll;" id="chatbox">

        <?php foreach ($messages as $m): ?>
            <div class="mb-3 <?= $m['sender_id'] == $_SESSION['user_id'] ? 'text-end' : '' ?>">

                <strong><?= htmlspecialchars($m['username']) ?></strong>
                <small>(<?= htmlspecialchars($m['created_at']) ?>)</small><br>

                <span class="p-2 rounded <?= $m['sender_id'] == $_SESSION['user_id'] ? 'bg-success text-white' : 'bg-white border' ?>">
                    <?= htmlspecialchars($m['message']) ?>
                </span>

            </div>
        <?php endforeach; ?>

    </div>

    <form method="POST">
        <div class="input-group">
            <input type="text" name="message" class="form-control" placeholder="Напишите сообщение..." required>
            <button type="submit" class="btn btn-success">Отправить</button>
        </div>
    </form>
</div>

<?php include 'footer.php'; ?>