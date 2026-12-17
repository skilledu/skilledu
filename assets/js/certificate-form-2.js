
    window.onload = function() {
        Swal.fire({
            toast: true,
            icon: "error",
            title: "No File Uploaded",
            text: "Please upload a certificate file.",
            position: "top-end", // You can adjust the position as needed
            showConfirmButton: false,
            timer: 1500,
            timerProgressBar: true
        }).then(function() {
            window.location.href = "certificate-form.php"; // Redirect to the form page
        });
    }
