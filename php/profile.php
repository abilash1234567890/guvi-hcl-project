<?php
require "db.php";

$email   = $_POST['email'] ?? '';
$age     = $_POST['age'] ?? '';
$dob     = $_POST['dob'] ?? '';
$contact = $_POST['contact'] ?? '';

if ($email == "" || $age == "" || $dob == "" || $contact == "") {
    echo "All fields are required";
    exit;
}

$sql = "UPDATE users SET age=?, dob=?, contact=? WHERE email=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("isss", $age, $dob, $contact, $email);

if ($stmt->execute()) {
    echo "Profile saved successfully";
} else {
    echo "Error saving profile";
}
