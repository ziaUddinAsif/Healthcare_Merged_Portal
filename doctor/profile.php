<?php
// Load doctor data from database
$stmt = $conn->prepare("SELECT doctorName, doctorEmail, doctorMobile, specialization FROM doctors WHERE id = ?");
$stmt->bind_param("i", $doctorId);
$stmt->execute();
$stmt->bind_result($name, $email, $mobile, $specialization);
$stmt->fetch();
$stmt->close();
?>
<section class="page">

<h2>My Profile</h2>

<p class="error">* required fields</p>

<form id="profileForm" novalidate>

    <div class="form-group">
        <label for="doctorName">Doctor Name</label>
        <input type="text" id="doctorName" name="doctorName"
        value="<?php echo htmlspecialchars($name ?? ''); ?>">
        <span class="error" id="doctorNameError"></span>
    </div>

    <div class="form-group">
        <label for="doctorEmail">Email</label>
        <input type="text" id="doctorEmail" name="doctorEmail"
        value="<?php echo htmlspecialchars($email ?? ''); ?>">
        <span class="error" id="doctorEmailError"></span>
    </div>

    <div class="form-group">
        <label for="doctorMobile">Mobile Number</label>
        <input type="text" id="doctorMobile" name="doctorMobile"
        value="<?php echo htmlspecialchars($mobile ?? ''); ?>">
        <span class="error" id="doctorMobileError"></span>
    </div>

    <div class="form-group">
        <label for="specialization">Specialization</label>
        <select id="specialization" name="specialization">
            <option value="">Select Specialization</option>
            <?php foreach($specializations as $item) { ?>
                <option value="<?php echo htmlspecialchars($item); ?>"
                    <?php echo (($specialization ?? '') == $item) ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($item); ?>
                </option>
            <?php } ?>
        </select>
        <span class="error" id="specializationError"></span>
    </div>

    <button type="submit" name="updateProfile">
        Update Profile
    </button>

</form>

<p id="profileResult" class="result"></p>

</section>
