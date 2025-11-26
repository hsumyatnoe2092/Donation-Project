 <?php
//first try
// // Database connection
// $servername = "localhost";
// $username = "root";
// $password = "";
// $dbname = "DonationManagement";

// $conn = new mysqli($servername, $username, $password, $dbname);
// if ($conn->connect_error) {
//     die("Connection failed: " . $conn->connect_error);
// }

// // Fetch donor data
// $sql = "SELECT name, amount, created_at FROM donations";
// $result = $conn->query($sql);

// if ($result->num_rows > 0) {
//     while ($row = $result->fetch_assoc()) {
//         $name = $row['name'];
//         $amount = number_format($row['amount'], 2);
//         $date = date('F d, Y', strtotime($row['created_at']));

//         // Create image from template
//         $image = imagecreatefrompng('certificate_template.png');

//         // Colors
//         $black = imagecolorallocate($image, 0, 0, 0);

//         // Font settings
//         $font = __DIR__ . '/Roboto.ttf'; // Ensure this font file exists in your directory

//        // Adjusted Coordinates for Better Alignment
// imagettftext($image, 60, 0, 720, 500, $black, $font, $name);  // Name Position
// imagettftext($image, 50, 0, 720, 650, $black, $font, "Amount Donated: $" . $amount);  // Amount Position
// imagettftext($image, 50, 0, 720, 800, $black, $font, "Date: " . $date);  // Date Position

//         // Save the image
//         $filename = 'certificates/' . strtolower(str_replace(' ', '_', $name)) . '_certificate.png';
//         if (!file_exists('certificates')) {
//             mkdir('certificates', 0777, true);
//         }
//         imagepng($image, $filename);
//         imagedestroy($image);

//         echo "Certificate generated for $name<br>";
//     }
// } else {
//     echo "No donations found.";
// }

// $conn->close();



// second try
// Database connection
// $servername = "localhost";
// $username = "root";
// $password = "";
// $dbname = "DonationManagement";

// $conn = new mysqli($servername, $username, $password, $dbname);
// if ($conn->connect_error) {
//     die("Connection failed: " . $conn->connect_error);
// }

// // Get the query parameters from the URL
// if (isset($_GET['name']) && isset($_GET['amount']) && isset($_GET['date']) && isset($_GET['email'])) {
//     $name = urldecode($_GET['name']);
//     $amount = urldecode($_GET['amount']);
//     $date = urldecode($_GET['date']);
//     $email = urldecode($_GET['email']);

//     // Create image from template
//     $image = imagecreatefrompng('certificate_template.png'); // Use your certificate template image

//     // Define text color (black)
//     $black = imagecolorallocate($image, 0, 0, 0);

//     // Path to the font file
//     $font = __DIR__ . '/Roboto.ttf'; // Make sure this font file exists

//     // Add text to the image
//     imagettftext($image, 60, 0, 720, 500, $black, $font, $name);  // Name Position
//     imagettftext($image, 50, 0, 720, 650, $black, $font, "Amount Donated: MMK " . number_format($amount, 2));  // Amount Position
//     imagettftext($image, 50, 0, 720, 800, $black, $font, "Date: " . date('F d, Y', strtotime($date)));  // Date Position

//     // Create a directory for certificates if it doesn't exist
//     if (!file_exists('certificates')) {
//         mkdir('certificates', 0777, true);
//     }

//     // Save the image as a PNG file
//     $filename = 'certificates/' . strtolower(str_replace(' ', '_', $name)) . '_certificate.png';
//     imagepng($image, $filename);

//     // Free memory
//     imagedestroy($image);

//     // Send a success response
//     echo "Certificate generated for $name. <a href='$filename' target='_blank'>Click here</a> to view it.";
// } else {
//     echo "Invalid data.";
// }

// $conn->close();

// third try


use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';  // Path to the Composer autoload file

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "DonationManagement";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_GET['name']) && isset($_GET['amount']) && isset($_GET['date']) && isset($_GET['email'])) {
    $name = urldecode($_GET['name']);
    $amount = urldecode($_GET['amount']);
    $date = urldecode($_GET['date']);
    $email = urldecode($_GET['email']);

    // Create image from template
    $image = imagecreatefrompng('certificate_template.png'); // Your certificate template

    // Define text color (black)
    $black = imagecolorallocate($image, 0, 0, 0);

    // Path to the font file
    $font = __DIR__ . '/Roboto.ttf'; // Ensure this font file exists

    // Add text to the image
    imagettftext($image, 60, 0, 720, 500, $black, $font, $name);  
    imagettftext($image, 50, 0, 720, 650, $black, $font, "Amount Donated: MMK " . number_format($amount, 2));
    imagettftext($image, 50, 0, 720, 800, $black, $font, "Date: " . date('F d, Y', strtotime($date)));

    // Create a directory for certificates if it doesn't exist
    if (!file_exists('certificates')) {
        mkdir('certificates', 0777, true);
    }

    // Save the image as a PNG file
    $filename = 'certificates/' . strtolower(str_replace(' ', '_', $name)) . '_certificate.png';
    imagepng($image, $filename);
    imagedestroy($image);  // Free memory

    // Send email with certificate attachment
    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';  // Your SMTP server
        $mail->SMTPAuth = true;
        $mail->Username = 'phonekyawhein12@gmail.com';  // Your email
        $mail->Password = 'xaph sfgn aqqr uatp';  // Your email password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        // Recipients
      //  $mail->setFrom('your-email@example.com', 'Donation Management');
        $mail->addAddress($email);  // Recipient's email address

        // Attach the certificate
        $mail->addAttachment($filename);  // Attach certificate image

        // Content
        $mail->isHTML(true);
        $mail->Subject = 'Your Donation Certificate';
        $mail->Body    = "<p>Dear $name,</p><p>Thank you for your generous donation. Please find your donation certificate attached.</p>";

        // Send email
        $mail->send();
        echo "Certificate generated for $name. The certificate has been sent to $email.";
    } catch (Exception $e) {
        echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
} else {
    echo "Invalid data.";
}

$conn->close();

header('Location: manage_donors.php');
exit(); // Optional but recommended to stop further code execution

?> 
