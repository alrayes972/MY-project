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
$departments = fetch_departments($pdo);

if (isset($_GET['delete'])) {
    try {
        $stmt = $pdo->prepare('DELETE FROM courses WHERE course_id = ?');
        $stmt->execute([(int)$_GET['delete']]);
        set_flash('success', 'Course deleted successfully.');
    } catch (PDOException $e) {
        set_flash('error', 'Cannot delete this course because it is linked with registrations.');
    }
    redirect('courses.php');
}

if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM courses WHERE course_id = ?');
    $stmt->execute([(int)$_GET['edit']]);
    $edit = $stmt->fetch();
}

if (is_post()) {
    $course_id = (int)($_POST['course_id'] ?? 0);
    $course_code = trim($_POST['course_code'] ?? '');
    $course_name = trim($_POST['course_name'] ?? '');
    $credit_hours = (int)($_POST['credit_hours'] ?? 0);
    $department_id = (int)($_POST['department_id'] ?? 0);

    $errors = required_fields($_POST, [
        'course_code' => 'Course code',
        'course_name' => 'Course name',
        'credit_hours' => 'Credit hours',
        'department_id' => 'Department',
    ]);

    if (!$errors && ($credit_hours < 1 || $credit_hours > 6)) {
        $errors[] = 'Credit hours must be between 1 and 6.';
    }

    if (!$errors) {
        try {
            if ($course_id > 0) {
                $stmt = $pdo->prepare('UPDATE courses SET course_code=?, course_name=?, credit_hours=?, department_id=? WHERE course_id=?');
                $stmt->execute([$course_code, $course_name, $credit_hours, $department_id, $course_id]);
                set_flash('success', 'Course updated successfully.');
            } else {
                $stmt = $pdo->prepare('INSERT INTO courses (course_code, course_name, credit_hours, department_id) VALUES (?, ?, ?, ?)');
                $stmt->execute([$course_code, $course_name, $credit_hours, $department_id]);
                set_flash('success', 'Course added successfully.');
            }
            redirect('courses.php');
        } catch (PDOException $e) {
            $errors[] = 'Course code must be unique.';
        }
    }
}

$keyword = trim($_GET['q'] ?? '');
$params = [];
$sql = "SELECT c.*, d.department_name FROM courses c JOIN departments d ON d.department_id = c.department_id";
if ($keyword !== '') {
    $sql .= " WHERE c.course_code LIKE ? OR c.course_name LIKE ?";
    $params = ["%{$keyword}%", "%{$keyword}%"];
}
$sql .= " ORDER BY c.course_code";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$courses = $stmt->fetchAll();

$pageTitle = 'Courses - ' . APP_NAME;
require_once __DIR__ . '/includes/header.php';
?>
<section class="section-title">
    <p class="badge">Course Management</p>
    <h1>Courses</h1>
    <p>Add, update, delete, and view courses.</p>
</section>
<?php if ($errors): ?><div class="alert alert-error"><?php foreach ($errors as $error): ?><p><?= e($error) ?></p><?php endforeach; ?></div><?php endif; ?>
<section class="grid two-columns">
    <form method="post" class="form-card">
        <h2><?= $edit ? 'Edit Course' : 'Add Course' ?></h2>
        <input type="hidden" name="course_id" value="<?= e($edit['course_id'] ?? 0) ?>">
        <label>Course Code</label><input type="text" name="course_code" value="<?= e($edit['course_code'] ?? '') ?>" required>
        <label>Course Name</label><input type="text" name="course_name" value="<?= e($edit['course_name'] ?? '') ?>" required>
        <label>Credit Hours</label><input type="number" min="1" max="6" name="credit_hours" value="<?= e($edit['credit_hours'] ?? '') ?>" required>
        <label>Department</label>
        <select name="department_id" required>
            <option value="">Select Department</option>
            <?php foreach ($departments as $department): ?><option value="<?= e($department['department_id']) ?>" <?= selected($department['department_id'], $edit['department_id'] ?? '') ?>><?= e($department['department_name']) ?></option><?php endforeach; ?>
        </select>
        <button class="btn primary" type="submit"><?= $edit ? 'Update Course' : 'Add Course' ?></button>
        <?php if ($edit): ?><a class="btn secondary" href="courses.php">Cancel</a><?php endif; ?>
    </form>
    <div class="panel">
        <div class="panel-header"><h2>Courses List</h2></div>
        <form class="search-inline" method="get"><input type="search" name="q" value="<?= e($keyword) ?>" placeholder="Search course..."><button class="btn small">Search</button></form>
        <div class="table-wrap"><table>
            <thead><tr><th>Code</th><th>Name</th><th>Hours</th><th>Department</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($courses as $course): ?>
                <tr><td><?= e($course['course_code']) ?></td><td><?= e($course['course_name']) ?></td><td><?= e($course['credit_hours']) ?></td><td><?= e($course['department_name']) ?></td><td class="actions"><a href="courses.php?edit=<?= e($course['course_id']) ?>">Edit</a><a class="danger" onclick="return confirm('Delete this course?')" href="courses.php?delete=<?= e($course['course_id']) ?>">Delete</a></td></tr>
            <?php endforeach; ?>
            <?php if (!$courses): ?><tr><td colspan="5">No courses found.</td></tr><?php endif; ?>
            </tbody>
        </table></div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
