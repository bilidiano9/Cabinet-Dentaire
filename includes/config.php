<?php
 // TODO 1: set the timezone to your city
date_default_timezone_set('Africa/Algiers');

// TODO 2: create a variable $clinicName with your clinic's name
$clinicName = "Cabinet Dentaire BRAC";
session_start();

if (in_array($_GET['lang'] ?? '', ['en', 'fr', 'ar'], true)) {
    $_SESSION['lang'] = $_GET['lang'];
}
$lang = $_SESSION['lang'] ?? 'en';
$t = require __DIR__ . "/../lang/$lang.php";
require_once __DIR__ . '/csrf.php';