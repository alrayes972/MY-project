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
$advisors = fetch_advisors($pdo);
$levels = ['First', 'Second', 'Third', 'Fourth', 'Fifth'];
$genders = ['Male', 'Female'];

if (isset($_GET['delete'])) {
    try {
        $stmt = $pdo->prepare('DELETE FROM students WHERE student_id = ?');
        $stmt->execute([(int)$_GET['delete']]);
        set_flash('success', 'Student deleted successfully.');
    } catch (PDOException $e) {
        set_flash('error', 'Cannot delete this student because it is linked with registrations or sessions.');
    }
    redirect('students.php');
}

if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM students WHERE student_id = ?');
    $stmt->execute([(int)$_GET['edit']]);
    $edit = $stmt->fetch();
}

if (is_post()) {
    $student_id = (int)($_POST['student_id'] ?? 0);
    $university_id = trim($_POST['university_id'] ?? '');
    $first_name = trim($_POST['first_name'] ?? '');
    $last_name = trim($_POST['last_name'] ?? '');
    $gender = trim($_POST['gender'] ?? '');
    $date_of_birth = trim($_POST['date_of_birth'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $mobile = trim($_POST['mobile'] ?? '');
    $level = trim($_POST['level'] ?? '');
    $cgpa = number_or_null($_POST['cgpa'] ?? null);
    $department_id = (int)($_POST['department_id'] ?? 0);
    $advisor_id = (int)($_POST['advisor_id'] ?? 0);

    $errors = required_fields($_POST, [
        'university_id' => 'University ID',
        'first_name' => 'First name',
        'last_name' => 'Last name',
        'gender' => 'Gender',
        'date_of_birth' => 'Date of birth',
        'email' => 'Email',
        'mobile' => 'Mobile',
        'level' => 'Level',
        'cgpa' => 'CGPA',
        'department_id' => 'Department',
        'advisor_id' => 'Advisor',
    ]);

    if (!$errors && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }
    if (!$errors && ($cgpa < 0 || $cgpa > 4)) {
        $errors[] = 'CGPA must be between 0 and 4.';
    }

    if (!$errors) {
        try {
            if ($student_id > 0) {
                $stmt = $pdo->prepare('UPDATE students SET university_id=?, first_name=?, last_name=?, gender=?, date_of_birth=?, email=?, mobile=?, level=?, cgpa=?, department_id=?, advisor_id=? WHERE student_id=?');
                $stmt->execute([$university_id, $first_name, $last_name, $gender, $date_of_birth, $email, $mobile, $level, $cgpa, $department_id, $advisor_id, $student_id]);
                set_flash('success', 'Student updated successfully.');
            } else {
                $stmt = $pdo->prepare('INSERT INTO students (university_id, first_name, last_name, gender, date_of_birth, email, mobile, level, cgpa, department_id, advisor_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
                $stmt->execute([$university_id, $first_name, $last_name, $gender, $date_of_birth, $email, $mobile, $level, $cgpa, $department_id, $advisor_id]);
                set_flash('success', 'Student added successfully.');
            }
            redirect('students.php');
        } catch (PDOException $e) {
            $errors[] = 'University ID and email must be unique.';
        }
    }
}

$keyword = trim($_GET['q'] ?? '');
$params = [];
$sql = "SELECT s.*, d.department_name, CONCAT(a.first_name, ' ', a.last_name) AS advisor_name
        FROM students s
        JOIN departments d ON d.department_id = s.department_id
        JOIN academic_advisors a ON a.advisor_id = s.advisor_id";
if ($keyword !== '') {
    $sql .= " WHERE s.university_id LIKE ? OR s.first_name LIKE ? OR s.last_name LIKE ? OR s.email LIKE ?";
    $params = ["%{$keyword}%", "%{$keyword}%", "%{$keyword}%", "%{$keyword}%"];
}
$sql .= " ORDER BY s.first_name, s.last_name";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$students = $stmt->fetchAll();

$pageTitle = 'Students - ' . APP_NAME;
require_once __DIR__ . '/includes/header.php';
?>
<section class="section-title">
    <p class="badge">Student Management</p>
    <h1>Students</h1>
    <p>Add, update, delete, view, and search student records.</p>
</section>
<?php if ($errors): ?><div class="alert alert-error"><?php foreach ($errors as $error): ?><p><?= e($error) ?></p><?php endforeach; ?></div><?php endif; ?>
<section class="grid two-columns wide-left">
    <form method="post" class="form-card">
        <h2><?= $edit ? 'Edit Student' : 'Add Student' ?></h2>
        <input type="hidden" name="student_id" value="<?= e($edit['student_id'] ?? 0) ?>">
        <div class="form-grid">
            <div><label>University ID</label><input type="text" name="university_id" value="<?= e($edit['university_id'] ?? '') ?>" required></div>
            <div><label>Level</label><select name="level" required><option value="">Select</option><?php foreach ($levels as $level): ?><option value="<?= e($level) ?>" <?= selected($level, $edit['level'] ?? '') ?>><?= e($level) ?></option><?php endforeach; ?></select></div>
        </div>
        <div class="form-grid">
            <div><label>First Name</label><input type="text" name="first_name" value="<?= e($edit['first_name'] ?? '') ?>" required></div>
            <div><label>Last Name</label><input type="text" name="last_name" value="<?= e($edit['last_name'] ?? '') ?>" required></div>
        </div>
        <div class="form-grid">
            <div><label>Gender</label><select name="gender" required><option value="">Select</option><?php foreach ($genders as $gender): ?><option value="<?= e($gender) ?>" <?= selected($gender, $edit['gender'] ?? '') ?>><?= e($gender) ?></option><?php endforeach; ?></select></div>
            <div><label>Date of Birth</label><input type="date" name="date_of_birth" value="<?= e($edit['date_of_birth'] ?? '') ?>" required></div>
        </div>
        <div class="form-grid">
            <div><label>Email</label><input type="email" name="email" value="<?= e($edit['email'] ?? '') ?>" required></div>
            <div><label>Mobile</label><input type="text" name="mobile" value="<?= e($edit['mobile'] ?? '') ?>" required></div>
        </div>
        <div class="form-grid">
            <div><label>CGPA</label><input type="number" step="0.01" min="0" max="4" name="cgpa" value="<?= e($edit['cgpa'] ?? '') ?>" required></div>
            <div><label>Department</label><select name="department_id" required><option value="">Select</option><?php foreach ($departments as $department): ?><option value="<?= e($department['department_id']) ?>" <?= selected($department['department_id'], $edit['department_id'] ?? '') ?>><?= e($department['department_name']) ?></option><?php endforeach; ?></select></div>
        </div>
        <label>Advisor</label>
        <select name="advisor_id" required><option value="">Select Advisor</option><?php foreach ($advisors as $advisor): ?><option value="<?= e($advisor['advisor_id']) ?>" <?= selected($advisor['advisor_id'], $edit['advisor_id'] ?? '') ?>><?= e($advisor['advisor_name']) ?></option><?php endforeach; ?></select>
        <button class="btn primary" type="submit"><?= $edit ? 'Update Student' : 'Add Student' ?></button>
        <?php if ($edit): ?><a class="btn secondary" href="students.php">Cancel</a><?php endif; ?>
    </form>
    <div class="panel">
        <div class="panel-header"><h2>Students List</h2></div>
        <form class="search-inline" method="get"><input type="search" name="q" value="<?= e($keyword) ?>" placeholder="Search student..."><button class="btn small">Search</button></form>
        <div class="table-wrap">
            <table>
                <thead><tr><th>University ID</th><th>Name</th><th>Level</th><th>CGPA</th><th>Department</th><th>Advisor</th><th>Actions</th></tr></thead>
                <tbody>
                <?php foreach ($students as $student): ?>
                    <tr>
                        <td><?= e($student['university_id']) ?></td>
                        <td><?= e($student['first_name'] . ' ' . $student['last_name']) ?></td>
                        <td><?= e($student['level']) ?></td>
                        <td><?= e($student['cgpa']) ?></td>
                        <td><?= e($student['department_name']) ?></td>
                        <td><?= e($student['advisor_name']) ?></td>
                        <td class="actions"><a href="students.php?edit=<?= e($student['student_id']) ?>">Edit</a><a class="danger" onclick="return confirm('Delete this student?')" href="students.php?delete=<?= e($student['student_id']) ?>">Delete</a></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$students): ?><tr><td colspan="7">No students found.</td></tr><?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
