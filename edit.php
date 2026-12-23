<?php
require __DIR__ . '/connect.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT snackid, snackName, price FROM exam_snacks WHERE snackid = ?');
$stmt->execute([$id]);
$snack = $stmt->fetch();

if (!$snack) {
    header('Location: index.php');
    exit;
}

$snackName = $snack['snackName'];
$price     = $snack['price'];
$errors    = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $snackName = trim($_POST['snackName'] ?? '');
    $price     = trim($_POST['price'] ?? '');

    if ($snackName === '' || mb_strlen($snackName) > 100) {
        $errors[] = 'Snack Name is required (max 100 characters).';
    }
    if (!is_numeric($price) || $price < 0) {
        $errors[] = 'Price must be a valid number of 0 or more.';
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare(
            'UPDATE exam_snacks
             SET snackName = ?, price = ?
             WHERE snackid = ?'
        );
        $stmt->execute([$snackName, $price, $id]);

        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Snack</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header class="top-bar">
            <h1>Edit Snack</h1>
            <a href="index.php" class="btn btn-cancel">Back to List</a>
        </header>

        <?php if (!empty($errors)): ?>
            <ul class="errors">
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <form method="post">
            <div class="form-grid">
                <div class="form-group">
                    <label for="snackName">Snack Name</label>
                    <input type="text" id="snackName" name="snackName"
                           value="<?= htmlspecialchars($snackName) ?>" required>
                </div>

                <div class="form-group">
                    <label for="price">Price</label>
                    <input type="number" step="0.01" min="0" id="price" name="price"
                           value="<?= htmlspecialchars($price) ?>" required>
                </div>
            </div>

            <button type="submit" class="btn btn-primary">Update Snack</button>
        </form>
    </div>
</body>
</html>