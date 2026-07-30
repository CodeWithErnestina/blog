<?php
require_once __DIR__ . '/config/constants.php';
require_once __DIR__ . '/config/database.php';

session_start();

if (isset($_POST['submit'])) {
    $username_email = filter_var($_POST['username_email'] ?? '', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $password = filter_var($_POST['password'] ?? '', FILTER_SANITIZE_FULL_SPECIAL_CHARS);

    if (!$username_email) {
        $_SESSION['signin'] = 'Username or Email required';
    } elseif (!$password) {
        $_SESSION['signin'] = 'Password required';
    } else {
        $username_email = mysqli_real_escape_string($connection, $username_email);
        $fetch_user_query = "SELECT * FROM users WHERE username='$username_email' OR email='$username_email'";
        $fetch_user_result = mysqli_query($connection, $fetch_user_query);

        if ($fetch_user_result && mysqli_num_rows($fetch_user_result) === 1) {
            $user_record = mysqli_fetch_assoc($fetch_user_result);
            $db_password = $user_record['password'] ?? '';

            if (password_verify($password, $db_password)) {
                $_SESSION['user-id'] = $user_record['id'];

                if ($user_record['is_admin'] == 1) {
                    $_SESSION['user_is_admin'] = true;
                }

                header('Location: ' . ROOT_URL . 'admin/');
                die();
            }

            $_SESSION['signin'] = 'Please check your input';
        } else {
            $_SESSION['signin'] = 'User not found';
        }
    }
    // if any problem redirect to sigin page with login data
    if (isset($_SESSION['signin'])) {
        $_SESSION['signin-data'] = $_POST;
        header('Location: ' . ROOT_URL . 'signin.php');
        die();
    }
} else {
    header('Location: ' . ROOT_URL . 'signin.php');
    die();
}