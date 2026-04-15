<?php  require __DIR__ . '/../config/config.php'; 
if (isset($_SESSION['user_id'])) { header('Location: index.php'); exit; }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $pass  = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($pass, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        header('Location: index.php');
        exit;
    } else {
        $error = "Неверный email или пароль";
    }
}
?>
<?php include 'header.php'; ?>

<div class="container mt-5">
    <div class="card mx-auto" style="max-width: 420px;">
        <div class="card-body p-4">
            <h2 class="text-center mb-4">Вход</h2>
            <?php if ($error) echo "<div class='alert alert-danger'>$error</div>"; ?>
            <form method="POST">
                <div class="mb-3"><input type="email" name="email" class="form-control" placeholder="E-mail" required></div>
                <div class="mb-3"><input type="password" name="password" class="form-control" placeholder="Пароль" required></div>
                <button type="submit" class="btn btn-success w-100">Войти</button>
            </form>
            <p class="text-center mt-3">Нет аккаунта? <a href="register.php">Регистрация</a></p>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>