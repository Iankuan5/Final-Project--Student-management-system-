<?php
// The dashboard changes its information and menu based on the user's role.
session_start();

// Load the database connection.
include 'config.php';

// Users who are not logged in cannot open the dashboard.
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$role = $_SESSION['role'];

// These arrays will store the dashboard cards and menu buttons.
$cards = [];
$menus = [];
$profileMissing = false;

if ($role === 'admin') {
    // Admin sees totals and can manage every part of the system.
    // COUNT(*) calculates the total records in each database table.
    $cards = [
        ['label' => 'Total Students', 'value' => $db->query("SELECT COUNT(*) FROM students")->fetchColumn(), 'color' => 'primary'],
        ['label' => 'Total Teachers', 'value' => $db->query("SELECT COUNT(*) FROM teachers")->fetchColumn(), 'color' => 'success'],
        ['label' => 'Total Subjects', 'value' => $db->query("SELECT COUNT(*) FROM subjects")->fetchColumn(), 'color' => 'warning'],
        ['label' => 'Total Enrollments', 'value' => $db->query("SELECT COUNT(*) FROM enrollments")->fetchColumn(), 'color' => 'danger']
    ];
    $menus = [
        ['title' => 'Students', 'text' => 'Manage student records', 'href' => 'student/students.php', 'color' => 'primary'],
        ['title' => 'Teachers', 'text' => 'Manage teacher records', 'href' => 'teachers/teachers.php', 'color' => 'success'],
        ['title' => 'Subjects', 'text' => 'Manage subject records', 'href' => 'subjects/subjects.php', 'color' => 'warning'],
        ['title' => 'Enrollments', 'text' => 'Manage enrollments', 'href' => 'enrollments/enrollments.php', 'color' => 'danger']
    ];
} elseif ($role === 'teacher' && $_SESSION['teacher_id']) {
    // Teacher sees only subjects, students, and enrollments assigned to them.
    // The teacher ID connects this login account to a teacher record.
    $teacherId = (int) $_SESSION['teacher_id'];

    // Count the subjects assigned to this teacher. (Count teacher subject)
    $subjectTotal = $db->query(
        "SELECT COUNT(*) FROM subjects WHERE teacher_id = $teacherId"
    )->fetchColumn();

    // Count unique students enrolled in this teacher's subjects. 
    $studentTotal = $db->query(
        "SELECT COUNT(DISTINCT enrollments.student_id)
         FROM enrollments
         JOIN subjects ON enrollments.subject_id = subjects.id
         WHERE subjects.teacher_id = $teacherId"
    )->fetchColumn();

    // Count all enrollment records for this teacher's subjects.
    $enrollmentTotal = $db->query(
        "SELECT COUNT(*)
         FROM enrollments
         JOIN subjects ON enrollments.subject_id = subjects.id
         WHERE subjects.teacher_id = $teacherId"
    )->fetchColumn();

    $cards = [
        ['label' => 'My Students', 'value' => $studentTotal, 'color' => 'primary'],
        ['label' => 'My Subjects', 'value' => $subjectTotal, 'color' => 'warning'],
        ['label' => 'My Enrollments', 'value' => $enrollmentTotal, 'color' => 'danger']
    ];
    $menus = [
        ['title' => 'My Students', 'text' => 'View students in my subjects', 'href' => 'student/students.php', 'color' => 'primary'],
        ['title' => 'My Subjects', 'text' => 'View my assigned subjects', 'href' => 'subjects/subjects.php', 'color' => 'warning'],
        ['title' => 'My Enrollments', 'text' => 'View enrollment records', 'href' => 'enrollments/enrollments.php', 'color' => 'danger']
    ];
} elseif ($role === 'student' && $_SESSION['student_id']) {
    // Student sees only their own subjects, teachers, profile, and enrollments.
    // The student ID connects this login account to a student record.
    $studentId = (int) $_SESSION['student_id'];

    // Count how many subjects the student is enrolled in.
    $enrollmentTotal = $db->query(
        "SELECT COUNT(*) FROM enrollments WHERE student_id = $studentId"
    )->fetchColumn();

    // Count the different teachers teaching this student.
    $teacherTotal = $db->query(
        "SELECT COUNT(DISTINCT subjects.teacher_id)
         FROM enrollments
         JOIN subjects ON enrollments.subject_id = subjects.id
         WHERE enrollments.student_id = $studentId
         AND subjects.teacher_id IS NOT NULL"
    )->fetchColumn();

    $cards = [
        ['label' => 'My Subjects', 'value' => $enrollmentTotal, 'color' => 'warning'],
        ['label' => 'My Teachers', 'value' => $teacherTotal, 'color' => 'success']
    ];
    $menus = [
        ['title' => 'My Profile', 'text' => 'View my student information', 'href' => 'student/students.php', 'color' => 'primary'],
        ['title' => 'My Subjects', 'text' => 'View my enrolled subjects', 'href' => 'subjects/subjects.php', 'color' => 'warning'],
        ['title' => 'My Teachers', 'text' => 'View teachers for my subjects', 'href' => 'teachers/teachers.php', 'color' => 'success'],
        ['title' => 'My Enrollments', 'text' => 'View my enrollment records', 'href' => 'enrollments/enrollments.php', 'color' => 'danger']
    ];
} else {
    $profileMissing = true;
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Dashboard - Student Management System</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background-color: #f1f3f5;
            color: #2f3542;
        }

        .sidebar {
            min-height: 100vh;
            background-color: blueviolet;
            color: white;
        }

        .sidebar-title {
            padding: 24px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, .12);
            font-size: 1.15rem;
            font-weight: 600;
        }

        .sidebar-user {
            padding: 20px;
            border-bottom: 1px solid rgba(255, 255, 255, .12);
        }

        .user-circle {
            display: flex;
            width: 42px;
            height: 42px;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background-color: #0d6efd;
            font-weight: bold;
        }

        .sidebar-link {
            display: block;
            margin: 6px 12px;
            padding: 11px 14px;
            border-radius: 6px;
            color: #dce3ea;
            text-decoration: none;
        }

        .sidebar-link:hover,
        .sidebar-link.active {
            background-color: pink;
            color: black;
        }

        .page-header {
            border-bottom: 1px solid #dee2e6;
            background-color: white;
        }

        .content-area {
            padding: 32px;
        }

        .welcome-box {
            border: 0;
            border-radius: 8px;
            background-color: #e7f1ff;
        }

        .stat-card {
            height: 100%;
            overflow: hidden;
            border: 0;
            border-radius: 8px;
        }

        .stat-color {
            width: 6px;
            height: 48px;
            align-self: center;
            margin-left: 12px;
            border-radius: 999px;
        }

        .stat-value {
            font-size: 1.8rem;
            font-weight: 700;
        }

        .menu-card {
            height: 100%;
            border: 1px solid #e1e5e9;
            border-radius: 8px;
        }

        .menu-card .card-body {
            padding: 22px;
        }

        .menu-card .btn {
            min-width: 80px;
        }

        .section-title {
            font-size: 1rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .4px;
        }

        @media (max-width: 762px) {
            .sidebar {
                min-height: auto;
            }

            .sidebar-title,
            .sidebar-user {
                padding: 15px 20px;
            }

            .sidebar-nav {
                display: flex;
                overflow-x: auto;
                padding-bottom: 8px;
            }

            .sidebar-link {
                min-width: max-content;
            }

            .content-area {
                padding: 22px 15px;
            }
        }
    </style>
