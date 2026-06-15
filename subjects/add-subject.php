<?php
// Admin-only page for creating a subject and assigning its teacher.
session_start();

// Load the database connection.
include '../config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

if ($_SESSION['role'] != 'admin') {
    // Only an admin can add a subject.
    header("Location: ../dashboard.php");
    exit();
}

// Load teachers for the teacher selection list in the form.
$teachers = $db->query("SELECT * FROM teachers");

// Insert the new subject after the form is submitted.
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Receive the subject information selected in the form.
    $subject_name = $_POST['subject_name'];
    $credit_hours = $_POST['credit_hours'];
    $teacher_id = $_POST['teacher_id'];

    // INSERT creates the subject and saves its assigned teacher ID.
    $sql = "INSERT INTO subjects 
            (subject_name, credit_hours, teacher_id)
            VALUES 
            ('$subject_name', '$credit_hours', '$teacher_id')";

    $db->query($sql);

    // Return to the subject list after saving.
    header("Location: subjects.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Subject</title>
    <!-- Bootstrap styles the form and card. -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5" style="max-width: 600px;">
    <div class="card shadow">
        <div class="card-body">

            <h3 class="mb-4">Add Subject</h3>

            <!-- Collect subject information and select an existing teacher. -->
            <form method="POST">

                <div class="mb-3">
                    <label class="form-label">Subject Name</label>
                    <input type="text" name="subject_name" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Credit Hours</label>
                    <input type="number" name="credit_hours" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Teacher</label>
                    <select name="teacher_id" class="form-select" required>
                        <option value="">Select Teacher</option>

                        <!-- Create one option for every teacher in the database. -->
                        <?php while ($teacher = $teachers->fetch(PDO::FETCH_ASSOC)): ?>
                            <option value="<?php echo $teacher['id']; ?>">
                                <?php echo $teacher['teacher_name']; ?>
                            </option>
                        <?php endwhile; ?>

                    </select>
                </div>

                <!-- Submit the new subject information. -->
                <button type="submit" class="btn btn-success">
                    Save Subject
                </button>

                <a href="subjects.php" class="btn btn-secondary">
                    Back
                </a>

            </form>

        </div>
    </div>
</div>

</body>
</html>
