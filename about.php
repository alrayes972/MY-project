<?php
/*
Full Name: Rahaf AlAstal
University ID: 20230929
*/

require_once __DIR__ . '/includes/config.php';
$pageTitle = 'About - ' . APP_NAME;
require_once __DIR__ . '/includes/header.php';
?>
<section class="section-title center">
    <p class="badge">About</p>
    <h1>About Academic Advising</h1>
    <p>
        This application helps academic advisors organize student academic records, assign advisors,
        follow academic progress, register courses, and document advising sessions.
    </p>
</section>
<section class="cards three">
    <article class="card"><h3>Front-End</h3><p>HTML5 and CSS3 pages with navigation, forms, tables, and shared style.</p></article>
    <article class="card"><h3>Back-End</h3><p>PHP pages handle login, form submission, search, reports, and database operations.</p></article>
    <article class="card"><h3>Database</h3><p>MySQL tables store departments, advisors, students, courses, registrations, and sessions.</p></article>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
