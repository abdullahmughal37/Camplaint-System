<?php
// ============================================================
//  register.php
//  Creates a new STUDENT account.
//  Called by: js/register.js
// ============================================================

require "config.php";


// ---------- 1. Read the form values ----------
$full_name = trim($_POST["full_name"] ?? "");
$email     = trim($_POST["email"] ?? "");
$password  = $_POST["password"] ?? "";


// ---------- 2. Validate the values ----------
if ($full_name === "" || $email === "" || $password === "") {
    send_json(["success" => false, "message" => "All fields are required."]);
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    send_json(["success" => false, "message" => "Please enter a valid email address."]);
}

if (strlen($password) < 6) {
    send_json(["success" => false, "message" => "Password must be at least 6 characters."]);
}


// ---------- 3. Check that the email is not already used ----------
$stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) > 0) {
    send_json(["success" => false, "message" => "This email is already registered."]);
}


// ---------- 4. Save the new student ----------
// Never store plain passwords. password_hash() makes a secure hash.
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

$stmt = mysqli_prepare(
    $conn,
    "INSERT INTO users (full_name, email, password, role) VALUES (?, ?, ?, 'student')"
);
mysqli_stmt_bind_param($stmt, "sss", $full_name, $email, $hashed_password);

if (mysqli_stmt_execute($stmt)) {
    send_json(["success" => true, "message" => "Account created. You can now log in."]);
} else {
    send_json(["success" => false, "message" => "Could not create the account. Please try again."]);
}
