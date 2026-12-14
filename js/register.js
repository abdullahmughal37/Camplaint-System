// ============================================================
//  register.js
//  Used by: register.html
// ============================================================

const registerForm = document.getElementById("registerForm");


// Run this when the "Create Account" button is clicked
registerForm.addEventListener("submit", async function (event) {

    event.preventDefault();

    const fullName = document.getElementById("full_name").value.trim();
    const email = document.getElementById("email").value.trim();
    const password = document.getElementById("password").value;
    const confirmPassword = document.getElementById("confirm_password").value;


    // ---------- 1. Check the fields in the browser first ----------
    if (fullName === "" || email === "" || password === "") {
        showMessage("message", "All fields are required.", "error");
        return;
    }

    if (password.length < 6) {
        showMessage("message", "Password must be at least 6 characters.", "error");
        return;
    }

    if (password !== confirmPassword) {
        showMessage("message", "Passwords do not match.", "error");
        return;
    }


    // ---------- 2. Send the data to PHP ----------
    const formData = new FormData(registerForm);

    const response = await fetch("php/register.php", {
        method: "POST",
        body: formData
    });

    const data = await response.json();


    // ---------- 3. Show the result ----------
    if (data.success) {
        showMessage("message", data.message, "success");
        registerForm.reset();

        // Go to the login page after 2 seconds
        setTimeout(function () {
            window.location.href = "index.html";
        }, 2000);
    } else {
        showMessage("message", data.message, "error");
    }
});
