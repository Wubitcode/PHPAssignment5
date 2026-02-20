<?php
// update_incident.php
require __DIR__ . '/../../db/database.php'; // database connection
// Include header
include __DIR__ . '/../header.php';


// Get incidentID from URL
$incidentID = filter_input(INPUT_GET, 'incidentID', FILTER_VALIDATE_INT);
if (!$incidentID) {
    echo "Invalid Incident ID";
    exit();
}

// Fetch incident details
$stmt = $db->prepare("SELECT * FROM incidents WHERE incidentID = ?");
$stmt->execute([$incidentID]);
$incident = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$incident) {
    echo "Incident not found.";
    exit();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $status = trim($_POST['status']);

    // Simple validation
    if ($title && $description && $status) {
        $updateStmt = $db->prepare("UPDATE incidents SET title = ?, description = ?, status = ? WHERE incidentID = ?");
        $updateStmt->execute([$title, $description, $status, $incidentID]);
        header("Location: incident_controller.php?action=list");
        exit();
    } else {
        $error = "All fields are required.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update Incident</title>
    <link rel="stylesheet" href="../../css/style.css"> <!-- optional -->
</head>
<body>
    <h2>Update Incident #<?php echo htmlspecialchars($incidentID); ?></h2>

    <?php if (!empty($error)) : ?>
        <p style="color:red;"><?php echo $error; ?></p>
    <?php endif; ?>

    <form method="post" action="">
        <label>Title:</label><br>
        <input type="text" name="title" value="<?php echo htmlspecialchars($incident['title']); ?>" required><br><br>

        <label>Description:</label><br>
        <textarea name="description" required><?php echo htmlspecialchars($incident['description']); ?></textarea><br><br>

        <label>Status:</label><br>
        <select name="status" required>
            <option value="Open" <?php if($incident['status'] == 'Open') echo 'selected'; ?>>Open</option>
            <option value="In Progress" <?php if($incident['status'] == 'In Progress') echo 'selected'; ?>>In Progress</option>
            <option value="Closed" <?php if($incident['status'] == 'Closed') echo 'selected'; ?>>Closed</option>
        </select><br><br>

        <input type="submit" value="Update Incident">
    </form>

    <p><a href="incident_controller.php?action=list">Back to List</a></p>
</body>
</html>
<?php include __DIR__ . '/../footer.php'; ?>
