<?php

include 'config.php';

header('Content-Type: application/json');

$id = $_GET['id'] ?? '';

if(!ctype_digit($id)) {
    echo json_encode([
        "success" => false,
        "message" => "Invalid patient."
    ]);
    exit();
}

$id = (int) $id;

// Find the patient
$stmt = $conn->prepare("SELECT patientName, patientAge FROM patients WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$patient = $stmt->get_result()->fetch_assoc();
$stmt->close();

if(!$patient) {
    echo json_encode([
        "success" => false,
        "message" => "Patient not found."
    ]);
    exit();
}

// Previous appointments
$visits = [];
$stmt = $conn->prepare(
    "SELECT appointmentDate, department, doctor, reason, status
     FROM appointments
     WHERE patientName = ?
     ORDER BY appointmentDate DESC"
);
$stmt->bind_param("s", $patient['patientName']);
$stmt->execute();
$result = $stmt->get_result();

while($row = $result->fetch_assoc()) {
    $visits[] = $row;
}
$stmt->close();

// Previous prescriptions
$prescriptions = [];
$stmt = $conn->prepare(
    "SELECT createdAt, diagnosis, medicine, dosage, duration
     FROM prescriptions
     WHERE patientName = ?
     ORDER BY createdAt DESC"
);
$stmt->bind_param("s", $patient['patientName']);
$stmt->execute();
$result = $stmt->get_result();

while($row = $result->fetch_assoc()) {
    $prescriptions[] = $row;
}
$stmt->close();

echo json_encode([
    "success" => true,
    "patient" => $patient,
    "visits" => $visits,
    "prescriptions" => $prescriptions
]);

mysqli_close($conn);

?>
