<?php
// Include database connection file
require __DIR__ . '/../../db/database.php';

// Fetch all incidents that have not yet been assigned to a technician
$incidents = $db->query(
    "SELECT * FROM incidents WHERE techID IS NULL"
)->fetchAll();

// Fetch all technicians from the database
$techs = $db->query(
    "SELECT * FROM technicians"
)->fetchAll();

// Include the common header layout
include __DIR__ . '/../header.php';
?>

<h2>Assign Incident</h2>

<!-- Form used to assign a technician to an incident -->
<form method="post" action="../../controllers/incident_controller.php">
    
    <!-- Hidden field to indicate the controller action -->
    <input type="hidden" name="action" value="assign">

    <!-- Incident selection dropdown -->
    <label>Incident:</label>
    <select name="incidentID" class="form-select mb-3">
        <?php foreach ($incidents as $i): ?>
            <!-- Each option represents an unassigned incident -->
            <option value="<?= $i['incidentID'] ?>">
                <?= $i['title'] ?>
            </option>
        <?php endforeach; ?>
    </select>

    <!-- Technician selection dropdown -->
    <label>Technician:</label>
    <select name="techID" class="form-select mb-3">
        <?php foreach ($techs as $t): ?>
            <!-- Each option represents a technician -->
            <option value="<?= $t['techID'] ?>">
                <?= $t['firstName'] . ' ' . $t['lastName'] ?>
            </option>
        <?php endforeach; ?>
    </select>

    <!-- Submit button to assign the selected technician -->
    <button class="btn btn-primary">Assign</button>
</form>

<?php
// Include the common footer layout
include __DIR__ . '/../footer.php';
?>