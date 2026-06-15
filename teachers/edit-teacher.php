<?php
// Admin-only page for editing a selected teacher.
session_start();

// Load the database connection.
include '../config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

if ($_SESSION['role'] != 'admin') {
    // Only an admin can edit teacher information.
    header("Location: ../dashboard.php");
    exit();
}

// Read the selected teacher ID from the URL.
$id = $_GET['id'];

// Load the teacher's current details for the form.
$teacher = $db->query("SELECT * FROM teachers WHERE id = $id")->fetch();

// Save the changed teacher information after form submission.
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Receive the updated values from the form.
    $teacher_name = $_POST['teacher_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $department = $_POST['department'];

    // UPDATE changes the selected teacher record.
    $sql = "UPDATE teachers
            SET teacher_name = '$teacher_name',
                email = '$email',
                phone = '$phone',
                department = '$department'
            WHERE id = $id";

    $db->query($sql);

    // Return to the teacher list after updating.
    header("Location: teachers.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Teacher</title>
    <!-- Bootstrap provides the page styling. -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5" style="max-width: 600px;">
    <div class="card shadow">
        <div class="card-body">

            <h3 class="mb-4">Edit Teacher</h3>

            <!-- Show current values so the admin only changes what is needed. -->
            <form method="POST">

                <div class="mb-3">
                    <label class="form-label">Teacher Name</label>
                    <input type="text" name="teacher_name" class="form-control"
                           value="<?php echo $teacher['teacher_name']; ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control"
                           value="<?php echo $teacher['email']; ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">Phone</label>
                    <input type="text" name="phone" class="form-control"
                           value="<?php echo $teacher['phone']; ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">Department</label>
                    <input type="text" name="department" class="form-control"
                           value="<?php echo $teacher['department']; ?>">
                </div>

                <!-- Submit the updated teacher information. -->
                <button type="submit" class="btn btn-warning">
                    Update Teacher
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
