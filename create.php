<?php
require 'config.php';

$errors = [];
$values = [
    'volunteer_number' => '',
    'volunteer_name' => '',
    'assignment_name' => '',
    'service_period' => '',
    'status' => 'Assigned'
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$values, $errors] = valid_assignment_input($_POST);

    if (!$errors) {
        $stmt = $pdo->prepare("INSERT INTO assignments (volunteer_number, volunteer_name, assignment_name, service_period, status) VALUES (:volunteer_number, :volunteer_name, :assignment_name, :service_period, :status)");
        $stmt->execute($values);
        header('Location: index.php?message=' . urlencode('Assignment added successfully.'));
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Assignment</title>
</head>
<body>
    <h1>Add New Assignment</h1>

    <?php if ($errors): ?>
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?= e($error) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="post" action="create.php">
        <p>
            <label>Volunteer Number:
                <input type="text" name="volunteer_number" maxlength="30" required value="<?= e($values['volunteer_number']) ?>">
            </label>
        </p>
        <p>
            <label>Volunteer Name:
                <input type="text" name="volunteer_name" maxlength="100" required value="<?= e($values['volunteer_name']) ?>">
            </label>
        </p>
        <p>
            <label>Assignment Name:
                <input type="text" name="assignment_name" maxlength="100" required value="<?= e($values['assignment_name']) ?>">
            </label>
        </p>
        <p>
            <label>Service Period:
                <input type="text" name="service_period" maxlength="50" required value="<?= e($values['service_period']) ?>">
            </label>
        </p>
        <p>
            <label>Status:
                <select name="status" required>
                    <option value="Assigned" <?= $values['status'] === 'Assigned' ? 'selected' : '' ?>>Assigned</option>
                    <option value="Released" <?= $values['status'] === 'Released' ? 'selected' : '' ?>>Released</option>
                </select>
            </label>
        </p>
        <button type="submit">Save Assignment</button>
    </form>

    <p><a href="index.php">Back to List</a></p>
</body>
</html>
