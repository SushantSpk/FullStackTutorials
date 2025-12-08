
document.getElementById('regForm').addEventListener('submit', function(event) {

    var name = document.getElementById('name').value.trim();
    var email = document.getElementById('email').value.trim();
    var password = document.getElementById('password').value;
    var confirmPassword = document.getElementById('confirm_password').value;


    if (name === "" || email === "" || password === "" || confirmPassword === "") {
        alert("All fields are required.");
        event.preventDefault();
    }
});