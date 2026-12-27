<?php
// Patients for the dropdown
$patientList = $conn->query("SELECT patientName FROM patients ORDER BY patientName");

// Cookie remembers the last patient the doctor wrote a prescription for
$lastPatient = $_COOKIE['lastPatient'] ?? '';
?>
<section class="page">

<h2>Write Prescription</h2>

<form id="prescriptionForm" novalidate>

    <div class="form-group">
        <label for="presPatient">Patient Name</label>
        <select id="presPatient" name="patientName">
            <option value="">Select Patient</option>
            <?php while($p = $patientList->fetch_assoc()) { ?>
                <option value="<?php echo htmlspecialchars($p['patientName']); ?>"
                    <?php echo ($lastPatient === $p['patientName']) ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($p['patientName']); ?>
                </option>
            <?php } ?>
        </select>
        <span class="error" id="patientNameError"></span>
    </div>

    <div class="form-group">
        <label for="diagnosis">Diagnosis / Notes</label>
        <textarea id="diagnosis" name="diagnosis" rows="3"
        placeholder="Write diagnosis or notes"></textarea>
        <span class="error" id="diagnosisError"></span>
    </div>

    <div class="form-group">
        <label for="medicine">Medicine Name</label>
        <input type="text" id="medicine" name="medicine" placeholder="Enter medicine name">
        <span class="error" id="medicineError"></span>
    </div>

    <div class="form-group">
        <label for="dosage">Dosage</label>
        <input type="text" id="dosage" name="dosage" placeholder="Enter dosage">
        <span class="error" id="dosageError"></span>
    </div>

    <div class="form-group">
        <label for="duration">Duration</label>
        <input type="text" id="duration" name="duration" placeholder="Example: 5 days">
        <span class="error" id="durationError"></span>
    </div>

    <button type="submit" name="generatePrescription">
        Generate Prescription
    </button>

</form>

<p id="prescriptionMessage" class="result"></p>

<div id="prescriptionResult"></div>

</section>
