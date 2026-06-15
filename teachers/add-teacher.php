<?php
// Admin-only page for adding a teacher to the system.
session_start();

// Load the database connection.
include '../config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

if ($_SESSION['role'] != 'admin') {
    // Only an admin can create teacher records.
    header("Location: ../dashboard.php");
    exit();
}

// Save the submitted teacher form in the database.
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Receive the values entered in the teacher form.
    $teacher_name = $_POST['teacher_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $department = $_POST['department'];

    // INSERT adds the new teacher to the teachers table.
    $sql = "INSERT INTO teachers 
            (teacher_name, email, phone, department)
            VALUES 
            ('$teacher_name', '$email', '$phone', '$department')";

    $db->query($sql);

    // Return to the teacher list after saving.
    header("Location: teachers.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Teacher</title>
    <!-- Bootstrap styles the form, card, and buttons. -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5" style="max-width: 600px;">
    <div class="card shadow">
        <div class="card-body">

            <h3 class="mb-4">Add Teacher</h3>

            <!-- Collect the new teacher's basic information. -->
            <form method="POST">

                <div class="mb-3">
                    <label class="form-label">Teacher Name</label>
                    <input type="text" name="teacher_name" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Phone</label>
                    <input type="text" name="phone" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Department</label>
                    <input type="text" name="department" class="form-control">
                </div>

                <!-- Submit the teacher information to this page. -->
                <button type="submit" class="btn btn-success">
                    Save Teacher
                </button>

                <a href="teachers.php" class="btn btn-secondary">
                    Back
                </a>

            </form>

        </div>
    </div>
</div>

</body>
</html>
