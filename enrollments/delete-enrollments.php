<?php
// Admin-only action for removing one enrollment.
session_start();

// Load the database connection.
include '../config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

if ($_SESSION['role'] != 'admin') {
    // Only an admin can delete an enrollment.
    header("Location: ../dashboard.php");
    exit();
}

if (isset($_GET['id'])) {

    // Get the selected enrollment ID from the Delete link.
    $id = $_GET['id'];

    // DELETE removes the enrollment with the selected ID.
    $db->query("DELETE FROM enrollments WHERE id = $id");

    // Return to the enrollment list after deletion.
    header("Location: enrollments.php");
    exit();
}
?>
