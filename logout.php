<?php
// Remove all session data, then return the user to the login page.
session_start();

// Clear all values stored in the current session.
session_unset();

// End the session completely.
session_destroy();

// Return the user to the login page.
header("Location: login.php");
exit();
?>
