<?php
/*
Full Name: Rahaf AlAstal
University ID: 20230929
*/

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';
ensure_logged_in();

$errors = [];
$edit = null;
$students = fetch_students($pdo);
$advisors = fetch_advisors($pdo);

if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare('DELETE FROM academic_advising_sessions WHERE session_id = ?');
    $stmt->execute([(int)$_GET['delete']]);
    set_flash('success', 'Advising session deleted successfully.');
    redirect('sessions.php');
}

if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM academic_advising_sessions WHERE session_id = ?');
    $stmt->execute([(int)$_GET['edit']]);
    $edit = $stmt->fetch();
}

if (is_post()) {
    $session_id = (int)($_POST['session_id'] ?? 0);
    $student_id = (int)($_POST['student_id'] ?? 0);
    $advisor_id = (int)($_POST['advisor_id'] ?? 0);
    $session_date = trim($_POST['session_date'] ?? '');
    $session_time = trim($_POST['session_time'] ?? '');
    $advising_notes = trim($_POST['advising_notes'] ?? '');
    $recommendations = trim($_POST['recommendations'] ?? '');

    $errors = required_fields($_POST, [
        'student_id' => 'Student',
        'advisor_id' => 'Advisor',
        'session_date' => 'Session date',
        'session_time' => 'Session time',
        'advising_notes' => 'Advising notes',
        'recommendations' => 'Recommendations',
    ]);

    if (!$errors) {
        if ($session_id > 0) {
            $stmt = $pdo->prepare('UPDATE academic_advising_sessions SET student_id=?, advisor_id=?, session_date=?, session_time=?, advising_notes=?, recommendations=? WHERE session_id=?');
            $stmt->execute([$student_id, $advisor_id, $session_date, $session_time, $advising_notes, $recommendations, $session_id]);
            set_flash('success', 'Advising session updated successfully.');
        } else {
            $stmt = $pdo->prepare('INSERT INTO academic_advising_sessions (student_id, advisor_id, session_date, session_time, advising_notes, recommendations) VALUES (?, ?, ?, ?, ?, ?)');
            $stmt->execute([$student_id, $advisor_id, $session_date, $session_time, $advising_notes, $recommendations]);
            set_flash('success', 'Advising session created successfully.');
        }
        redirect('sessions.php');
    }
}

$keyword = trim($_GET['q'] ?? '');
$params = [];
$sql = "SELECT sess.*, CONCAT(st.first_name, ' ', st.last_name) AS student_name, st.university_id, CONCAT(a.first_name, ' ', a.last_name) AS advisor_name
        FROM academic_advising_sessions sess
        JOIN students st ON st.student_id = sess.student_id
        JOIN academic_advisors a ON a.advisor_id = sess.advisor_id";
if ($keyword !== '') {
    $sql .= " WHERE st.university_id LIKE ? OR st.first_name LIKE ? OR st.last_name LIKE ? OR a.first_name LIKE ? OR a.last_name LIKE ? OR sess.advising_notes LIKE ?";
    $params = ["%{$keyword}%", "%{$keyword}%", "%{$keyword}%", "%{$keyword}%", "%{$keyword}%", "%{$keyword}%"];
}
$sql .= " ORDER BY sess.session_date DESC, sess.session_time DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$sessions = $stmt->fetchAll();

$pageTitle = 'Advising Sessions - ' . APP_NAME;
require_once __DIR__ . '/includes/header.php';
?>
<section class="section-title">
    <p class="badge">Academic Advising</p>
    <h1>Advising Sessions</h1>
    <p>Create sessions, update notes, delete sessions, and search session records.</p>
</section>
<?php if ($errors): ?><div class="alert alert-error"><?php foreach ($errors as $error): ?><p><?= e($error) ?></p><?php endforeach; ?></div><?php endif; ?>
<section class="grid two-columns wide-left">
    <form method="post" class="form-card">
        <h2><?= $edit ? 'Edit Session' : 'Create Advising Session' ?></h2>
        <input type="hidden" name="session_id" value="<?= e($edit['session_id'] ?? 0) ?>">
        <label>Student</label>
        <select name="student_id" required><option value="">Select Student</option><?php foreach ($students as $student): ?><option value="<?= e($student['student_id']) ?>" <?= selected($student['student_id'], $edit['student_id'] ?? '') ?>><?= e($student['university_id'] . ' - ' . $student['student_name']) ?></option><?php endforeach; ?></select>
        <label>Advisor</label>
        <select name="advisor_id" required><option value="">Select Advisor</option><?php foreach ($advisors as $advisor): ?><option value="<?= e($advisor['advisor_id']) ?>" <?= selected($advisor['advisor_id'], $edit['advisor_id'] ?? '') ?>><?= e($advisor['advisor_name']) ?></option><?php endforeach; ?></select>
        <div class="form-grid">
            <div><label>Session Date</label><input type="date" name="session_date" value="<?= e($edit['session_date'] ?? date('Y-m-d')) ?>" required></div>
            <div><label>Session Time</label><input type="time" name="session_time" value="<?= e(isset($edit['session_time']) ? substr($edit['session_time'], 0, 5) : date('H:i')) ?>" required></div>
        </div>
        <label>Advising Notes</label>
        <textarea name="advising_notes" rows="4" required><?= e($edit['advising_notes'] ?? '') ?></textarea>
        <label>Recommendations</label>
        <textarea name="recommendations" rows="4" required><?= e($edit['recommendations'] ?? '') ?></textarea>
        <button class="btn primary" type="submit"><?= $edit ? 'Update Session' : 'Create Session' ?></button>
        <?php if ($edit): ?><a class="btn secondary" href="sessions.php">Cancel</a><?php endif; ?>
    </form>
    <div class="panel">
        <div class="panel-header"><h2>Sessions List</h2></div>
        <form class="search-inline" method="get"><input type="search" name="q" value="<?= e($keyword) ?>" placeholder="Search sessions..."><button class="btn small">Search</button></form>
        <div class="table-wrap"><table>
            <thead><tr><th>Date</th><th>Student</th><th>Advisor</th><th>Notes</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($sessions as $session): ?>
                <tr>
                    <td><?= e($session['session_date'] . ' ' . substr($session['session_time'], 0, 5)) ?></td>
                    <td><?= e($session['university_id'] . ' - ' . $session['student_name']) ?></td>
                    <td><?= e($session['advisor_name']) ?></td>
                    <td><?= e(strlen($session['advising_notes']) > 70 ? substr($session['advising_notes'], 0, 70) . '...' : $session['advising_notes']) ?></td>
                    <td class="actions"><a href="sessions.php?edit=<?= e($session['session_id']) ?>">Edit</a><a class="danger" onclick="return confirm('Delete this session?')" href="sessions.php?delete=<?= e($session['session_id']) ?>">Delete</a></td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$sessions): ?><tr><td colspan="5">No sessions found.</td></tr><?php endif; ?>
            </tbody>
        </table></div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
