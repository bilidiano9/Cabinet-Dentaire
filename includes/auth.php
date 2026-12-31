<?php
// Staff pages only
if (($_SESSION['role'] ?? '') !== 'staff') {
    header('Location: login.php');
    exit;
}