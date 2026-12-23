<?php
require __DIR__ . '/connect.php';

$stmt = $pdo->query(
    'SELECT snackid, snackName, price
     FROM exam_snacks
     ORDER BY snackid DESC'
);

$snacks = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Snacks List</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header class="top-bar">
            <h1>Snacks List</h1>
            <a href="add.php" class="btn btn-primary">+ Add New Snack</a>
        </header>

        <?php if (empty($snacks)): ?>
            <p>No records found.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Snack Name</th>
                        <th>Price</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($snacks as $row): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['snackName']) ?></td>
                            <td><?= htmlspecialchars($row['price']) ?></td>
                            <td class="actions">
                                <a href="edit.php?id=<?= (int) $row['snackid'] ?>" class="btn btn-edit">Edit</a>
                                <a href="delete.php?id=<?= (int) $row['snackid'] ?>" class="btn btn-delete">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</body>
</html>