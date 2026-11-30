<?php
require 'config.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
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
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Assignment</title>
</head>
<body>
    <h1>Assignment Details</h1>
    <p><strong>ID:</strong> <?= e($assignment['id']) ?></p>
    <p><strong>Volunteer Number:</strong> <?= e($assignment['volunteer_number']) ?></p>
    <p><strong>Volunteer Name:</strong> <?= e($assignment['volunteer_name']) ?></p>
    <p><strong>Assignment Name:</strong> <?= e($assignment['assignment_name']) ?></p>
    <p><strong>Service Period:</strong> <?= e($assignment['service_period']) ?></p>
    <p><strong>Status:</strong> <?= e($assignment['status']) ?></p>

    <p><a href="index.php">Back to List</a></p>
    <p><a href="edit.php?id=<?= e($assignment['id']) ?>">Edit Assignment</a></p>
</body>
</html>
