<?php
// Not logged in? Go to the login page.
if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}