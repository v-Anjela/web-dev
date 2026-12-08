CREATE DATABASE IF NOT EXISTS event_booking_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_general_ci;
USE event_booking_db;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role VARCHAR(10) NOT NULL DEFAULT 'staff'
);

CREATE TABLE IF NOT EXISTS events (
    event_id VARCHAR(5) PRIMARY KEY,
    event_name VARCHAR(100) NOT NULL,
    ticket_price DECIMAL(10, 2) NOT NULL DEFAULT 0
);

CREATE TABLE IF NOT EXISTS event_details (
    event_id VARCHAR(5) PRIMARY KEY,
    category VARCHAR(32) NOT NULL,
    event_date DATE NOT NULL,
    event_time TIME NULL,
    venue VARCHAR(150) NOT NULL,
    description VARCHAR(2000) NOT NULL,
    event_image VARCHAR(255) NOT NULL,
    is_published TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_event_details_schedule (is_published, event_date),
    CONSTRAINT fk_event_details_event
        FOREIGN KEY (event_id) REFERENCES events(event_id)
        ON UPDATE CASCADE ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS bookings (
    booking_id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(80) NOT NULL,
    email VARCHAR(150) NOT NULL,
    phone VARCHAR(30) NOT NULL,
    event_id VARCHAR(5) NOT NULL,
    ticket_type VARCHAR(10) NOT NULL,
    ticket_count TINYINT UNSIGNED NOT NULL,
    booking_date DATE NOT NULL,
    booking_notes VARCHAR(500) NOT NULL DEFAULT '',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_bookings_event
        FOREIGN KEY (event_id) REFERENCES events(event_id)
        ON UPDATE CASCADE ON DELETE RESTRICT
);

INSERT INTO events (event_id, event_name, ticket_price) VALUES
    ('EV001', 'Music Concert', 1500.00),
    ('EV002', 'Technology Conference', 2000.00),
    ('EV003', 'Birthday Celebration', 1000.00),
    ('EV004', 'Business Seminar', 2500.00),
    ('EV005', 'End Year Party', 3000.00)
ON DUPLICATE KEY UPDATE
    event_name = VALUES(event_name),
    ticket_price = VALUES(ticket_price);

INSERT INTO event_details
    (event_id, category, event_date, event_time, venue, description, event_image, is_published)
VALUES
    ('EV001', 'entertainment', '2026-11-15', '19:00:00', 'Bungoma Stadium',
     'An energetic live music night featuring local performers and a lively crowd.',
     'images/concert.jpg', 1),
    ('EV002', 'education', '2026-11-20', '09:00:00', 'Kibabii University',
     'A technology conference for students and professionals to learn and share ideas.',
     'images/conference.jpg', 1),
    ('EV003', 'celebration', '2026-11-25', '14:00:00', 'Bungoma Town',
     'A colorful birthday celebration with music, food, and friends.',
     'images/party.jpg', 1),
    ('EV004', 'business', '2026-11-30', '10:00:00', 'Kibabii University',
     'A practical business seminar focused on entrepreneurship and growing local ideas.',
     'images/conference.jpg', 1),
    ('EV005', 'celebration', '2026-12-20', '18:00:00', 'Bungoma Town',
     'Celebrate the end of the year with music, entertainment, and a festive atmosphere.',
     'images/party.jpg', 1)
ON DUPLICATE KEY UPDATE
    category = VALUES(category),
    event_date = VALUES(event_date),
    event_time = VALUES(event_time),
    venue = VALUES(venue),
    description = VALUES(description),
    event_image = VALUES(event_image),
    is_published = VALUES(is_published);
