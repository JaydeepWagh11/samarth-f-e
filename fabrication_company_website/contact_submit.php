<?php
require_once __DIR__ . '/config.php';

// Basic input sanitation
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$service = trim($_POST['service'] ?? '');
$message = trim($_POST['message'] ?? '');
$redirect = $_POST['redirect'] ?? 'contact.html';

if ($name === '' || $email === '' || $message === '') {
    header('Location: ' . $redirect . '?contact=missing');
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header('Location: ' . $redirect . '?contact=invalid_email');
    exit;
}

$stmt = $conn->prepare('INSERT INTO contact_messages (name, email, phone, service, message) VALUES (?, ?, ?, ?, ?)');
if (!$stmt) {
    header('Location: ' . $redirect . '?contact=error');
    exit;
}

$stmt->bind_param('sssss', $name, $email, $phone, $service, $message);
$ok = $stmt->execute();
$stmt->close();

if ($ok) {
    header('Location: ' . $redirect . '?contact=sent');
} else {
    header('Location: ' . $redirect . '?contact=error');
}
exit;

