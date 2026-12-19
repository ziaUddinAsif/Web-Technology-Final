<?php

$type = $_GET["type"] ?? "";
$token = $_GET["token"] ?? "";
$name = $_GET["name"] ?? "";
$age = $_GET["age"] ?? "";
$mobile = $_GET["mobile"] ?? "";
$department = $_GET["department"] ?? "";
$doctor = $_GET["doctor"] ?? "";
$complaint = $_GET["complaint"] ?? "";
$date = $_GET["date"] ?? "";
$time = $_GET["time"] ?? "";

?>

<!DOCTYPE html>
<html>
<head>
    <title>Successful</title>
</head>

<body>

<?php if ($type == "walkin") { ?>

    <h2>Patient Registered Successfully</h2>

    <p>
        <strong>Token:</strong>
        <?php echo htmlspecialchars($token); ?>
    </p>

    <p>
        <strong>Name:</strong>
        <?php echo htmlspecialchars($name); ?>
    </p>

    <p>
        <strong>Age:</strong>
        <?php echo htmlspecialchars($age); ?>
    </p>

    <p>
        <strong>Mobile:</strong>
        <?php echo htmlspecialchars($mobile); ?>
    </p>

    <p>
        <strong>Department:</strong>
        <?php echo htmlspecialchars($department); ?>
    </p>

    <p>
        <strong>Doctor:</strong>
        <?php echo htmlspecialchars($doctor); ?>
    </p>

    <p>
        <strong>Complaint:</strong>
        <?php echo htmlspecialchars($complaint); ?>
    </p>

<?php } elseif ($type == "behalf") { ?>

    <h2>Appointment Booked Successfully</h2>

    <p>
        <strong>Patient Name:</strong>
        <?php echo htmlspecialchars($name); ?>
    </p>

    <p>
        <strong>Department:</strong>
        <?php echo htmlspecialchars($department); ?>
    </p>

    <p>
        <strong>Doctor:</strong>
        <?php echo htmlspecialchars($doctor); ?>
    </p>

    <p>
        <strong>Appointment Date:</strong>
        <?php echo htmlspecialchars($date); ?>
    </p>

    <p>
        <strong>Appointment Time:</strong>
        <?php echo htmlspecialchars($time); ?>
    </p>

<?php } else { ?>

    <h2>Nothing to show</h2>

<?php } ?>

<a href="index.php">Back to Portal</a>

</body>
</html>