<?php
// Admin-only action for deleting a subject and its enrollment records.
session_start();

// Load the database connection.
include '../config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

if ($_SESSION['role'] != 'admin') {
    // Only an admin can delete subjects.
    header("Location: ../dashboard.php");
    exit();
}

if (isset($_GET['id'])) {

    // Get the selected subject ID from the Delete link.
    $id = $_GET['id'];

    // Delete related enrollments first, then delete the subject.
    $db->query("DELETE FROM enrollments WHERE subject_id = $id");
    $db->query("DELETE FROM subjects WHERE id = $id");

    // Return to the subject list after deletion.
    header("Location: subjects.php");
    exit();
}
?>
