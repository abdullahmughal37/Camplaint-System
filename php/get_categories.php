<?php
// ============================================================
//  get_categories.php
//  Returns the list of facility categories for the dropdown.
//  Called by: js/submit-complaint.js
// ============================================================

require "config.php";
require_login();

$result = mysqli_query($conn, "SELECT id, name FROM categories ORDER BY name");

$categories = [];
while ($row = mysqli_fetch_assoc($result)) {
    $categories[] = $row;
}

send_json(["success" => true, "categories" => $categories]);
