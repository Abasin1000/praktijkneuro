<?php
/**
 * Uitloggen: sessie volledig opruimen en terug naar login.
 */
session_start();
$_SESSION = [];
session_destroy();
header('Location: login.php');
exit;
