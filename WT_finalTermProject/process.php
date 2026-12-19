<?php

include "db.php";

$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Walk-in Registration Form
    if (isset($_POST["walkName"])) {

        $form_type = "walkin";

        $name = trim($_POST["walkName"]);
        $age = trim($_POST["walkAge"]);
        $mobile = trim($_POST["walkMobile"]);
        $department = $_POST["walkDepartment"];
        $doctor = $_POST["walkDoctor"];
        $complaint = trim($_POST["walkComplaint"]);

        if (empty($name)) {
            $errors[] = "Full name is required.";
        } elseif (!preg_match("/^[a-zA-Z .'-]+$/", $name)) {
            $errors[] = "Name can contain only letters and spaces.";
        }

        if (empty($age)) {
            $errors[] = "Age is required.";
        } elseif (!ctype_digit($age) || $age < 1 || $age > 120) {
            $errors[] = "Age must be a number between 1 and 120.";
        }

        if (empty($mobile)) {
            $errors[] = "Mobile number is required.";
        } elseif (!preg_match("/^01[3-9][0-9]{8}$/", $mobile)) {
            $errors[] = "Mobile number must be 11 digits and start with 01.";
        }

        if (empty($department)) {
            $errors[] = "Please select a department.";
        }

        if (empty($doctor)) {
            $errors[] = "Please select a doctor.";
        }

        if (empty($complaint)) {
            $errors[] = "Complaint is required.";
        } elseif (strlen($complaint) < 5) {
            $errors[] = "Complaint must contain at least 5 characters.";
        }

        if (count($errors) == 0) {

            $stmt = $conn->prepare(
                "INSERT INTO walkin_patients (name, age, mobile, department, doctor, complaint) VALUES (?, ?, ?, ?, ?, ?)"
            );
            $stmt->bind_param("sissss", $name, $age, $mobile, $department, $doctor, $complaint);
            $stmt->execute();

            $token = "A-" . (100 + $conn->insert_id);

            header(
                "Location: success.php?type=walkin" .
                "&token=" . urlencode($token) .
                "&name=" . urlencode($name) .
                "&age=" . urlencode($age) .
                "&mobile=" . urlencode($mobile) .
                "&department=" . urlencode($department) .
                "&doctor=" . urlencode($doctor) .
                "&complaint=" . urlencode($complaint)
            );

            exit();
        }
    }

    // Book on Behalf Form
    elseif (isset($_POST["behalfName"])) {

        $form_type = "behalf";

        $name = trim($_POST["behalfName"]);
        $department = $_POST["behalfDepartment"];
        $doctor = $_POST["behalfDoctor"];
        $date = $_POST["behalfDate"];
        $time = $_POST["behalfTime"];

        if (empty($name)) {
            $errors[] = "Patient name is required.";
        } elseif (!preg_match("/^[a-zA-Z .'-]+$/", $name)) {
            $errors[] = "Name can contain only letters and spaces.";
        }

        if (empty($department)) {
            $errors[] = "Please select a department.";
        }

        if (empty($doctor)) {
            $errors[] = "Please select a doctor.";
        }

        if (empty($date)) {
            $errors[] = "Appointment date is required.";
        } elseif (strtotime($date) === false) {
            $errors[] = "Invalid appointment date.";
        } elseif ($date < date("Y-m-d")) {
            $errors[] = "Appointment date cannot be in the past.";
        }

        if (empty($time)) {
            $errors[] = "Please select an appointment time.";
        }

        if (count($errors) == 0) {

            $stmt = $conn->prepare(
                "INSERT INTO appointments (patient_name, department, doctor, appointment_date, appointment_time) VALUES (?, ?, ?, ?, ?)"
            );
            $stmt->bind_param("sssss", $name, $department, $doctor, $date, $time);
            $stmt->execute();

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
    }

    else {
        $errors[] = "Invalid form submission.";
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Form Result</title>
</head>
<body>

<h2>Form Result</h2>

<?php

if (count($errors) > 0) {

    echo "<h3>Submission Failed</h3>";

    foreach ($errors as $error) {

        echo "<p>$error</p>";

    }

    echo '<a href="index.php">Go Back</a>';

} else {

    echo "<p>Submission successful.</p>";

}

?>

</body>
</html>