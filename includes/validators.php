<?php

function validateRegistration($data) {
    $errors = [];

    $full_name = trim($data['full_name'] ?? '');
    $email = trim($data['email'] ?? '');
    $password = $data['password'] ?? '';

    if ($full_name === '') {
        $errors['full_name'] = 'Full name is required';
    } else if (strlen($full_name) > 100) {
        $errors['full_name'] = 'Full name must not exceed 100 characters';
    }

    if ($email === '') {
        $errors['email'] = 'Email address is required';
    } else if(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email address';
    }

    if ($password === '') {
        $errors['password'] = 'Password is required';
    } else if (strlen($password) < 8) {
        $errors['password'] = 'Password must be at least 8 characters';
    }

    return $errors;
}

function validateLogin($data) {
    $errors = [];

    $email = trim($data['email'] ?? '');
    $password = trim($data['password'] ?? '');

    if ($email === '') {
        $errors['email'] = 'Email address is required';
    } else if(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email address';
    }

    if ($password === '') {
        $errors['password'] = 'Password is required';
    }

    return $errors;
}
