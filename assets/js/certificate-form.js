
    window.onload = function() {
        Swal.fire({
            toast: true,
            icon: "error",
            title: "File Upload Failed",
            text: "There was an issue uploading your file. Please try again.",
            position: "top-end", // Adjust the position if necessary
            showConfirmButton: false,
            timer: 1500,
            timerProgressBar: true
        }).then(function() {
            window.location.href = "certificate-form.php"; // Redirect to the form page
        });
    }