</head>

<body>
    <div class="container-fluid">
        <div class="row">
            <aside class="col-md-3 col-lg-2 sidebar p-0">
                <div class="sidebar-title">
                    Student Management
                </div>

                <div class="sidebar-user d-flex align-items-center gap-3">
                    <div class="user-circle">
                        <?php echo strtoupper(substr($_SESSION['username'], 0, 1)); ?>
                    </div>
                    <div>
                        <div class="fw-semibold"><?php echo htmlspecialchars($_SESSION['username']); ?></div>
                        <small class="text-white-50 text-capitalize"><?php echo htmlspecialchars($role); ?></small>
                    </div>
                </div>

                <nav class="sidebar-nav py-2">
                    <a href="dashboard.php" class="sidebar-link active">Dashboard</a>
                    <?php foreach ($menus as $menu): ?>
                        <a href="<?php echo htmlspecialchars($menu['href']); ?>" class="sidebar-link">
                            <?php echo htmlspecialchars($menu['title']); ?>
                        </a>
                    <?php endforeach; ?>
                    <a href="logout.php" class="sidebar-link">Logout</a>
                </nav>
            </aside>

            <div class="col-md-9 col-lg-10 p-0">
                <header class="page-header px-4 py-3 d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="mb-0">Dashboard</h4>
                        <small class="text-muted">Student Management System</small>
                    </div>
                    <a href="logout.php" class="btn btn-outline-danger btn-sm">Logout</a>
                </header>

                <main class="content-area">
                    <section class="card welcome-box mb-4">
                        <div class="card-body p-4">
                            <h3 class="h4 mb-1">
                                Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>
                            </h3>
                            <p class="text-muted mb-0">
                                Here is the current summary for your <?php echo htmlspecialchars($role); ?> account.
                            </p>
                        </div>
                    </section>

                    <?php if ($profileMissing): ?>
                        <div class="alert alert-warning mb-4">
                            Your login is not linked to a <?php echo htmlspecialchars($role); ?> profile.
                            Please contact an administrator.
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($cards)): ?>
                        <h4 class="section-title text-muted mb-3">Overview</h4>
                    <?php endif; ?>

                    <div class="row g-3 mb-4">
                        <?php foreach ($cards as $card): ?>
                            <div class="col-sm-6 col-xl-<?php echo count($cards) === 2 ? '6' : (count($cards) === 3 ? '4' : '3'); ?>">
                                <div class="card stat-card shadow-sm">
                                    <div class="d-flex h-100">
                                        <div class="stat-color bg-<?php echo $card['color']; ?>"></div>
                                        <div class="card-body">
                                            <div class="text-muted small"><?php echo htmlspecialchars($card['label']); ?></div>
                                            <div class="stat-value"><?php echo (int) $card['value']; ?></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <?php if (!empty($menus)): ?>
                        <h4 class="section-title text-muted mb-3">Quick Menu</h4>
                    <?php endif; ?>

                    <div class="row g-3">
                        <?php foreach ($menus as $menu): ?>
                            <div class="col-md-6 col-xl-<?php echo count($menus) === 3 ? '4' : '3'; ?>">
                                <div class="card menu-card shadow-sm">
                                    <div class="card-body">
                                        <h5><?php echo htmlspecialchars($menu['title']); ?></h5>
                                        <p class="text-muted"><?php echo htmlspecialchars($menu['text']); ?></p>
                                        <a href="<?php echo htmlspecialchars($menu['href']); ?>"
                                            class="btn btn-<?php echo $menu['color']; ?> btn-sm">
                                            Open
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </main>
            </div>
        </div>
    </div>

</body>

</html>
