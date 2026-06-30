<?php
/*
Full Name: Rahaf AlAstal
University ID: 20230929
*/

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';
ensure_logged_in();

$counts = [
    'Departments' => table_count($pdo, 'departments'),
    'Advisors' => table_count($pdo, 'academic_advisors'),
    'Students' => table_count($pdo, 'students'),
    'Courses' => table_count($pdo, 'courses'),
    'Registrations' => table_count($pdo, 'student_registrations'),
    'Advising Sessions' => table_count($pdo, 'academic_advising_sessions'),
];

$recentSessions = $pdo->query("SELECT s.session_date, s.session_time, CONCAT(st.first_name, ' ', st.last_name) AS student_name, CONCAT(a.first_name, ' ', a.last_name) AS advisor_name
    FROM academic_advising_sessions s
    JOIN students st ON st.student_id = s.student_id
    JOIN academic_advisors a ON a.advisor_id = s.advisor_id
    ORDER BY s.session_date DESC, s.session_time DESC LIMIT 5")->fetchAll();

$pageTitle = 'Dashboard - ' . APP_NAME;
require_once __DIR__ . '/includes/header.php';
?>
<section class="section-title">
    <p class="badge">Dashboard</p>
    <h1>Welcome, <?= e(current_user_name()) ?></h1>
    <p>Quick overview of the academic advising management system.</p>
</section>
<section class="cards stats">
    <?php foreach ($counts as $label => $count): ?>
        <article class="stat-card">
            <span><?= e($label) ?></span>
            <strong><?= e($count) ?></strong>
        </article>
    <?php endforeach; ?>
</section>
<section class="panel">
    <div class="panel-header">
        <h2>Recent Advising Sessions</h2>
        <a class="btn small" href="sessions.php">Manage Sessions</a>
    </div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Date</th><th>Time</th><th>Student</th><th>Advisor</th></tr></thead>
            <tbody>
            <?php foreach ($recentSessions as $session): ?>
                <tr>
                    <td><?= e($session['session_date']) ?></td>
                    <td><?= e(substr($session['session_time'], 0, 5)) ?></td>
                    <td><?= e($session['student_name']) ?></td>
                    <td><?= e($session['advisor_name']) ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$recentSessions): ?><tr><td colspan="4">No sessions yet.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
