<?php
require "db.php";

$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

if (!$email || !$password) {
    echo "error";
    exit;
}

$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

$check = $pdo->prepare("SELECT id FROM users WHERE email = ?");
$check->execute([$email]);

if ($check->rowCount() > 0) {
    echo "exists";
    exit;
}

$stmt = $pdo->prepare(
    "INSERT INTO users (email, password) VALUES (?, ?)"
);
$stmt->execute([$email, $hashedPassword]);

echo "success";
