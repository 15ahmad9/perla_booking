CREATE DATABASE IF NOT EXISTS perla_booking CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE perla_booking;
CREATE TABLE users (
 id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(201) NOT NULL, first_name VARCHAR(100) NOT NULL, last_name VARCHAR(100) NOT NULL,
 email VARCHAR(190) NOT NULL UNIQUE, password VARCHAR(255) NOT NULL, phone VARCHAR(20), birth_date DATE, city VARCHAR(100),
 role ENUM('customer','provider','admin') NOT NULL DEFAULT 'customer', created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE salons (
 id INT AUTO_INCREMENT PRIMARY KEY, provider_id INT NOT NULL, name VARCHAR(150) NOT NULL,
 category ENUM('women','clinic') NOT NULL, location VARCHAR(255) NOT NULL, price DECIMAL(10,2) NOT NULL DEFAULT 0,
 image VARCHAR(255), opening_time TIME NOT NULL DEFAULT '09:00:00', closing_time TIME NOT NULL DEFAULT '18:00:00',
 FOREIGN KEY(provider_id) REFERENCES users(id)
) ENGINE=InnoDB;
CREATE TABLE services (
 id INT AUTO_INCREMENT PRIMARY KEY, salon_id INT NOT NULL, provider_id INT NOT NULL, name VARCHAR(150) NOT NULL,
 description TEXT, price DECIMAL(10,2) NOT NULL, category ENUM('female_salon','beauty_clinic') NOT NULL,
 duration_minutes INT NOT NULL DEFAULT 30, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(salon_id) REFERENCES salons(id), FOREIGN KEY(provider_id) REFERENCES users(id)
) ENGINE=InnoDB;
CREATE TABLE bookings (
 id INT AUTO_INCREMENT PRIMARY KEY, user_id INT NOT NULL, service_id INT NOT NULL, booking_date DATE NOT NULL,
 booking_time TIME NOT NULL, duration_minutes INT NOT NULL, status ENUM('pending','confirmed','completed','cancelled') NOT NULL DEFAULT 'pending',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, FOREIGN KEY(user_id) REFERENCES users(id), FOREIGN KEY(service_id) REFERENCES services(id),
 INDEX(user_id,booking_date,booking_time)
) ENGINE=InnoDB;
CREATE TABLE contact_messages (
 id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(201) NOT NULL, email VARCHAR(190) NOT NULL, subject VARCHAR(200) NOT NULL,
 message TEXT NOT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
