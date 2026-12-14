// ============================================================
//  my-complaints.js
//  Used by: my-complaints.html  (Student only)
// ============================================================


// ------------------------------------------------------------
//  When the page opens
// ------------------------------------------------------------
checkLogin("student");
loadMyComplaints();


// ------------------------------------------------------------
//  loadMyComplaints()
//  Gets this student's complaints and shows them in the table.
// ------------------------------------------------------------
async function loadMyComplaints() {
    const response = await fetch("php/get_my_complaints.php");
    const data = await response.json();

    const table = document.getElementById("complaintsTable");


    // ---------- No complaints yet ----------
    if (!data.success || data.complaints.length === 0) {
        table.innerHTML =
            '<tr><td colspan="6" class="empty-text">You have not submitted any complaints yet.</td></tr>';
        return;
    }


    // ---------- Build one table row per complaint ----------
    let rows = "";

    data.complaints.forEach(function (complaint) {
        rows += "<tr>";
        rows += "<td>" + complaint.id + "</td>";
        rows += "<td>";
        rows += "<strong>" + escapeHtml(complaint.title) + "</strong><br>";
        rows += '<span class="description">' + escapeHtml(complaint.description) + "</span>";
        rows += "</td>";
        rows += "<td>" + escapeHtml(complaint.category) + "</td>";
        rows += "<td>" + escapeHtml(complaint.location) + "</td>";
        rows += "<td>" + formatDate(complaint.created_at) + "</td>";
        rows += "<td>" + statusBadge(complaint.status) + "</td>";
        rows += "</tr>";
    });

    table.innerHTML = rows;
}
