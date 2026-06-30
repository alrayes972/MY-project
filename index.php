<?php
/*
Full Name: Rahaf AlAstal
University ID: 20230929
*/

require_once __DIR__ . '/includes/config.php';
$pageTitle = 'Home - ' . APP_NAME;
require_once __DIR__ . '/includes/header.php';
?>
<section class="hero">
    <div class="hero-text">
        <p class="badge">Academic Advising</p>
        <h1>Academic Advising Student Management System</h1>
        <p>
            Manage students, departments, advisors, courses, registrations,
            and advising sessions from one system.
        </p>
        <div class="hero-actions">
            <a class="btn primary" href="login.php">Login to System</a>
            <a class="btn secondary" href="about.php">About System</a>
        </div>
    </div>
    <div class="hero-card">
        <img src="assets/images/advising-banner.svg" alt="Academic advising system illustration">
        <h3>System Modules</h3>
        <ul class="feature-list">
            <li>Student Management</li>
            <li>Advisor Management</li>
            <li>Course Registration</li>
            <li>Academic Advising Sessions</li>
            <li>Reports and Search</li>
        </ul>
    </div>
</section>
<section class="cards three">
    <article class="card">
        <h3>Student Records</h3>
        <p>Store student academic data and advisor information in the database.</p>
    </article>
    <article class="card">
        <h3>CRUD Operations</h3>
        <p>Add, view, update, delete, and search important system data.</p>
    </article>
    <article class="card">
        <h3>Page Layout</h3>
        <p>The pages are arranged with clear navigation, forms, tables, and reports.</p>
    </article>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
