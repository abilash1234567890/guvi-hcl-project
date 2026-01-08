$(document).ready(function () {
    $("#loginBtn").click(function () {
        let email = $("#email").val();
        let password = $("#password").val();

        $.ajax({
            url: "php/login.php",
            type: "POST",
            data: {
                email: email,
                password: password
            },
            success: function (response) {
                alert("Server response: " + response);

                if (response.trim() === "success") {
                    localStorage.setItem("isLoggedIn", "true");
                    localStorage.setItem("userEmail", email);
                    window.location.href = "profile.html";
                } else {
                    alert("Invalid email or password");
                }
            }
        });
    });
});
