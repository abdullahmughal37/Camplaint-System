// ============================================================
//  submit-complaint.js
//  Used by: submit-complaint.html  (Student only)
// ============================================================

const complaintForm = document.getElementById("complaintForm");


// ------------------------------------------------------------
//  When the page opens
// ------------------------------------------------------------
checkLogin("student");
loadCategories();


// ------------------------------------------------------------
//  loadCategories()
//  Gets the categories from the database and fills the dropdown.
// ------------------------------------------------------------
async function loadCategories() {
    const response = await fetch("php/get_categories.php");
    const data = await response.json();

    if (!data.success) {
        return;
    }

    const select = document.getElementById("category_id");

    data.categories.forEach(function (category) {
        const option = document.createElement("option");
        option.value = category.id;
        option.textContent = category.name;
        select.appendChild(option);
    });
}


// ------------------------------------------------------------
//  Run this when the "Submit Complaint" button is clicked
// ------------------------------------------------------------
complaintForm.addEventListener("submit", async function (event) {

    event.preventDefault();

    const categoryId = document.getElementById("category_id").value;
    const title = document.getElementById("title").value.trim();
    const location = document.getElementById("location").value.trim();
    const description = document.getElementById("description").value.trim();


    // ---------- 1. Check the fields in the browser first ----------
    if (categoryId === "" || title === "" || location === "" || description === "") {
        showMessage("message", "All fields are required.", "error");
        return;
    }


    // ---------- 2. Send the complaint to PHP ----------
    const formData = new FormData(complaintForm);

    const response = await fetch("php/submit_complaint.php", {
        method: "POST",
        body: formData
    });

    const data = await response.json();


    // ---------- 3. Show the result ----------
    if (data.success) {
        showMessage("message", data.message, "success");
        complaintForm.reset();
    } else {
        showMessage("message", data.message, "error");
    }
});
