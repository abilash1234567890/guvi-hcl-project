<?php
require_once "db.php";

$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

if ($email === '' || $password === '') {
    echo "empty";
    exit;
}

$stmt = $conn->prepare("SELECT password FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "invalid";
    exit;
}

$row = $result->fetch_assoc();

if (password_verify($password, $row['password'])) {
    echo "success";
} else {
    echo "invalid";
}
