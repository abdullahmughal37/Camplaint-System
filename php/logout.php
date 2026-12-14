<?php
// ============================================================
//  logout.php
//  Ends the session (logs the user out).
//  Called by: js/common.js
// ============================================================

require "config.php";

session_unset();
session_destroy();

send_json(["success" => true, "message" => "Logged out."]);
