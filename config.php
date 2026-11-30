<?php
$host = 'localhost';
$dbName = 'volunteer_assignment_db';
$username = 'root';
$password = '';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbName;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch (PDOException $e) {
    exit('Database connection failed. Check config.php and make sure MySQL is running.');
}

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function valid_assignment_input($data) {
    $allowedStatuses = ['Assigned', 'Released'];

    $values = [
        'volunteer_number' => trim($data['volunteer_number'] ?? ''),
        'volunteer_name' => trim($data['volunteer_name'] ?? ''),
        'assignment_name' => trim($data['assignment_name'] ?? ''),
        'service_period' => trim($data['service_period'] ?? ''),
        'status' => trim($data['status'] ?? '')
    ];

    $errors = [];

    foreach ($values as $field => $value) {
        if ($value === '') {
            $errors[] = 'All fields are required.';
            break;
        }
    }

    if (strlen($values['volunteer_number']) > 30) {
        $errors[] = 'Volunteer number must not exceed 30 characters.';
    }
    if (strlen($values['volunteer_name']) > 100) {
        $errors[] = 'Volunteer name must not exceed 100 characters.';
    }
    if (strlen($values['assignment_name']) > 100) {
        $errors[] = 'Assignment name must not exceed 100 characters.';
    }
    if (strlen($values['service_period']) > 50) {
        $errors[] = 'Service period must not exceed 50 characters.';
    }
    if (!in_array($values['status'], $allowedStatuses, true)) {
        $errors[] = 'Status must be Assigned or Released.';
    }

    return [$values, array_unique($errors)];
}
?>
