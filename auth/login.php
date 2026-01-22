<?php
include("../config/db.php");

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Invalid request method");
}

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if ($email === '' || $password === '') {
    die("Email or password empty");
}

$stmt = $conn->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    die("User not found");
}

$user = $result->fetch_assoc();

if (!password_verify($password, $user['password'])) {
    die("Password mismatch");
}

$_SESSION['user'] = $user;
header("Location: ../{$user['role']}/dashboard.php");
exit;
