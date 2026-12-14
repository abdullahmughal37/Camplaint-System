// ============================================================
//  login.js
//  Used by: index.html
// ============================================================

const loginForm = document.getElementById("loginForm");


// Run this when the "Log In" button is clicked
loginForm.addEventListener("submit", async function (event) {

    // Stop the browser from reloading the page
    event.preventDefault();

    const email = document.getElementById("email").value.trim();
    const password = document.getElementById("password").value;


    // ---------- 1. Check the fields in the browser first ----------
    if (email === "" || password === "") {
        showMessage("message", "Please enter your email and password.", "error");
        return;
    }


    // ---------- 2. Send the data to PHP ----------
    const formData = new FormData(loginForm);

    const response = await fetch("php/login.php", {
        method: "POST",
        body: formData
    });

    const data = await response.json();


    // ---------- 3. Show the result ----------
    if (data.success) {
        goToHomePage(data.role);     // admin or student page
    } else {
        showMessage("message", data.message, "error");
    }
});
