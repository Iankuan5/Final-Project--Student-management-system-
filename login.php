<?php
// Start the session so the website can remember the logged-in user.
session_start();

// Include the database connection from config.php.
include 'config.php';

// This variable stores a message when login is unsuccessful.
$error = "";

// Run the login process only after the user submits the form.
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Find a user with the same username and password entered in the form.
    $result = $db->query(
        "SELECT * FROM users
         WHERE username = '$username'
         AND password = '$password'"
    );

    // Convert the matching database row into a PHP array.
    $user = $result->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        // Save the user's identity and role for permission checks on other pages.
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['student_id'] = $user['student_id'] ?? null;
        $_SESSION['teacher_id'] = $user['teacher_id'] ?? null;

        // Send the user to the dashboard after a successful login.
        header("Location: dashboard.php");
        exit();
    } else {
        // Show this message when the username or password does not match.
        $error = "Invalid username or password";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - Student Management System</title>

    <!-- Make the page fit correctly on mobile phones and smaller screens. -->
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap provides the grid, card, form, button, and spacing styles. -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        /* Give the full page a blue gradient background. */
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #0d6efd, #052c65);
        }

        /* Make the main container use the full screen height. */
        .login-page {
            min-height: 100vh;
        }

        /* Change the system title and description to white. */
        .system-info {
            color: white;
        }

        /* Set the size and rounded corners of the login card. */
        .login-card {
            max-width: 420px;
            width: 100%;
            border: none;
            border-radius: 15px;
        }

        /* Add space inside the login card. */
        .login-card .card-body {
            padding: 40px;
        }

        /* Make the username and password fields taller. */
        .form-control {
            padding: 12px;
        }

        /* Make the login button larger and easier to see. */
        .login-button {
            padding: 12px;
            font-weight: bold;
        }

        /* On small screens, center the system information above the form. */
        @media (max-width: 767px) {
            .system-info {
                text-align: center;
                margin-bottom: 30px;
            }
        }
        
    </style>
</head>

<body>
    <!-- Center all login content vertically on the page. -->
    <div class="container login-page d-flex align-items-center">
        <div class="row align-items-center w-100">

            <!-- Left column: system name and short description. -->
            <div class="col-md-6 system-info">
                <h1 class="fw-bold">Student Management System</h1>
                <p class="fs-5">
                    Manage students, teachers, subjects, and enrollments
                    in one simple system.
                </p>
            </div>

            <!-- Right column: login form inside a Bootstrap card. -->
            <div class="col-md-6 d-flex justify-content-center">
                <div class="card login-card shadow-lg">
                    <div class="card-body">
                        <h3 class="text-center fw-bold mb-2">Welcome Back</h3>
                        <p class="text-center text-muted mb-4">
                            Login to continue
                        </p>

                        <!-- Display an error only when the login is unsuccessful. -->
                        <?php if ($error != ""): ?>
                            <div class="alert alert-danger">
                                <?= $error ?>
                            </div>
                        <?php endif; ?>

                        <!-- POST sends the username and password to PHP without showing them in the URL. -->
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">Username</label>
                                <input type="text" name="username" class="form-control"
                                    placeholder="Enter username" required>
                            </div>

                            <div class="mb-4">
                                <label class="form-label">Password</label>
                                <input type="password" name="password" class="form-control"
                                    placeholder="Enter password" required>
                            </div>

                            <!-- Submitting this button starts the PHP login process above. -->
                            <button type="submit" class="btn btn-primary login-button w-100">
                                Login
                            </button>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>
</body>
</html>
