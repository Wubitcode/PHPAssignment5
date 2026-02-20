<?php
// Include database connection
require __DIR__ . '/../db/database.php';

// Define the base URL for your project
define('BASE_URL', '/PHPAssignment5/');


// Determine the requested action from GET or POST; default to 'list'
$action = $_GET['action'] ?? $_POST['action'] ?? 'list';


/* =========================
   LIST INCIDENTS
   Fetch all incidents with customer and product info
========================= */
if ($action == 'list') {

    $stmt = $db->query("
        SELECT i.*, c.firstName, c.lastName, p.name AS productName
        FROM incidents i
        LEFT JOIN customers c ON i.customerID = c.customerID
        LEFT JOIN products p ON i.productCode = p.productCode
        ORDER BY i.incidentID DESC
    ");

    $incidents = $stmt->fetchAll();

    // Load the incidents list view
    include __DIR__ . '/../views/incidents/index.php';
    exit();
}


/* =========================
   SHOW ASSIGN PAGE
   Display form to assign a technician to an unassigned incident
========================= */
if ($action == 'assignForm') {

    // Fetch incidents that have not been assigned to a technician
    $incidents = $db->query("SELECT * FROM incidents WHERE techID IS NULL")->fetchAll();

    // Fetch all technicians
    $techs = $db->query("SELECT * FROM technicians")->fetchAll();

    // Load the assign incident view
    include __DIR__ . '/../views/incidents/assign_incident.php';
    exit();
}


/* =========================
   ASSIGN INCIDENT
   Update the selected incident with the chosen technician
========================= */
if ($action == 'assign') {

    $incidentID = $_POST['incidentID'];
    $techID     = $_POST['techID'];

    $stmt = $db->prepare("
        UPDATE incidents
        SET techID = ?
        WHERE incidentID = ?
    ");
    $stmt->execute([$techID, $incidentID]);

    /// Redirect using absolute path
    header("Location: " . BASE_URL . "controllers/incident_controller.php?action=list");
    exit();
}


/* =========================
   SHOW EDIT FORM
   Display form to edit an existing incident
========================= */
if ($action == 'editForm') {

    // Get and validate incident ID
    $incidentID = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

    if (!$incidentID) {
        echo "Invalid ID";
        exit();
    }

    // Fetch the incident data
    $stmt = $db->prepare("SELECT * FROM incidents WHERE incidentID=?");
    $stmt->execute([$incidentID]);
    $incident = $stmt->fetch();

    // Load the edit incident view
    include __DIR__ . '/../views/incidents/edit_incident.php';
    exit();
}


/* =========================
   UPDATE INCIDENT
   Save changes to an incident after editing
========================= */
if ($action == 'update') {

    $id = $_POST['incidentID'];
    $title = $_POST['title'];
    $description = $_POST['description'];
    $techID = $_POST['techID'] ?? null;
    $dateClosed = $_POST['dateClosed'] ?? null;

    $stmt = $db->prepare("
        UPDATE incidents
        SET title=?, description=?, techID=?, dateClosed=?
        WHERE incidentID=?
    ");

    $stmt->execute([$title, $description, $techID, $dateClosed, $id]);

   // Redirect using absolute path
    header("Location: " . BASE_URL . "controllers/incident_controller.php?action=list");
    exit();
}



/* =========================
   DELETE INCIDENT
   Remove an incident from the database
========================= */
if ($action == 'delete') {

    $incidentID = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

    if (!$incidentID) {
        echo "Invalid Incident ID";
        exit();
    }

    $stmt = $db->prepare("DELETE FROM incidents WHERE incidentID = ?");
    $stmt->execute([$incidentID]);

    // Redirect back to incident list
    header("Location: /PHPAssignment5/controllers/incident_controller.php?action=list");
    exit();
}



/* =========================
   BY TECHNICIAN
   Display all incidents assigned to a specific technician
========================= */
if ($action == 'byTech') {

    $techID = $_GET['techID'];

    $stmt = $db->prepare("SELECT * FROM incidents WHERE techID=?");
    $stmt->execute([$techID]);
    $incidents = $stmt->fetchAll();

    // Load the incidents list view filtered by technician
    include __DIR__ . '/../views/incidents/index.php';
    exit();
}
?>