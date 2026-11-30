<?php
require 'config.php';

$stmt = $pdo->query("SELECT id, volunteer_number, volunteer_name, assignment_name, service_period, status FROM assignments ORDER BY id DESC");
$assignments = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Volunteer Assignments</title>
</head>
<body>
    <h1>Volunteer Assignment Information System</h1>
    <p><a href="create.php">Add New Assignment</a></p>

    <?php if (isset($_GET['message'])): ?>
        <p><?= e($_GET['message']) ?></p>
    <?php endif; ?>

    <?php if (!$assignments): ?>
        <p>No assignments found.</p>
    <?php else: ?>
        <table border="1" cellpadding="8" cellspacing="0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Volunteer Number</th>
                    <th>Volunteer Name</th>
                    <th>Assignment Name</th>
                    <th>Service Period</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($assignments as $assignment): ?>
                    <tr>
                        <td><?= e($assignment['id']) ?></td>
                        <td><?= e($assignment['volunteer_number']) ?></td>
                        <td><?= e($assignment['volunteer_name']) ?></td>
                        <td><?= e($assignment['assignment_name']) ?></td>
                        <td><?= e($assignment['service_period']) ?></td>
                        <td><?= e($assignment['status']) ?></td>
                        <td>
                            <a href="view.php?id=<?= e($assignment['id']) ?>">View</a> |
                            <a href="edit.php?id=<?= e($assignment['id']) ?>">Edit</a> |
                            <a href="delete.php?id=<?= e($assignment['id']) ?>">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</body>
</html>
