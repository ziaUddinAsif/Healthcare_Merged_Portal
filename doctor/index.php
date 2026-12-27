<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'config.php';

$page = $_GET['page'] ?? 'profile';

// Welcome name: session first, cookie as backup
$welcomeName = $_SESSION['doctorName'] ?? ($_COOKIE['doctorName'] ?? 'Doctor');
?>
<!DOCTYPE html>

<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Doctor Portal - HealthCare</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header class="header">
    <h2>HealthCare - Doctor Portal</h2>
    <p>Welcome, <span id="welcomeName"><?php echo htmlspecialchars($welcomeName); ?></span></p>
</header>

<div class="container">

<nav class="menu">

    <a href="index.php?page=profile" class="<?php echo ($page == 'profile') ? 'active' : ''; ?>">My Profile</a>

    <a href="index.php?page=schedule" class="<?php echo ($page == 'schedule') ? 'active' : ''; ?>">Today's Schedule</a>

    <a href="index.php?page=availability" class="<?php echo ($page == 'availability') ? 'active' : ''; ?>">Manage Availability</a>

    <a href="index.php?page=patients" class="<?php echo ($page == 'patients') ? 'active' : ''; ?>">Patient History</a>

    <a href="index.php?page=prescription" class="<?php echo ($page == 'prescription') ? 'active' : ''; ?>">Write Prescription</a>

</nav>

<?php

if($page == 'profile') {
    include 'profile.php';
}
elseif($page == 'schedule') {
    include 'schedule.php';
}
elseif($page == 'availability') {
    include 'availability.php';
}
elseif($page == 'patients') {
    include 'patients.php';
}
elseif($page == 'prescription') {
    include 'prescription.php';
}
else {
    include 'profile.php';
}

?>

</div>

<script src="script.js"></script>

</body>
</html>
