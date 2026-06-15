<?php
// This page displays a different teacher list for each type of user.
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

if ($role === 'student') {
    // A student sees teachers who teach their enrolled subjects.
    $studentId = $_SESSION['student_id'];

    // JOIN follows the student's enrollments to find their teachers.
    $sql = "SELECT DISTINCT teachers.*
            FROM teachers
            JOIN subjects ON subjects.teacher_id = teachers.id
            JOIN enrollments ON enrollments.subject_id = subjects.id
            WHERE enrollments.student_id = $studentId";
} elseif ($role === 'teacher') {
    // A teacher sees only their own profile.
    $teacherId = $_SESSION['teacher_id'];
    $sql = "SELECT * FROM teachers WHERE id = $teacherId";
} else {
    // An admin sees and can search all teachers.
    $sql = "SELECT * FROM teachers WHERE 1 = 1";
}

if ($search !== '' && $role !== 'teacher') { // 2. Add search conditions to SQL
    // Search by teacher name, email, or department.
    $sql .= " AND (teacher_name LIKE '%$search%' OR email LIKE '%$search%' OR department LIKE '%$search%')";
}

// Run the completed role-based query for the table below. // 3. Run the completed query (SEARCH)
$result = $db->query($sql);
$result = $db->query($sql);
?>

<!DOCTYPE html>
<html>

<head>
    <title>Teachers</title>
    <!-- Bootstrap styles the navigation, search, table, and buttons. -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <!-- Page navigation. -->
    <nav class="navbar navbar-dark bg-primary">
        <div class="container">
            <span class="navbar-brand">Teachers</span>
            <div>
                <div>
                    <a href="../dashboard.php" class="btn btn-light btn-sm">Dashboard</a>
                    <a href="../logout.php" class="btn btn-danger btn-sm">Logout</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mt-5">

        <div class="d-flex justify-content-between align-items-center mb-3">

            <h2><?php echo $role === 'student' ? 'My Teachers' : ($role === 'teacher' ? 'My Profile' : 'Teacher List'); ?></h2>

            <div class="d-flex gap-2">

                <!-- A teacher sees only one profile, so no search is needed. -->
                <?php if ($role !== 'teacher'): ?>
                <form method="GET" class="d-flex">

                    <input type="text"
                        name="search"
                        class="form-control"
                        placeholder="🔍 Search teacher..."
                        value="<?php echo $search; ?>">

                </form>
                <?php endif; ?>

                <!-- Only admin can add new teachers. -->
                <?php if ($_SESSION['role'] == 'admin'): ?>
                    <a href="add-teacher.php" class="btn btn-success">
                        Add Teacher
                    </a>
                <?php endif; ?>

            </div>

        </div>

        <!-- Display the teacher records returned by the database. -->
        <div class="card shadow">
            <div class="card-body">

                <table class="table table-bordered table-striped">
                    <thead class="table-primary">
                        <tr>
                            <th>ID</th>
                            <th>Teacher Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Department</th>
                            <?php if ($_SESSION['role'] == 'admin'): ?>
                                <th width="160">Action</th>
                            <?php endif; ?>
                        </tr>
                    </thead>

                    <tbody>
                        <!-- Display one table row for each teacher returned by SQL. -->
                        <?php while ($row = $result->fetch(PDO::FETCH_ASSOC)): ?>
                            <tr>
                                <td><?php echo $row['id']; ?></td>
                                <td><?php echo $row['teacher_name']; ?></td>
                                <td><?php echo $row['email']; ?></td>
                                <td><?php echo $row['phone']; ?></td>
                                <td><?php echo $row['department']; ?></td>
                                <!-- Edit and Delete actions are only shown to admin. -->
                                <?php if ($_SESSION['role'] == 'admin'): ?>
                                     <td>
                                        <a href="edit-teacher.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                                        <a href="delete-teacher.php?id=<?php echo $row['id']; ?>"
                                            class="btn btn-danger btn-sm"
                                            onclick="return confirm('Delete this teacher?')">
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
