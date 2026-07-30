<?php


require_once __DIR__ . '/config/constants.php';
require_once __DIR__ . '/config/database.php';

session_start();

// get signup form data if signup button was clicked
if (isset($_POST['submit'])) {
    $firstname = filter_var($_POST['firstname'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $lastname = filter_var($_POST['lastname'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $username = filter_var($_POST['username'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $createpassword = filter_var($_POST['createpassword'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $confirmpassword = filter_var($_POST['confirmpassword'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $avatar = $_FILES['avatar'] ?? null;

    // Store sanitized values in session for preview on signin.logic.php
    
    // TODO: Add validation, password hashing, database insertion, and avatar handling here.

    // Validation checks - show one message at a time in the existing red alert
    if (!$firstname) {
        $_SESSION['signup'] = "Please enter your first Name";
    } elseif (!$lastname) {
        $_SESSION['signup'] = "Please enter your last Name";
    } elseif (!$username) {
        $_SESSION['signup'] = "Please enter your Username";
    } elseif (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['signup'] = "Please enter a valid email";
    } elseif (strlen($createpassword) < 8) {
        $_SESSION['signup'] = "Password should be 8+ characters";
    } elseif ($createpassword !== $confirmpassword) {
        $_SESSION['signup'] = "Passwords do not match";
    } elseif (!$avatar || empty($avatar['name'])) {
        $_SESSION['signup'] = "Please add avatar";
    } else {
        //hash password
        $hashed_password = password_hash($createpassword, PASSWORD_DEFAULT);

        $user_check_query = "SELECT * FROM users WHERE username='$username' OR email='$email'";
        $user_check_result = mysqli_query($connection, $user_check_query);
        if (mysqli_num_rows($user_check_result) > 0) {
            $_SESSION['signup'] = "Username or Email already exist";
        } else {
            //Work on avatar
            //rename avatar
            $time = time(); // make each image unique
            $avatar_name = $time . $avatar['name'];
            $avatar_tmp_name = $avatar['tmp_name'];
            $avatar_destination_path = 'images/' . $avatar_name;

            //make sure file is an image
            $allowed_files = ['png', 'jpg', 'jpeg'];
            $extension = explode('.', $avatar_name);
            $extension = strtolower(end($extension));
            if (in_array($extension, $allowed_files)) {
                //make sure image is not too large
                if ($avatar['size'] < 1000000) {
                    //upload avatar
                    if (!move_uploaded_file($avatar_tmp_name, $avatar_destination_path)) {
                        $_SESSION['signup'] = "Failed to upload avatar";
                    }
                } else {
                    $_SESSION['signup'] = "file size too big. Should be less than 1MB";
                }
            } else {
                $_SESSION['signup'] = "file should be png, jpg, or jpeg";
            }
        }
    }

    // redirect back to signup page if there was any problem
    if (!empty($_SESSION['signup'])) {
        // pass form data back to signup page
        $_SESSION['signup-data'] = $_POST;
        header('Location: ' . ROOT_URL . 'signup.php');
        die();
    } else {
        // insert new user into users table
        $insert_user_query = "INSERT INTO users (firstname, lastname, username, email, password, avatar, is_admin) 
        VALUES('$firstname', '$lastname', '$username', '$email', '$hashed_password', '$avatar_name', 0)";

        $insert_user_result = mysqli_query($connection, $insert_user_query);

        if (mysqli_errno($connection)) {
            // database error: redirect back with a message
            $_SESSION['signup'] = 'Database error: ' . mysqli_error($connection);
            header('Location: ' . ROOT_URL . 'signup.php');
            die();
        } else {
            // redirect to the login page with success message
            $_SESSION['signup-success'] = 'Registration successful. Please Log in';
            header('Location: ' . ROOT_URL . 'signin.php');
            die();
        }
    }
} else {
    // If button was not clicked, bounce back to the signup page
    header('Location: ' . ROOT_URL . 'signup.php');
    die();
}
 