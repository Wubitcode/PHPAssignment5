<?php
// views/incidents/delete_incident.php

// Ensure the incident data exists before rendering the page
if (!isset($incident)) {
    // Display error message if incident is not found
    echo "Incident not found.";
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <!-- Page title displayed in the browser tab -->
    <title>Delete Incident</title>
</head>
<body>

    <!-- Display the incident ID for confirmation -->
    <h2>
        Delete Incident #<?php echo htmlspecialchars($incident['incidentID']); ?>
    </h2>

    <!-- Warning message asking the user to confirm deletion -->
    <p>Are you sure you want to delete this incident?</p>

    <!-- Display incident title safely to prevent XSS -->
    <p>
        <strong>Title:</strong>
        <?php echo htmlspecialchars($incident['title']); ?>
    </p>

    <!-- Display incident description safely to prevent XSS -->
    <p>
        <strong>Description:</strong>
        <?php echo htmlspecialchars($incident['description']); ?>
    </p>

    <!-- Form to confirm deletion -->
    <form action="incident_controller.php" method="get">
        
        <!-- Specify the delete action for the controller -->
        <input type="hidden" name="action" value="delete">

        <!-- Pass the incident ID to identify which record to delete -->
        <input type="hidden" name="id" value="<?php echo $incident['incidentID']; ?>">

        <!-- Submit button to confirm deletion -->
        <button type="submit">Yes, Delete</button>

        <!-- Link to cancel deletion and return to incident list -->
        <a href="incident_controller.php?action=list">Cancel</a>
    </form>

</body>
</html>