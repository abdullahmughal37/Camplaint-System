// ============================================================
//  admin-complaints.js
//  Used by: admin-complaints.html  (Admin only)
// ============================================================

const statusFilter = document.getElementById("statusFilter");


// ------------------------------------------------------------
//  When the page opens
// ------------------------------------------------------------
checkLogin("admin");
loadAllComplaints();


// Reload the table when the admin changes the filter
statusFilter.addEventListener("change", function () {
    loadAllComplaints();
});


// ------------------------------------------------------------
//  loadAllComplaints()
//  Gets every complaint (or only one status) and shows the table.
// ------------------------------------------------------------
async function loadAllComplaints() {
    const status = statusFilter.value;

    // encodeURIComponent turns "In Progress" into "In%20Progress"
    const response = await fetch("php/get_all_complaints.php?status=" + encodeURIComponent(status));
    const data = await response.json();

    const table = document.getElementById("complaintsTable");


    // ---------- No complaints found ----------
    if (!data.success || data.complaints.length === 0) {
        table.innerHTML =
            '<tr><td colspan="8" class="empty-text">No complaints found.</td></tr>';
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
        rows += "<td>" + escapeHtml(complaint.student_name) + "</td>";
        rows += "<td>" + escapeHtml(complaint.category) + "</td>";
        rows += "<td>" + escapeHtml(complaint.location) + "</td>";
        rows += "<td>" + formatDate(complaint.created_at) + "</td>";
        rows += "<td>" + statusBadge(complaint.status) + "</td>";
        rows += "<td>" + statusDropdown(complaint.id, complaint.status) + "</td>";
        rows += "</tr>";
    });

    table.innerHTML = rows;
}


// ------------------------------------------------------------
//  statusDropdown(id, currentStatus)
//  Returns the HTML for the dropdown + "Save" button in each row.
// ------------------------------------------------------------
function statusDropdown(id, currentStatus) {
    const statuses = ["Pending", "In Progress", "Resolved"];

    let html = '<div class="status-update">';
    html += '<select id="status-' + id + '">';

    statuses.forEach(function (status) {
        // Pre-select the complaint's current status
        const selected = (status === currentStatus) ? " selected" : "";
        html += '<option value="' + status + '"' + selected + ">" + status + "</option>";
    });

    html += "</select>";
    html += '<button class="btn btn-small" onclick="updateStatus(' + id + ')">Save</button>';
    html += "</div>";

    return html;
}


// ------------------------------------------------------------
//  updateStatus(id)
//  Called when the admin clicks "Save" on a row.
// ------------------------------------------------------------
async function updateStatus(id) {
    const newStatus = document.getElementById("status-" + id).value;

    const formData = new FormData();
    formData.append("complaint_id", id);
    formData.append("status", newStatus);

    const response = await fetch("php/update_status.php", {
        method: "POST",
        body: formData
    });

    const data = await response.json();

    if (data.success) {
        showMessage("message", data.message, "success");
        loadAllComplaints();          // refresh the table
    } else {
        showMessage("message", data.message, "error");
    }
}
