
<?php 
include 'db.php';

// Fetch events from the database
$result = $conn->query("SELECT * FROM events");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donation Management Dashboard</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="./css/dashboard.css">
    <style>
 #searchInput{
    width: 50%;
    padding: 10px;
    margin-bottom: 20px;
    border: 1px solid #ddd;
    border-radius: 5px;
    margin-left: 300px;
 }
    </style>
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
                    <input type="text" id="searchInput" class="form-control mb-3" id="searchInput" placeholder="Search events by title...">

                </div>

                

                <!-- Blog Management -->
                <div class="container mt-5">
    <h2>Manage Events</h2>
    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#addEventModal">Add Event</button>
<!--  Add event-->
    <?php
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['addEvent'])) {
        $title = $_POST['title'];
        $description = $_POST['description'];
        $date = $_POST['date'];
        $time = $_POST['time'];
        $location = $_POST['location'];
        $image = $_FILES['image']['name'];
    
        // Save uploaded image
        move_uploaded_file($_FILES['image']['tmp_name'], "img/$image");
    
        // Insert into database
        $stmt = $conn->prepare("INSERT INTO events (title, description, date, time, location, image) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $title, $description, $date, $time, $location, $image);
        $stmt->execute();
        header("Location: admin_blog.php");
    }
    
     ?>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>#</th>
                <th>Title</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $result = $conn->query("SELECT * FROM events");
            while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo htmlspecialchars($row['title']); ?></td>
                    <td><?php echo htmlspecialchars($row['date']); ?></td>
                    <td>
                        <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editEventModal<?php echo $row['id']; ?>">Edit</button>
                        <form method="POST" class="d-inline">
                            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                        </form>
                    </td>
                </tr>

                <!-- Edit Modal -->
                <div class="modal fade" id="editEventModal<?php echo $row['id']; ?>" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <form method="POST" enctype="multipart/form-data">
                                <div class="modal-header">
                                    <h5 class="modal-title">Edit Event</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                    <div class="mb-3">
                                        <label for="title" class="form-label">Title</label>
                                        <input type="text" class="form-control" name="title" value="<?php echo $row['title']; ?>">
                                    </div>
                                    <div class="mb-3">
                                        <label for="description" class="form-label">Description</label>
                                        <textarea class="form-control" name="description"><?php echo $row['description']; ?></textarea>
                                    </div>
                                    <div class="mb-3">
                                        <label for="date" class="form-label">Date</label>
                                        <input type="date" class="form-control" name="date" value="<?php echo $row['date']; ?>">
                                    </div>
                                    <div class="mb-3">
                                        <label for="time" class="form-label">Time</label>
                                        <input type="time" class="form-control" name="time" value="<?php echo $row['time']; ?>">
                                    </div>
                                    <div class="mb-3">
                                        <label for="location" class="form-label">Location</label>
                                        <input type="text" class="form-control" name="location" value="<?php echo $row['location']; ?>">
                                    </div>
                                    <div class="mb-3">
                                        <label for="image" class="form-label">Image</label>
                                        <input type="file" class="form-control" name="image">
                                    </div>
                                    <div class="mb-3">
                                        <label for="category" class="form-label">Category</label>
                                        <input type="text" class="form-control" name="category">
                                    </div>

                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    <button type="submit" name="updateEvent" class="btn btn-primary">Save Changes</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<!-- add model -->
<div class="modal fade" id="addEventModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title">Add Event</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="title" class="form-label">Title</label>
                        <input type="text" class="form-control" name="title" required>
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" name="description" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="date" class="form-label">Date</label>
                        <input type="date" class="form-control" name="date" required>
                    </div>
                    <div class="mb-3">
                        <label for="time" class="form-label">Time</label>
                        <input type="time" class="form-control" name="time" required>
                    </div>
                    <div class="mb-3">
                        <label for="location" class="form-label">Location</label>
                        <input type="text" class="form-control" name="location" required>
                    </div>
                    <div class="mb-3">
                        <label for="image" class="form-label">Image</label>
                        <input type="file" class="form-control" name="image" required>
                    </div>
                    <div class="mb-3">
                        <label for="category" class="form-label">Category</label>
                        <input type="text" class="form-control" name="category" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" name="addEvent" class="btn btn-primary">Add Event</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Update Event -->
 <?php
 if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['updateEvent'])) {
    $id = $_POST['id'];
    $title = $_POST['title'];
    $description = $_POST['description'];
    $date = $_POST['date'];
    $time = $_POST['time'];
    $location = $_POST['location'];
    $category = $_POST['category'];

    if (!empty($_FILES['image']['name'])) {
        $image = $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "img/$image");

        $stmt = $conn->prepare("UPDATE events SET title=?, description=?, date=?, time=?, location=?, category=?, image=? WHERE id=?");
        $stmt->bind_param("sssssssi", $title, $description, $date, $time, $location, $category, $image, $id);
    } else {
        $stmt = $conn->prepare("UPDATE events SET title=?, description=?, date=?, time=?, location=?, category=? WHERE id=?");
        $stmt->bind_param("ssssssi", $title, $description, $date, $time, $location, $category, $id);
    }

    if ($stmt->execute()) {
        header("Location: admin_blog.php");
    } else {
        echo "Error updating event.";
    }
 }
?>

 <!--  Delete-->
   <?php 
   if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['deleteEvent'])) {
    $id = $_POST['id'];
    $stmt = $conn->prepare("DELETE FROM events WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
   // header("Location: admin_blog.php");
}
?>




                <!-- Footer -->
                <footer>
                    <p>&copy; 2025 Donation Management System | All Rights Reserved</p>
                </footer>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
document.getElementById("searchInput").addEventListener("keyup", function () {
    let filter = this.value.toLowerCase();
    let rows = document.querySelectorAll("tbody tr");

    rows.forEach(row => {
        let title = row.getElementsByTagName("td")[1].textContent.toLowerCase();
        row.style.display = title.includes(filter) ? "" : "none";
    });
});
</script>

</body>
</html>
