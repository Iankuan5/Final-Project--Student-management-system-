<?php
// Enrollments connect students to subjects for a particular semester.
session_start();

// Load the database connection from the parent folder.
include '../config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

// Get optional search text and the current user's role. (!!!!!!SEARCHHHHH FUNCTIONNNNNNNNN) 1. Receive the search text 
$search = trim($_GET['search'] ?? '');
$role = $_SESSION['role'];

// JOIN combines names from students and subjects with each enrollment.
$sql = "SELECT enrollments.id,
               students.name,
               subjects.subject_name,
               enrollments.semester
        FROM enrollments
        JOIN students ON enrollments.student_id = students.id
        JOIN subjects ON enrollments.subject_id = subjects.id
        WHERE 1 = 1";

if ($role === 'student') {   // === must=
    // A student sees only their own enrollments.
    $studentId = $_SESSION['student_id'];
    $sql .= " AND enrollments.student_id = $studentId";
} elseif ($role === 'teacher') { // === must=
    // A teacher sees enrollments for subjects assigned to them.
    $teacherId = $_SESSION['teacher_id'];
    $sql .= " AND subjects.teacher_id = $teacherId";
}

// Add an optional search filter without changing the role restriction. // 2. Add search conditions to SQL
if ($search !== '') {
    // Search student name, subject name, or semester.
    $sql .= " AND (students.name LIKE '%$search%'
              OR subjects.subject_name LIKE '%$search%'
              OR enrollments.semester LIKE '%$search%')";
}

$result = $db->query($sql);
?>

<!DOCTYPE html>
<html>

<head>
    <title>Enrollments</title>
    <!-- Bootstrap styles the navigation, search, table, and buttons. -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <!-- Page navigation. -->
    <nav class="navbar navbar-dark bg-primary">
        <div class="container">
            <span class="navbar-brand">Enrollments</span>
            <div>
                <a href="../dashboard.php" class="btn btn-light btn-sm">Dashboard</a>
                <a href="../logout.php" class="btn btn-danger btn-sm">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-3">

            <h2><?php echo $role === 'admin' ? 'Enrollment List' : 'My Enrollments'; ?></h2>

            <div class="d-flex gap-2">

                <form method="GET" class="d-flex">

                    <input type="text"
                        name="search"
                        class="form-control"
                        placeholder="🔍 Search teacher..."
                        value="<?php echo $search; ?>">

                </form>

                <!-- Only admin can create enrollment records. -->
                <?php if ($_SESSION['role'] == 'admin'): ?>
                    <a href="add-enrollments.php" class="btn btn-success">
                        Add Enrollment
                    </a>
                <?php endif; ?>

            </div>

        </div>

        <!-- Display the combined student, subject, and semester information. -->
        <div class="card shadow">
            <div class="card-body">
                <table class="table table-bordered table-striped">
                    <thead class="table-primary">
                        <tr>
                            <th>ID</th>
                            <th>Student</th>
                            <th>Subject</th>
                            <th>Semester</th>
                            <?php if ($_SESSION['role'] == 'admin'): ?>
                                <th width="100">Action</th>
                            <?php endif; ?>
                        </tr>
                    </thead>

                    <tbody>
                        <!-- Display one row for each enrollment returned by SQL. -->
                        <?php while ($row = $result->fetch(PDO::FETCH_ASSOC)): ?>
                            <tr>
                                <td><?php echo $row['id']; ?></td>
                                <td><?php echo $row['name']; ?></td>
                                <td><?php echo $row['subject_name']; ?></td>
                                <td><?php echo $row['semester']; ?></td>
                                <!-- Only admin can delete enrollment records. -->
                                <?php if ($_SESSION['role'] == 'admin'): ?>
                                    <td>
                                        <a href="delete-enrollments.php?id=<?php echo $row['id']; ?>"
                                            class="btn btn-danger btn-sm"
                                            onclick="return confirm('Delete this enrollment?')">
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
