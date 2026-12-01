<?php
// Employee Information System - Datu Allyomar G. Sainudin
require_once 'config.php';

$records = $pdo->query('SELECT * FROM employees ORDER BY id DESC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Employee Information System</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { border-collapse: collapse; }
        th, td { border: 1px solid #444; padding: 6px 10px; text-align: left; }
        .error { color: #b00020; }
        footer { margin-top: 30px; font-size: 0.85em; color: #555; }
    </style>
</head>
<body>
    <h1>Employee Information System</h1>
    <p><a href="create.php">Add New</a></p>

    <?php if (count($records) === 0): ?>
        <p>No records found.</p>
    <?php else: ?>
        <table>
            <tr>
                <th>ID</th>
                <th>Employee Number</th>
                <th>Full Name</th>
                <th>Email Address</th>
                <th>Department</th>
                <th>Shift Number</th>
                <th>Actions</th>
            </tr>
            <?php foreach ($records as $record): ?>
            <tr>
                <td><?= htmlspecialchars($record['id'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($record['employee_number'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($record['full_name'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($record['email'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($record['department'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($record['shift_number'], ENT_QUOTES, 'UTF-8') ?></td>
                <td>
                    <a href="view.php?id=<?= (int)$record['id'] ?>">View</a> |
                    <a href="edit.php?id=<?= (int)$record['id'] ?>">Edit</a> |
                    <a href="delete.php?id=<?= (int)$record['id'] ?>">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>

    <footer>Prepared by Datu Allyomar G. Sainudin</footer>
</body>
</html>
