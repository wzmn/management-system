<?php
require 'db.php';
require 'functions.php'; // Contains our db_insert function
require 'vendor/autoload.php';
// Suppress deprecation notices from older libraries
error_reporting(E_ALL & ~E_DEPRECATED & ~E_USER_DEPRECATED);
use Respect\Validation\Validator as v;

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $email    = $_POST['email'];
    $password = $_POST['password'];

    // 1. Validate Input
    try {
        v::key('username', v::stringType()->alnum()->length(3, 20))
         ->key('email', v::email())
         ->key('password', v::stringType()->length(6, null))
         ->assert($_POST);

        // 2. Check if user already exists
        if (db_find('users', 'email', $email)) {
            $errors[] = "Email already registered.";
        } else {
            // 3. Hash Password & Save
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            
            db_insert('users', [
                'username' => $username,
                'email'    => $email,
                'password' => $hashedPassword,
                'created_at' => date('Y-m-d H:i:s')
            ]);

            header("Location: login.php?success=account_created");
            exit;
        }
    } catch (\Exception $e) {
        $errors = ["Please check your input requirements (Min 8 char password)."];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Sign Up | Management System</title>
</head>
<body class="bg-gray-100 h-screen flex items-center justify-center">

<div class="bg-white p-8 rounded-lg shadow-md w-96 border-t-4 border-blue-600">
    <h2 class="text-2xl font-bold mb-6 text-gray-800 text-center">Create Account</h2>

    <?php if (!empty($errors)): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <?php foreach ($errors as $error) echo $error; ?>
        </div>
    <?php endif; ?>

    <form action="signup.php" method="POST">
        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Username</label>
            <input type="text" name="username" class="w-full p-2 border border-gray-300 rounded focus:outline-none focus:border-blue-500" required>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Email</label>
            <input type="email" name="email" class="w-full p-2 border border-gray-300 rounded focus:outline-none focus:border-blue-500" required>
        </div>

        <div class="mb-6">
            <label class="block text-gray-700 text-sm font-bold mb-2">Password</label>
            <input type="password" name="password" class="w-full p-2 border border-gray-300 rounded focus:outline-none focus:border-blue-500" placeholder="Min. 8 characters" required>
        </div>

        <button type="submit" class="w-full bg-blue-600 text-white font-bold py-2 rounded hover:bg-blue-700 transition">
            Sign Up
        </button>
    </form>

    <p class="mt-4 text-center text-sm text-gray-600">
        Already have an account? <a href="login.php" class="text-blue-600 hover:underline">Log In</a>
    </p>
</div>

</body>
</html>