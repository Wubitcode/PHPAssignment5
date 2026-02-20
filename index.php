
<?php
// =====================================================
// ROOT INDEX FILE FOR PHPAssignment5
// This is the main dashboard page for SportsPro System
// =====================================================

$base_url = '/PHPAssignment5'; 

// Include common header (navbar, Bootstrap, etc.)
require __DIR__ . '/views/header.php';
?>

<!-- ===================================================== -->
<!-- PAGE HEADER -->
<!-- ===================================================== -->
<div class="text-center mb-5">
    <h1 class="fw-bold">SportsPro Technical Support</h1>
    <p class="lead text-muted">
        Product management and technical support system
    </p>
</div>


<!-- ===================================================== -->
<!-- ADMINISTRATOR SECTION -->
<!-- Links for admin tasks -->
<!-- ===================================================== -->
<div class="card shadow mb-4">
    <div class="card-header bg-primary text-white">
        <h4 class="mb-0">Administrators</h4>
    </div>

    <div class="card-body">
        <div class="list-group list-group-flush">

            <!-- Manage Products -->
            <a href="<?= $base_url ?>/views/admin/project_manager.php"
               class="list-group-item list-group-item-action">
               Manage Products
            </a>

            <!-- Manage Technicians -->
            <a href="<?= $base_url ?>/views/admin/manage_technicians.php"
               class="list-group-item list-group-item-action">
               Manage Technicians
            </a>

            <!-- Manage Customers -->
            <a href="<?= $base_url ?>/views/admin/manage_customers.php"
               class="list-group-item list-group-item-action">
               Manage Customers
            </a>

            <!-- Create Incident -->
            <a href="<?= $base_url ?>/views/incidents/get_customer.php"
            class="list-group-item list-group-item-action">
            Create Incident
           </a>


            <!-- Assign Incident to Technician -->

            <a href="<?= $base_url ?>/views/incidents/assign_incident.php"
               class="list-group-item list-group-item-action">
               Assign Incident
            </a>

            <!-- Display Incidents by Technician -->
            <a href="<?= $base_url ?>/views/incidents/select_technician.php"
               class="list-group-item list-group-item-action">
               Display Incidents 
            </a>

        </div>
    </div>
</div>


<!-- ===================================================== -->
<!-- TECHNICIAN SECTION -->
<!-- Links for technicians -->
<!-- ===================================================== -->
<div class="card shadow mb-4">
    <div class="card-header bg-warning">
        <h4 class="mb-0">Technicians</h4>
    </div>

    <div class="card-body">
        <div class="list-group list-group-flush">

            <!-- Technician can update assigned incidents -->
            <a href="<?= $base_url ?>/views/incidents/index.php"
               class="list-group-item list-group-item-action">
               Update Incident
            </a>

        </div>
    </div>
</div>


<!-- ===================================================== -->
<!-- CUSTOMER SECTION -->
<!-- Links for customers -->
<!-- ===================================================== -->
<div class="card shadow mb-5">
    <div class="card-header bg-success text-white">
        <h4 class="mb-0">Customers</h4>
    </div>

    <div class="card-body">
        <div class="list-group list-group-flush">

            <!-- Customer product registration -->
            <a href="<?= $base_url ?>/views/registrations/register_product.php"
               class="list-group-item list-group-item-action">
               Register Product
            </a>

        </div>
    </div>
</div>


<?php 
// Include  footer
include __DIR__ . '/views/footer.php'; 
?>
