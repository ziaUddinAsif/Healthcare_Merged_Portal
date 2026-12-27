<?php

include 'config.php';

header('Content-Type: application/json');

$errors = [];

$name = trim($_POST['doctorName'] ?? '');
$email = trim($_POST['doctorEmail'] ?? '');
$mobile = trim($_POST['doctorMobile'] ?? '');
$specialization = trim($_POST['specialization'] ?? '');

// Name validation
if($name === '') {
    $errors['doctorName'] = "Doctor name is required.";
}
elseif(!preg_match("/^[a-zA-Z. ]+$/", $name)) {
    $errors['doctorName'] = "Only letters, dots and spaces are allowed.";
}
elseif(strlen($name) < 3) {
    $errors['doctorName'] = "Name must be at least 3 characters.";
}

// Email validation
if($email === '') {
    $errors['doctorEmail'] = "Email is required.";
}
elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['doctorEmail'] = "Enter a valid email address.";
}

// Mobile validation
if($mobile === '') {
    $errors['doctorMobile'] = "Mobile number is required.";
}
elseif(!preg_match("/^01[3-9][0-9]{8}$/", $mobile)) {
    $errors['doctorMobile'] = "Enter an 11 digit mobile number starting with 013-019.";
}

// Specialization validation
if($specialization === '') {
    $errors['specialization'] = "Please select a specialization.";
}
elseif(!in_array($specialization, $specializations)) {
    $errors['specialization'] = "Invalid specialization.";
}

// Database Update
if(empty($errors)) {

    $sql = "UPDATE doctors
    SET doctorName = ?, doctorEmail = ?, doctorMobile = ?, specialization = ?
    WHERE id = ?";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "ssssi",
        $name,
        $email,
        $mobile,
        $specialization,
        $doctorId
    );

    if(mysqli_stmt_execute($stmt)) {

        // Session and cookie keep the doctor's name for the whole portal
        $_SESSION['doctorName'] = $name;
        setcookie("doctorName", $name, time() + (86400 * 30), "/");

        echo json_encode([
            "success" => true,
            "message" => "Profile updated successfully for " . $name . ".",
            "doctorName" => $name
        ]);

    }
    else {

        echo json_encode([
            "success" => false,
            "message" => "Database Update Failed!"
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
