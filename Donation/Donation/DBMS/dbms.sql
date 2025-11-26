-- database name is DonationManagement

CREATE TABLE events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    date DATE,
    time TIME,
    location VARCHAR(255),
    image VARCHAR(255)
);
ALTER TABLE events ADD COLUMN category VARCHAR(255) NOT NULL;


SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


--
-- Table structure for table `donations`
--

-- CREATE TABLE `donations` (
--   `id` int(11) NOT NULL,
--   `name` varchar(255) NOT NULL,
--   `email` varchar(255) NOT NULL,
--   `amount` decimal(10,2) NOT NULL,
--   `created_at` timestamp NOT NULL DEFAULT current_timestamp()
-- ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE donations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    event_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    phone VARCHAR(15) NOT NULL,
    email VARCHAR(100) NOT NULL,
    amount DECIMAL(10, 2) NOT NULL,
    screenshot_path VARCHAR(255) NOT NULL,
    payment_status ENUM('pending', 'verified') DEFAULT 'pending',
    donation_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (event_id) REFERENCES events(id)
);

--
-- Dumping data for table `donations`
--
-- Insert donation for Charity Run 2023 (event_id = 1)
INSERT INTO donations (event_id, name, phone, email, amount, screenshot_path)
VALUES (1, 'John Doe', '09123456789', 'john.doe@example.com', 50000.00, 'uploads/john_doe_payment.jpg');

-- Insert donation for Food Drive 2023 (event_id = 2)
INSERT INTO donations (event_id, name, phone, email, amount, screenshot_path)
VALUES (2, 'Jane Smith', '09234567890', 'jane.smith@example.com', 30000.00, 'uploads/jane_smith_payment.png');

-- Insert another donation for Charity Run 2023 (event_id = 1)
INSERT INTO donations (event_id, name, phone, email, amount, screenshot_path)
VALUES (1, 'Alice Johnson', '09345678901', 'alice.johnson@example.com', 75000.00, 'uploads/alice_johnson_payment.jpg');
--
-- Indexes for table `donations`
--

--
-- AUTO_INCREMENT for table `donations`



SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


-- Table structure for table `blogs`
--

CREATE TABLE `blogs` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `image` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


--
-- Table structure for table `images`
--

CREATE TABLE `images` (
  `id` int(11) NOT NULL,
  `image` varchar(255) NOT NULL,
  `image_text` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `images`
--

INSERT INTO `images` (`id`, `image`, `image_text`) VALUES
(1, 'Screenshot 2025-01-17 at 9.25.07 PM.png', 'vvvv'),
(2, 'Screenshot 2025-01-11 at 3.10.52 PM.png', 'nnn'),
(3, 'download.jpg', 'mmm'),
(4, 'Screenshot 2025-01-18 at 1.45.14 PM.png', '2222');


--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `created_at`) VALUES
(1, 'su su', 'su123@gmail.com', '$2y$10$v4xK4IDA8mtwCGAMM6b8meQ/B9gk6wu.Zlsi/1y5TV9C8V40v3mzK', '2025-01-14 17:18:27');



--
-- Indexes for table `blogs`
--
ALTER TABLE `blogs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `images`
--
ALTER TABLE `images`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);



--
-- AUTO_INCREMENT for table `blogs`
--
ALTER TABLE `blogs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `images`
--
ALTER TABLE `images`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;


SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";



-- Table structure for table `posts`

CREATE TABLE `posts` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- Dumping data for table `posts`


INSERT INTO `posts` (`id`, `name`, `subject`, `message`, `image_path`, `created_at`) VALUES
(6, 'su su', 'thhing', 'cccc', 'uploads/download.jpg', '2025-01-21 10:55:25'),
(7, 'su su', 'thhing', 'ddddd', 'uploads/002731 Hsu Myat Noe.jpg', '2025-01-21 10:59:03'),
(8, 'su su', 'inmyanmar', 'ggggggggg', 'uploads/Screenshot 2025-01-11 at 2.40.33 PM.png', '2025-01-22 05:01:33');



-- Indexes for table `posts`

ALTER TABLE `posts`
  ADD PRIMARY KEY (`id`);

-- AUTO_INCREMENT for table `posts`

ALTER TABLE `posts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

CREATE TABLE `goals` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `goal_amount` DECIMAL(10, 2) NOT NULL,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
