<?php
require __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT snackid, snackName FROM exam_snacks WHERE snackid = ?');
$stmt->execute([$id]);
$snack = $stmt->fetch();

if (!$snack) {
    exit('Record not found.');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $del = $pdo->prepare('DELETE FROM exam_snacks WHERE snackid = ?');
        $del->execute([$id]);

        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $error = 'This record could not be deleted.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Snack</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header class="top-bar">
            <h1>Delete Snack</h1>
        </header>

        <?php if ($error): ?>
            <p class="errors"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <div class="confirm-box">
            <p>Are you sure you want to delete
               <strong><?= htmlspecialchars($snack['snackName']) ?></strong>?
            </p>
        </div>

        <form method="post" class="actions">
            <button type="submit" class="btn btn-delete">Yes, Delete</button>
            <a href="index.php" class="btn btn-cancel">Cancel</a>
        </form>
    </div>
</body>
</html>