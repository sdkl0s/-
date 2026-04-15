<?php  require __DIR__ . '/../config/config.php';
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $cat   = (int)$_POST['category'];
    $desc  = trim($_POST['description']);

    $image = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $image = time() . '.' . $ext;
        move_uploaded_file($_FILES['image']['tmp_name'], UPLOAD_DIR . $image);
    }

    $stmt = $pdo->prepare("INSERT INTO items (user_id, category_id, title, description, image) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$_SESSION['user_id'], $cat, $title, $desc, $image]);

    header('Location: my_items.php');
    exit;
}
?>
<?php include 'header.php'; ?>

<div class="container mt-5">
    <div class="card mx-auto" style="max-width: 600px;">
        <div class="card-body">
            <h3>Добавить вещь на обмен</h3>
            <form method="POST" enctype="multipart/form-data">
                <div class="mb-3"><input type="text" name="title" class="form-control" placeholder="Название вещи" required></div>
                <div class="mb-3">
                    <select name="category" class="form-select" required>
                        <?php
                        $cats = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();
                        foreach ($cats as $c) echo "<option value='{$c['id']}'>{$c['name']}</option>";
                        ?>
                    </select>
                </div>
                <div class="mb-3"><textarea name="description" class="form-control" rows="4" placeholder="Описание"></textarea></div>
                <div class="mb-3"><input type="file" name="image" class="form-control" accept="image/*"></div>
                <button type="submit" class="btn btn-success w-100">Опубликовать вещь</button>
            </form>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>