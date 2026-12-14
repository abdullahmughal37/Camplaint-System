<?php
// ============================================================
//  submit_complaint.php
//  Saves a new complaint for the logged-in student.
//  Called by: js/submit-complaint.js
// ============================================================

require "config.php";
require_student();


// ---------- 1. Read the form values ----------
$category_id = (int) ($_POST["category_id"] ?? 0);
$title       = trim($_POST["title"] ?? "");
$location    = trim($_POST["location"] ?? "");
$description = trim($_POST["description"] ?? "");
$user_id     = $_SESSION["user_id"];


// ---------- 2. Validate ----------
if ($category_id <= 0 || $title === "" || $location === "" || $description === "") {
    send_json(["success" => false, "message" => "All fields are required."]);
}

if (strlen($title) > 150) {
    send_json(["success" => false, "message" => "Title must be 150 characters or less."]);
}


// ---------- 3. Make sure the category exists ----------
$stmt = mysqli_prepare($conn, "SELECT id FROM categories WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $category_id);
mysqli_stmt_execute($stmt);

if (mysqli_num_rows(mysqli_stmt_get_result($stmt)) === 0) {
    send_json(["success" => false, "message" => "Please choose a valid category."]);
}


// ---------- 4. Save the complaint (status starts as 'Pending') ----------
$stmt = mysqli_prepare(
    $conn,
    "INSERT INTO complaints (user_id, category_id, title, location, description)
     VALUES (?, ?, ?, ?, ?)"
);
mysqli_stmt_bind_param($stmt, "iisss", $user_id, $category_id, $title, $location, $description);

if (mysqli_stmt_execute($stmt)) {
    send_json(["success" => true, "message" => "Your complaint has been submitted."]);
} else {
    send_json(["success" => false, "message" => "Could not submit the complaint. Please try again."]);
}
