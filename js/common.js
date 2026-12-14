// ============================================================
//  common.js
//  Small functions that are shared by many pages.
//  This file must be loaded BEFORE each page's own JS file.
// ============================================================


// ------------------------------------------------------------
//  checkLogin(requiredRole)
//  Runs when a protected page opens.
//  - If nobody is logged in      -> go to the login page
//  - If the role is wrong        -> go to the user's own page
//  - Otherwise                   -> show the user's name in the navbar
// ------------------------------------------------------------
async function checkLogin(requiredRole) {
    const response = await fetch("php/check_session.php");
    const data = await response.json();

    if (!data.logged_in) {
        window.location.href = "index.html";
        return;
    }

    if (data.role !== requiredRole) {
        goToHomePage(data.role);
        return;
    }

    const nameElement = document.getElementById("userName");
    if (nameElement) {
        nameElement.textContent = data.full_name;
    }
}


// ------------------------------------------------------------
//  goToHomePage(role)
//  Opens the first page for each type of user.
// ------------------------------------------------------------
function goToHomePage(role) {
    if (role === "admin") {
        window.location.href = "admin-complaints.html";
    } else {
        window.location.href = "submit-complaint.html";
    }
}


// ------------------------------------------------------------
//  logout()
//  Called by the "Logout" button in the navbar.
// ------------------------------------------------------------
async function logout() {
    await fetch("php/logout.php");
    window.location.href = "index.html";
}


// ------------------------------------------------------------
//  showMessage(elementId, text, type)
//  Shows a green (success) or red (error) message box.
// ------------------------------------------------------------
function showMessage(elementId, text, type) {
    const box = document.getElementById(elementId);
    box.textContent = text;
    box.className = "message " + type;    // type is "success" or "error"
}


// ------------------------------------------------------------
//  statusBadge(status)
//  Returns the HTML for a coloured status label.
//  "In Progress" -> class "in-progress"
// ------------------------------------------------------------
function statusBadge(status) {
    const cssClass = status.toLowerCase().replace(" ", "-");
    return '<span class="badge ' + cssClass + '">' + status + "</span>";
}


// ------------------------------------------------------------
//  escapeHtml(text)
//  Makes user text safe to put inside HTML
//  (stops someone typing <script> in a complaint).
// ------------------------------------------------------------
function escapeHtml(text) {
    const div = document.createElement("div");
    div.textContent = text;
    return div.innerHTML;
}


// ------------------------------------------------------------
//  formatDate(dateText)
//  "2026-12-13 19:30:00" -> "13 Dec 2026"
// ------------------------------------------------------------
function formatDate(dateText) {
    const date = new Date(dateText.replace(" ", "T"));

    return date.toLocaleDateString("en-GB", {
        day: "numeric",
        month: "short",
        year: "numeric"
    });
}
