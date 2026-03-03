<?php
include 'connection.php';

$username = 'staff1';
$password = password_hash('admin1', PASSWORD_BCRYPT); // Hash the password

$sql = "INSERT INTO staff (username, password) VALUES ('$username', '$password')";
if (mysqli_query($conn, $sql)) {
    echo "Staff added successfully.";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
