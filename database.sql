CREATE DATABASE IF NOT EXISTS room_booking CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE room_booking;

CREATE TABLE IF NOT EXISTS users (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(120) NOT NULL,
 email VARCHAR(190) NOT NULL UNIQUE,
 phone VARCHAR(30) NOT NULL,
 password VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS admins (
 id INT AUTO_INCREMENT PRIMARY KEY,
 username VARCHAR(80) NOT NULL UNIQUE,
 password VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS rooms (
 id INT AUTO_INCREMENT PRIMARY KEY,
 room_type VARCHAR(120) NOT NULL,
 price DECIMAL(10,2) NOT NULL,
 description TEXT,
 image VARCHAR(255),
 status VARCHAR(30) NOT NULL DEFAULT 'available'
);

CREATE TABLE IF NOT EXISTS bookings (
 id INT AUTO_INCREMENT PRIMARY KEY,
 user_id INT NOT NULL,
 room_id INT NOT NULL,
 check_in DATE NOT NULL,
 check_out DATE NOT NULL,
 booking_status VARCHAR(30) NOT NULL DEFAULT 'pending',
 FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE,
 FOREIGN KEY(room_id) REFERENCES rooms(id) ON DELETE CASCADE
);

-- Demo admin account: username admin / password Admin@123
INSERT INTO admins(username,password)
SELECT 'admin', '$2y$10$jA4c0b8JdH2sRdp.zZe/Pu.9jSCvmSM9TjJvyGktYEftEGBFJ42dq'
WHERE NOT EXISTS (SELECT 1 FROM admins WHERE username='admin');

INSERT INTO rooms(room_type,price,description,image,status)
SELECT 'Deluxe Room',2500,'Comfortable deluxe room with modern facilities.','', 'available'
WHERE NOT EXISTS (SELECT 1 FROM rooms WHERE room_type='Deluxe Room');
INSERT INTO rooms(room_type,price,description,image,status)
SELECT 'Luxury Room',4000,'Spacious luxury room for a relaxing stay.','', 'available'
WHERE NOT EXISTS (SELECT 1 FROM rooms WHERE room_type='Luxury Room');
//Test