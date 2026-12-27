<?php

include 'config.php';

header('Content-Type: application/json');

$errors = [];

$patient = trim($_POST['patientName'] ?? '');
$diagnosis = trim($_POST['diagnosis'] ?? '');
$medicine = trim($_POST['medicine'] ?? '');
$dosage = trim($_POST['dosage'] ?? '');
$duration = trim($_POST['duration'] ?? '');

// Patient validation (must exist in the patients table)
if($patient === '') {
    $errors['patientName'] = "Please select a patient.";
}
else {
    $check = $conn->prepare("SELECT id FROM patients WHERE patientName = ? LIMIT 1");
    $check->bind_param("s", $patient);
    $check->execute();
    $check->store_result();

    if($check->num_rows === 0) {
        $errors['patientName'] = "Selected patient was not found.";
    }

    $check->close();
}

// Other fields validation
if($diagnosis === '') {
    $errors['diagnosis'] = "Diagnosis or notes are required.";
}

if($medicine === '') {
    $errors['medicine'] = "Medicine name is required.";
}

if($dosage === '') {
    $errors['dosage'] = "Dosage is required.";
}

if($duration === '') {
    $errors['duration'] = "Duration is required.";
}

// Database Insert
if(empty($errors)) {

    $sql = "INSERT INTO prescriptions
    (doctorId, patientName, diagnosis, medicine, dosage, duration)
    VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "isssss",
        $doctorId,
        $patient,
        $diagnosis,
        $medicine,
        $dosage,
        $duration
    );

    if(mysqli_stmt_execute($stmt)) {

        // Cookie: remember the last patient for next time
        setcookie("lastPatient", $patient, time() + (86400 * 30), "/");

        echo json_encode([
            "success" => true,
            "message" => "Prescription generated and saved successfully.",
            "prescription" => [
                "patientName" => $patient,
                "diagnosis" => $diagnosis,
                "medicine" => $medicine,
                "dosage" => $dosage,
                "duration" => $duration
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
