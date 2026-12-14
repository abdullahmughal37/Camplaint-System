<?php
// ============================================================
//  get_all_complaints.php
//  Returns ALL complaints (admin only).
//  Optional filter: ?status=Pending  (or In Progress / Resolved)
//  Called by: js/admin-complaints.js
// ============================================================

require "config.php";
require_admin();

$status = $_GET["status"] ?? "";

$sql = "SELECT complaints.id,
               complaints.title,
               complaints.location,
               complaints.description,
               complaints.status,
               complaints.created_at,
               categories.name AS category,
               users.full_name AS student_name
        FROM complaints
        JOIN categories ON complaints.category_id = categories.id
        JOIN users      ON complaints.user_id     = users.id";


// ---------- Add the status filter only if one was chosen ----------
if ($status !== "") {
    $sql .= " WHERE complaints.status = ?";
    $sql .= " ORDER BY complaints.created_at DESC, complaints.id DESC";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $status);
} else {
    $sql .= " ORDER BY complaints.created_at DESC, complaints.id DESC";

    $stmt = mysqli_prepare($conn, $sql);
}

mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$complaints = [];
while ($row = mysqli_fetch_assoc($result)) {
    $complaints[] = $row;
}

send_json(["success" => true, "complaints" => $complaints]);
