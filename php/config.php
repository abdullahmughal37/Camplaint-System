<?php
// ============================================================
//  config.php
//  - Connects to the MySQL database
//  - Starts the session (to remember who is logged in)
//  - Contains small helper functions used by all PHP files
// ============================================================


// ---------- Database settings (default XAMPP values) ----------
$db_host     = "localhost";
$db_user     = "root";
$db_password = "";                 // XAMPP's root user has no password
$db_name     = "complaint_system";


// ---------- Connect to the database ----------
// Turn off mysqli's automatic exceptions so we can show our own message
mysqli_report(MYSQLI_REPORT_OFF);

$conn = mysqli_connect($db_host, $db_user, $db_password, $db_name);

if (!$conn) {
    header("Content-Type: application/json");
    echo json_encode([
        "success" => false,
        "message" => "Database connection failed. Is MySQL running in XAMPP and is the database imported?"
    ]);
    exit;
}

mysqli_set_charset($conn, "utf8mb4");


// ---------- Start the session ----------
session_start();


// ============================================================
//  Helper functions
// ============================================================

// Send a JSON response back to JavaScript and stop the script
function send_json($data)
{
    header("Content-Type: application/json");
    echo json_encode($data);
    exit;
}

// Stop the request if nobody is logged in
function require_login()
{
    if (!isset($_SESSION["user_id"])) {
        send_json(["success" => false, "message" => "Please log in first."]);
    }
}

// Stop the request if the logged-in user is not a student
function require_student()
{
    require_login();

    if ($_SESSION["role"] !== "student") {
        send_json(["success" => false, "message" => "Only students can do this."]);
    }
}

// Stop the request if the logged-in user is not the admin
function require_admin()
{
    require_login();

    if ($_SESSION["role"] !== "admin") {
        send_json(["success" => false, "message" => "Only the admin can do this."]);
    }
}
