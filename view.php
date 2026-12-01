<?php
// Employee Information System - Datu Allyomar G. Sainudin
require_once 'config.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$record = false;

if ($id !== false) {
    $stmt = $pdo->prepare('SELECT * FROM employees WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $record = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Employee</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { border-collapse: collapse; }
        th, td { border: 1px solid #444; padding: 6px 10px; text-align: left; }
        .error { color: #b00020; }
        footer { margin-top: 30px; font-size: 0.85em; color: #555; }
    </style>
</head>
<body>
<?php if (!$record): ?>
    <h1>Record not found</h1>
    <p><a href="index.php">Back</a></p>
<?php else: ?>
    <h1>View Employee</h1>
        <table>
            <tr><th>ID</th><td><?= htmlspecialchars($record['id'], ENT_QUOTES, 'UTF-8') ?></td></tr>
            <tr><th>Employee Number</th><td><?= htmlspecialchars($record['employee_number'], ENT_QUOTES, 'UTF-8') ?></td></tr>
            <tr><th>Full Name</th><td><?= htmlspecialchars($record['full_name'], ENT_QUOTES, 'UTF-8') ?></td></tr>
            <tr><th>Email Address</th><td><?= htmlspecialchars($record['email'], ENT_QUOTES, 'UTF-8') ?></td></tr>
            <tr><th>Department</th><td><?= htmlspecialchars($record['department'], ENT_QUOTES, 'UTF-8') ?></td></tr>
            <tr><th>Shift Number</th><td><?= htmlspecialchars($record['shift_number'], ENT_QUOTES, 'UTF-8') ?></td></tr>
        </table>
    <p><a href="index.php">Back</a></p>
<?php endif; ?>

    <footer>Prepared by Datu Allyomar G. Sainudin</footer>
</body>
</html>
