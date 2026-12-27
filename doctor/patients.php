<?php
// Patient list with the date of their latest visit
$sql = "SELECT p.id, p.patientName, p.patientAge,
               (SELECT MAX(a.appointmentDate)
                FROM appointments a
                WHERE a.patientName = p.patientName) AS lastVisit
        FROM patients p
        ORDER BY p.patientName";

$patients = $conn->query($sql);
?>
<section class="page">

<h2>Patient History</h2>

<div class="form-group">
    <label for="patientSearch">Search Patient</label>
    <input type="text" id="patientSearch" placeholder="Enter patient name">
</div>

<table>
    <thead>
        <tr>
            <th>Patient Name</th>
            <th>Age</th>
            <th>Previous Visit</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody id="patientList">
        <?php if($patients->num_rows > 0) {
            while($row = $patients->fetch_assoc()) { ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['patientName']); ?></td>
                    <td><?php echo (int) $row['patientAge']; ?></td>
                    <td><?php echo htmlspecialchars($row['lastVisit'] ?? 'No visit yet'); ?></td>
                    <td>
                        <button type="button" class="small-btn"
                        onclick="viewHistory(<?php echo (int) $row['id']; ?>)">
                            View History
                        </button>
                    </td>
                </tr>
            <?php }
        } else { ?>
            <tr>
                <td colspan="4">No patients found.</td>
            </tr>
        <?php } ?>
    </tbody>
</table>

<div id="historyResult" class="info">Select a patient to view their previous medical history.</div>

</section>
