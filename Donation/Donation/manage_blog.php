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
                        <a class="nav-link py-2" href="#"><i class="fa fa-cogs me-2"></i> Manage Blog</a>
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

               

                <div class="row my-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Upload Blog Post</h5>
                <form action="save_blog.php" method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="blogTitle" class="form-label">Blog Title:</label>
                        <input type="text" class="form-control" id="blogTitle" name="blogTitle" required>
                    </div>
                    <div class="mb-3">
                        <label for="blogImage" class="form-label">Upload Image:</label>
                        <input type="file" class="form-control" id="blogImage" name="blogImage" accept="image/*" required>
                    </div>
                    <div class="mb-3">
                        <label for="blogContent" class="form-label">Blog Content:</label>
                        <textarea class="form-control" id="blogContent" name="blogContent" rows="4" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Upload Blog</button>
                    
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
