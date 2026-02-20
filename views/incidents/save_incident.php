<?php
// Include database connection
require __DIR__ . '/../../db/database.php';

// Retrieve and sanitize form inputs
$customerID = filter_input(INPUT_POST, 'customerID', FILTER_VALIDATE_INT);
$productCode = $_POST['productCode'] ?? '';
$title = trim($_POST['title'] ?? '');
$description = trim($_POST['description'] ?? '');

// Validate required fields
if (!$customerID || !$productCode || !$title || !$description) {
    // Stop execution and display error (could also redirect to form with error)
    echo "All fields are required.";
    exit;
}

// Insert new incident into the database
$stmt = $db->prepare("
    INSERT INTO incidents (customerID, productCode, title, description, dateOpened, status)
    VALUES (?, ?, ?, ?, NOW(), 'Open')
");
$stmt->execute([$customerID, $productCode, $title, $description]);

// Redirect to success page (no output before this)
header("Location: success.php");
exit();
?>