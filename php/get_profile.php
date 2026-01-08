<?php
include "db.php";

$email = $_POST['email'];

$sql = "SELECT email, age, dob, contact FROM users WHERE email='$email'";
$result = mysqli_query($conn, $sql);

if ($row = mysqli_fetch_assoc($result)) {
    echo json_encode($row);
} else {
    echo "error";
}
?>
