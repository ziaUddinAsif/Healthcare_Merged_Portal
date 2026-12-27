<?php
$weekDays = ["Saturday", "Sunday", "Monday", "Tuesday", "Wednesday", "Thursday", "Friday"];

// Load saved availability
$stmt = $conn->prepare("SELECT availableDays, startTime, endTime FROM doctor_availability WHERE doctorId = ?");
$stmt->bind_param("i", $doctorId);
$stmt->execute();
$stmt->bind_result($savedDays, $savedStart, $savedEnd);
$hasSaved = $stmt->fetch();
$stmt->close();

$checkedDays = $hasSaved ? explode(',', $savedDays) : [];
$startTime = $hasSaved ? substr($savedStart, 0, 5) : '';
$endTime = $hasSaved ? substr($savedEnd, 0, 5) : '';
?>
<section class="page">

<h2>Manage Availability</h2>

<form id="availabilityForm" novalidate>

    <div class="form-group">
        <label>Available Days</label>
        <div class="options">
            <?php foreach($weekDays as $day) { ?>
                <label>
                    <input type="checkbox" name="day[]" value="<?php echo $day; ?>"
                    <?php echo in_array($day, $checkedDays) ? 'checked' : ''; ?>>
                    <?php echo $day; ?>
                </label>
            <?php } ?>
        </div>
        <span class="error" id="dayError"></span>
    </div>

    <div class="form-group">
        <label for="startTime">Start Time</label>
        <input type="time" id="startTime" name="startTime"
        value="<?php echo htmlspecialchars($startTime); ?>">
        <span class="error" id="startTimeError"></span>
    </div>

    <div class="form-group">
        <label for="endTime">End Time</label>
        <input type="time" id="endTime" name="endTime"
        value="<?php echo htmlspecialchars($endTime); ?>">
        <span class="error" id="endTimeError"></span>
    </div>

    <button type="submit" name="saveAvailability">
        Save Availability
    </button>

</form>

<p id="availabilityResult" class="result"></p>

<p id="savedAvailability" class="info">
    <?php if($hasSaved) {
        echo "Current availability: " . htmlspecialchars(str_replace(',', ', ', $savedDays)) .
             " | " . htmlspecialchars($startTime) . " - " . htmlspecialchars($endTime);
    } else {
        echo "No availability saved yet.";
    } ?>
</p>

</section>
