<?php
require_once __DIR__ . '/../models/User.php';

function handleAuthController($route) {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        return '';
    }

    if ($route === 'login/signup.html') {
        $data = array(
            'fullName' => trim($_POST['fullName'] ?? ''),
            'email' => strtolower(trim($_POST['email'] ?? '')),
            'username' => trim($_POST['username'] ?? ''),
            'phone' => trim($_POST['phone'] ?? ''),
            'password' => $_POST['password'] ?? ''
        );

        if (!$data['fullName'] || !$data['email'] || !$data['username'] || !$data['phone'] || !$data['password'] || empty($_POST['confirmPassword']) || !isset($_POST['terms'])) {
            return 'All required fields must be filled in.';
        } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            return 'Invalid email format.';
        } elseif (!preg_match('/^[A-Za-z0-9_.-]{3,20}$/', $data['username'])) {
            return 'Username must be 3 to 20 valid characters.';
        } elseif (!preg_match('/^01[3-9][0-9]{8}$/', $data['phone'])) {
            return 'Enter a valid 11-digit Bangladesh phone number.';
        } elseif (strlen($data['password']) < 8 || !preg_match('/[0-9]/', $data['password']) || !preg_match('/[@$#]/', $data['password'])) {
            return 'Password must be at least 8 characters and contain a number and one of @, $ or #.';
        } elseif ($data['password'] !== $_POST['confirmPassword']) {
            return 'Passwords do not match.';
        }

        try {
            if (usernameExists($data['username'], $data['email'])) {
                return 'Username or email already exists.';
            }
            if (!createGuest($data)) {
                return 'Registration could not be saved. Please check the database and ensure the username/email is unique.';
            }
            $_SESSION['signup_success'] = 'Registration successful. Please sign in.';
            header('Location: index.html');
            exit();
        } catch (Throwable $e) {
            return 'Registration could not be saved. Please check the database and ensure the username/email is unique.';
        }
    }

    if ($route === 'login/index.html') {
        $role = trim($_POST['role'] ?? '');
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if (!$role || !$username || $password === '') {
            return 'All required fields must be filled in.';
        } elseif (!in_array($role, array('admin', 'guest', 'receptionist', 'housekeeping'), true)) {
            return 'Please select a valid role.';
        }

        $user = findLogin($username, $role);

        if (!$user) {
            return 'Username/email or password does not match.';
        }

        $valid = !empty($user['password_hash']) ? password_verify($password,$user['password_hash']) : ($role !== 'guest' && isset($user['password']) && hash_equals($user['password'],$password));
        if (!$valid) return 'Username/email or password does not match.';

        session_regenerate_id(true);
        $_SESSION['hotel_relax_logged_in'] = true;
        $_SESSION['hotel_relax_role'] = $role;
        $_SESSION['hotel_relax_user_id'] = (int)$user['id'];
        $_SESSION['hotel_relax_username'] = $user['username'];
        $_SESSION['hotel_relax_full_name'] = $user['full_name'];

        $destinations = array(
            'admin' => '../admin/index.html',
            'guest' => '../guest/index.html',
            'receptionist' => '../Receptionist/index.html',
            'housekeeping' => '../housekeeping/index.html'
        );
        header('Location: ' . $destinations[$role]);
        exit();
    }
    return '';
}
?>
