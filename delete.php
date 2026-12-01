<?php
// Employee Information System - Datu Allyomar G. Sainudin
require_once 'config.php';

// Read the ID from the hidden input on POST, or from the link on GET.
$rawId = $_SERVER['REQUEST_METHOD'] === 'POST' ? ($_POST['id'] ?? '') : ($_GET['id'] ?? '');
$id = filter_var($rawId, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$record = false;

if ($id !== false) {
    $stmt = $pdo->prepare('SELECT * FROM employees WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $record = $stmt->fetch();
}

// Delete only after the POST confirmation.
if ($record && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('DELETE FROM employees WHERE id = :id');
    $stmt->execute([':id' => $id]);
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Delete Employee</title>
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
    <h1>Delete Employee</h1>
    <p>Are you sure you want to delete this record (ID <?= (int)$record['id'] ?>)?</p>
    <ul>
        <li><strong>Employee Number:</strong> <?= htmlspecialchars($record['employee_number'], ENT_QUOTES, 'UTF-8') ?></li>
        <li><strong>Full Name:</strong> <?= htmlspecialchars($record['full_name'], ENT_QUOTES, 'UTF-8') ?></li>
    </ul>

    <form method="post">
        <input type="hidden" name="id" value="<?= (int)$record['id'] ?>">
        <button type="submit">Confirm Delete</button>
        <a href="index.php">Cancel</a>
    </form>
<?php endif; ?>

    <footer>Prepared by Datu Allyomar G. Sainudin</footer>
</body>
</html>
