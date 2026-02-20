<?php
// Include database connection
require __DIR__ . '/../../db/database.php';

// Ensure BASE_URL is defined for form actions
if (!defined('BASE_URL')) {
    define('BASE_URL', '/PHPAssignment5/');
}

// Retrieve incident ID from the query string
$id = $_GET['id'] ?? null;

// Validate that an incident ID was provided
if (!$id) {
    echo "Invalid Incident ID";
    exit();
}

// Prepare SQL query to fetch the incident by ID
$sql = "SELECT * FROM incidents WHERE incidentID = ?";
$stmt = $db->prepare($sql);
$stmt->execute([$id]);
$incident = $stmt->fetch();

// Handle case where no incident is found
if (!$incident) {
    echo "Incident not found";
    exit();
}

// Include shared header layout
include __DIR__ . '/../header.php';
?>

<h2>Edit Incident</h2>

<!-- Form used to update an existing incident -->
<form method="post" action="<?= BASE_URL ?>controllers/incident_controller.php">

    <!-- Specify the update action for the controller -->
    <input type="hidden" name="action" value="update">

    <!-- Pass the incident ID for identification during update -->
    <input type="hidden" name="incidentID" value="<?= $incident['incidentID'] ?>">

    <!-- Incident title input -->
    <div class="mb-3">
        <label class="form-label">Title</label>
        <input type="text"
               name="title"
               class="form-control"
               value="<?= htmlspecialchars($incident['title']) ?>"
               required>
    </div>

    <!-- Incident description input -->
    <div class="mb-3">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control" rows="4" required><?= htmlspecialchars($incident['description']) ?></textarea>
    </div>

    <!-- Submit button to save changes -->
    <button class="btn btn-primary mt-3">Update</button>
</form>

<?php
// Include shared footer layout
include __DIR__ . '/../footer.php';
?>