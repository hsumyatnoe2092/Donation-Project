<?php
// filepath: /opt/lampp/htdocs/Donation-Management/PKHproject/PKHproject/Donation/manage_donors.php
require 'db.php';

// Fetch donations from the database
$result = $conn->query("SELECT * FROM donations WHERE payment_status = 'verified'");
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "ID: " . $row["id"] . " - Name: " . $row["name"] . " - Amount: " . $row["amount"] . "<br>";
    }
} else {
    echo "No verified donations found.";
}

?>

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
            <main class="col-md-9 ms-sm-auto col-lg-9 px-md-4 main-content">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Manage Donors</h1>
                </div>

               

                <!-- Total Donations -->
                <div class="card p-3 shadow-sm mb-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            Total Donations:
                            <span class="text-success">
                                <?php
                                $total = 0;
                                if ($result->num_rows > 0) {
                                    while ($row = $result->fetch_assoc()) {
                                        $total += $row["amount"];
                                    }
                                }
                                echo  number_format($total, 2) . "MMK";
                                ?>
                            </span>
                        </h5>
                    </div>

                    <!-- Donation List -->
                    <?php
                   
                    $result->data_seek(0);

                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            echo '<div class="card p-3 shadow-sm mb-3">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h5 class="mb-1">' . htmlspecialchars($row["name"]) . '</h5>
                                            <p class="text-muted mb-0"><i class="fa fa-clock"></i> ' . date("M d, Y | h:i A", strtotime($row["created_at"])) . '</p>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <h5 class="text-success me-3">' . number_format($row["amount"], 2) . ' MMK</h5>
                                            <a href="generate_certificate.php?name=' . urlencode($row["name"]) . '&amount=' . urlencode($row["amount"]) . '&date=' . urlencode($row["created_at"]) . '&email=' . urlencode($row["email"]) . '" class="btn btn-sm btn-primary">Give Certificate</a>
                                        </div>
                                    </div>
                                </div>';
                        }
                    } else {
                        echo "<p>No donations found.</p>";
                    }
                    ?>
                </div>
            </main>
        </div>
    </div>

    <footer class="text-center p-3 mt-4 bg-dark text-white">
        <p>&copy; 2025 Donation Management System | All Rights Reserved</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize input data
    $name = htmlspecialchars(trim($_POST['name']));
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $amount = filter_var($_POST['amount'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
    $date = $_POST['date'];

    // Validate data
    if (empty($name) || !filter_var($email, FILTER_VALIDATE_EMAIL) || empty($amount) || empty($date)) {
        echo "Please fill in all fields correctly.";
    } else {
        // Prepare and execute SQL query
        $sql = "INSERT INTO donations (name, email, amount, created_at) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssds", $name, $email, $amount, $date);

        if ($stmt->execute()) {
            echo "New record created successfully";

            // Certificate generation code starts here
            $certificate_url = "generate_certificate.php?name=" . urlencode($name) . "&amount=" . urlencode($amount) . "&date=" . urlencode($date) . "&email=" . urlencode($email);

            $result = file_get_contents($certificate_url);

            if ($result === FALSE) {
                error_log("Failed to generate certificate.");
                echo "Failed to generate certificate. Check the logs for details.";
            } else {
                error_log("Certificate generation initiated.");
                echo "Certificate generation initiated.";
            }
            // Certificate generation code ends here

        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }

        $stmt->close();
    }
}
$conn->close();
?>
