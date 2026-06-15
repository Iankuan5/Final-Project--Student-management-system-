<?php
// Admin-only page for updating an existing student record.
session_start();

// Load the shared database connection.
include '../config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

if ($_SESSION['role'] != 'admin') {
    // Only an admin is allowed to edit a student.
    header("Location: ../dashboard.php");
    exit();
}

// Get the selected student's database ID from the URL.
$id = $_GET['id'];

// Get the current data so it can be shown inside the edit form.
$student = $db->query("SELECT * FROM students WHERE id = $id")->fetch();

// Update the database after the admin submits the edited form.
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Receive the new values entered by the admin.
    $student_id = $_POST['student_id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $gender = $_POST['gender'];

    // UPDATE changes the row that matches the selected ID.
    $sql = "UPDATE students 
            SET student_id = '$student_id',
                name = '$name',
                email = '$email',
                phone = '$phone',
                gender = '$gender'
            WHERE id = $id";

    $db->query($sql);

    // Return to the student list after updating.
    header("Location: students.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
    <!-- Bootstrap provides the form and card design. -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5" style="max-width: 600px;">
    <div class="card shadow">
        <div class="card-body">

            <h3 class="mb-4">Edit Student</h3>

            <!-- Existing values are placed in the form to make editing easier. -->
            <form method="POST">

                <div class="mb-3">
                    <label class="form-label">Student ID</label>
                    <input type="text" name="student_id" class="form-control"
                           value="<?php echo $student['student_id']; ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Name</label>
                    <input type="text" name="name" class="form-control"
                           value="<?php echo $student['name']; ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control"
                           value="<?php echo $student['email']; ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">Phone</label>
                    <input type="text" name="phone" class="form-control"
                           value="<?php echo $student['phone']; ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">Gender</label>
                    <select name="gender" class="form-select" required>
                        <option value="Male" <?php if ($student['gender'] == 'Male') echo 'selected'; ?>>
                            Male
                        </option>
                        <option value="Female" <?php if ($student['gender'] == 'Female') echo 'selected'; ?>>
                            Female
                        </option>
                    </select>
                </div>

                <!-- Submit the changed values to the PHP code above. -->
                <button type="submit" class="btn btn-warning">
                    Update Student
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
