<?php
require 'auth_check.php';
require 'db.php';
require 'functions.php';

// 1. Capture the Dynamic ID
$id = $_GET['id'] ?? null;

if (!$id) {
    header("Location: dashboard.php");
    exit;
}

// 2. Fetch the specific record
$user = db_find('users', 'id', $id);

if (!$user) {
    die("User not found.");
}

// 3. Handle the Update (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $updateData = [
        'username' => $_POST['username'],
        'email'    => $_POST['email'],
    ];

    if (db_update('users', $id, $updateData)) {
        header("Location: dashboard.php?success=updated");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Dashboard | Management System</title>
</head>

<body class="bg-gray-50 font-sans antialiased">

    <div class="flex h-screen">
        <aside class="w-64 bg-slate-800 text-white flex-shrink-0">
            <div class="p-6 text-2xl font-bold border-b border-slate-700">Admin MS</div>
            <nav class="mt-6">
                <a href="dashboard.php" class="block py-3 px-6 bg-blue-600">Dashboard</a>
                <a href="add_task.php" class="block py-3 px-6 bg-blue-600">Add Task</a>
                <a href="logout.php" class="block py-3 px-6 hover:bg-red-600 mt-10">Logout</a>
            </nav>
        </aside>

        <main class="flex-1 p-8 overflow-y-auto">
            <header class="flex justify-between items-center mb-8">
                <h1 class="text-3xl font-bold text-gray-800">Dashboard</h1>
                <p class="text-gray-600">Welcome back, <span class="font-semibold">
                        <?= $_SESSION['username'] ?>
                    </span></p>
            </header>

            <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                <form action="edit_user.php?id=<?= $user['id'] ?>" method="POST"
                    class="max-w-lg mx-auto p-8 bg-white shadow-md rounded-xl border border-gray-100">
                    <h2 class="text-2xl font-bold mb-6 text-gray-800">Edit User Profile</h2>

                    <div class="mb-5">
                        <label class="block text-sm font-semibold mb-2 text-gray-600">Username</label>
                        <input type="text" name="username" value="<?= htmlspecialchars($user['username']) ?>"
                            class="w-full border border-gray-300 p-3 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all"
                            placeholder="Enter username">
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-semibold mb-2 text-gray-600">Email Address</label>
                        <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>"
                            class="w-full border border-gray-300 p-3 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all"
                            placeholder="name@example.com">
                    </div>

                    <div class="flex items-center justify-between">
                        <button type="submit"
                            class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg shadow-lg hover:shadow-xl transition-transform active:scale-95">
                            Update User
                        </button>
                    </div>
                </form>
            </div>
        </main>
    </div>

</body>

</html>