# PHPAssignment5

# Assignment Goal
This project is a web-based technical support system developed using PHP, MySQL, HTML, and Bootstrap.
It is based on the SportsPro case study and focuses on incident management, customer product registration, and technician assignment.

The system allows administrators to manage customers, products, and technicians, while ensuring that incidents are created only for customers who have registered products.

This assignment demonstrates the use of MVC architecture, database relationships, and secure form handling.

##  Incident Workflow

1 Create Incident by Email
Get Customer by Email
Customer enters email.

System checks if customer exists in database.

Customer is selected using email address.

System loads only products registered to that customer.

Incident is created with:

Customer first name and lastname

Product

Title

Description

Date Opened

This prevents invalid or fake incidents.

2 Assign Technician to Incident

Administrator selects an open incident.

Technician is assigned using dropdown.

Incident is updated with technician ID.

3 Edit, Update, and Delete Incidents

Administrator can update incident details.

Incidents can be deleted if needed.

Changes are saved using PDO prepared statements.

4 Display Incidents by Technician

Select technician.

System shows all assigned incidents.

Helps technicians manage their work.

📌 System Workflow

Process:

Customer → Register Product → Create Incident → Assign Technician → Update / Close Incident
📌 Technologies Used

PHP – Server-side programming

MySQL – Database management

PDO – Secure database connection

Bootstrap – UI design

MVC Structure – Controllers, Models, Views
📌 Learning Outcomes

This assignment helped me practice:

MVC programming structure

PHP form validation

MySQL database joins

Incident management logic

Real-world technical support system design