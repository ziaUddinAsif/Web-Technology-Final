<?php

include 'config.php';

header('Content-Type: application/json');

$errors = [];

$name = trim($_POST['walkName'] ?? '');
$age = trim($_POST['walkAge'] ?? '');
$mobile = trim($_POST['walkMobile'] ?? '');
$department = trim($_POST['walkDepartment'] ?? '');
$doctor = trim($_POST['walkDoctor'] ?? '');
$complaint = trim($_POST['walkComplaint'] ?? '');

// Name validation
if(empty($name)) {
    $errors['walkName'] = "Name is required";
}
elseif(!preg_match("/^[a-zA-Z .]+$/", $name)) {
    $errors['walkName'] = "Invalid name! Only letters are allowed";
}

// Age validation
if(empty($age)) {
    $errors['walkAge'] = "Age is required";
}
elseif(!ctype_digit($age) || $age < 1 || $age > 120) {
    $errors['walkAge'] = "Invalid age";
}

// Mobile validation
if(empty($mobile)) {
    $errors['walkMobile'] = "Mobile number is required";
}
elseif(!preg_match("/^01[3-9][0-9]{8}$/", $mobile)) {
    $errors['walkMobile'] = "Enter valid 11 digit mobile number (01XXXXXXXXX)";
}

// Department validation
if(empty($department)) {
    $errors['walkDepartment'] = "Please select a department";
}
elseif(!in_array($department, $departments)) {
    $errors['walkDepartment'] = "Invalid department";
}

// Doctor validation
if(empty($doctor)) {
    $errors['walkDoctor'] = "Please select a doctor";
}
elseif(!in_array($doctor, $doctors)) {
    $errors['walkDoctor'] = "Invalid doctor";
}

// Complaint validation
if(empty($complaint)) {
    $errors['walkComplaint'] = "Complaint is required";
}
elseif(strlen($complaint) < 5) {
    $errors['walkComplaint'] = "Complaint must be at least 5 characters";
}

// Database Insert
if(empty($errors)) {

    $sql = "INSERT INTO walkin_patients
    (patientName, patientAge, patientMobile, department, doctor, complaint)
    VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "sissss",
        $name,
        $age,
        $mobile,
        $department,
        $doctor,
        $complaint
    );

    if(mysqli_stmt_execute($stmt)) {

        $token = "A-" . (100 + mysqli_insert_id($conn));

        echo json_encode([
            "success" => true,
            "message" => "Patient Registered Successfully!",
            "data" => [
                "token" => $token,
                "name" => $name,
                "age" => $age,
                "mobile" => $mobile,
                "department" => $department,
                "doctor" => $doctor,
                "complaint" => $complaint
            ]
        ]);

    }
    else {

        echo json_encode([
            "success" => false,
            "message" => "Database Insert Failed!"
        ]);

    }

    mysqli_stmt_close($stmt);

}
else {

    echo json_encode([
        "success" => false,
        "message" => "Validation Failed!",
        "errors" => $errors
    ]);

}

mysqli_close($conn);

?>
