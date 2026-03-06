<?php
// session_start();
require 'auth_check.php'; // Ensure user is logged in
require 'db.php';
require 'functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Collect and Sanitize Input
    $title = trim($_POST['title']);

    if (!empty($title)) {
        // 2. Prepare Data for db_insert
        $data = [
            'user_id' => $_SESSION['user_id'], // The Foreign Key link
            'title'   => $title,
            'status'  => 'Pending'
        ];

        // 3. Insert into Database
        if (db_insert('tasks', $data)) {
            // Success: Redirect back to dashboard with a success flag
            header("Location: dashboard.php?status=task_success");
            exit;
        } else {
            header("Location: dashboard.php?status=task_error");
            exit;
        }
    } else {
        // Empty title handling
        header("Location: dashboard.php?status=task_empty");
        exit;
    }
} else {
    //If someone tries to access this file directly via URL
    header("Location: dashboard.php");
    exit;
}?>