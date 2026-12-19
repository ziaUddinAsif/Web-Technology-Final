<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$type = $_GET['type'] ?? '';
$token = $_GET['token'] ?? '';
$name = $_GET['name'] ?? '';
$age = $_GET['age'] ?? '';
$mobile = $_GET['mobile'] ?? '';
$department = $_GET['department'] ?? '';
$doctor = $_GET['doctor'] ?? '';
$complaint = $_GET['complaint'] ?? '';
$date = $_GET['date'] ?? '';
$time = $_GET['time'] ?? '';
?>

<!DOCTYPE html>

<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Successful - HealthCare</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header class="header">
    <h2>HealthCare - Receptionist Portal</h2>
    <p>Welcome to the front desk</p>
</header>

<div class="container">

<section class="page">

<?php if($type == 'walkin') { ?>

    <h2 class="result">Patient Registered Successfully!</h2>

    <p><strong>Token:</strong> <?php echo htmlspecialchars($token); ?></p>
    <p><strong>Name:</strong> <?php echo htmlspecialchars($name); ?></p>
    <p><strong>Age:</strong> <?php echo htmlspecialchars($age); ?></p>
    <p><strong>Mobile:</strong> <?php echo htmlspecialchars($mobile); ?></p>
    <p><strong>Department:</strong> <?php echo htmlspecialchars($department); ?></p>
    <p><strong>Doctor:</strong> <?php echo htmlspecialchars($doctor); ?></p>
    <p><strong>Complaint:</strong> <?php echo htmlspecialchars($complaint); ?></p>

<?php } elseif($type == 'behalf') { ?>

    <h2 class="result">Appointment Booked Successfully!</h2>

    <p><strong>Patient Name:</strong> <?php echo htmlspecialchars($name); ?></p>
    <p><strong>Department:</strong> <?php echo htmlspecialchars($department); ?></p>
    <p><strong>Doctor:</strong> <?php echo htmlspecialchars($doctor); ?></p>
    <p><strong>Appointment Date:</strong> <?php echo htmlspecialchars($date); ?></p>
    <p><strong>Appointment Time:</strong> <?php echo htmlspecialchars($time); ?></p>

<?php } else { ?>

    <h2 class="error">Nothing to show</h2>

<?php } ?>

<nav class="menu">

    <a href="index.php?page=queue">Live Queue</a>

    <a href="index.php?page=walkin">Register Another Patient</a>

    <a href="index.php?page=behalf">Book Another Appointment</a>

</nav>

</section>

</div>

</body>
</html>
