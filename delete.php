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

$stmt = $pdo->prepare("SELECT id, volunteer_name, assignment_name FROM assignments WHERE id = ?");
$stmt->execute([$id]);
$assignment = $stmt->fetch();

if (!$assignment) {
    header('Location: index.php?message=' . urlencode('Assignment not found.'));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_delete'])) {
    $delete = $pdo->prepare("DELETE FROM assignments WHERE id = ?");
    $delete->execute([$id]);

    header('Location: index.php?message=' . urlencode('Assignment deleted.'));
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Delete Assignment</title>
</head>
<body>
    <h1>Confirm Delete</h1>
    <p>Are you sure you want to delete this assignment?</p>
    <p><strong>Volunteer Name:</strong> <?= e($assignment['volunteer_name']) ?></p>
    <p><strong>Assignment:</strong> <?= e($assignment['assignment_name']) ?></p>

    <form method="post" action="delete.php">
        <input type="hidden" name="id" value="<?= e($assignment['id']) ?>">
        <button type="submit" name="confirm_delete" value="1">Yes, Delete</button>
    </form>

    <p><a href="index.php">Cancel</a></p>
</body>
</html>
