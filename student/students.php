<?php
// This page lists students, but the visible records depend on the user's role.
session_start();

// Load the database connection from the parent folder.
include '../config.php';

// Stop visitors from opening this page without logging in.
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

// Read optional search text from the page URL. (!!!!!!SEARCHHHHH FUNCTIONNNNNNNNN) 1. Receive the search text 
$search = trim($_GET['search'] ?? '');

// Use the role to decide which student records are allowed.
$role = $_SESSION['role'];

if ($role === 'student') {
    // A student can only see their own profile.
    $studentId = $_SESSION['student_id'];
    $sql = "SELECT * FROM students WHERE id = $studentId";
} elseif ($role === 'teacher') {
    // A teacher can only see students enrolled in their subjects.
    $teacherId = $_SESSION['teacher_id'];

    // JOIN connects students to enrollments and subjects.
    $sql = "SELECT DISTINCT students.*
            FROM students
            JOIN enrollments ON enrollments.student_id = students.id
            JOIN subjects ON enrollments.subject_id = subjects.id
            WHERE subjects.teacher_id = $teacherId";

    if ($search !== '') {  
        // Add a name or student ID search when text is entered. // 2. Add search conditions to SQL
        $sql .= " AND (students.name LIKE '%$search%' OR students.student_id LIKE '%$search%')";
    }
} else {
    // An admin can see and search all students.
    $sql = "SELECT * FROM students";

    if ($search !== '') {
        // Admin can search across all student records.
        $sql .= " WHERE name LIKE '%$search%' OR student_id LIKE '%$search%'";
    }
}

// Execute the role-based query and send its results to the table below. 3. Run the completed query (SEARCH) !!!
$result = $db->query($sql);
?>

<!DOCTYPE html>
<html>

<head>
    <title>Students</title>
    <!-- Bootstrap styles the navigation, search, table, cards, and buttons. -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <!-- Navigation links return to the dashboard or log the user out. -->
    <nav class="navbar navbar-dark bg-primary">
        <div class="container">
            <span class="navbar-brand">Student Management System</span>

            <div>
                <a href="../dashboard.php" class="btn btn-light btn-sm">Dashboard</a>
                <a href="../logout.php" class="btn btn-danger btn-sm">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-5">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2><?php echo $role === 'student' ? 'My Profile' : ($role === 'teacher' ? 'My Students' : 'Student List'); ?></h2>

            <div class="d-flex gap-2">
                <!-- Students do not need a search because they only see themselves. -->
                <?php if ($role !== 'student'): ?>
                <form method="GET" class="d-flex">
                    <input type="text"
                        name="search"
                        class="form-control"
                        placeholder="🔍 Search student..."
                        value="<?php echo $search; ?>">
                </form>

                <?php endif; ?>

                <!-- Only admin can see the Add Student button. -->
                <?php if ($_SESSION['role'] == 'admin'): ?>
                    <a href="add-student.php" class="btn btn-success">
                        Add Student
                    </a>
                <?php endif; ?>
            </div>
        </div>

        <!-- Display each student returned by the database query. -->
        <div class="card shadow">
            <div class="card-body">

                <table class="table table-bordered table-striped">

                    <thead class="table-primary">
                        <tr>
                            <th>ID</th>
                            <th>Student ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Gender</th>

                            <?php if ($_SESSION['role'] == 'admin'): ?>
                                <th width="160">Action</th>
                            <?php endif; ?>
                        </tr>
                    </thead>

                    <tbody>
                        <!-- Repeat one table row for every student returned by SQL. -->
                        <?php while ($row = $result->fetch(PDO::FETCH_ASSOC)): ?>
                            <tr>
                                <td><?php echo $row['id']; ?></td>
                                <td><?php echo $row['student_id']; ?></td>
                                <td><?php echo $row['name']; ?></td>
                                <td><?php echo $row['email']; ?></td>
                                <td><?php echo $row['phone']; ?></td>
                                <td><?php echo $row['gender']; ?></td>

                                <!-- Only admin can edit or delete student records. -->
                                <?php if ($_SESSION['role'] == 'admin'): ?>
                                    <td>
                                        <a href="edit-student.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">
                                            Edit
                                        </a>

                                        <a href="delete-student.php?id=<?php echo $row['id']; ?>"
                                            class="btn btn-danger btn-sm"
                                            onclick="return confirm('Delete this student?')">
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
