
document.getElementById('loginForm').addEventListener('submit', function(event) {
    event.preventDefault();  // Prevent the form from submitting immediately

    // Get form elements
    let username = document.getElementById('username').value.trim();
    let password = document.getElementById('password').value.trim();

    // Clear previous error messages
    document.getElementById('username-error').innerText = '';
    document.getElementById('password-error').innerText = '';

    let isValid = true;

    // Validate Username: Check if not empty and if it starts with 'SU' and followed by digits
    if (username === "") {
        document.getElementById('username-error').innerText = "Username (Email) is required.";
        isValid = false;
    } else if (!/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/.test(username)) { // Regex for email validation
        document.getElementById('username-error').innerText = "Please enter a valid email address.";
        isValid = false;
    }

    // Validate Password: Check if it's not empty and has a length greater than 6
    if (password === "") {
        document.getElementById('password-error').innerText = "Password is required.";
        isValid = false;
    } else if (password.length <= 6) {
        document.getElementById('password-error').innerText = "Password must be greater than 6 characters.";
        isValid = false;
    }


    if (isValid) {
        document.getElementById('loginForm').submit();  // This triggers the form submission to "login.php"
    }
});
