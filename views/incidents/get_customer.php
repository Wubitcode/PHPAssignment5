<?php
// Include database connection
require __DIR__ . '/../../db/database.php';

// Include shared header layout
include __DIR__ . '/../header.php';

// Initialize error message variable
$error = '';

// Check if the form was submitted via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Retrieve and trim the email input from the form
    $email = trim($_POST['email']);

    // Validate that email is not empty
    if ($email === '') {
        $error = 'Email is required.';
    } else {
        // Prepare SQL statement to find customer by email
        $stmt = $db->prepare(
            "SELECT customerID, firstName, lastName 
             FROM customers 
             WHERE email = ?"
        );
        
        // Execute query with the provided email
        $stmt->execute([$email]);
        
        // Fetch customer record as associative array
        $customer = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($customer) {
            // Redirect to create incident page for the found customer
            header("Location: create_incident.php?customerID=" . $customer['customerID']);
            exit;
        } else {
            // Set error message if no customer is found
            $error = 'Customer not found.';
        }
    }
}
?>

<h2>Get Customer</h2>

<!-- Instruction message -->
<p>You must enter the customer’s email address.</p>

<!-- Display error message if validation failed or customer not found -->
<?php if ($error): ?>
<div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<!-- Form to enter customer email -->
<form method="post" class="row g-3">
    <div class="col-md-6">
        <input type="email" name="email" class="form-control" placeholder="Email address">
    </div>
    <div class="col-md-3">
        <button class="btn btn-primary">Get Customer</button>
    </div>
</form>

<?php
// Include shared footer layout
include __DIR__ . '/../footer.php';
?>