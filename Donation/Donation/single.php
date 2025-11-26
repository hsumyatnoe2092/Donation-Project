<?php
include 'db.php'; // Your database connection

// Fetch categories from the database
$categoryQuery = "SELECT DISTINCT category FROM events";
$categoryResult = $conn->query($categoryQuery);
$categories = [];
while ($row = $categoryResult->fetch_assoc()) {
    $categories[] = $row['category'];
}

// Fetch events from the database
$sql = "SELECT * FROM events ORDER BY date DESC";
$result = $conn->query($sql);

// Store the events in an array
$events = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $events[] = $row;
    }
} else {
    $events = [];
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>HELPZ - Free Charity Website</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="Free Website" name="keywords">
    <meta content="Free Website" name="description">

    <!-- Favicon -->
    <link href="./node_modules//favicon" rel="icon">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- CSS Libraries -->
    <link href="./node_modules/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="lib/flaticon/font/flaticon.css" rel="stylesheet">
    <link href="lib/animate/animate.min.css" rel="stylesheet">
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet">

    <script src="https://cdn.rawgit.com/davidshimjs/qrcodejs/gh-pages/qrcode.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <style>
        /* Custom styling */
        .event-item {
            border: 1px solid #ddd;
            margin-bottom: 20px;
            padding: 20px;
        }

        /* Enhanced cards and hover effects */
        .causes-item, .event-item, .team-item {
            transition: all 0.3s ease;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .causes-item:hover, .event-item:hover, .team-item:hover {
            transform: translateY(-10px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
        }
        
        /* Improved buttons */
        .btn-custom {
            background: linear-gradient(135deg, #1a2980, #26d0ce);
            border: none;
            padding: 12px 25px;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .btn-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(26, 41, 128, 0.3);
        }
        
        /* Enhanced facts section */
        .facts {
            background: linear-gradient(135deg, rgba(26, 41, 128, 0.9), rgba(38, 208, 206, 0.9));
            padding: 80px 0;
        }
        
        .facts-item {
            text-align: center;
            color: white;
            padding: 30px;
        }
        
        .facts-item i {
            font-size: 3rem;
            margin-bottom: 20px;
        }
        .back-button {
            position: fixed;
            top: 20px;
            right: 20px;
            background-color: #26d0ce;
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
            font-size: 16px;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        .back-button:hover {
            background-color: #1a2980;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        /* Modal overlay style */
        .modal-content {
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            max-width: 10%;
            max-height: 50%;
            overflow-y: auto;
        }
        .overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            justify-content: center;
            align-items: center;
            z-index: 999;
        }
        .overlay .modal-content {
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            max-width: 80%;
            max-height: 80%;
            overflow-y: auto;
        }
        .close-btn {
            position: absolute;
            top: 10px;
            right: 10px;
            font-size: 25px;
            color: #1a2980;
            cursor: pointer;
        }
        #searchInput {
            border-radius: 5px;
            padding: 10px;
        }
        .form-control {
            border-radius: 5px;
        }
        /* Align search and filter in one line */
        .search-filter-container {
            display: flex;
            gap: 10px;
            align-items: center;
            margin-bottom: 20px;
        }
        .search-filter-container .form-control {
            flex: 1;
        }
        .search-filter-container label {
            margin-bottom: 0;
        }
    </style>
</head>
<body>
    <!-- Back to Main Page Button -->
    <a href="index.php" class="back-button">Back to Main Page</a>

    <!-- Search Bar and Filter in One Line -->
    <div class="container my-4">
        <div class="search-filter-container">
            <input type="text" id="searchInput" class="form-control" placeholder="Search events by title...">
            <label for="categoryFilter">Filter by Category:</label>
            <select id="categoryFilter" class="form-control">
                <option value="all">All Categories</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?php echo htmlspecialchars($category); ?>"><?php echo htmlspecialchars($category); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>

    <!-- Event Cards Section -->
    <div class="container" id="eventContainer">
        <div class="row">
            <?php foreach ($events as $event): ?>
                <div class="col-md-4 event-item" 
                     data-title="<?php echo htmlspecialchars($event['title']); ?>" 
                     data-description="<?php echo htmlspecialchars($event['description']); ?>" 
                     data-date="<?php echo htmlspecialchars($event['date']); ?>"
                     data-category="<?php echo htmlspecialchars($event['category']); ?>"
                     data-image="img/<?php echo htmlspecialchars($event['image']); ?>">
                    
                    <img src="img/<?php echo htmlspecialchars($event['image']); ?>" alt="Event Image" class="img-fluid">
                    <h3><?php echo htmlspecialchars($event['title']); ?></h3>
                    <a href="#" class="btn btn-primary join-btn">View</a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Modal/Overlay to show event details -->
    <div class="overlay" id="eventModal">
        <div class="modal-content" style="max-width: 600px">
            <span class="close-btn" id="closeModal">&times;</span>
            <img id="modalImage" src="" alt="Event Image" class="img-fluid mb-3" style="max-height: 300px; max-width: 300px; object-fit: cover;">
            <h3 id="modalTitle"></h3>
            <p id="modalDate" style="font-weight: bold;"></p>
            <p id="modalDescription"></p>
            <a class="btn btn-custom mt-auto" href="donate.php?event_id=<?php echo $event['id']; ?>">Donate Now</a>
        </div>
    </div>

    <script>
        // JavaScript to handle search functionality
        document.getElementById('searchInput').addEventListener('input', function() {
            var searchTerm = this.value.toLowerCase();
            var eventItems = document.querySelectorAll('.event-item');

            eventItems.forEach(function(item) {
                var title = item.getAttribute('data-title').toLowerCase();
                var description = item.getAttribute('data-description').toLowerCase();
                if (title.includes(searchTerm) || description.includes(searchTerm)) {
                    item.closest('.col-md-4').style.display = 'block'; // Show the event
                } else {
                    item.closest('.col-md-4').style.display = 'none'; // Hide the event
                }
            });
        });

        // JavaScript to handle category filter functionality
        document.getElementById('categoryFilter').addEventListener('change', function () {
            var selectedCategory = this.value.toLowerCase();
            var eventItems = document.querySelectorAll('.event-item');

            eventItems.forEach(function (item) {
                var itemCategory = item.getAttribute('data-category').toLowerCase();
                if (selectedCategory === 'all' || itemCategory === selectedCategory) {
                    item.closest('.col-md-4').style.display = 'block'; // Show the event
                } else {
                    item.closest('.col-md-4').style.display = 'none'; // Hide the event
                }
            });
        });

        // JavaScript to handle "Join Now" button click and show event details in modal
        document.querySelectorAll('.join-btn').forEach(function(button) {
            button.addEventListener('click', function(event) {
                event.preventDefault();
                
                var eventItem = button.closest('.event-item');
                var title = eventItem.getAttribute('data-title');
                var description = eventItem.getAttribute('data-description');
                var date = eventItem.getAttribute('data-date');
                var image = eventItem.getAttribute('data-image');

                // Set modal content
                document.getElementById('modalTitle').textContent = title;
                document.getElementById('modalDescription').textContent = description;
                document.getElementById('modalDate').textContent = "Date: " + date;
                document.getElementById('modalImage').src = image;

                // Show modal
                document.getElementById('eventModal').style.display = 'flex';
            });
        });

        // Close modal when close button is clicked
        document.getElementById('closeModal').addEventListener('click', function() {
            document.getElementById('eventModal').style.display = 'none';
        });

        // Close modal if user clicks outside of the modal content
        window.addEventListener('click', function(event) {
            if (event.target === document.getElementById('eventModal')) {
                document.getElementById('eventModal').style.display = 'none';
            }
        });
    </script>
</body>
</html>