<?php
require_once __DIR__ . '/config.php';

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$password = $_POST['password'] ?? '';
$confirm = $_POST['confirm_password'] ?? '';

if ($name === '' || $email === '' || $phone === '' || $password === '' || $confirm === '') {
    header('Location: register.html?error=missing');
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header('Location: register.html?error=invalid_email');
    exit;
}

if ($password !== $confirm) {
    header('Location: register.html?error=nomatch');
    exit;
}

if (strlen($password) < 6) {
    header('Location: register.html?error=weak');
    exit;
}

$passwordHash = password_hash($password, PASSWORD_BCRYPT);

$stmt = $conn->prepare('INSERT INTO users (name, email, phone, password_hash) VALUES (?, ?, ?, ?)');
if (!$stmt) {
    header('Location: register.html?error=server');
    exit;
}

$stmt->bind_param('ssss', $name, $email, $phone, $passwordHash);

if ($stmt->execute()) {
    $stmt->close();
    header('Location: login.html?registered=1');
    exit;
}

$stmt->close();

// Duplicate email handling
if ($conn->errno === 1062) {
    header('Location: register.html?error=exists');
} else {
    header('Location: register.html?error=server');
}
exit;

