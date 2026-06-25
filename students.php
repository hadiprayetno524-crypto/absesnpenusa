<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_student'])) {
    $stmt = $pdo->prepare("INSERT INTO students (student_id, name, email) VALUES (?, ?, ?)");
    $stmt->execute([$_POST['student_id'], $_POST['name'], $_POST['email']]);
}
$students = $pdo->query("SELECT * FROM students")->fetchAll();
include 'header.php';
?>

<div class="max-w-5xl mx-auto bg-white p-6 rounded-xl shadow-sm border border-gray-100">
    <h3 class="text-xl font-bold text-slate-800 mb-4">Manage Student Data</h3>
    
    <form method="POST" class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8 items-end">
        <div>
            <label class="block text-xs font-semibold text-gray-500 mb-1">STUDENT ID</label>
            <input type="text" name="student_id" placeholder="e.g. STU101" class="w-full border border-gray-200 px-3 py-2 rounded focus:outline-teal-500" required>
        </div>
        <div>
            <label class="block text-xs font-semibold text-gray-500 mb-1">FULL NAME</label>
            <input type="text" name="name" placeholder="John Doe" class="w-full border border-gray-200 px-3 py-2 rounded focus:outline-teal-500" required>
        </div>
        <div>
            <label class="block text-xs font-semibold text-gray-500 mb-1">EMAIL ADDRESS</label>
            <input type="email" name="email" placeholder="john@school.com" class="w-full border border-gray-200 px-3 py-2 rounded focus:outline-teal-500" required>
        </div>
        <button type="submit" name="add_student" class="bg-teal-600 hover:bg-teal-700 text-white font-medium py-2 px-4 rounded transition">Add Student</button>
    </form>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 text-gray-500 text-xs uppercase font-semibold border-b border-gray-100">
                    <th class="py-3 px-4">Student ID</th>
                    <th class="py-3 px-4">Name</th>
                    <th class="py-3 px-4">Email</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 text-sm text-slate-700">
                <?php foreach ($students as $student): ?>
                <tr>
                    <td class="py-3 px-4 font-mono font-bold text-gray-600"><?= htmlspecialchars($student['student_id']) ?></td>
                    <td class="py-3 px-4"><?= htmlspecialchars($student['name']) ?></td>
                    <td class="py-3 px-4 text-gray-500"><?= htmlspecialchars($student['email']) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>