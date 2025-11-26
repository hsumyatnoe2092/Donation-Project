<?php
// Include the database connection
include 'db.php';

// Handle form submission to update payment status
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['email'])) {
    $email = $_POST['email'];

    // Validate the email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format.";
    } else {
        // Update the payment_status to 'verified'
        $sql = "UPDATE donations SET payment_status = 'verified' WHERE email = ?";
        $stmt = $conn->prepare($sql);

        if (!$stmt) {
            $error = "Error preparing statement: " . $conn->error;
        } else {
            // Bind the email parameter
            $stmt->bind_param("s", $email);

            // Execute the query
            if ($stmt->execute()) {
                $message = "Payment status updated to verified.";
            } else {
                $error = "Failed to update payment status.";
            }

            // Close the statement
            $stmt->close();
        }
    }
}

// Fetch donations from the database
$sql = "SELECT name, email, phone, amount, donation_date, screenshot_path, payment_status FROM donations ORDER BY donation_date DESC";
$result = $conn->query($sql);

if (!$result) {
    die("Error fetching donations: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Donors</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="./css/dashboard.css">
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-sm-12 sidebar">
                <div class="d-flex align-items-center mb-3 pb-1">
                    <i class="fas fa-cubes fa-2x me-3" style="color: #ff6219;"></i>
                    <span class="h1 fw-bold mb-0" style="color: white;">Helpz</span>
                </div>
                <hr>
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link py-2 active" href="admin.php"><i class="fa fa-dashboard me-2"></i> Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link py-2" href="manage_donations.php"><i class="fa fa-hand-holding-heart me-2"></i> Manage Donations</a>
                    </li>
                    <li class="nav-item">
                    <a class="nav-link py-2" href="manage_donors.php"><i class="fa fa-users me-2"></i> Manage Donors</a>

                    </li>
                    <li class="nav-item">
                        <a class="nav-link py-2" href="admin_blog.php"><i class="fa fa-blog me-2"></i> Manage Events</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link py-2" href="manage_blog.php"><i class="fa fa-cogs me-2"></i> Manage Blog</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link py-2" href="index.php"><i class="fa fa-cogs me-2"></i>Go Back</a>
                    </li>
                </ul>
            </div>

            <!-- Main Content -->
            <div class="col-md-9 offset-md-3 col-sm-12">
                <div class="content-header">
                    <h2>Donation Process</h2>
                </div>

                <!-- Display Messages -->
                <?php if (isset($message)): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?php echo $message; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <?php if (isset($error)): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?php echo $error; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <!-- Donation List -->
                <div class="container mt-4">
                    <?php if ($result->num_rows > 0): ?>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <?php
                            $name = htmlspecialchars($row["name"]);
                            $email = htmlspecialchars($row["email"]);
                            $phone = htmlspecialchars($row["phone"]);
                            $amount = number_format($row["amount"], 2);
                            $date = htmlspecialchars($row["donation_date"]);
                            $status = htmlspecialchars($row["payment_status"]);
                            $screenshot = isset($row["screenshot_path"]) ? $row["screenshot_path"] : '';
                            ?>
                            <div class="donation-card p-3 border rounded mb-3">
                                <h5><?php echo $name; ?></h5>
                                <p>Email: <?php echo $email; ?></p>
                                <p>Phone: <?php echo $phone; ?></p>
                                <p>Date: <?php echo $date; ?></p>
                                <h5 class="text-success">MMK <?php echo $amount; ?></h5>
                                <button class="btn btn-success btn-sm view-btn"
                                    data-bs-toggle="modal"
                                    data-bs-target="#donationModal"
                                    data-name="<?php echo $name; ?>"
                                    data-email="<?php echo $email; ?>"
                                    data-phone="<?php echo $phone; ?>"
                                    data-amount="<?php echo $amount; ?>"
                                    data-date="<?php echo $date; ?>"
                                    data-status="<?php echo $status; ?>"
                                    data-screenshot="<?php echo ($screenshot ? 'uploads/' . $screenshot : ''); ?>">
                                    View Details
                                </button>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <p>No donations found.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap Modal -->
    <div class="modal fade" id="donationModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Donation Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="donation-details">
                        <p><strong>Donor Name:</strong> <span id="modalName"></span></p>
                        <p><strong>Email:</strong> <span id="modalEmail"></span></p>
                        <p><strong>Phone:</strong> <span id="modalPhone"></span></p>
                        <p><strong>Amount:</strong> MMK <span id="modalAmount"></span></p>
                        <p><strong>Transaction Date:</strong> <span id="modalDate"></span></p>
                        <p><strong>Status:</strong> <span id="modalStatus" class="badge"></span></p>
                        <p><strong>Payment Screenshot:</strong></p>
                        <div class="text-center mt-2">
                            <img id="modalScreenshot" src="" class="img-fluid" style="max-height: 200px; max-width: 200px; cursor: pointer;">
                            <p id="noScreenshot" class="text-muted mt-2 d-none">No screenshot available</p>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <form action="manage_donations.php" method="POST" class="me-2">
                        <input type="hidden" name="email" id="modalEmailInput">
                        <button type="submit" class="btn btn-success">Accept</button>
                    </form>
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Decline</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            document.querySelectorAll(".view-btn").forEach(button => {
                button.addEventListener("click", function() {
                    // Populate modal with data
                    document.getElementById("modalName").textContent = this.getAttribute("data-name");
                    document.getElementById("modalEmail").textContent = this.getAttribute("data-email");
                    document.getElementById("modalPhone").textContent = this.getAttribute("data-phone");
                    document.getElementById("modalAmount").textContent = this.getAttribute("data-amount");
                    document.getElementById("modalDate").textContent = this.getAttribute("data-date");

                    // Set the email for the hidden input in the form
                    document.getElementById("modalEmailInput").value = this.getAttribute("data-email");

                    // Update status with badge
                    const status = this.getAttribute("data-status");
                    const statusSpan = document.getElementById("modalStatus");
                    statusSpan.textContent = status;
                    statusSpan.className = `badge ${status === 'verified' ? 'bg-success' : 'bg-warning'}`;

                    // Handle screenshot
                    const screenshot = this.getAttribute("data-screenshot");
                    const screenshotImg = document.getElementById("modalScreenshot");
                    const noScreenshotText = document.getElementById("noScreenshot");

                    if (screenshot) {
                        screenshotImg.src = screenshot;
                        screenshotImg.style.display = "block";
                        noScreenshotText.classList.add("d-none");
                        screenshotImg.onclick = function() {
                            window.open(this.src, '_blank');
                        };
                    } else {
                        screenshotImg.style.display = "none";
                        noScreenshotText.classList.remove("d-none");
                    }
                });
            });
        });
    </script>
</body>
</html>