<?php
session_start();
require 'db.php';
require 'functions.php'; // Using our db_find function

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // 1. Find the user by email
    $user = db_find('users', 'email', $email);

    // 2. Check if user exists and password is correct
    if ($user && password_verify($password, $user['password'])) {
        
        // 3. Prevent Session Fixation (Security Best Practice)
        session_regenerate_id(true);
        
        // 4. Set Session Variables
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['logged_in'] = true;

        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Invalid email or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Login | Management System</title>
</head>
<body class="bg-gray-100 h-screen flex items-center justify-center">

<div class="bg-white p-8 rounded-lg shadow-md w-96 border-t-4 border-green-500">
    <h2 class="text-2xl font-bold mb-6 text-gray-800 text-center">Login</h2>

    <?php if ($error): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4 text-sm">
            <?= $error ?>
        </div>
    <?php endif; ?>
    
    <?php if (isset($_GET['msg']) && $_GET['msg'] == 'logged_out'): ?>
        <div class="bg-blue-100 text-blue-700 p-2 rounded mb-4 text-sm">
            You have been safely logged out.
        </div>
    <?php endif; ?>

    <form action="login.php" method="POST">
        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Email</label>
            <input type="email" name="email" class="w-full p-2 border border-gray-300 rounded focus:outline-none focus:border-green-500" required>
        </div>

        <div class="mb-6">
            <label class="block text-gray-700 text-sm font-bold mb-2">Password</label>
            <input type="password" name="password" class="w-full p-2 border border-gray-300 rounded focus:outline-none focus:border-green-500" required>
        </div>

        <button type="submit" class="w-full bg-green-600 text-white font-bold py-2 rounded hover:bg-green-700 transition">
            Sign In
        </button>
    </form>

    <p class="mt-4 text-center text-sm text-gray-600">
        New here? <a href="signup.php" class="text-green-600 hover:underline">Create Account</a>
    </p>
</div>

</body>
</html>