<?php
// Employee Information System - Datu Allyomar G. Sainudin
require_once 'config.php';

$errors = [];
$fields = ['employee_number', 'full_name', 'email', 'department', 'shift_number'];

// Read the ID from the hidden input on POST, or from the link on GET.
$rawId = $_SERVER['REQUEST_METHOD'] === 'POST' ? ($_POST['id'] ?? '') : ($_GET['id'] ?? '');
$id = filter_var($rawId, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$record = false;

if ($id !== false) {
    $stmt = $pdo->prepare('SELECT * FROM employees WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $record = $stmt->fetch();
}

if ($record && $_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($fields as $field) {
        $record[$field] = isset($_POST[$field]) && is_string($_POST[$field]) ? trim($_POST[$field]) : '';
    }

    // Required fields (trimmed, so spaces only are rejected).
    if ($record['employee_number'] === '') {
        $errors[] = 'Employee Number is required.';
    } elseif (mb_strlen($record['employee_number']) > 30) {
        $errors[] = 'Employee Number must be at most 30 characters.';
    }
    if ($record['full_name'] === '') {
        $errors[] = 'Full Name is required.';
    } elseif (mb_strlen($record['full_name']) > 100) {
        $errors[] = 'Full Name must be at most 100 characters.';
    }
    if ($record['email'] === '') {
        $errors[] = 'Email Address is required.';
    } elseif (mb_strlen($record['email']) > 100) {
        $errors[] = 'Email Address must be at most 100 characters.';
    }
    if ($record['department'] === '') {
        $errors[] = 'Department is required.';
    } elseif (mb_strlen($record['department']) > 100) {
        $errors[] = 'Department must be at most 100 characters.';
    }
    if ($record['shift_number'] === '') {
        $errors[] = 'Shift Number is required.';
    }

    // Email must be a valid address.
    if ($record['email'] !== '' && !filter_var($record['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Email Address must be a valid email address.';
    }

    // Shift number must be 1, 2, 3, or 4.
    if ($record['shift_number'] !== '' && !in_array($record['shift_number'], ['1', '2', '3', '4'], true)) {
        $errors[] = 'Shift Number must be 1, 2, 3, or 4.';
    }

    if (count($errors) === 0) {
        $stmt = $pdo->prepare('UPDATE employees SET
            employee_number = :employee_number,
            full_name = :full_name,
            email = :email,
            department = :department,
            shift_number = :shift_number
            WHERE id = :id');
        $stmt->execute([
            ':employee_number' => $record['employee_number'],
            ':full_name' => $record['full_name'],
            ':email' => $record['email'],
            ':department' => $record['department'],
            ':shift_number' => (int)$record['shift_number'],
            ':id' => $id
        ]);
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Employee</title>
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
    <h1>Edit Employee</h1>
    <p>ID: <?= (int)$record['id'] ?></p>

    <?php if (count($errors) > 0): ?>
        <ul class="error">
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="post" novalidate>
        <input type="hidden" name="id" value="<?= (int)$record['id'] ?>">
        <label for="employee_number">Employee Number</label><br>
        <input type="text" id="employee_number" name="employee_number" maxlength="30" value="<?= htmlspecialchars($record['employee_number'], ENT_QUOTES, 'UTF-8') ?>" required><br><br>
        <label for="full_name">Full Name</label><br>
        <input type="text" id="full_name" name="full_name" maxlength="100" value="<?= htmlspecialchars($record['full_name'], ENT_QUOTES, 'UTF-8') ?>" required><br><br>
        <label for="email">Email Address</label><br>
        <input type="email" id="email" name="email" maxlength="100" value="<?= htmlspecialchars($record['email'], ENT_QUOTES, 'UTF-8') ?>" required><br><br>
        <label for="department">Department</label><br>
        <input type="text" id="department" name="department" maxlength="100" value="<?= htmlspecialchars($record['department'], ENT_QUOTES, 'UTF-8') ?>" required><br><br>
        <label for="shift_number">Shift Number</label><br>
        <select id="shift_number" name="shift_number" required>
            <option value="">-- Select --</option>
            <option value="1"<?= $record['shift_number'] === '1' ? ' selected' : '' ?>>1</option>
            <option value="2"<?= $record['shift_number'] === '2' ? ' selected' : '' ?>>2</option>
            <option value="3"<?= $record['shift_number'] === '3' ? ' selected' : '' ?>>3</option>
            <option value="4"<?= $record['shift_number'] === '4' ? ' selected' : '' ?>>4</option>
        </select><br><br>
        <button type="submit">Save Changes</button>
        <a href="index.php">Cancel</a>
    </form>
<?php endif; ?>

    <footer>Prepared by Datu Allyomar G. Sainudin</footer>
</body>
</html>
