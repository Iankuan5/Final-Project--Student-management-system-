<?php
// Admin-only page for enrolling a student in a subject.
session_start();

// Load the database connection.
include '../config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

if ($_SESSION['role'] != 'admin') {
    // Only an admin can create enrollment records.
    header("Location: ../dashboard.php");
    exit();
}

// Load students and subjects for the two selection lists.
$students = $db->query("SELECT * FROM students");
$subjects = $db->query("SELECT * FROM subjects");

// Save the enrollment after form submission.
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Receive the selected student, subject, and semester.
    $student_id = $_POST['student_id'];
    $subject_id = $_POST['subject_id'];
    $semester = $_POST['semester'];

    // INSERT connects the selected student to the selected subject.
    $sql = "INSERT INTO enrollments (student_id, subject_id, semester)
            VALUES ('$student_id', '$subject_id', '$semester')";
    $db->query($sql);

    // Return to the enrollment list after saving.
    header("Location: enrollments.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Enrollment</title>
    <!-- Bootstrap styles the form, card, and buttons. -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5" style="max-width: 600px;">
    <div class="card shadow">
        <div class="card-body">

            <h3 class="mb-4">Add Enrollment</h3>

            <!-- Select a student, subject, and semester for the enrollment. -->
            <form method="POST">

                <div class="mb-3">
                    <label class="form-label">Student</label>

                    <select name="student_id" class="form-select" required>
                        <option value="">Select Student</option>

                        <!-- Create one option for every student. -->
                        <?php while ($student = $students->fetch(PDO::FETCH_ASSOC)): ?>
                            <option value="<?php echo $student['id']; ?>">
                                <?php echo $student['name']; ?>
                            </option>
                        <?php endwhile; ?>

                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Subject</label>

                    <select name="subject_id" class="form-select" required>
                        <option value="">Select Subject</option>

                        <!-- Create one option for every subject. -->
                        <?php while ($subject = $subjects->fetch(PDO::FETCH_ASSOC)): ?>
                            <option value="<?php echo $subject['id']; ?>">
                                <?php echo $subject['subject_name']; ?>
                            </option>
                        <?php endwhile; ?>

                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Semester</label>
                    <input type="text" name="semester" class="form-control"
                           value="<?php echo $_POST['semester'] ?? ''; ?>" required>
                </div>

                <!-- Submit the selected enrollment information. -->
                <button type="submit" class="btn btn-success">
                    Save Enrollment
                </button>

                <a href="enrollments.php" class="btn btn-secondary">
                    Back
                </a>

            </form>

        </div>
    </div>
</div>

</body>
</html>
