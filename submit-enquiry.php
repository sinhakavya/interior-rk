<?php
/* =============================================
   RK Interiors - Submit Enquiry Handler
   This file processes the contact form submissions
   ============================================= */

// Include database configuration
require_once 'admin/config/db.php';

// Enable error reporting for debugging (remove in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: contact.php');
    exit;
}

// Get and sanitize form data
$name = trim($_POST['name'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$email = trim($_POST['email'] ?? '');
$project_type = trim($_POST['project_type'] ?? '');
$budget = trim($_POST['budget'] ?? '');
$services = trim($_POST['services'] ?? '');
$message = trim($_POST['message'] ?? '');

// Validate required fields
if (empty($name) || empty($phone)) {
    // Redirect back with error
    header('Location: contact.php?error=Please fill in all required fields');
    exit;
}

try {
    // Get database connection
    $db = Database::getInstance()->getConnection();
    
    // Prepare SQL statement
    $stmt = $db->prepare("
        INSERT INTO enquiries (name, phone, email, project_type, budget, services, message, status, created_at) 
        VALUES (?, ?, ?, ?, ?, ?, ?, 'new', NOW())
    ");
    
    // Bind parameters
    $stmt->bind_param('sssssss', $name, $phone, $email, $project_type, $budget, $services, $message);
    
    // Execute query
    if ($stmt->execute()) {
        // Success - redirect with success message
        header('Location: contact.php?success=Thank you! We will contact you soon.');
    } else {
        // Database error
        header('Location: contact.php?error=Unable to submit. Please try again later.');
    }
    
    $stmt->close();
    
} catch (Exception $e) {
    // Log error and show user-friendly message
    error_log("Enquiry submission error: " . $e->getMessage());
    header('Location: contact.php?error=Something went wrong. Please try again.');
}
?>