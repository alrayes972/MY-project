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

if (isset($_GET['delete'])) {
    try {
        $stmt = $pdo->prepare('DELETE FROM departments WHERE department_id = ?');
        $stmt->execute([(int)$_GET['delete']]);
        set_flash('success', 'Department deleted successfully.');
    } catch (PDOException $e) {
        set_flash('error', 'Cannot delete this department because it is linked with other records.');
    }
    redirect('departments.php');
}

if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM departments WHERE department_id = ?');
    $stmt->execute([(int)$_GET['edit']]);
    $edit = $stmt->fetch();
}

if (is_post()) {
    $department_id = (int)($_POST['department_id'] ?? 0);
    $department_name = trim($_POST['department_name'] ?? '');
    $department_code = trim($_POST['department_code'] ?? '');
    $office_location = trim($_POST['office_location'] ?? '');

    $errors = required_fields($_POST, [
        'department_name' => 'Department name',
        'department_code' => 'Department code',
        'office_location' => 'Office location',
    ]);

    if (!$errors) {
        try {
            if ($department_id > 0) {
                $stmt = $pdo->prepare('UPDATE departments SET department_name=?, department_code=?, office_location=? WHERE department_id=?');
                $stmt->execute([$department_name, $department_code, $office_location, $department_id]);
                set_flash('success', 'Department updated successfully.');
            } else {
                $stmt = $pdo->prepare('INSERT INTO departments (department_name, department_code, office_location) VALUES (?, ?, ?)');
                $stmt->execute([$department_name, $department_code, $office_location]);
                set_flash('success', 'Department added successfully.');
            }
            redirect('departments.php');
        } catch (PDOException $e) {
            $errors[] = 'Department code must be unique.';
        }
    }
}

$departments = $pdo->query('SELECT * FROM departments ORDER BY department_name')->fetchAll();
$pageTitle = 'Departments - ' . APP_NAME;
require_once __DIR__ . '/includes/header.php';
?>
<section class="section-title">
    <p class="badge">Department Management</p>
    <h1>Departments</h1>
    <p>Add, edit, delete, and view academic departments.</p>
</section>
<?php if ($errors): ?><div class="alert alert-error"><?php foreach ($errors as $error): ?><p><?= e($error) ?></p><?php endforeach; ?></div><?php endif; ?>
<section class="grid two-columns">
    <form method="post" class="form-card">
        <h2><?= $edit ? 'Edit Department' : 'Add Department' ?></h2>
        <input type="hidden" name="department_id" value="<?= e($edit['department_id'] ?? 0) ?>">
        <label>Department Name</label>
        <input type="text" name="department_name" value="<?= e($edit['department_name'] ?? '') ?>" required>
        <label>Department Code</label>
        <input type="text" name="department_code" value="<?= e($edit['department_code'] ?? '') ?>" required>
        <label>Office Location</label>
        <input type="text" name="office_location" value="<?= e($edit['office_location'] ?? '') ?>" required>
        <button class="btn primary" type="submit"><?= $edit ? 'Update Department' : 'Add Department' ?></button>
        <?php if ($edit): ?><a class="btn secondary" href="departments.php">Cancel</a><?php endif; ?>
    </form>
    <div class="panel">
        <div class="panel-header"><h2>Departments List</h2></div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>ID</th><th>Name</th><th>Code</th><th>Office</th><th>Actions</th></tr></thead>
                <tbody>
                <?php foreach ($departments as $department): ?>
                    <tr>
                        <td><?= e($department['department_id']) ?></td>
                        <td><?= e($department['department_name']) ?></td>
                        <td><?= e($department['department_code']) ?></td>
                        <td><?= e($department['office_location']) ?></td>
                        <td class="actions">
                            <a href="departments.php?edit=<?= e($department['department_id']) ?>">Edit</a>
                            <a class="danger" onclick="return confirm('Delete this department?')" href="departments.php?delete=<?= e($department['department_id']) ?>">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$departments): ?><tr><td colspan="5">No departments found.</td></tr><?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
