<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$page = $_GET['page'] ?? 'queue';
?>

<!DOCTYPE html>

<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Receptionist Portal - HealthCare</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header class="header">
    <h2>HealthCare - Receptionist Portal</h2>
    <p>Welcome to the front desk</p>
</header>

<div class="container">

<nav class="menu">

    <a href="index.php?page=queue" class="<?php echo ($page == 'queue') ? 'active' : ''; ?>">Live Queue</a>

    <a href="index.php?page=walkin" class="<?php echo ($page == 'walkin') ? 'active' : ''; ?>">Walk-in Register</a>

    <a href="index.php?page=behalf" class="<?php echo ($page == 'behalf') ? 'active' : ''; ?>">Book on Behalf</a>

</nav>

<?php

if($page == 'queue') {

    include 'queue.php';

}

elseif($page == 'walkin') {

    include 'walkin.php';

}

elseif($page == 'behalf') {

    include 'behalf.php';

}

?>

</div>

</body>
</html>
