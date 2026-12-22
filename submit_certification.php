<?php
require_once __DIR__ . '/auth.php';
// Disable error reporting to avoid PHP errors being shown in the browser
error_reporting(0);  // Disable error reporting
ini_set('display_errors', 0);  // Hide errors

// Helper to render a valid HTML shell for SweetAlert2 responses (no raw script before DOCTYPE)
function skilledu_render_swal(string $scriptBody): void
{
    echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Skilled.U</title><script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.6.10/dist/sweetalert2.all.min.js"></script></head><body><script>' . $scriptBody . '</script></body></html>';
    exit();
}

require_once __DIR__ . '/config/db.php';

$conn = skilledu_db_connect();

// Check for connection errors
if ($conn->connect_error) {
    // Show SweetAlert2 error message and stop execution
    skilledu_render_swal('window.onload = function() {
                Swal.fire({
                    icon: "error",
                    title: "Database Connection Failed",
                    text: "Failed to connect to the database. Please try again later.",
                    showConfirmButton: false,
                    timer: 1500
                }).then(function() {
                    window.location.href = "certificate-form.php"; // Redirect to the form page
                });
            }');
}

// Handle the form data after it's posted
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    // Read and trim certificate number safely
    $certificate_number = trim((string)($_POST['certificate_number'] ?? ''));
    if ($certificate_number === '') {
        skilledu_render_swal('window.onload = function() {
                    Swal.fire({
                        icon: "error",
                        title: "Invalid Certificate ID",
                        text: "Certificate number is required.",
                        showConfirmButton: false,
                        timer: 1500
                    }).then(function() {
                        window.location.href = "certificate-form.php";
                    });
                }');
    }

    // Handle file upload
    if (isset($_FILES['certificate']) && $_FILES['certificate']['error'] == 0) {
        $file_name = $_FILES['certificate']['name'];
        $file_tmp = $_FILES['certificate']['tmp_name'];
        $file_size = $_FILES['certificate']['size'];
        $file_error = $_FILES['certificate']['error'];

        // Specify the directory to store uploaded files
        $upload_dir = 'uploads/';  // Relative path to the uploads folder

        // Check if the upload directory exists
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);  // Create the directory with safe permissions
        }

        // Validate PDF extension, MIME type, and file size (max 5 MB)
        $ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $allowed_types = ['application/pdf'];
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $file_type = $finfo->file($file_tmp);
        if ($ext !== 'pdf' || !in_array($file_type, $allowed_types, true) || $file_size <= 0 || $file_size > 5 * 1024 * 1024) {
            // Show SweetAlert2 error message and stop execution
            skilledu_render_swal('window.onload = function() {
                        Swal.fire({
                            icon: "error",
                            title: "Invalid File Type",
                            text: "Only valid PDF files up to 5 MB are allowed.",
                            showConfirmButton: false,
                            timer: 1500
                        }).then(function() {
                            window.location.href = "certificate-form.php"; // Redirect to the form page
                        });
                    }');
        }

        // Generate a random filename to prevent overwrite and path traversal
        $safe_name = bin2hex(random_bytes(16)) . '.pdf';
        $upload_path = $upload_dir . $safe_name;

        // Move the uploaded file to the desired directory
        if (move_uploaded_file($file_tmp, $upload_path)) {
            // Only store the relative path (e.g., 'uploads/filename.pdf')
            $relative_path = $upload_path;

            // Prepare the SQL query to insert the data using a prepared statement
            $stmt = $conn->prepare("INSERT INTO certifications (pdf, certificate_id, status) VALUES (?, ?, 1)");
            $insert_ok = false;
            if ($stmt) {
                $stmt->bind_param("ss", $relative_path, $certificate_number);
                $insert_ok = $stmt->execute();
                if (!$insert_ok) {
                    error_log('Certificate insert failed: ' . $stmt->error);
                }
                $stmt->close();
            } else {
                error_log('Certificate insert prepare failed: ' . $conn->error);
            }

            // Execute the query and check for success
            if ($insert_ok) {
                // Success: Show SweetAlert2 success message and redirect
                skilledu_render_swal('window.onload = function() {
                            Swal.fire({
                                icon: "success",
                                title: "Certification Created Successfully",
                                text: "Your certificate has been uploaded and saved.",
                                showConfirmButton: false,
                                timer: 1500
                            }).then(function() {
                                window.location.href = "certificate-form.php"; // Redirect to another page or the same form page
                            });
                        }');
            } else {
                // SQL error: Show generic SweetAlert2 error message safely encoded
                skilledu_render_swal('window.onload = function() {
                            Swal.fire({
                                icon: "error",
                                title: "Database Error",
                                text: ' . json_encode('Unable to save certificate right now. Please try again.', JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) . ',
                                showConfirmButton: false,
                                timer: 1500
                            }).then(function() {
                                window.location.href = "certificate-form.php"; // Redirect to the form page
                            });
                        }');
            }
        } else {
            // File upload failed: Show SweetAlert2 error message and stop execution
            skilledu_render_swal('window.onload = function() {
                        Swal.fire({
                            icon: "error",
                            title: "File Upload Failed",
                            text: "There was an issue uploading your file. Please try again.",
                            showConfirmButton: false,
                            timer: 1500
                        }).then(function() {
                            window.location.href = "certificate-form.php"; // Redirect to the form page
                        });
                    }');
        }
    } else {
        // No file uploaded or file error: Show SweetAlert2 error message and stop execution
        skilledu_render_swal('window.onload = function() {
                    Swal.fire({
                        icon: "error",
                        title: "No File Uploaded",
                        text: "Please upload a certificate file.",
                        showConfirmButton: false,
                        timer: 1500
                    }).then(function() {
                        window.location.href = "certificate-form.php"; // Redirect to the form page
                    });
                }');
    }
}

// Close the database connection
$conn->close();
?>
