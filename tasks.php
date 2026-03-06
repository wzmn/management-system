<?php 
require 'auth_check.php';
require 'db.php';
require 'functions.php';

// Fetch user-specific tasks
$userTasks = db_get_tasks_by_user($_SESSION['user_id']);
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
                <h1 class="text-3xl font-bold text-gray-800">Task Management</h1>
                <p class="text-gray-600">User: <span class="font-semibold text-blue-600"><?= htmlspecialchars($_SESSION['username']) ?></span></p>
            </header>

            <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-sm mb-8">
                <h3 class="text-sm font-bold text-gray-400 uppercase tracking-wider mb-4">Add New Task</h3>
                <form action="add_task.php" method="POST" class="flex gap-4">
                    <input type="text" name="title" placeholder="What needs to be done?" required
                        class="flex-1 border border-gray-300 p-3 rounded-lg outline-none focus:ring-2 focus:ring-blue-400 transition-all">
                    <button type="submit" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 font-bold shadow-md shadow-blue-200">
                        Create Task
                    </button>
                </form>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase">ID</th>
                            <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase">Task Title</th>
                            <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase">Status</th>
                            <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php if (empty($userTasks)): ?>
                            <tr>
                                <td colspan="4" class="px-6 py-12 text-center text-gray-400 italic">
                                    No tasks found. Create your first task above!
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach($userTasks as $task): ?>
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 text-sm text-gray-500">#<?= $task['id'] ?></td>
                                <td class="px-6 py-4 text-sm font-medium text-gray-800">
                                    <?= htmlspecialchars($task['title']) ?>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold <?= $task['status'] === 'Completed' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' ?> uppercase">
                                        <?= $task['status'] ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right text-sm">
                                    <a href="edit_task.php?id=<?= $task['id'] ?>" class="text-blue-600 hover:text-blue-900 font-semibold mr-3">Edit</a>
                                    <a href="delete_task.php?id=<?= $task['id'] ?>" 
                                       onclick="return confirm('Are you sure?')" 
                                       class="text-red-600 hover:text-red-900 font-semibold">Delete</a>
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