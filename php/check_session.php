<?php
// ============================================================
//  check_session.php
//  Tells JavaScript who is logged in (or that nobody is).
//  Every protected page calls this when it opens.
//  Called by: js/common.js
// ============================================================

require "config.php";

if (isset($_SESSION["user_id"])) {
    send_json([
        "logged_in" => true,
        "full_name" => $_SESSION["full_name"],
        "role"      => $_SESSION["role"]
    ]);
} else {
    send_json(["logged_in" => false]);
}
