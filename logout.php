<?php
/**
 * logout.php
 * Destroys the session and redirects to login.
 * ITEL 203 - Smart Order Management System
 */

require_once __DIR__ . '/classes/Auth.php';
$auth = new Auth();
$auth->logout();
// logout() already redirects, so nothing else needed.
