<?php
require __DIR__ . '/../config/config.php';

if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // 🔐 CSRF проверка (ОДИН РАЗ)
    if (!isset($_POST['csrf']) || !hash_equals($_SESSION['csrf'], $_POST['csrf'])) {
        die("CSRF ошибка!");
    }

    $username = trim($_POST['username']);
    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    // 🔎 Валидация
    if (strlen($username) < 3) {
        $error = "Логин слишком короткий (минимум 3 символа)";
    } elseif (strlen($password) < 6) {
        $error = "Пароль должен быть минимум 6 символов";
    } else {

        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare("
            INSERT INTO users (username, email, password)
            VALUES (?, ?, ?)
        ");

        try {
            $stmt->execute([$username, $email, $hash]);
            $success = "Регистрация успешна! <a href='login.php'>Войти</a>";
        } catch (Exception $e) {
            $error = "Пользователь уже существует";
        }
    }
}
?>

<?php include 'header.php'; ?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">

            <div class="card shadow">
                <div class="card-body p-4">

                    <h2 class="text-center mb-4">Регистрация</h2>

                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                    <?php endif; ?>

                    <?php if ($success): ?>
                        <div class="alert alert-success"><?= $success ?></div>
                    <?php endif; ?>

                    <form method="POST">

                        <!-- 🔐 CSRF ТОКЕН -->
                        <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">

                        <div class="mb-3">
                            <input type="text" name="username" class="form-control" placeholder="Логин" required>
                        </div>

                        <div class="mb-3">
                            <input type="email" name="email" class="form-control" placeholder="E-mail" required>
                        </div>

                        <div class="mb-3">
                            <input type="password" name="password" class="form-control" placeholder="Пароль" required>
                        </div>

                        <button type="submit" class="btn btn-success w-100">
                            Зарегистрироваться
                        </button>
                    </form>

                    <p class="text-center mt-3">
                        Уже есть аккаунт? <a href="login.php">Войти</a>
                    </p>

                </div>
            </div>

        </div>
    </div>
</div>

<?php include 'footer.php'; ?>