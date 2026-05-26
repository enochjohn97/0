<?php
// Get the protocol (HTTP or HTTPS)
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";

// Get the host name and port
$host = $_SERVER['HTTP_HOST'];

// Get the folder path where the script is located
$basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');

// Combine to get the base URL
$baseUrl = $protocol . $host . $basePath;
$baseUrl = str_replace('/admin', '', $baseUrl);
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page with Popup</title>
    <!-- Bootstrap CSS -->
    <!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css"> -->


    <style>
        .modal-xxl {
            max-width: 30%;
            /* Set desired width, e.g., 90% of viewport width */
        }

        @media (max-width: 800px) {
            .modal-xxl {
                max-width: 100%;

            }
        }

        .modal-xxl .modal-content {
            height: 90vh;
            /* Set modal content height, e.g., 90% of viewport height */
        }

        .modal-xxl .modal-body {
            max-height: 80vh;
            /* Set maximum height for the modal body content */
            overflow-y: auto;
            /* Add scroll if content exceeds max height */
        }
    </style>
</head>

<body>

    <div class="modal fade" id="notificationModal" tabindex="-1" aria-labelledby="notificationModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xxl modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="notificationModalLabel">Important Notice</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <img src="<?php echo $baseUrl ?>/assets/images/notification.jpg" alt="Notification Image" class="img-fluid" style="max-height: 100%; width: auto;">
                </div>
                <div class="modal-footer">
                    <button style="background-color: red;" type="button" class="btn " data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>


    <!-- Bootstrap JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>

    <script>
        // Show the modal on page load
        window.onload = function() {
            var myModal = new bootstrap.Modal(document.getElementById('notificationModal'));
            myModal.show();
        };
    </script>

</body>

</html>