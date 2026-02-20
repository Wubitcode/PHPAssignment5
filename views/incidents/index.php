<?php
// index.php for incidents
// Display all incidents along with associated customers, products, and assigned technicians

// Include database connection
require __DIR__ . '/../../db/database.php';

// SQL query to fetch all incidents with related customer, product, and technician data
$sql = "SELECT i.incidentID, i.title, i.description, i.dateOpened, i.dateClosed,
        c.firstName AS custFirst, c.lastName AS custLast,
        t.firstName AS techFirst, t.lastName AS techLast,
        p.name AS productName
        FROM incidents i
        JOIN customers c ON i.customerID = c.customerID
        JOIN products p ON i.productCode = p.productCode
        LEFT JOIN technicians t ON i.techID = t.techID
        ORDER BY i.dateOpened DESC";

// Execute query and fetch all incidents as associative arrays
$incidents = $db->query($sql)->fetchAll(PDO::FETCH_ASSOC);

// Include shared header layout
include __DIR__ . '/../header.php';
?>

<h2 class="mb-3">Incidents List</h2>

<!-- Table to display incidents -->
<table class="table table-striped table-bordered">
    <thead class="table-dark">
        <tr>
            <th>Title</th>
            <th>Customer</th>
            <th>Product</th>
            <th>Technician</th>
            <th>Date Opened</th>
            <th>Date Closed</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <!-- Check if there are any incidents to display -->
        <?php if ($incidents): ?>
            <?php foreach ($incidents as $incident): ?>
                <tr>
                    <!-- Incident title -->
                    <td><?= htmlspecialchars($incident['title']) ?></td>

                    <!-- Customer full name -->
                    <td><?= htmlspecialchars($incident['custFirst'] . ' ' . $incident['custLast']) ?></td>

                    <!-- Product name -->
                    <td><?= htmlspecialchars($incident['productName']) ?></td>

                    <!-- Technician full name, or dash if unassigned -->
                    <td><?= $incident['techFirst'] ? htmlspecialchars($incident['techFirst'] . ' ' . $incident['techLast']) : '-' ?></td>

                    <!-- Date the incident was opened -->
                    <td><?=  htmlspecialchars($incident['dateOpened']) ?></td>

                    <!-- Date the incident was closed, or dash if still open -->
                    <td><?=  htmlspecialchars($incident['dateClosed'] ?: '-' )?></td>

                    <!-- Action buttons for editing or deleting the incident -->
                    <td>
                        <!-- Link to edit the incident -->
                        <a href="/PHPAssignment5/controllers/incident_controller.php?action=editForm&id=<?= $incident['incidentID'] ?>" 
                          class="btn btn-primary btn-sm">Edit</a>

                        <!-- Link to delete the incident with a confirmation popup -->
                        <a href="/PHPAssignment5/controllers/incident_controller.php?action=delete&id=<?= $incident['incidentID'] ?>" 
   class="btn btn-danger btn-sm"
   onclick="return confirm('Delete this incident?')">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <!-- Display message if no incidents are found -->
            <tr>
                <td colspan="7" class="text-center">No incidents found.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

<?php
// Include shared footer layout
include __DIR__ . '/../footer.php';
?>