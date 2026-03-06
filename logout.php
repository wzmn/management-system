<?php
// 1. Initialize the session to access it
session_start();

// 2. Unset all session variables in the $_SESSION array
$_SESSION = [];

// 3. Delete the session cookie from the user's browser
// This is an "Engineering" best practice to ensure the browser clears the ID
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// 4. Completely destroy the session file on the server
session_destroy();

// 5. Redirect the user back to the login page with a "logged out" message
header("Location: login.php?msg=logged_out");
exit;