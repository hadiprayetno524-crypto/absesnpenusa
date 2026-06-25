<?php 
require 'config.php';
include 'header.php'; 

// Fetch total count metrics for presentation cards
// Change index.php to match your main panel file name exactly
header("Location: index.php");
$studentCount = $pdo->query("SELECT COUNT(*) FROM students")->fetchColumn();
$courseCount = $pdo->query("SELECT COUNT(*) FROM courses")->fetchColumn();
$attendanceCount = $pdo->query("SELECT COUNT(*) FROM attendance")->fetchColumn();
?>

<div class="max-w-6xl mx-auto">
    <h2 class="text-3xl font-bold text-slate-800 mb-2">Dashboard Overview</h2>
    <p class="text-gray-500 mb-8">Welcome back. Here is a high-level visual summary of system metrics.</p>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
            <p class="text-sm font-medium text-gray-400 uppercase">Total Students</p>
            <p class="text-4xl font-bold text-slate-800 mt-2"><?= $studentCount ?></p>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
            <p class="text-sm font-medium text-gray-400 uppercase">Active Courses</p>
            <p class="text-4xl font-bold text-slate-800 mt-2"><?= $courseCount ?></p>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
            <p class="text-sm font-medium text-gray-400 uppercase">Total Attendance Logged</p>
            <p class="text-4xl font-bold text-teal-600 mt-2"><?= $attendanceCount ?></p>
        </div>
    </div>
</div>

</body>
</html>