$(document).ready(function () {

    $("#registerBtn").click(function () {

        let email = $("#email").val();
        let password = $("#password").val();

        if (email === "" || password === "") {
            alert("Please fill all fields");
            return;
        }

        $.ajax({
            url: "php/register.php",
            type: "POST",
            data: {
                email: email,
                password: password
            },
            success: function (response) {
                alert(response);
            }
        });

    });

});
