<?php
// Admin-only page for creating a new student record.
session_start();

// Load the database connection from the parent folder.
include '../config.php';

// First check login, then check that the user is an admin.
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

if ($_SESSION['role'] != 'admin') {
    // Only an admin is allowed to add student records.
    header("Location: ../dashboard.php");
    exit();
}

// Process the form only when the Save Student button is submitted.
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Receive each value entered in the HTML form.
    $student_id = $_POST['student_id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $gender = $_POST['gender'];

    // INSERT creates one new row in the students table.
    $sql = "INSERT INTO students 
            (student_id, name, email, phone, gender)
            VALUES 
            ('$student_id', '$name', '$email', '$phone', '$gender')";

    $db->query($sql);

    // Return to the student list after saving.
    header("Location: students.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
    <!-- Bootstrap styles the card, form fields, spacing, and buttons. -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5" style="max-width: 600px;">

    <div class="card shadow">
        <div class="card-body">

            <h3 class="mb-4">Add Student</h3>

            <!-- The form sends the entered student details back to this page. -->
            <form method="POST">

                <div class="mb-3">
                    <label class="form-label">Student ID</label>
                    <input type="text" name="student_id" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Name</label>
                    <input type="text" name="name" class="form-control" required>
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
                    <label class="form-label">Gender</label>

                    <select name="gender" class="form-select" required>
                        <option value="">Select Gender</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                    </select>
                </div>

                <!-- This button submits the form using the POST method. -->
                <button type="submit" class="btn btn-success">
                    Save Student
                </button>

                <a href="students.php" class="btn btn-secondary">
                    Back
                </a>

            </form>

        </div>
    </div>

</div>

</body>
</html>
