<?php
/*
Full Name: Rahaf AlAstal
University ID: 20230929
*/

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

$contactErrors = [];
$contactSuccess = '';
$name = '';
$email = '';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name === '') {
        $contactErrors[] = 'Name is required.';
    }
    if ($email === '') {
        $contactErrors[] = 'Email is required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $contactErrors[] = 'Please enter a valid email address.';
    }
    if ($message === '') {
        $contactErrors[] = 'Message is required.';
    }

    if (!$contactErrors) {
        $contactSuccess = 'Your message has been received by the academic advising office.';
        $name = $email = $message = '';
    }
}

$pageTitle = 'Contact - ' . APP_NAME;
require_once __DIR__ . '/includes/header.php';
?>
<section class="section-title center">
    <p class="badge">Contact</p>
    <h1>Contact Academic Advising Office</h1>
    <p>For academic advising support, use the contact information below.</p>
</section>
<section class="grid two-columns">
    <div class="card">
        <h2>Office Information</h2>
        <p><strong>Email:</strong> advising@university.edu</p>
        <p><strong>Phone:</strong> +970-000-000-000</p>
        <p><strong>Location:</strong> Software Engineering Department</p>
    </div>
    <form class="form-card" method="post" action="contact.php">
        <h2>Send Message</h2>
        <?php if ($contactSuccess): ?>
            <div class="alert alert-success"><?= e($contactSuccess) ?></div>
        <?php endif; ?>
        <?php foreach ($contactErrors as $error): ?>
            <div class="alert alert-error"><?= e($error) ?></div>
        <?php endforeach; ?>
        <label>Name</label>
        <input type="text" name="name" value="<?= e($name) ?>" placeholder="Your name">
        <label>Email</label>
        <input type="email" name="email" value="<?= e($email) ?>" placeholder="Your email">
        <label>Message</label>
        <textarea name="message" rows="5" placeholder="Write your message here"><?= e($message) ?></textarea>
        <button class="btn primary" type="submit">Send Message</button>
    </form>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
