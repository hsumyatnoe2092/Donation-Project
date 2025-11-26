<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donation Management Dashboard</title>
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
                    <h2>Dashboard</h2>
                </div>

                <!-- Statistics Cards -->
                <div class="row my-4">
                    <div class="col-md-4">
                        <div class="card text-white bg-success">
                            <div class="card-body">
                                <h5 class="card-title">Total Donations</h5>
                                <p class="card-text fs-3"> <h class="facts-plus" data-toggle="counter-up"><?php include 'db.php';



// Database connection settings for Donation Amount


/// Fetch total raised amount from the database
$sql1= "SELECT sum(amount) AS total_amount FROM donations";
$result1 = $conn->query($sql1);

// Debugging: Check if query executes properly
if (!$result1) {
    die("Query failed: " . $conn->error);
}

$amount = 0; // Default value if no data
if ($result1->num_rows > 0) {
    $row = $result1->fetch_assoc(); // Use result2
    $amount = $row['total_amount'] ?? 0; // Use null coalescing to avoid undefined index error
}

// Debugging: Display the amount value
echo  $amount;

$conn->close(); ?>
                        </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card text-white bg-info">
                            <div class="card-body">
                                <h5 class="card-title">Active Donors</h5>
                                <p class="card-text fs-3"> <?php include 'db.php';



// Database connection settings for Donation Amount


/// Fetch total raised amount from the database
$sql= "SELECT count(id) AS total_donor FROM donations";
$result = $conn->query($sql);

// Debugging: Check if query executes properly
if (!$result) {
    die("Query failed: " . $conn->error);
}

$id = 0; // Default value if no data
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc(); // Use result2
    $id = $row['total_donor'] ?? 0; // Use null coalescing to avoid undefined index error
}

// Debugging: Display the amount value
echo  $id;

$conn->close(); ?></h3>
                        </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card text-white bg-warning">
                            <div class="card-body">
                                <h5 class="card-title">Our current goal</h5>
                                <p class="card-text fs-3"><?php
                include 'db.php';

                // Fetch the latest goal amount
                $sql5 = "SELECT goal_amount FROM goals ORDER BY updated_at DESC LIMIT 1";
                $result5 = $conn->query($sql5);
                $goal_amount = ($result5->num_rows > 0) ? $result5->fetch_assoc()['goal_amount'] : 0;

                echo number_format($goal_amount, 2); // Format to show as currency
                ?></p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row my-4">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Next Goal</h5>
                                <form action="save_goal.php" method="POST">
                                    <div class="mb-3">
                                        <label for="goalAmount" class="form-label">Set Next Goal Amount:</label>
                                        <input type="number" class="form-control" id="goalAmount" name="goalAmount" required>
                                    </div>
                                    <button type="submit" class="btn btn-primary">Save Goal</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer -->
                <footer>
                    <p>&copy; Helpz Donation Management System | All Rights Reserved</p>
                </footer>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
