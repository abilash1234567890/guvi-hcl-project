document.addEventListener("DOMContentLoaded", function () {

    // Show email
    const email = localStorage.getItem("userEmail");
    if (!email) {
        alert("Please login again");
        window.location.href = "login.html";
        return;
    }
    document.getElementById("profileEmail").innerText = email;

    // SAVE PROFILE
    document.getElementById("saveProfile").addEventListener("click", function () {

        const age = document.getElementById("age").value;
        const dob = document.getElementById("dob").value;
        const contact = document.getElementById("contact").value;

        if (age === "" || dob === "" || contact === "") {
            alert("Please fill all fields");
            return;
        }

        fetch("php/profile.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/x-www-form-urlencoded"
            },
            body: `email=${email}&age=${age}&dob=${dob}&contact=${contact}`
        })
        .then(res => res.text())
        .then(data => {
            alert(data);
        });

    });

    // LOGOUT
    document.getElementById("logoutBtn").addEventListener("click", function () {
        localStorage.clear();
        alert("Logged out successfully");
        window.location.href = "login.html";
    });

});
