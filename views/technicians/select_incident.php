<?php
require __DIR__ . '/../../db/database.php';
include __DIR__ . '/../header.php';

$incidents = $db->query("
    SELECT incidentID, title 
    FROM incidents 
    WHERE dateClosed IS NULL
")->fetchAll(PDO::FETCH_ASSOC);
?>

<h2 class="mb-4">Select Incident to Update</h2>

<form method="GET" action="update_incident.php">

    <select name="incidentID" class="form-select mb-3">
        <?php foreach ($incidents as $incident): ?>
            <option value="<?= $incident['incidentID'] ?>">
                <?= htmlspecialchars($incident['title']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <button class="btn btn-primary">Update Incident</button>
</form>

<?php include __DIR__ . '/../footer.php'; ?>
