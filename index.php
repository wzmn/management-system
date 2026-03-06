<?php
include 'db.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Management System Starter</title>
</head>
<body class="bg-slate-50 p-10 font-sans">
    <div class="max-w-4xl mx-auto bg-white shadow-xl rounded-2xl p-8 border-t-8 border-blue-600">
        <h1 class="text-3xl font-extrabold text-slate-800">Class Project: Task Manager</h1>
        <p class="text-slate-500 mb-8">A demo application for you to complete.</p>
        
        <div class="p-4 bg-yellow-50 border-l-4 border-yellow-400 text-yellow-800">
             System Status: <?php echo isset($pdo) ? "Connected to DB ✅" : "Not Connected ❌"; ?>
             <?php if (isset($pdo)) : ?>
                <div>
                 <a href="login.php" class="text-blue-700" >Click Here to Login</a>
             </div>
             <?php endif;?>
        </div>
    </div>
</body>
</html>