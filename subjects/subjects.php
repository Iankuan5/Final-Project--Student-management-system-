<?php
// This page lists subjects and their assigned teachers.
session_start();

// Load the database connection from the parent folder.
include '../config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

// Get optional search text and the current user's role. (!!!!!!SEARCHHHHH FUNCTIONNNNNNNNN) 1. Receive the search text 
$search = trim($_GET['search'] ?? ''); // It receives text through GET and adds a LIKE condition to the SQL query.
$role = $_SESSION['role'];

// LEFT JOIN includes subjects even when no teacher or student is assigned. (It allows subjects to appear even if they currently have no teacher or enrolled students.)
$sql = "SELECT subjects.*,
               teachers.teacher_name,
               COUNT(DISTINCT enrollments.student_id) AS total_students   -- It counts unique students and prevents the same student from being counted twice.
        FROM subjects
        LEFT JOIN teachers ON subjects.teacher_id = teachers.id
        LEFT JOIN enrollments ON enrollments.subject_id = subjects.id";

if ($role === 'student') {
    // A student sees only subjects in which they are enrolled.
    $studentId = $_SESSION['student_id'];

    // EXISTS checks whether this student has an enrollment for the subject.
    $sql .= " WHERE EXISTS (
                  SELECT 1
                  FROM enrollments AS student_enrollment
                  WHERE student_enrollment.subject_id = subjects.id
                  AND student_enrollment.student_id = $studentId
              )";
} elseif ($role === 'teacher') {
    // A teacher sees only subjects assigned to them.
    $teacherId = $_SESSION['teacher_id'];
    $sql .= " WHERE subjects.teacher_id = $teacherId";
} else {
    // An admin sees every subject.
    $sql .= " WHERE 1 = 1";
}

if ($search !== '') {
    // Search by subject name or assigned teacher name. // 2. Add search conditions to SQL
    $sql .= " AND (subjects.subject_name LIKE '%$search%' OR teachers.teacher_name LIKE '%$search%')";
}

// GROUP BY creates one result row per subject for the student count.
$sql .= " GROUP BY subjects.id, subjects.subject_name, subjects.credit_hours,
                   subjects.teacher_id, teachers.teacher_name";

// Run the final query, including any optional search text. 3. Run the completed query (SEARCH) !!!
$result = $db->query($sql);
?>

<!DOCTYPE html>
<html>

<head>
    <title>Subjects</title>
    <!-- Bootstrap styles the navigation, search, table, and buttons. -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <!-- Page navigation. -->
    <nav class="navbar navbar-dark bg-primary">
        <div class="container">
            <span class="navbar-brand">Subjects</span>
            <div>
                <a href="../dashboard.php" class="btn btn-light btn-sm">Dashboard</a>
                <a href="../logout.php" class="btn btn-danger btn-sm">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-5">

        <div class="d-flex justify-content-between align-items-center mb-3">

            <h2><?php echo $role === 'admin' ? 'Subject List' : 'My Subjects'; ?></h2>

            <div class="d-flex gap-2">

                <form method="GET" class="d-flex">

                    <input type="text"
                        name="search"
                        class="form-control"
                        placeholder="🔍 Search teacher..."
                        value="<?php echo $search; ?>">

                </form>

                <!-- Only admin can add subjects. -->
                <?php if ($_SESSION['role'] == 'admin'): ?>
                    <a href="add-subject.php" class="btn btn-success">
                        Add Subject
                    </a>
                <?php endif; ?>

            </div>

        </div>

        <!-- Display subject, credit-hour, and teacher information. -->
        <div class="card shadow">
            <div class="card-body">

                <table class="table table-bordered table-striped">
                    <thead class="table-primary">
                        <tr>
                            <th>ID</th>
                            <th>Subject Name</th>
                            <th>Credit Hours</th>
                            <th>Teacher</th>
                            <th>Total Students</th>
                            <?php if ($_SESSION['role'] == 'admin'): ?>
                                <th width="160">Action</th>
                            <?php endif; ?>
                        </tr>
                    </thead>

                    <tbody>
                        <!-- Display one table row for every subject returned by SQL. -->
                        <?php while ($row = $result->fetch(PDO::FETCH_ASSOC)): ?>
                            <tr>
                                <td><?php echo $row['id']; ?></td>
                                <td><?php echo $row['subject_name']; ?></td>
                                <td><?php echo $row['credit_hours']; ?></td>
                                <td><?php echo $row['teacher_name'] ?? ''; ?></td>
                                <td><?php echo (int) $row['total_students']; ?></td>
                                <!-- Only admin can edit or delete subjects. -->
                                <?php if ($_SESSION['role'] == 'admin'): ?>
                                    <td>
                                        <a href="edit-subject.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                                        <a href="delete-subject.php?id=<?php echo $row['id']; ?>"
                                            class="btn btn-danger btn-sm"
                                            onclick="return confirm('Delete this subject?')">
                                            Delete
                                        </a>
                                    </td>
                                <?php endif; ?>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>

            </div>
        </div>

    </div>

</body>

</html>
