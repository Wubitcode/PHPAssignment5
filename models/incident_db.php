<?php
require __DIR__ . '/../db/database.php';

function get_incidents_by_technician($techID) {
    global $db;
    $query = "SELECT * FROM incidents
              WHERE techID = :techID AND dateClosed IS NULL";
    $statement = $db->prepare($query);
    $statement->bindValue(':techID', $techID);
    $statement->execute();
    return $statement->fetchAll();
}

function close_incident($incidentID) {
    global $db;
    $query = "UPDATE incidents
              SET dateClosed = NOW()
              WHERE incidentID = :incidentID";
    $statement = $db->prepare($query);
    $statement->bindValue(':incidentID', $incidentID);
    $statement->execute();
}
?>
