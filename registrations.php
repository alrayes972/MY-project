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
$courses = fetch_courses($pdo);

if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare('DELETE FROM student_registrations WHERE registration_id = ?');
    $stmt->execute([(int)$_GET['delete']]);
    set_flash('success', 'Registration deleted successfully.');
    redirect('registrations.php');
}

if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM student_registrations WHERE registration_id = ?');
    $stmt->execute([(int)$_GET['edit']]);
    $edit = $stmt->fetch();
}

if (is_post()) {
    $registration_id = (int)($_POST['registration_id'] ?? 0);
    $student_id = (int)($_POST['student_id'] ?? 0);
    $course_id = (int)($_POST['course_id'] ?? 0);
    $semester = trim($_POST['semester'] ?? '');
    $academic_year = trim($_POST['academic_year'] ?? '');
    $registration_date = trim($_POST['registration_date'] ?? '');

    $errors = required_fields($_POST, [
        'student_id' => 'Student',
        'course_id' => 'Course',
        'semester' => 'Semester',
        'academic_year' => 'Academic year',
        'registration_date' => 'Registration date',
    ]);

    if (!$errors) {
        try {
            if ($registration_id > 0) {
                $stmt = $pdo->prepare('UPDATE student_registrations SET student_id=?, course_id=?, semester=?, academic_year=?, registration_date=? WHERE registration_id=?');
                $stmt->execute([$student_id, $course_id, $semester, $academic_year, $registration_date, $registration_id]);
                set_flash('success', 'Registration updated successfully.');
            } else {
                $stmt = $pdo->prepare('INSERT INTO student_registrations (student_id, course_id, semester, academic_year, registration_date) VALUES (?, ?, ?, ?, ?)');
                $stmt->execute([$student_id, $course_id, $semester, $academic_year, $registration_date]);
                set_flash('success', 'Student registered in course successfully.');
            }
            redirect('registrations.php');
        } catch (PDOException $e) {
            $errors[] = 'This student is already registered in this course for the selected semester and year.';
        }
    }
}

$sql = "SELECT r.*, s.university_id, CONCAT(s.first_name, ' ', s.last_name) AS student_name, c.course_code, c.course_name
        FROM student_registrations r
        JOIN students s ON s.student_id = r.student_id
        JOIN courses c ON c.course_id = r.course_id
        ORDER BY r.registration_date DESC";
$registrations = $pdo->query($sql)->fetchAll();

$pageTitle = 'Registration - ' . APP_NAME;
require_once __DIR__ . '/includes/header.php';
?>
<section class="section-title">
    <p class="badge">Student Registration</p>
    <h1>Course Registration</h1>
    <p>Register students in courses and view registered courses.</p>
</section>
<?php if ($errors): ?><div class="alert alert-error"><?php foreach ($errors as $error): ?><p><?= e($error) ?></p><?php endforeach; ?></div><?php endif; ?>
<section class="grid two-columns">
    <form method="post" class="form-card">
        <h2><?= $edit ? 'Edit Registration' : 'Register Student' ?></h2>
        <input type="hidden" name="registration_id" value="<?= e($edit['registration_id'] ?? 0) ?>">
        <label>Student</label>
        <select name="student_id" required><option value="">Select Student</option><?php foreach ($students as $student): ?><option value="<?= e($student['student_id']) ?>" <?= selected($student['student_id'], $edit['student_id'] ?? '') ?>><?= e($student['university_id'] . ' - ' . $student['student_name']) ?></option><?php endforeach; ?></select>
        <label>Course</label>
        <select name="course_id" required><option value="">Select Course</option><?php foreach ($courses as $course): ?><option value="<?= e($course['course_id']) ?>" <?= selected($course['course_id'], $edit['course_id'] ?? '') ?>><?= e($course['course_title']) ?></option><?php endforeach; ?></select>
        <div class="form-grid">
            <div><label>Semester</label><input type="text" name="semester" value="<?= e($edit['semester'] ?? 'First') ?>" required></div>
            <div><label>Academic Year</label><input type="text" name="academic_year" value="<?= e($edit['academic_year'] ?? '2025/2026') ?>" required></div>
        </div>
        <label>Registration Date</label>
        <input type="date" name="registration_date" value="<?= e($edit['registration_date'] ?? date('Y-m-d')) ?>" required>
        <button class="btn primary" type="submit"><?= $edit ? 'Update Registration' : 'Register Student' ?></button>
        <?php if ($edit): ?><a class="btn secondary" href="registrations.php">Cancel</a><?php endif; ?>
    </form>
    <div class="panel">
        <div class="panel-header"><h2>Registered Courses</h2></div>
        <div class="table-wrap"><table>
            <thead><tr><th>Student</th><th>Course</th><th>Semester</th><th>Year</th><th>Date</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($registrations as $registration): ?>
                <tr>
                    <td><?= e($registration['university_id'] . ' - ' . $registration['student_name']) ?></td>
                    <td><?= e($registration['course_code'] . ' - ' . $registration['course_name']) ?></td>
                    <td><?= e($registration['semester']) ?></td>
                    <td><?= e($registration['academic_year']) ?></td>
                    <td><?= e($registration['registration_date']) ?></td>
                    <td class="actions"><a href="registrations.php?edit=<?= e($registration['registration_id']) ?>">Edit</a><a class="danger" onclick="return confirm('Delete this registration?')" href="registrations.php?delete=<?= e($registration['registration_id']) ?>">Delete</a></td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$registrations): ?><tr><td colspan="6">No registrations found.</td></tr><?php endif; ?>
            </tbody>
        </table></div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
