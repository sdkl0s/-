<?php 
 require __DIR__ . '/../config/config.php';

$username = isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : '';
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>БАРТЕР — обмен вещами</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <style>
        :root { --primary: #00b894; }
        .navbar-brand { font-weight: bold; color: var(--primary) !important; }
        .card-item:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,184,148,0.2); }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="index.php"><i class="fas fa-exchange-alt"></i> БАРТЕР</a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="items.php">Все вещи</a></li>
                <li class="nav-item"><a class="nav-link" href="my_items.php">Мои вещи</a></li>
                <li class="nav-item"><a class="nav-link" href="add_item.php">+ Добавить вещь</a></li>
                
                <!-- Уведомления о заявках -->
                <li class="nav-item">
                    <a class="nav-link" href="requests.php">
                        Заявки
                        <?php
                        if (isset($_SESSION['user_id'])) {
                            $cnt = $pdo->prepare("SELECT COUNT(*) FROM exchange_requests 
                                                  WHERE to_user_id = ? AND status = 'pending'");
                            $cnt->execute([$_SESSION['user_id']]);
                            $new_requests = $cnt->fetchColumn();
                            if ($new_requests > 0) {
                                echo "<span class='badge bg-danger ms-1'>$new_requests</span>";
                            }
                        }
                        ?>
                    </a>
                </li>
            </ul>
            
            <div class="d-flex align-items-center">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <span class="me-3">👤 <?= $username ?></span>
                    <a href="logout.php" class="btn btn-outline-danger btn-sm">Выйти</a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-outline-primary me-2">Войти</a>
                    <a href="register.php" class="btn btn-success">Регистрация</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>