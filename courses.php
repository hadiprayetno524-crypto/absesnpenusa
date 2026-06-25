<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_course'])) {
    $stmt = $pdo->prepare("INSERT INTO courses (course_code, course_name) VALUES (?, ?)");
    $stmt->execute([$_POST['course_code'], $_POST['course_name']]);
}
$courses = $pdo->query("SELECT * FROM courses")->fetchAll();
include 'header.php';
?>

<div class="max-w-4xl mx-auto bg-white p-6 rounded-xl shadow-sm border border-gray-100">
    <h3 class="text-xl font-bold text-slate-800 mb-4">Manage Course Data</h3>
    
    <form method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8 items-end">
        <div>
            <label class="block text-xs font-semibold text-gray-500 mb-1">COURSE CODE</label>
            <input type="text" name="course_code" placeholder="e.g. CS-101" class="w-full border border-gray-200 px-3 py-2 rounded focus:outline-teal-500" required>
        </div>
        <div>
            <label class="block text-xs font-semibold text-gray-500 mb-1">COURSE NAME</label>
            <input type="text" name="course_name" placeholder="Introduction to Computer Science" class="w-full border border-gray-200 px-3 py-2 rounded focus:outline-teal-500" required>
        </div>
        <button type="submit" name="add_course" class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-2 px-4 rounded transition">Add Course</button>
    </form>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 text-gray-500 text-xs uppercase font-semibold border-b border-gray-100">
                    <th class="py-3 px-4">Code</th>
                    <th class="py-3 px-4">Course Title</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 text-sm text-slate-700">
                <?php foreach ($courses as $course): ?>
                <tr>
                    <td class="py-3 px-4 font-mono font-bold text-indigo-600"><?= htmlspecialchars($course['course_code']) ?></td>
                    <td class="py-3 px-4"><?= htmlspecialchars($course['course_name']) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>