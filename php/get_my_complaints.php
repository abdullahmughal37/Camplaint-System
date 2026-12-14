<?php
// ============================================================
//  get_my_complaints.php
//  Returns only the complaints of the logged-in student.
//  Called by: js/my-complaints.js
// ============================================================

require "config.php";
require_student();

$user_id = $_SESSION["user_id"];

$sql = "SELECT complaints.id,
               complaints.title,
               complaints.location,
               complaints.description,
               complaints.status,
               complaints.created_at,
               categories.name AS category
        FROM complaints
        JOIN categories ON complaints.category_id = categories.id
        WHERE complaints.user_id = ?
        ORDER BY complaints.created_at DESC, complaints.id DESC";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$complaints = [];
while ($row = mysqli_fetch_assoc($result)) {
    $complaints[] = $row;
}

send_json(["success" => true, "complaints" => $complaints]);
