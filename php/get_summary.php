<?php
// ============================================================
//  get_summary.php
//  Builds the complaint summary report (admin only):
//    - total number of complaints
//    - count for each status
//    - count for each category
//  Called by: js/admin-summary.js
// ============================================================

require "config.php";
require_admin();


// ---------- 1. Total complaints ----------
$result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM complaints");
$total  = (int) mysqli_fetch_assoc($result)["total"];


// ---------- 2. Count by status ----------
// Start every status at 0 so it shows even if there are none
$by_status = [
    "Pending"     => 0,
    "In Progress" => 0,
    "Resolved"    => 0
];

$result = mysqli_query($conn, "SELECT status, COUNT(*) AS count FROM complaints GROUP BY status");

while ($row = mysqli_fetch_assoc($result)) {
    $by_status[$row["status"]] = (int) $row["count"];
}


// ---------- 3. Count by category ----------
// LEFT JOIN keeps categories that have 0 complaints
$sql = "SELECT categories.name AS category,
               COUNT(complaints.id) AS count
        FROM categories
        LEFT JOIN complaints ON complaints.category_id = categories.id
        GROUP BY categories.id, categories.name
        ORDER BY count DESC, categories.name";

$result = mysqli_query($conn, $sql);

$by_category = [];
while ($row = mysqli_fetch_assoc($result)) {
    $by_category[] = [
        "category" => $row["category"],
        "count"    => (int) $row["count"]
    ];
}


// ---------- 4. Send everything back ----------
send_json([
    "success"     => true,
    "total"       => $total,
    "by_status"   => $by_status,
    "by_category" => $by_category
]);
