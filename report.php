<?php
require 'config.php';

$course_id = $_GET['course_id'] ?? null;
$courses = $pdo->query("SELECT * FROM courses")->fetchAll();
$report_data = [];

if ($course_id) {
    $stmt = $pdo->prepare("SELECT a.attendance_date, s.student_id, s.name, a.status 
                           FROM attendance a 
                           JOIN students s ON a.student_id = s.id 
                           WHERE a.course_id = ? 
                           ORDER BY a.attendance_date DESC, s.student_id ASC");
    $stmt->execute([$course_id]);
    $report_data = $stmt->fetchAll();
}
include 'header.php';
?>

<div class="max-w-5xl mx-auto bg-white p-6 rounded-xl shadow-sm border border-gray-100">
    <h3 class="text-xl font-bold text-slate-800 mb-4">Attendance Recap & Historical Reports</h3>
    
    <form method="GET" class="mb-8">
        <label class="block text-xs font-semibold text-gray-500 mb-1">FILTER RECAP BY COURSE</label>
        <select name="course_id" onchange="this.form.submit()" class="w-full md:w-72 border border-gray-200 px-3 py-2 rounded focus:outline-teal-500 bg-white shadow-sm">
            <option value="">-- Choose Course --</option>
            <?php foreach ($courses as $course): ?>
                <option value="<?= $course['id'] ?>" <?= $course_id == $course['id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($course['course_name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </form>

    <?php if ($course_id): ?>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 text-gray-500 text-xs uppercase font-semibold border-b border-gray-100">
                        <th class="py-3 px-4">Date</th>
                        <th class="py-3 px-4">Student ID</th>
                        <th class="py-3 px-4">Student Name</th>
                        <th class="py-3 px-4">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm text-slate-700">
                    <?php if (empty($report_data)): ?>
                        <tr><td colspan="4" class="py-8 text-center text-gray-400">No logs captured yet for this course selection.</td></tr>
                    <?php else: ?>
                        <?php foreach ($report_data as $row): ?>
                        <tr>
                            <td class="py-3 px-4 text-gray-500 font-medium"><?= htmlspecialchars($row['attendance_date']) ?></td>
                            <td class="py-3 px-4 font-mono font-bold text-gray-600"><?= htmlspecialchars($row['student_id']) ?></td>
                            <td class="py-3 px-4"><?= htmlspecialchars($row['name']) ?></td>
                            <td class="py-3 px-4">
                                <?php
                                $badgeColor = match($row['status']) {
                                    'Present' => 'bg-green-50 text-green-700 border-green-100',
                                    'Absent'  => 'bg-red-50 text-red-700 border-red-100',
                                    'Late'    => 'bg-amber-50 text-amber-700 border-amber-100',
                                    'Sick'    => 'bg-blue-50 text-blue-700 border-blue-100',
                                };
                                ?>
                                <span class="px-2.5 py-1 text-xs font-bold rounded-full border <?= $badgeColor ?>">
                                    <?= htmlspecialchars($row['status']) ?>
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
</body>
</html>