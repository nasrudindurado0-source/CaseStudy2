<?php
require 'config.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
}

if (!$id || $id < 1) {
    header('Location: index.php?message=' . urlencode('Invalid assignment ID.'));
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM assignments WHERE id = ?");
$stmt->execute([$id]);
$assignment = $stmt->fetch();

if (!$assignment) {
    header('Location: index.php?message=' . urlencode('Assignment not found.'));
    exit;
}

$errors = [];
$values = [
    'volunteer_number' => $assignment['volunteer_number'],
    'volunteer_name' => $assignment['volunteer_name'],
    'assignment_name' => $assignment['assignment_name'],
    'service_period' => $assignment['service_period'],
    'status' => $assignment['status']
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$values, $errors] = valid_assignment_input($_POST);

    if (!$errors) {
        $update = $pdo->prepare("UPDATE assignments SET volunteer_number = :volunteer_number, volunteer_name = :volunteer_name, assignment_name = :assignment_name, service_period = :service_period, status = :status WHERE id = :id");
        $values['id'] = $id;
        $update->execute($values);

        header('Location: index.php?message=' . urlencode('Assignment updated successfully.'));
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Assignment</title>
</head>
<body>
    <h1>Edit Assignment</h1>

    <?php if ($errors): ?>
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?= e($error) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="post" action="edit.php">
        <input type="hidden" name="id" value="<?= e($id) ?>">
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
        <button type="submit">Update Assignment</button>
    </form>

    <p><a href="index.php">Cancel / Back to List</a></p>
</body>
</html>
