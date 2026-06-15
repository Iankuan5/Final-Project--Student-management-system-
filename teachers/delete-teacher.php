<?php
// Admin-only action for deleting a teacher record.
session_start();

// Load the database connection.
include '../config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

if ($_SESSION['role'] != 'admin') {
    // Only an admin can delete a teacher.
    header("Location: ../dashboard.php");
    exit();
}

if (isset($_GET['id'])) {

    // Get the selected teacher ID from the Delete link.
    $id = $_GET['id'];

    // DELETE removes the teacher row with this ID.
    $db->query("DELETE FROM teachers WHERE id = $id");

    // Return to the teacher list after deletion.
    header("Location: teachers.php");
    exit();
}
?>
