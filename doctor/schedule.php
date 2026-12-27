<?php
// Appointments store the doctor's name as text, so match with the session name
$doctorName = $_SESSION['doctorName'] ?? '';

$stmt = $conn->prepare(
    "SELECT patientName, appointmentTime, reason, status
     FROM appointments
     WHERE doctor = ? AND appointmentDate = CURDATE()
     ORDER BY appointmentTime"
);
$stmt->bind_param("s", $doctorName);
$stmt->execute();
$appointments = $stmt->get_result();
?>
<section class="page">

<h2>Today's Schedule</h2>

<table>
    <thead>
        <tr>
            <th>Token</th>
            <th>Patient Name</th>
            <th>Time</th>
            <th>Reason</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $token = 1;

        if($appointments->num_rows > 0) {
            while($row = $appointments->fetch_assoc()) { ?>
                <tr>
                    <td><?php echo $token++; ?></td>
                    <td><?php echo htmlspecialchars($row['patientName']); ?></td>
                    <td><?php echo date('h:i A', strtotime($row['appointmentTime'])); ?></td>
                    <td><?php echo htmlspecialchars($row['reason']); ?></td>
                    <td><?php echo htmlspecialchars($row['status']); ?></td>
                </tr>
            <?php }
        } else { ?>
            <tr>
                <td colspan="5">No appointments for today.</td>
            </tr>
        <?php } ?>
    </tbody>
</table>

<p class="note">Appointments booked from the Patient Portal appear here.</p>

</section>
<?php $stmt->close(); ?>
