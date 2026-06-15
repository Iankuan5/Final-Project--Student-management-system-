<?php
// Admin-only page for changing a subject and its assigned teacher.
session_start();

// Load the database connection.
include '../config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

if ($_SESSION['role'] != 'admin') {
    // Only an admin can edit subjects.
    header("Location: ../dashboard.php");
    exit();
}

// Get the selected subject ID from the URL.
$id = $_GET['id'];

// Load current subject information for the edit form.
$subject = $db->query("SELECT * FROM subjects WHERE id = $id")->fetch();

// Load all teachers so a different teacher can be selected.
$teachers = $db->query("SELECT * FROM teachers");

// Update the selected subject after form submission.
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Receive the changed subject information.
    $subject_name = $_POST['subject_name'];
    $credit_hours = $_POST['credit_hours'];
    $teacher_id = $_POST['teacher_id'];

    // UPDATE changes the selected subject row.
    $sql = "UPDATE subjects
            SET subject_name = '$subject_name',
                credit_hours = '$credit_hours',
                teacher_id = '$teacher_id'
            WHERE id = $id";

    $db->query($sql);

    // Return to the subject list after updating.
    header("Location: subjects.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Subject</title>
    <!-- Bootstrap provides the form and card design. -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5" style="max-width: 600px;">
    <div class="card shadow">
        <div class="card-body">

            <h3 class="mb-4">Edit Subject</h3>

            <!-- Current subject values are displayed as the form defaults. -->
            <form method="POST">

                <div class="mb-3">
                    <label class="form-label">Subject Name</label>
                    <input type="text" name="subject_name" class="form-control"
                           value="<?php echo $subject['subject_name']; ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Credit Hours</label>
                    <input type="number" name="credit_hours" class="form-control"
                           value="<?php echo $subject['credit_hours']; ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Teacher</label>
                    <select name="teacher_id" class="form-select" required>
                        <option value="">Select Teacher</option>

                        <!-- Display every teacher and select the current teacher. -->
                        <?php while ($teacher = $teachers->fetch(PDO::FETCH_ASSOC)): ?>
                            <option value="<?php echo $teacher['id']; ?>"
                                <?php if ($teacher['id'] == $subject['teacher_id']) echo 'selected'; ?>>
                                <?php echo $teacher['teacher_name']; ?>
                            </option>
                        <?php endwhile; ?>

                    </select>
                </div>

                <!-- Submit the changed subject information. -->
                <button type="submit" class="btn btn-warning">
                    Update Subject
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
