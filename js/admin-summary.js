// ============================================================
//  admin-summary.js
//  Used by: admin-summary.html  (Admin only)
// ============================================================


// ------------------------------------------------------------
//  When the page opens
// ------------------------------------------------------------
checkLogin("admin");
loadSummary();


// ------------------------------------------------------------
//  loadSummary()
//  Gets the counts from PHP and fills the boxes and the table.
// ------------------------------------------------------------
async function loadSummary() {
    const response = await fetch("php/get_summary.php");
    const data = await response.json();

    if (!data.success) {
        return;
    }


    // ---------- 1. Fill the four boxes ----------
    document.getElementById("totalCount").textContent = data.total;
    document.getElementById("pendingCount").textContent = data.by_status["Pending"];
    document.getElementById("progressCount").textContent = data.by_status["In Progress"];
    document.getElementById("resolvedCount").textContent = data.by_status["Resolved"];


    // ---------- 2. Fill the category table ----------
    let rows = "";

    data.by_category.forEach(function (item) {
        rows += "<tr>";
        rows += "<td>" + escapeHtml(item.category) + "</td>";
        rows += "<td>" + item.count + "</td>";
        rows += "</tr>";
    });

    document.getElementById("categoryTable").innerHTML = rows;


    // ---------- 3. Show when the report was made ----------
    const now = new Date();
    document.getElementById("generatedAt").textContent =
        "Report generated on " + now.toLocaleString("en-GB");
}
