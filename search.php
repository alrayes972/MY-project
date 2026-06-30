<?php
/*
Full Name: Rahaf AlAstal
University ID: 20230929
*/

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';
ensure_logged_in();

$keyword = trim($_GET['q'] ?? '');
$students = [];
$advisors = [];
$courses = [];
$sessions = [];

if ($keyword !== '') {
    $like = "%{$keyword}%";

    $stmt = $pdo->prepare("SELECT s.university_id, CONCAT(s.first_name, ' ', s.last_name) AS student_name, s.email, s.level, s.cgpa, d.department_name
        FROM students s JOIN departments d ON d.department_id = s.department_id
        WHERE s.university_id LIKE ? OR s.first_name LIKE ? OR s.last_name LIKE ? OR s.email LIKE ?
        ORDER BY s.first_name, s.last_name");
    $stmt->execute([$like, $like, $like, $like]);
    $students = $stmt->fetchAll();

    $stmt = $pdo->prepare("SELECT CONCAT(a.first_name, ' ', a.last_name) AS advisor_name, a.university_email, a.phone_number, d.department_name
        FROM academic_advisors a JOIN departments d ON d.department_id = a.department_id
        WHERE a.first_name LIKE ? OR a.last_name LIKE ? OR a.university_email LIKE ?
        ORDER BY a.first_name, a.last_name");
    $stmt->execute([$like, $like, $like]);
    $advisors = $stmt->fetchAll();

    $stmt = $pdo->prepare("SELECT c.course_code, c.course_name, c.credit_hours, d.department_name
        FROM courses c JOIN departments d ON d.department_id = c.department_id
        WHERE c.course_code LIKE ? OR c.course_name LIKE ?
        ORDER BY c.course_code");
    $stmt->execute([$like, $like]);
    $courses = $stmt->fetchAll();

    $stmt = $pdo->prepare("SELECT sess.session_date, CONCAT(st.first_name, ' ', st.last_name) AS student_name, CONCAT(a.first_name, ' ', a.last_name) AS advisor_name, sess.advising_notes
        FROM academic_advising_sessions sess
        JOIN students st ON st.student_id = sess.student_id
        JOIN academic_advisors a ON a.advisor_id = sess.advisor_id
        WHERE st.university_id LIKE ? OR st.first_name LIKE ? OR st.last_name LIKE ? OR a.first_name LIKE ? OR a.last_name LIKE ? OR sess.advising_notes LIKE ?
        ORDER BY sess.session_date DESC");
    $stmt->execute([$like, $like, $like, $like, $like, $like]);
    $sessions = $stmt->fetchAll();
}

$pageTitle = 'Search - ' . APP_NAME;
require_once __DIR__ . '/includes/header.php';
?>
<section class="section-title center">
    <p class="badge">Reports & Search</p>
    <h1>Global Search</h1>
    <p>Search students, advisors, courses, and advising sessions from one page.</p>
</section>
<form class="global-search" method="get">
    <input type="search" name="q" value="<?= e($keyword) ?>" placeholder="Enter name, ID, email, course code, or notes..." required>
    <button class="btn primary" type="submit">Search</button>
</form>

<?php if ($keyword !== ''): ?>
<section class="cards search-results">
    <article class="panel"><h2>Students</h2><div class="table-wrap"><table><thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Level</th><th>CGPA</th><th>Department</th></tr></thead><tbody><?php foreach ($students as $row): ?><tr><td><?= e($row['university_id']) ?></td><td><?= e($row['student_name']) ?></td><td><?= e($row['email']) ?></td><td><?= e($row['level']) ?></td><td><?= e($row['cgpa']) ?></td><td><?= e($row['department_name']) ?></td></tr><?php endforeach; ?><?php if (!$students): ?><tr><td colspan="6">No results.</td></tr><?php endif; ?></tbody></table></div></article>
    <article class="panel"><h2>Advisors</h2><div class="table-wrap"><table><thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Department</th></tr></thead><tbody><?php foreach ($advisors as $row): ?><tr><td><?= e($row['advisor_name']) ?></td><td><?= e($row['university_email']) ?></td><td><?= e($row['phone_number']) ?></td><td><?= e($row['department_name']) ?></td></tr><?php endforeach; ?><?php if (!$advisors): ?><tr><td colspan="4">No results.</td></tr><?php endif; ?></tbody></table></div></article>
    <article class="panel"><h2>Courses</h2><div class="table-wrap"><table><thead><tr><th>Code</th><th>Name</th><th>Hours</th><th>Department</th></tr></thead><tbody><?php foreach ($courses as $row): ?><tr><td><?= e($row['course_code']) ?></td><td><?= e($row['course_name']) ?></td><td><?= e($row['credit_hours']) ?></td><td><?= e($row['department_name']) ?></td></tr><?php endforeach; ?><?php if (!$courses): ?><tr><td colspan="4">No results.</td></tr><?php endif; ?></tbody></table></div></article>
    <article class="panel"><h2>Sessions</h2><div class="table-wrap"><table><thead><tr><th>Date</th><th>Student</th><th>Advisor</th><th>Notes</th></tr></thead><tbody><?php foreach ($sessions as $row): ?><tr><td><?= e($row['session_date']) ?></td><td><?= e($row['student_name']) ?></td><td><?= e($row['advisor_name']) ?></td><td><?= e($row['advising_notes']) ?></td></tr><?php endforeach; ?><?php if (!$sessions): ?><tr><td colspan="4">No results.</td></tr><?php endif; ?></tbody></table></div></article>
</section>
<?php endif; ?>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
