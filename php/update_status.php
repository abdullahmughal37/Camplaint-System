<?php
// ============================================================
//  update_status.php
//  Changes the status of one complaint (admin only).
//  Called by: js/admin-complaints.js
// ============================================================

require "config.php";
require_admin();


// ---------- 1. Read the values ----------
$complaint_id = (int) ($_POST["complaint_id"] ?? 0);
$status       = $_POST["status"] ?? "";


// ---------- 2. Validate ----------
$allowed_statuses = ["Pending", "In Progress", "Resolved"];

if ($complaint_id <= 0) {
    send_json(["success" => false, "message" => "Invalid complaint."]);
}

if (!in_array($status, $allowed_statuses)) {
    send_json(["success" => false, "message" => "Invalid status."]);
}


// ---------- 3. Make sure the complaint exists ----------
$stmt = mysqli_prepare($conn, "SELECT id FROM complaints WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $complaint_id);
mysqli_stmt_execute($stmt);

if (mysqli_num_rows(mysqli_stmt_get_result($stmt)) === 0) {
    send_json(["success" => false, "message" => "Complaint not found."]);
}


// ---------- 4. Update the complaint ----------
$stmt = mysqli_prepare($conn, "UPDATE complaints SET status = ? WHERE id = ?");
mysqli_stmt_bind_param($stmt, "si", $status, $complaint_id);

if (mysqli_stmt_execute($stmt)) {
    send_json(["success" => true, "message" => "Complaint #$complaint_id updated to \"$status\"."]);
} else {
    send_json(["success" => false, "message" => "Could not update the status."]);
}
