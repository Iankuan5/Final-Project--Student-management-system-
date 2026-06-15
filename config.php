<?php

// Create one shared connection to the student_management MySQL database.
// PDO allows the PHP pages to send SQL queries to MySQL.
$db = new PDO(
    // Connection details: server name, database name, username, and password.
    "mysql:host=localhost;dbname=student_management;charset=utf8mb4","root","",
    [
        // Show database errors and return each database row as an associative array.
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]
);
