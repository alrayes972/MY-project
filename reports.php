<?php
/*
Full Name: Rahaf AlAstal
University ID: 20230929
*/

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';
ensure_logged_in();

$students = $pdo->query("SELECT s.university_id, CONCAT(s.first_name, ' ', s.last_name) AS student_name, s.level, s.cgpa, d.department_name, CONCAT(a.first_name, ' ', a.last_name) AS advisor_name
    FROM students s JOIN departments d ON d.department_id = s.department_id JOIN academic_advisors a ON a.advisor_id = s.advisor_id ORDER BY s.first_name, s.last_name")->fetchAll();
$advisors = $pdo->query("SELECT CONCAT(a.first_name, ' ', a.last_name) AS advisor_name, a.university_email, a.office_number, d.department_name
    FROM academic_advisors a JOIN departments d ON d.department_id = a.department_id ORDER BY advisor_name")->fetchAll();
$departments = $pdo->query('SELECT * FROM departments ORDER BY department_name')->fetchAll();
$registeredCourses = $pdo->query("SELECT r.semester, r.academic_year, s.university_id, CONCAT(s.first_name, ' ', s.last_name) AS student_name, c.course_code, c.course_name
    FROM student_registrations r JOIN students s ON s.student_id = r.student_id JOIN courses c ON c.course_id = r.course_id ORDER BY r.academic_year DESC, r.semester, s.first_name")->fetchAll();
$sessions = $pdo->query("SELECT sess.session_date, sess.session_time, CONCAT(st.first_name, ' ', st.last_name) AS student_name, CONCAT(a.first_name, ' ', a.last_name) AS advisor_name, sess.recommendations
    FROM academic_advising_sessions sess JOIN students st ON st.student_id = sess.student_id JOIN academic_advisors a ON a.advisor_id = sess.advisor_id ORDER BY sess.session_date DESC")->fetchAll();

$pageTitle = 'Reports - ' . APP_NAME;
require_once __DIR__ . '/includes/header.php';
?>
<section class="section-title">
    <p class="badge">Reports</p>
    <h1>Reports</h1>
    <p>View lists for students, advisors, departments, registered courses, and advising sessions.</p>
    <button class="btn secondary" onclick="window.print()">Print Reports</button>
</section>
<section class="report-stack">
    <div class="panel report-block"><h2>Students List</h2><div class="table-wrap"><table><thead><tr><th>ID</th><th>Name</th><th>Level</th><th>CGPA</th><th>Department</th><th>Advisor</th></tr></thead><tbody><?php foreach ($students as $row): ?><tr><td><?= e($row['university_id']) ?></td><td><?= e($row['student_name']) ?></td><td><?= e($row['level']) ?></td><td><?= e($row['cgpa']) ?></td><td><?= e($row['department_name']) ?></td><td><?= e($row['advisor_name']) ?></td></tr><?php endforeach; ?></tbody></table></div></div>
    <div class="panel report-block"><h2>Advisors List</h2><div class="table-wrap"><table><thead><tr><th>Name</th><th>Email</th><th>Office</th><th>Department</th></tr></thead><tbody><?php foreach ($advisors as $row): ?><tr><td><?= e($row['advisor_name']) ?></td><td><?= e($row['university_email']) ?></td><td><?= e($row['office_number']) ?></td><td><?= e($row['department_name']) ?></td></tr><?php endforeach; ?></tbody></table></div></div>
    <div class="panel report-block"><h2>Departments</h2><div class="table-wrap"><table><thead><tr><th>Name</th><th>Code</th><th>Office Location</th></tr></thead><tbody><?php foreach ($departments as $row): ?><tr><td><?= e($row['department_name']) ?></td><td><?= e($row['department_code']) ?></td><td><?= e($row['office_location']) ?></td></tr><?php endforeach; ?></tbody></table></div></div>
    <div class="panel report-block"><h2>Registered Courses</h2><div class="table-wrap"><table><thead><tr><th>Student</th><th>Course</th><th>Semester</th><th>Academic Year</th></tr></thead><tbody><?php foreach ($registeredCourses as $row): ?><tr><td><?= e($row['university_id'] . ' - ' . $row['student_name']) ?></td><td><?= e($row['course_code'] . ' - ' . $row['course_name']) ?></td><td><?= e($row['semester']) ?></td><td><?= e($row['academic_year']) ?></td></tr><?php endforeach; ?></tbody></table></div></div>
    <div class="panel report-block"><h2>Academic Advising Sessions</h2><div class="table-wrap"><table><thead><tr><th>Date</th><th>Time</th><th>Student</th><th>Advisor</th><th>Recommendations</th></tr></thead><tbody><?php foreach ($sessions as $row): ?><tr><td><?= e($row['session_date']) ?></td><td><?= e(substr($row['session_time'], 0, 5)) ?></td><td><?= e($row['student_name']) ?></td><td><?= e($row['advisor_name']) ?></td><td><?= e($row['recommendations']) ?></td></tr><?php endforeach; ?></tbody></table></div></div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
