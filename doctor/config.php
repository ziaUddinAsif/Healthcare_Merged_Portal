<?php
// Session (used for the logged-in doctor)
session_start();

// Database connection (same database as the Patient Portal)
$conn = new mysqli("localhost", "root", "", "doctor_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Demo project: the logged-in doctor is doctor id 1
if (!isset($_SESSION['doctorId'])) {
    $_SESSION['doctorId'] = 1;
}
$doctorId = $_SESSION['doctorId'];

// Keep the doctor's name in session
if (!isset($_SESSION['doctorName'])) {
    $stmt = $conn->prepare("SELECT doctorName FROM doctors WHERE id = ?");
    $stmt->bind_param("i", $doctorId);
    $stmt->execute();
    $stmt->bind_result($dbName);

    if ($stmt->fetch()) {
        $_SESSION['doctorName'] = $dbName;
    }

    $stmt->close();
}

// Specialization list (same departments as the Patient Portal)
$specializations = ["Cardiology", "Neurology", "Medicine", "Orthopedics", "Dental", "Pediatrics"];
?>
