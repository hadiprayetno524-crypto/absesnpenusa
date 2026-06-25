<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Redirect if session is non-existent
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$userRole = $_SESSION['role'];
$username = $_SESSION['username'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>STMIK Pelita Nusantara - AMS Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 font-sans antialiased">
    <div class="flex flex-col md:flex-row min-h-screen">
        <nav class="w-full md:w-64 bg-slate-900 text-white p-6 shrink-0 border-r border-slate-800 flex flex-col justify-between">
            <div>
                <div class="mb-8 text-center md:text-left border-b border-slate-800 pb-6">
                    <div class="flex items-center justify-center md:justify-start space-x-3 mb-3">
                        <img src="LOGO TRANS PARAN.png" alt="STMIK Pelita Nusantara Logo" class="h-12 w-12 object-contain bg-white rounded-full p-1 shadow-sm">
                        <div>
                            <h1 class="text-md font-black tracking-wider text-teal-400">STMIK</h1>
                            <p class="text-xs font-bold text-white uppercase tracking-tight">Pelita Nusantara</p>
                        </div>
                    </div>
                    <div class="mt-4 bg-slate-800 p-2.5 rounded-xl border border-slate-700 text-left">
                        <p class="text-[10px] text-gray-400 font-bold uppercase tracking-wider">Active Profile</p>
                        <p class="text-sm font-bold text-teal-300 truncate"><?= htmlspecialchars($username) ?></p>
                        <span class="mt-1 inline-block text-[10px] px-2 py-0.5 bg-slate-700 font-bold tracking-wide rounded text-white border border-slate-600"><?= $userRole ?></span>
                    </div>
                </div>
                
                <ul class="space-y-2">
                    <li><a href="index.php" class="block py-2.5 px-4 rounded-lg hover:bg-slate-800 hover:text-teal-400 transition font-medium text-sm text-slate-300">Dashboard Overview</a></li>
                    
                    <?php if ($userRole === 'Lecturer'): ?>
                        <li><a href="students.php" class="block py-2.5 px-4 rounded-lg hover:bg-slate-800 hover:text-teal-400 transition font-medium text-sm text-slate-300">Student Data</a></li>
                        <li><a href="courses.php" class="block py-2.5 px-4 rounded-lg hover:bg-slate-800 hover:text-teal-400 transition font-medium text-sm text-slate-300">Course Data</a></li>
                        <li><a href="attendance.php" class="block py-2.5 px-4 rounded-lg hover:bg-slate-800 hover:text-teal-400 transition font-medium text-sm text-slate-300">Online Attendance</a></li>
                    <?php endif; ?>
                    
                    <li><a href="report.php" class="block py-2.5 px-4 rounded-lg hover:bg-slate-800 hover:text-teal-400 transition font-medium text-sm text-slate-300">Reports & Recap</a></li>
                </ul>
            </div>

            <div class="mt-8 pt-4 border-t border-slate-800">
                <a href="logout.php" class="block py-2 px-4 rounded-lg bg-red-950 text-red-400 text-center text-xs font-bold border border-red-900/50 hover:bg-red-900/40 transition">Secure Logout</a>
            </div>
        </nav>
        
        <main class="flex-1 p-6 md:p-10">