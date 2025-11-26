
<?php
// Start the session
session_start();

// Include database connection
require_once 'db.php';

// Retrieve event ID from the query parameter
if (isset($_GET['event_id'])) {
    $event_id = intval($_GET['event_id']); // Sanitize the input
} else {
    // Redirect if no event ID is provided
    header("Location: index.php");
    exit();
}

// Fetch event details from the database (optional, for displaying event info)
$sql = "SELECT * FROM events WHERE id = $event_id";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $event = $result->fetch_assoc();
} else {
    // Event not found
    die("Event not found.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donate Now - Helpz</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.rawgit.com/davidshimjs/qrcodejs/gh-pages/qrcode.min.js"></script>
    
    <style>
        body {
            background: linear-gradient(135deg, #1a2980, #26d0ce);
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            padding: 40px 0;
        }
        .donation-form {
            max-width: 600px;
            margin: 30px auto;
            padding: 40px;
            background: rgba(255, 255, 255, 0.97);
            border-radius: 15px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.15);
        }
        .form-control {
            border-radius: 8px;
            border: 1px solid #e0e0e0;
            padding: 12px 15px;
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }
        .form-control:focus {
            box-shadow: 0 0 0 3px rgba(26, 41, 128, 0.2);
            border-color: #1a2980;
        }
        .form-label {
            color: #444;
            font-weight: 500;
            margin-bottom: 8px;
        }
        .btn-primary {
            background: #1a2980;
            border: none;
            padding: 12px 20px;
            font-weight: 500;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            background: #151f60;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(26, 41, 128, 0.3);
        }
        .btn-success {
            background: #26d0ce;
            border: none;
            padding: 12px 20px;
            font-weight: 500;
            letter-spacing: 0.5px;
        }
        .btn-success:hover {
            background: #1fa3a1;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(38, 208, 206, 0.3);
        }
        #qr-section {
            text-align: center;
            margin: 30px 0;
            padding: 30px;
            border-top: 2px solid rgba(26, 41, 128, 0.1);
        }
        #qrcode {
            margin: 25px auto;
            padding: 15px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            display: inline-block;
        }
        h2 {
            color: #1a2980;
            font-weight: 600;
            margin-bottom: 30px;
        }
        h3 {
            color: #1a2980;
            font-size: 1.5rem;
            font-weight: 500;
        }
        .mb-3 {
            margin-bottom: 20px !important;
        }
        .hidden {
            display: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="donation-form">
            <h2 class="text-center">Make a Donation for: <?php echo htmlspecialchars($event['title']); ?></h2>
            
            <!-- Donation Form -->
            <form id="donationForm" enctype="multipart/form-data">
                <!-- Hidden input for event ID -->
                <input type="hidden" name="event_id" value="<?php echo $event_id; ?>">

                <div class="mb-3">
                    <label for="name" class="form-label">Full Name:</label>
                    <input type="text" class="form-control" id="name" name="name" required>
                </div>

                <div class="mb-3">
                    <label for="phone" class="form-label">Phone:</label>
                    <input type="tel" class="form-control" id="phone" name="phone" required>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email:</label>
                    <input type="email" class="form-control" id="email" name="email" required>
                </div>

                <div class="mb-3">
                    <label for="amount" class="form-label">Amount (MMK):</label>
                    <input type="number" class="form-control" id="amount" name="amount" required>
                </div>

                <button type="button" id="generateQR" class="btn btn-primary w-100">Generate QR Code</button>

                <div id="qr-section" class="hidden">
                    <h3>Scan QR Code to Pay</h3>
                    <div id="qrcode"></div>
                    
                    <div class="mt-4">
                        <label for="screenshot" class="form-label">Upload Payment Screenshot:</label>
                        <input type="file" class="form-control" id="screenshot" name="screenshot" accept="image/*" required>
                        <button type="button" id="submitBtn" class="btn btn-success w-100 mt-3">Submit Donation</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Add validation functions
        function validateEmail(email) {
            const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return regex.test(email);
        }

        function validatePhone(phone) {
            // Myanmar phone number format
            const regex = /^(09|\+?959)\d{7,9}$/;
            return regex.test(phone);
        }

        function validateAmount(amount) {
            return amount >= 1000; // Minimum 1000 MMK
        }

        document.getElementById('generateQR').addEventListener('click', function() {
            const name = document.getElementById('name').value.trim();
            const phone = document.getElementById('phone').value.trim();
            const email = document.getElementById('email').value.trim();
            const amount = parseInt(document.getElementById('amount').value);

            // Validation checks
            if (!name || name.length < 3) {
                alert('Please enter a valid name (minimum 3 characters)');
                return;
            }

            if (!validatePhone(phone)) {
                alert('Please enter a valid Myanmar phone number');
                return;
            }

            if (!validateEmail(email)) {
                alert('Please enter a valid email address');
                return;
            }

            if (!validateAmount(amount)) {
                alert('Minimum donation amount is 1000 MMK');
                return;
            }

            document.getElementById('qr-section').classList.remove('hidden');
            document.getElementById('qrcode').innerHTML = '';
            
            new QRCode(document.getElementById("qrcode"), {
                text: "hQZLQlpQYXlhQE8C8FACEFECMTFXFgl4CZQhDSUBEBAfnwgEAQGfJAEwFC19436d6f98d",
                width: 200,
                height: 200
            });

            this.disabled = true;
        });

        document.getElementById('submitBtn').addEventListener('click', function() {
            const file = document.getElementById('screenshot').files[0];
            
            // Validate file
            if (!file) {
                alert('Please select a screenshot');
                return;
            }

            // Validate file type
            const validTypes = ['image/jpeg', 'image/png', 'image/jpg'];
            if (!validTypes.includes(file.type)) {
                alert('Please upload a valid image file (JPG, JPEG, or PNG)');
                return;
            }

            // Validate file size (max 5MB)
            const maxSize = 5 * 1024 * 1024; // 5MB in bytes
            if (file.size > maxSize) {
                alert('File is too large. Maximum size is 5MB');
                return;
            }

            const formData = new FormData(document.getElementById('donationForm'));

            const btn = this;
            btn.disabled = true;
            btn.textContent = 'Uploading...';

            fetch('save_donation.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.text())
            .then(data => {
                console.log('Server response:', data); // Debug log
                if (data.trim() === 'success') {  // Add trim() to remove any whitespace
                    alert('Donation submitted successfully!');
                    document.getElementById('donationForm').reset();
                    document.getElementById('qr-section').classList.add('hidden');
                    document.getElementById('generateQR').disabled = false;
                } else if (data.includes('Error')) {  // Check if response contains error message
                    throw new Error(data);
                } else {
                    throw new Error('Unknown error occurred');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error: ' + error.message);
            })
            .finally(() => {
                btn.disabled = false;
                btn.textContent = 'Submit Donation';
            });
        });
    </script>
</body>
</html>