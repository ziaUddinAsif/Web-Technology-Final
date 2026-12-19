<?php
session_start();
include 'config.php';

$errors = [];

if(isset($_POST['bookAppointment'])) {

    $name = trim($_POST['behalfName'] ?? '');
    $department = trim($_POST['behalfDepartment'] ?? '');
    $doctor = trim($_POST['behalfDoctor'] ?? '');
    $date = $_POST['behalfDate'] ?? '';
    $time = $_POST['behalfTime'] ?? '';

    // Name validation
    if(empty($name)) {
        $errors[] = "Patient name is required";
    }
    elseif(!preg_match("/^[a-zA-Z .]+$/", $name)) {
        $errors[] = "Invalid name! Only letters are allowed";
    }

    // Department validation
    if(empty($department)) {
        $errors[] = "Please select a department";
    }
    elseif(!in_array($department, $departments)) {
        $errors[] = "Invalid department";
    }

    // Doctor validation
    if(empty($doctor)) {
        $errors[] = "Please select a doctor";
    }
    elseif(!in_array($doctor, $doctors)) {
        $errors[] = "Invalid doctor";
    }

    // Date validation
    if(empty($date)) {
        $errors[] = "Appointment date is required";
    }
    elseif(strtotime($date) === false) {
        $errors[] = "Invalid appointment date";
    }
    elseif($date < date('Y-m-d')) {
        $errors[] = "Please select a valid future date";
    }

    // Time validation
    if(empty($time)) {
        $errors[] = "Please select an appointment time";
    }
    elseif(!in_array($time, $times)) {
        $errors[] = "Invalid appointment time";
    }

    if(!empty($errors)) {
        foreach($errors as $error) {
            echo "<p style='color:red;'>"
                . htmlspecialchars($error) . "</p>";
        }
        echo "<a href='index.php?page=behalf'>Go Back</a>";
        exit();
    }

    // Insert appointment
    $sql = "INSERT INTO appointments
    (patientName, department, doctor, appointmentDate, appointmentTime)
    VALUES (?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "sssss",
        $name,
        $department,
        $doctor,
        $date,
        $time
    );

    if($stmt->execute()) {

        $_SESSION['lastPatient'] = $name;

        setcookie("lastPatient", $name, time() + (86400 * 30), "/");

        $stmt->close();
        $conn->close();

        header(
            "Location: success.php?type=behalf" .
            "&name=" . urlencode($name) .
            "&department=" . urlencode($department) .
            "&doctor=" . urlencode($doctor) .
            "&date=" . urlencode($date) .
            "&time=" . urlencode($time)
        );
        exit();

    }
    else {
        echo "Booking Failed: " . htmlspecialchars($stmt->error);
    }

    $stmt->close();
}

$conn->close();

?>
