<?php
// Include database connection
require __DIR__ . '/../../db/database.php';

// Fetch all technicians from the database
$techs = $db->query("SELECT * FROM technicians")->fetchAll();

// Include shared header layout
include __DIR__ . '/../header.php';
?>

<h2>Select Technician</h2>

<!-- Form to filter incidents by technician -->
<form method="get" action="../../controllers/incident_controller.php">
    
    <!-- Hidden field specifying controller action -->
    <input type="hidden" name="action" value="byTech">

    <!-- Dropdown to select a technician -->
    <select name="techID" class="form-select mb-3">
        <?php foreach ($techs as $t): ?>
            <!-- Each option shows technician's full name -->
            <option value="<?= $t['techID'] ?>">
                <?= $t['firstName'].' '.$t['lastName'] ?>
            </option>
        <?php endforeach; ?>
    </select>

    <!-- Submit button to display incidents for selected technician -->
    <button class="btn btn-primary">Show Incidents</button>
</form>

<?php
// Include shared footer layout
include __DIR__ . '/../footer.php';
?>