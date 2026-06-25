<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_attendance'])) {
    $course_id = $_POST['course_id'];
    $attendance_date = $_POST['attendance_date'];
    
    if (!empty($_POST['status'])) {
        foreach ($_POST['status'] as $student_id => $status) {
            $stmt = $pdo->prepare("INSERT INTO attendance (student_id, course_id, attendance_date, status) 
                                   VALUES (?, ?, ?, ?) ON DUPLICATE KEY UPDATE status = ?");
            $stmt->execute([$student_id, $course_id, $attendance_date, $status, $status]);
        }
        $success = true;
    }
}

$students = $pdo->query("SELECT * FROM students")->fetchAll();
$courses = $pdo->query("SELECT * FROM courses")->fetchAll();
include 'header.php';
?>

<div class="max-w-5xl mx-auto bg-white p-6 rounded-xl shadow-sm border border-gray-100">
    <h3 class="text-xl font-bold text-slate-800 mb-4">Take Online Attendance</h3>
    
    <?php if(isset($success)): ?>
        <div class="mb-4 p-4 bg-green-50 text-green-700 border border-green-200 rounded-lg text-sm font-semibold">
            ✓ Attendance data synced successfully to the dynamic registry.
        </div>
    <?php endif; ?>

    <form method="POST">
        <div class="flex flex-col md:flex-row gap-4 mb-6">
            <div class="flex-1">
                <label class="block text-xs font-semibold text-gray-500 mb-1">SELECT COURSE</label>
                <select name="course_id" class="w-full border border-gray-200 px-3 py-2 rounded focus:outline-teal-500 bg-white" required>
                    <?php foreach ($courses as $course): ?>
                        <option value="<?= $course['id'] ?>"><?= htmlspecialchars($course['course_name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-500 mb-1">DATE</label>
                <input type="date" name="attendance_date" value="<?= date('Y-m-d') ?>" class="border border-gray-200 px-3 py-2 rounded focus:outline-teal-500 text-slate-700" required>
            </div>
        </div>

        <table class="w-full text-left border-collapse mb-6">
            <thead>
                <tr class="bg-gray-50 text-gray-500 text-xs uppercase border-b border-gray-100">
                    <th class="py-3 px-4">Student</th>
                    <th class="py-3 px-4 text-center">Status Assignment</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 text-sm">
                <?php foreach ($students as $student): ?>
                <tr>
                    <td class="py-4 px-4 font-medium text-slate-800"><?= htmlspecialchars($student['name']) ?> <span class="text-xs text-gray-400 block font-mono"><?= $student['student_id'] ?></span></td>
                    <td class="py-4 px-4 text-center">
                        <div class="inline-flex space-x-4 bg-gray-50 p-2 rounded-lg border border-gray-100">
                            <label class="cursor-pointer text-xs font-bold text-green-600"><input type="radio" name="status[<?= $student['id'] ?>]" value="Present" class="accent-green-600 mr-1" checked> Present</label>
                            <label class="cursor-pointer text-xs font-bold text-red-600"><input type="radio" name="status[<?= $student['id'] ?>]" value="Absent" class="accent-red-600 mr-1"> Absent</label>
                            <label class="cursor-pointer text-xs font-bold text-amber-600"><input type="radio" name="status[<?= $student['id'] ?>]" value="Late" class="accent-amber-600 mr-1"> Late</label>
                            <label class="cursor-pointer text-xs font-bold text-blue-600"><input type="radio" name="status[<?= $student['id'] ?>]" value="Sick" class="accent-blue-600 mr-1"> Sick</label>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <button type="submit" name="submit_attendance" class="w-full md:w-auto bg-slate-800 hover:bg-slate-900 text-white font-medium py-2.5 px-6 rounded transition shadow-sm">Save Logs</button>
    </form>
</div>
</body>
</html>