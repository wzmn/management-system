<?php
require 'auth_check.php'; // The session guard we created
require 'db.php';
require 'functions.php';

// Fetch all users to display in the table
$items = db_get_all('users'); 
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
                <a href="tasks.php" class="block py-3 px-6 hover:bg-red-600">Tasks</a>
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
            <?php if (isset($_GET['success']) && $_GET['success'] == 'user_updated'): ?>
            <div class="bg-blue-100 text-blue-700 p-2 rounded mb-4 text-sm">
                User has been updated successfully.
            </div>
            <?php endif; ?>
            <?php if (isset($_GET['status']) && $_GET['status'] === 'task_success'): ?>
            <div class="bg-green-100 text-green-700 p-3 rounded-lg mb-4 text-sm font-bold">
                ✓ Task added successfully!
            </div>
            <?php endif; ?>

            <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                <table class="w-full text-left">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-6 py-4 text-sm font-semibold text-gray-600 uppercase">ID</th>
                            <th class="px-6 py-4 text-sm font-semibold text-gray-600 uppercase">Username</th>
                            <th class="px-6 py-4 text-sm font-semibold text-gray-600 uppercase text-right">Created at
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php if (empty($items)): ?>
                        <tr>
                            <td colspan="3" class="px-6 py-10 text-center text-gray-500 italic">No tasks found. Start by
                                adding one!</td>
                        </tr>
                        <?php else: ?>
                        <?php foreach($items as $item): ?>
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 text-gray-600">#
                                <?= $item['id'] ?>
                            </td>
                            <td class="px-6 py-4 font-medium text-gray-800">
                                <?= htmlspecialchars($item['username']) ?>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <a href="edit_user.php?id=<?= $item['id'] ?>"
                                    class="text-blue-600 hover:text-blue-800 mr-4">Edit</a>
                                <a href="delete.php?id=<?= $item['id'] ?>"
                                    class="text-red-600 hover:text-red-800 font-medium"
                                    onclick="return confirm('Delete this user?')">Delete</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>

</body>

</html>