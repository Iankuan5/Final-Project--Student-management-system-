<?php
// Admin-only action for deleting a student and related enrollment records.
session_start();

// Load the database connection.
include '../config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

if ($_SESSION['role'] != 'admin') {
    // Only an admin is allowed to delete students.
    header("Location: ../dashboard.php");
    exit();
}

if (isset($_GET['id'])) {

    // Get the selected student ID from the Delete link.
    $id = $_GET['id'];

    // Delete related enrollments first, then delete the student.
    $db->query("DELETE FROM enrollments WHERE student_id = $id");
    $db->query("DELETE FROM students WHERE id = $id");

    // Return to the student list when deletion is complete.
    header("Location: students.php");
    exit();
}
?>
