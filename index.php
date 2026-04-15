<?php  
require __DIR__ . '/../config/config.php';
include 'header.php';
?>

<div class="container mt-5 text-center py-5">
    <h1 class="display-4">Обменяй ненужное на нужное!</h1>
    <p class="lead">Бесплатный сервис бартера между людьми</p>

    <a href="add_item.php" class="btn btn-success btn-lg">Добавить вещь</a>
    <a href="items.php" class="btn btn-outline-primary btn-lg ms-3">Смотреть все вещи</a>
</div>

<?php include 'footer.php'; ?>