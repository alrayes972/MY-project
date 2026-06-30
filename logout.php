<?php
/*
Full Name: Rahaf AlAstal
University ID: 20230929
*/

require_once __DIR__ . '/includes/auth.php';
$_SESSION = [];
session_destroy();
header('Location: login.php');
exit;
