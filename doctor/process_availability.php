<?php

include 'config.php';

header('Content-Type: application/json');

$weekDays = ["Saturday", "Sunday", "Monday", "Tuesday", "Wednesday", "Thursday", "Friday"];

$errors = [];

$days = $_POST['day'] ?? [];
$startTime = trim($_POST['startTime'] ?? '');
$endTime = trim($_POST['endTime'] ?? '');

// Days validation
if(!is_array($days) || count($days) === 0) {
    $errors['day'] = "Please select at least one available day.";
}
else {
    foreach($days as $day) {
        if(!in_array($day, $weekDays)) {
            $errors['day'] = "Invalid day selected.";
            break;
        }
    }
}

// Start time validation
if($startTime === '') {
    $errors['startTime'] = "Start time is required.";
}

// End time validation
if($endTime === '') {
    $errors['endTime'] = "End time is required.";
}
elseif($startTime !== '' && $endTime <= $startTime) {
    $errors['endTime'] = "End time must be later than start time.";
}

// Database Insert / Update
if(empty($errors)) {

    $availableDays = implode(',', $days);

    // doctorId is UNIQUE: first save inserts, next saves update
    $sql = "INSERT INTO doctor_availability (doctorId, availableDays, startTime, endTime)
    VALUES (?, ?, ?, ?)
    ON DUPLICATE KEY UPDATE
        availableDays = VALUES(availableDays),
        startTime = VALUES(startTime),
        endTime = VALUES(endTime)";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "isss",
        $doctorId,
        $availableDays,
        $startTime,
        $endTime
    );

    if(mysqli_stmt_execute($stmt)) {

        echo json_encode([
            "success" => true,
            "message" => "Availability saved successfully.",
            "current" => str_replace(',', ', ', $availableDays) . " | " . $startTime . " - " . $endTime
        ]);

    }
    else {

        echo json_encode([
            "success" => false,
            "message" => "Database Save Failed!"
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
