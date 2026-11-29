<?php
// Creates an administrator account. Run from the command line:
//   php database/create_admin.php "Full Name" admin@example.com 0712345678 "StrongPassword1"
//
// Safety rules:
//   - An existing patient or clinic staff account is NEVER promoted to admin.
//   - An existing admin's password is only changed when you add the --reset flag:
//       php database/create_admin.php "Full Name" admin@example.com 0712345678 "NewPassword1" --reset

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("Run this script from the command line.");
}

require_once __DIR__ . '/../config/database.php';

$args  = array_slice($argv, 1);
$reset = in_array('--reset', $args, true);
$args  = array_values(array_filter($args, fn($a) => $a !== '--reset'));

if (count($args) < 4) {
    exit("Usage: php database/create_admin.php \"Full Name\" email phone password [--reset]\n");
}

[$name, $email, $phoneInput, $password] = $args;
$name  = trim($name);
$email = trim($email);

if ($name === '') {
    exit("Full name is required.\n");
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    exit("Invalid email address.\n");
}
if (strlen($password) < 8 || !preg_match('/[A-Za-z]/', $password) || !preg_match('/[0-9]/', $password)) {
    exit("Password must contain at least 8 characters, including letters and numbers.\n");
}

// Normalise the Kenyan mobile number to +254XXXXXXXXX (same format as registration).
$phoneClean = preg_replace('/[\s-]/', '', $phoneInput);
if (preg_match('/^0([17]\d{8})$/', $phoneClean, $m)
    || preg_match('/^254([17]\d{8})$/', $phoneClean, $m)
    || preg_match('/^\+254([17]\d{8})$/', $phoneClean, $m)) {
    $phone = '+254' . $m[1];
} else {
    exit("Invalid Kenyan phone number. Use a format like 0712345678.\n");
}

// Look for any existing account that uses this email or phone number.
$find = $conn->prepare("SELECT user_id, email, phone_number, role FROM users WHERE email = ? OR phone_number = ?");
$find->bind_param("ss", $email, $phone);
$find->execute();
$matches = $find->get_result()->fetch_all(MYSQLI_ASSOC);
$find->close();

if (count($matches) > 1) {
    exit("Refused: this email and phone number belong to two different existing accounts.\n");
}

if (count($matches) === 1) {
    $existing = $matches[0];

    if ($existing['role'] !== 'admin') {
        exit("Refused: that email or phone number already belongs to a " . str_replace('_', ' ', $existing['role'])
            . " account. Existing accounts are never promoted to admin. Use a different email and phone number.\n");
    }

    if ($existing['email'] !== $email) {
        exit("Refused: that phone number already belongs to a different admin account.\n");
    }

    if (!$reset) {
        exit("An admin account for $email already exists. Nothing was changed.\n"
            . "To change its password, run the same command again with --reset at the end.\n");
    }

    // Explicit password reset of an existing admin only.
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $upd = $conn->prepare("UPDATE users SET password_hash = ?, is_active = 1 WHERE user_id = ? AND role = 'admin'");
    $upd->bind_param("si", $hash, $existing['user_id']);
    $upd->execute();
    exit("Password reset for existing admin: $email\n");
}

// No existing account: create a new admin.
$hash = password_hash($password, PASSWORD_DEFAULT);
$ins = $conn->prepare(
    "INSERT INTO users (full_name, phone_number, email, password_hash, role)
     VALUES (?, ?, ?, ?, 'admin')"
);
$ins->bind_param("ssss", $name, $phone, $email, $hash);
$ins->execute();

echo "Admin account created: $email\n";
