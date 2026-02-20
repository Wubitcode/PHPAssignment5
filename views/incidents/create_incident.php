<?php
// Include database connection
require __DIR__ . '/../../db/database.php';

// Include shared header layout
include __DIR__ . '/../header.php';

// Get the customerID from GET or POST (depending on navigation)
$customerID = $_GET['customerID'] ?? $_POST['customerID'] ?? null;

// Flag to track if incident creation was successful
$success = false;

// Validate that a customer was selected
if (!$customerID) {
    // Display error message and exit if no customer is selected
    echo '<div class="alert alert-danger">Customer not selected.</div>';
    include __DIR__ . '/../footer.php';
    exit;
}

/* Fetch customer details */
$stmt = $db->prepare(
    "SELECT firstName, lastName 
     FROM customers 
     WHERE customerID = ?"
);
$stmt->execute([$customerID]);
$customer = $stmt->fetch(PDO::FETCH_ASSOC);

/* Fetch all products registered to this customer
   This ensures the user can only create incidents for products the customer owns */
$stmt = $db->prepare(
    "SELECT p.productCode, p.name
     FROM products p
     JOIN registrations r ON p.productCode = r.productCode
     WHERE r.customerID = ?"
);
$stmt->execute([$customerID]);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

/* Handle form submission to create a new incident */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['title'])) {
    $productCode = $_POST['productCode'];
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);

    // Validate required fields
    if ($productCode && $title && $description) {
        // Insert new incident into the database
        $stmt = $db->prepare(
            "INSERT INTO incidents
             (customerID, productCode, title, description, dateOpened)
             VALUES (?, ?, ?, ?, NOW())"
        );
        $stmt->execute([
            $customerID,
            $productCode,
            $title,
            $description
        ]);
        // Mark success to show confirmation message
        $success = true;
    }
}
?>

<h2>Create Incident</h2>

<?php if ($success): ?>
    <!-- Display success message after incident creation -->
    <div class="alert alert-success">
        This incident was added to our database.
    </div>

<?php else: ?>
    <!-- Display customer information -->
    <p><strong>Customer:</strong>
        <?= htmlspecialchars($customer['firstName'] . ' ' . $customer['lastName']) ?>
    </p>

    <!-- Incident creation form -->
    <form method="post" class="col-md-8">
        <!-- Hidden field to preserve customerID -->
        <input type="hidden" name="customerID" value="<?= $customerID ?>">

        <!-- Product selection dropdown -->
        <div class="mb-3">
            <label class="form-label">Product</label>
            <select name="productCode" class="form-select" required>
                <option value="">-- Select a product --</option>

                <?php foreach ($products as $product): ?>
                    <option value="<?= htmlspecialchars($product['productCode']) ?>">
                        <?= htmlspecialchars($product['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <!-- Incident title input -->
        <div class="mb-3">
            <label class="form-label">Title</label>
            <input name="title" class="form-control" required>
        </div>

        <!-- Incident description input -->
        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="4" required></textarea>
        </div>

        <!-- Submit button -->
        <button class="btn btn-primary">Create Incident</button>
    </form>

<?php endif; ?>

<?php
// Include shared footer layout
include __DIR__ . '/../footer.php';
?>