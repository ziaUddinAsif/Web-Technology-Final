<?php
$conn = new mysqli("localhost", "root", "", "simple_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Lists used in forms and validation
$departments = ["Cardiology", "Neurology", "Medicine", "Orthopedics"];
$doctors = ["Dr. Sarah Ahmed", "Dr. Hasan Karim", "Dr. Nadia Islam"];
$times = ["10:00 AM", "11:00 AM", "12:00 PM", "03:00 PM"];
?>
