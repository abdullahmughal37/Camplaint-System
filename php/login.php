<?php
// ============================================================
//  login.php
//  Checks email + password and logs the user in.
//  Called by: js/login.js
// ============================================================

require "config.php";


// ---------- 1. Read the form values ----------
$email    = trim($_POST["email"] ?? "");
$password = $_POST["password"] ?? "";


// ---------- 2. Validate ----------
if ($email === "" || $password === "") {
    send_json(["success" => false, "message" => "Please enter your email and password."]);
}


// ---------- 3. Find the user by email ----------
$stmt = mysqli_prepare($conn, "SELECT id, full_name, password, role FROM users WHERE email = ?");
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user   = mysqli_fetch_assoc($result);


// ---------- 4. Check the password ----------
if (!$user || !password_verify($password, $user["password"])) {
    send_json(["success" => false, "message" => "Wrong email or password."]);
}


// ---------- 5. Save the user in the session ----------
$_SESSION["user_id"]   = $user["id"];
$_SESSION["full_name"] = $user["full_name"];
$_SESSION["role"]      = $user["role"];

send_json([
    "success" => true,
    "message" => "Login successful.",
    "role"    => $user["role"]       // JavaScript uses this to choose the next page
]);
