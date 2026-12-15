
document.getElementById('certification_form').addEventListener('submit', function(event) {
    event.preventDefault();  // Prevent the form from submitting immediately

    // Get form elements
    let certificateNumber = document.getElementById('recipient-name').value.trim();
    let certificateFile = document.getElementById('certificate-name').files.length;

    // Clear previous error messages
    document.getElementById('certificate-number-error').innerText = '';
    document.getElementById('certificate-error').innerText = '';

    let isValid = true;

    // Validate Certificate Number
     if (certificateNumber === "") {
        document.getElementById('certificate-number-error').innerText = "Certificate Number is required.";
        isValid = false;
    }
    // Step 2: Validate first two digits are 'SU'
    else if (!certificateNumber.startsWith('SU')) {
        document.getElementById('certificate-number-error').innerText = "Certificate Number must start with 'SU'.";
        isValid = false;
    }
    // Step 3: Check if the part after 'SU' is at least 3 digits long
    else {
        var remainingDigits = certificateNumber.slice(2);  // Remove 'SU' from the start
        
        // Check if the remaining part has at least 3 digits
        if (remainingDigits.length < 3 || isNaN(remainingDigits.slice(0, 3))) {
            document.getElementById('certificate-number-error').innerText = "Certificate Number should have at least 3 digits after 'SU'.";
            isValid = false;
        } else {
            // Step 4: Validate total length (should be exactly 7 characters)
            if (certificateNumber.length <= 7) {
                document.getElementById('certificate-number-error').innerText = "Certificate Number should be grather than 7.";
                isValid = false;
            }
        }
    }
    

    // Validate Certificate File
    if (certificateFile === 0) {
        document.getElementById('certificate-error').innerText = "Certificate file is required.";
        isValid = false;
    }

    // If validation passes, manually submit the form
    if (isValid) {
        var form = document.getElementById('certification_form');
        form.submit();  // This triggers the form submission to "submit_certification.php"
    }
});
