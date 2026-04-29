<?php
/**
 * index.php - Redirect root to login or dashboard.
 * ITEL 203 - Smart Order Management System
 */

session_start();
if (!empty($_SESSION['logged_in'])) {
    header('Location: pages/dashboard.php');
} else {
    header('Location: login.php');
}
exit;
