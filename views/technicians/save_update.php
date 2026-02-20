<?php
require __DIR__ . '/../../db/database.php';

$incidentID = $_POST['incidentID'];
$description = $_POST['description'];
$close = $_POST['close'];

if ($close === 'yes') {
    $sql = "UPDATE incidents
            SET description = :d,
                dateClosed = NOW()
            WHERE incidentID = :id";
} else {
    $sql = "UPDATE incidents
            SET description = :d
            WHERE incidentID = :id";
}

$stmt = $db->prepare($sql);
$stmt->execute([
    ':d' => $description,
    ':id' => $incidentID
]);

header("Location: select_incident.php");
exit;
