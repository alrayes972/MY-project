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
        $stmt = $pdo->prepare('DELETE FROM academic_advisors WHERE advisor_id = ?');
        $stmt->execute([(int)$_GET['delete']]);
        set_flash('success', 'Advisor deleted successfully.');
    } catch (PDOException $e) {
        set_flash('error', 'Cannot delete this advisor because it is linked with other records.');
    }
    redirect('advisors.php');
}

if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM academic_advisors WHERE advisor_id = ?');
    $stmt->execute([(int)$_GET['edit']]);
    $edit = $stmt->fetch();
}

if (is_post()) {
    $advisor_id = (int)($_POST['advisor_id'] ?? 0);
    $first_name = trim($_POST['first_name'] ?? '');
    $last_name = trim($_POST['last_name'] ?? '');
    $university_email = trim($_POST['university_email'] ?? '');
    $office_number = trim($_POST['office_number'] ?? '');
    $phone_number = trim($_POST['phone_number'] ?? '');
    $department_id = (int)($_POST['department_id'] ?? 0);

    $errors = required_fields($_POST, [
        'first_name' => 'First name',
        'last_name' => 'Last name',
        'university_email' => 'University email',
        'office_number' => 'Office number',
        'phone_number' => 'Phone number',
        'department_id' => 'Department',
    ]);

    if (!$errors && !filter_var($university_email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid university email.';
    }

    if (!$errors) {
        try {
            if ($advisor_id > 0) {
                $stmt = $pdo->prepare('UPDATE academic_advisors SET first_name=?, last_name=?, university_email=?, office_number=?, phone_number=?, department_id=? WHERE advisor_id=?');
                $stmt->execute([$first_name, $last_name, $university_email, $office_number, $phone_number, $department_id, $advisor_id]);
                set_flash('success', 'Advisor updated successfully.');
            } else {
                $stmt = $pdo->prepare('INSERT INTO academic_advisors (first_name, last_name, university_email, office_number, phone_number, department_id) VALUES (?, ?, ?, ?, ?, ?)');
                $stmt->execute([$first_name, $last_name, $university_email, $office_number, $phone_number, $department_id]);
                set_flash('success', 'Advisor added successfully.');
            }
            redirect('advisors.php');
        } catch (PDOException $e) {
            $errors[] = 'University email must be unique.';
        }
    }
}

$keyword = trim($_GET['q'] ?? '');
$params = [];
$sql = "SELECT a.*, d.department_name FROM academic_advisors a JOIN departments d ON d.department_id = a.department_id";
if ($keyword !== '') {
    $sql .= " WHERE a.first_name LIKE ? OR a.last_name LIKE ? OR a.university_email LIKE ?";
    $params = ["%{$keyword}%", "%{$keyword}%", "%{$keyword}%"];
}
$sql .= " ORDER BY a.first_name, a.last_name";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$advisors = $stmt->fetchAll();

$pageTitle = 'Advisors - ' . APP_NAME;
require_once __DIR__ . '/includes/header.php';
?>
<section class="section-title">
    <p class="badge">Advisor Management</p>
    <h1>Academic Advisors</h1>
    <p>Add, edit, delete, and search academic advisors.</p>
</section>
<?php if ($errors): ?><div class="alert alert-error"><?php foreach ($errors as $error): ?><p><?= e($error) ?></p><?php endforeach; ?></div><?php endif; ?>
<section class="grid two-columns">
    <form method="post" class="form-card">
        <h2><?= $edit ? 'Edit Advisor' : 'Add Advisor' ?></h2>
        <input type="hidden" name="advisor_id" value="<?= e($edit['advisor_id'] ?? 0) ?>">
        <div class="form-grid">
            <div><label>First Name</label><input type="text" name="first_name" value="<?= e($edit['first_name'] ?? '') ?>" required></div>
            <div><label>Last Name</label><input type="text" name="last_name" value="<?= e($edit['last_name'] ?? '') ?>" required></div>
        </div>
        <label>University Email</label>
        <input type="email" name="university_email" value="<?= e($edit['university_email'] ?? '') ?>" required>
        <div class="form-grid">
            <div><label>Office Number</label><input type="text" name="office_number" value="<?= e($edit['office_number'] ?? '') ?>" required></div>
            <div><label>Phone Number</label><input type="text" name="phone_number" value="<?= e($edit['phone_number'] ?? '') ?>" required></div>
        </div>
        <label>Department</label>
        <select name="department_id" required>
            <option value="">Select Department</option>
            <?php foreach ($departments as $department): ?>
                <option value="<?= e($department['department_id']) ?>" <?= selected($department['department_id'], $edit['department_id'] ?? '') ?>><?= e($department['department_name']) ?></option>
            <?php endforeach; ?>
        </select>
        <button class="btn primary" type="submit"><?= $edit ? 'Update Advisor' : 'Add Advisor' ?></button>
        <?php if ($edit): ?><a class="btn secondary" href="advisors.php">Cancel</a><?php endif; ?>
    </form>
    <div class="panel">
        <div class="panel-header"><h2>Advisors List</h2></div>
        <form class="search-inline" method="get"><input type="search" name="q" value="<?= e($keyword) ?>" placeholder="Search advisor..."><button class="btn small">Search</button></form>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Department</th><th>Actions</th></tr></thead>
                <tbody>
                <?php foreach ($advisors as $advisor): ?>
                    <tr>
                        <td><?= e($advisor['first_name'] . ' ' . $advisor['last_name']) ?></td>
                        <td><?= e($advisor['university_email']) ?></td>
                        <td><?= e($advisor['phone_number']) ?></td>
                        <td><?= e($advisor['department_name']) ?></td>
                        <td class="actions"><a href="advisors.php?edit=<?= e($advisor['advisor_id']) ?>">Edit</a><a class="danger" onclick="return confirm('Delete this advisor?')" href="advisors.php?delete=<?= e($advisor['advisor_id']) ?>">Delete</a></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$advisors): ?><tr><td colspan="5">No advisors found.</td></tr><?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
