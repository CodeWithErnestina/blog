<?php

require_once __DIR__ . '/constants.php';

// connect to the database (use constants from constants.php)
$connection = mysqli_connect(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);

if (mysqli_connect_errno()) {
    die('Database connection failed: ' . mysqli_connect_error());
}
