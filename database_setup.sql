-- =====================================================
-- FaCET-RMS Database Setup Script
-- Faculty of Computing and Engineering Technology
-- Room Management System Database
-- =====================================================

-- Create database
CREATE DATABASE IF NOT EXISTS facet_rms 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

USE facet_rms;

-- =====================================================
-- Table: departments
-- Stores department information
-- =====================================================
CREATE TABLE departments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    code VARCHAR(10) NOT NULL UNIQUE,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_department_code (code),
    INDEX idx_department_name (name)
) ENGINE=InnoDB;

-- =====================================================
-- Table: buildings
-- Stores building information
-- =====================================================
CREATE TABLE buildings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    code VARCHAR(10) NOT NULL UNIQUE,
    location VARCHAR(255),
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_building_code (code),
    INDEX idx_building_name (name)
) ENGINE=InnoDB;

-- =====================================================
-- Table: users
-- Stores user information (teachers, admins)
-- =====================================================
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_number VARCHAR(20) NOT NULL UNIQUE,
    first_name VARCHAR(50) NOT NULL,
    middle_name VARCHAR(50),
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    contact_number VARCHAR(20),
    birthdate DATE,
    profile_picture VARCHAR(255),
    role ENUM('admin', 'teacher') DEFAULT 'teacher',
    status ENUM('active', 'inactive', 'suspended') DEFAULT 'active',
    department_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL,
    FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE SET NULL,
    INDEX idx_user_id_number (id_number),
    INDEX idx_user_email (email),
    INDEX idx_user_role (role),
    INDEX idx_user_status (status),
    INDEX idx_user_department (department_id),
    INDEX idx_user_name (last_name, first_name)
) ENGINE=InnoDB;

-- =====================================================
-- Table: rooms
-- Stores room information
-- =====================================================
CREATE TABLE rooms (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    capacity INT NOT NULL CHECK (capacity > 0),
    building_id INT NOT NULL,
    floor VARCHAR(20) NOT NULL,
    status ENUM('available', 'occupied', 'maintenance', 'unavailable') DEFAULT 'available',
    start_time TIME,
    end_time TIME,
    wifi_available BOOLEAN DEFAULT TRUE,
    power_socket_available BOOLEAN DEFAULT TRUE,
    projector_available BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (building_id) REFERENCES buildings(id) ON DELETE CASCADE,
    INDEX idx_room_name (name),
    INDEX idx_room_building (building_id),
    INDEX idx_room_status (status),
    INDEX idx_room_capacity (capacity),
    UNIQUE KEY unique_room_building_floor (name, building_id, floor)
) ENGINE=InnoDB;

-- =====================================================
-- Table: bookings
-- Stores booking requests and reservations
-- =====================================================
CREATE TABLE bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    meeting_title VARCHAR(200) NOT NULL,
    description TEXT,
    room_id INT NOT NULL,
    user_id INT NOT NULL,
    booking_date DATE NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    expected_attendees INT,
    recurring_pattern ENUM('none', 'daily', 'weekly', 'monthly') DEFAULT 'none',
    recurring_days VARCHAR(20), -- For weekly: 'MWF', 'TTh', etc.
    status ENUM('pending', 'approved', 'rejected', 'cancelled') DEFAULT 'pending',
    request_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    approved_by INT NULL,
    approved_at TIMESTAMP NULL,
    rejection_reason TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (room_id) REFERENCES rooms(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (approved_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_booking_room (room_id),
    INDEX idx_booking_user (user_id),
    INDEX idx_booking_date (booking_date),
    INDEX idx_booking_status (status),
    INDEX idx_booking_request_date (request_date),
    INDEX idx_booking_approved_by (approved_by),
    -- Ensure no overlapping bookings for the same room
    INDEX idx_booking_room_time (room_id, booking_date, start_time, end_time)
) ENGINE=InnoDB;

-- =====================================================
-- Table: booking_attachments
-- Stores file attachments for bookings (optional)
-- =====================================================
CREATE TABLE booking_attachments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    booking_id INT NOT NULL,
    file_name VARCHAR(255) NOT NULL,
    file_path VARCHAR(500) NOT NULL,
    file_size INT,
    file_type VARCHAR(100),
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE,
    INDEX idx_attachment_booking (booking_id)
) ENGINE=InnoDB;

-- =====================================================
-- Table: system_logs
-- Stores system activity logs
-- =====================================================
CREATE TABLE system_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    action VARCHAR(100) NOT NULL,
    table_name VARCHAR(50),
    record_id INT,
    old_values JSON,
    new_values JSON,
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_log_user (user_id),
    INDEX idx_log_action (action),
    INDEX idx_log_created_at (created_at),
    INDEX idx_log_table_record (table_name, record_id)
) ENGINE=InnoDB;

-- =====================================================
-- Table: notifications
-- Stores system notifications for users
-- =====================================================
CREATE TABLE notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    type ENUM('info', 'success', 'warning', 'error') DEFAULT 'info',
    is_read BOOLEAN DEFAULT FALSE,
    related_table VARCHAR(50),
    related_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    read_at TIMESTAMP NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_notification_user (user_id),
    INDEX idx_notification_read (is_read),
    INDEX idx_notification_created_at (created_at)
) ENGINE=InnoDB;

-- =====================================================
-- Insert Sample Data
-- =====================================================

-- Insert departments
INSERT INTO departments (name, code, description) VALUES
('Bachelor of Science in Information Technology', 'BSIT', 'Information Technology Department'),
('Bachelor of Science in Computer Science', 'BSCS', 'Computer Science Department'),
('Bachelor of Science in Computer Engineering', 'BSCE', 'Computer Engineering Department'),
('Faculty of Computing and Engineering Technology', 'FACET', 'Main Faculty Department');

-- Insert buildings
INSERT INTO buildings (name, code, location, description) VALUES
('IT Building', 'IT', 'Main Campus, Building A', 'Information Technology Building with computer laboratories'),
('FaCET Extension Building', 'FACET_EXT', 'Extension Campus, Building B', 'Faculty of Computing and Engineering Technology Extension Building'),
('Main Building', 'MAIN', 'Main Campus, Central', 'Main University Building');

-- Insert sample users (passwords are hashed versions of 'password123')
INSERT INTO users (id_number, first_name, middle_name, last_name, email, password_hash, contact_number, birthdate, role, status, department_id) VALUES
('2023-0222', 'Jeslito', 'Galagar', 'Geverola', 'jeslito.geverola@dorsu.edu.ph', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '09983036136', '2005-01-30', 'teacher', 'active', 1),
('2023-0123', 'Joshua', 'Chamen', 'Serrano', 'joshua.serrano@dorsu.edu.ph', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '09123456789', '2004-05-15', 'teacher', 'active', 1),
('2023-0234', 'Kurt Jhon', 'Garcia', 'Blanco', 'kurt.blanco@dorsu.edu.ph', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '09234567890', '2003-11-20', 'teacher', 'active', 1),
('ADMIN-001', 'Admin', 'User', 'System', 'admin@dorsu.edu.ph', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '09123456789', '1990-01-01', 'admin', 'active', 4);

-- Insert sample rooms
INSERT INTO rooms (name, description, capacity, building_id, floor, status, start_time, end_time, wifi_available, power_socket_available, projector_available) VALUES
('ComLab 1', 'Large laboratory room perfect for a big class', 40, 1, '2nd Floor', 'available', '08:00:00', '17:00:00', TRUE, TRUE, TRUE),
('ComLab 2', 'Large laboratory room perfect for a big class', 40, 1, '2nd Floor', 'available', '08:00:00', '17:00:00', TRUE, TRUE, TRUE),
('ComLab 3', 'Large laboratory room perfect for a big class', 40, 1, '1st Floor', 'available', '08:00:00', '17:00:00', TRUE, TRUE, TRUE),
('ComLab 4', 'Large laboratory room perfect for a big class', 40, 1, '1st Floor', 'available', '08:00:00', '17:00:00', TRUE, TRUE, TRUE),
('NETLAB', 'Network laboratory with specialized equipment', 40, 1, '1st Floor', 'available', '08:00:00', '17:00:00', TRUE, TRUE, TRUE),
('FaCET Ext. A', 'FaCET extension room with lots of features', 40, 2, '1st Floor', 'occupied', '08:00:00', '17:00:00', TRUE, TRUE, TRUE);

-- Insert sample bookings
INSERT INTO bookings (meeting_title, description, room_id, user_id, booking_date, start_time, end_time, expected_attendees, recurring_pattern, recurring_days, status, request_date) VALUES
('FaCET Meeting de Advance', 'Faculty meeting for advance planning', 6, 1, '2025-09-15', '09:00:00', '12:00:00', 38, 'weekly', 'MWF', 'pending', '2025-08-27 10:00:00'),
('ITMSD 1 Laboratory', 'Laboratory session for ITMSD 1', 2, 2, '2025-09-15', '09:00:00', '12:00:00', 40, 'weekly', 'TTh', 'approved', '2025-08-18 14:30:00'),
('ITP 132 Laboratory', 'Programming laboratory session', 3, 3, '2025-09-15', '09:00:00', '12:00:00', 35, 'weekly', 'MWF', 'approved', '2025-08-18 15:00:00');

-- =====================================================
-- Create Views for Common Queries
-- =====================================================

-- View for booking details with user and room information
CREATE VIEW booking_details AS
SELECT 
    b.id,
    b.meeting_title,
    b.description,
    b.booking_date,
    b.start_time,
    b.end_time,
    b.expected_attendees,
    b.recurring_pattern,
    b.recurring_days,
    b.status,
    b.request_date,
    b.approved_at,
    b.rejection_reason,
    CONCAT(u.last_name, ', ', u.first_name, ' ', COALESCE(u.middle_name, '')) AS requestor_name,
    u.email AS requestor_email,
    u.contact_number AS requestor_contact,
    r.name AS room_name,
    r.capacity AS room_capacity,
    bld.name AS building_name,
    r.floor,
    d.name AS department_name,
    CONCAT(ap.last_name, ', ', ap.first_name) AS approved_by_name
FROM bookings b
JOIN users u ON b.user_id = u.id
JOIN rooms r ON b.room_id = r.id
JOIN buildings bld ON r.building_id = bld.id
LEFT JOIN departments d ON u.department_id = d.id
LEFT JOIN users ap ON b.approved_by = ap.id;

-- View for room availability
CREATE VIEW room_availability AS
SELECT 
    r.id,
    r.name,
    r.description,
    r.capacity,
    r.floor,
    r.status,
    r.start_time,
    r.end_time,
    r.wifi_available,
    r.power_socket_available,
    r.projector_available,
    bld.name AS building_name,
    bld.location AS building_location,
    COUNT(b.id) AS active_bookings,
    CASE 
        WHEN r.status = 'available' AND COUNT(b.id) = 0 THEN 'Available'
        WHEN r.status = 'available' AND COUNT(b.id) > 0 THEN 'Partially Booked'
        WHEN r.status = 'occupied' THEN 'Occupied'
        WHEN r.status = 'maintenance' THEN 'Under Maintenance'
        ELSE 'Unavailable'
    END AS availability_status
FROM rooms r
JOIN buildings bld ON r.building_id = bld.id
LEFT JOIN bookings b ON r.id = b.room_id 
    AND b.booking_date = CURDATE() 
    AND b.status IN ('pending', 'approved')
    AND CURTIME() BETWEEN b.start_time AND b.end_time
GROUP BY r.id, r.name, r.description, r.capacity, r.floor, r.status, r.start_time, r.end_time, r.wifi_available, r.power_socket_available, r.projector_available, bld.name, bld.location;

-- =====================================================
-- Create Stored Procedures
-- =====================================================

DELIMITER //

-- Procedure to check room availability
CREATE PROCEDURE CheckRoomAvailability(
    IN p_room_id INT,
    IN p_booking_date DATE,
    IN p_start_time TIME,
    IN p_end_time TIME,
    OUT p_is_available BOOLEAN,
    OUT p_conflict_message VARCHAR(500)
)
BEGIN
    DECLARE conflict_count INT DEFAULT 0;
    DECLARE room_status VARCHAR(20);
    
    -- Get room status
    SELECT status INTO room_status FROM rooms WHERE id = p_room_id;
    
    -- Check for time conflicts
    SELECT COUNT(*) INTO conflict_count
    FROM bookings 
    WHERE room_id = p_room_id 
    AND booking_date = p_booking_date 
    AND status IN ('pending', 'approved')
    AND (
        (p_start_time < end_time AND p_end_time > start_time)
    );
    
    -- Determine availability
    IF room_status != 'available' THEN
        SET p_is_available = FALSE;
        SET p_conflict_message = CONCAT('Room is currently ', room_status);
    ELSEIF conflict_count > 0 THEN
        SET p_is_available = FALSE;
        SET p_conflict_message = 'Room has conflicting bookings at the requested time';
    ELSE
        SET p_is_available = TRUE;
        SET p_conflict_message = 'Room is available';
    END IF;
END //

-- Procedure to get user dashboard statistics
CREATE PROCEDURE GetUserDashboardStats(IN p_user_id INT)
BEGIN
    SELECT 
        (SELECT COUNT(*) FROM bookings WHERE user_id = p_user_id) AS total_bookings,
        (SELECT COUNT(*) FROM bookings WHERE user_id = p_user_id AND status = 'pending') AS pending_bookings,
        (SELECT COUNT(*) FROM bookings WHERE user_id = p_user_id AND status = 'approved') AS approved_bookings,
        (SELECT COUNT(*) FROM bookings WHERE user_id = p_user_id AND status = 'rejected') AS rejected_bookings,
        (SELECT COUNT(*) FROM bookings WHERE user_id = p_user_id AND booking_date >= CURDATE()) AS upcoming_bookings;
END //

DELIMITER ;

-- =====================================================
-- Create Triggers for Audit Logging
-- =====================================================

DELIMITER //

-- Trigger to log booking status changes
CREATE TRIGGER booking_status_change_log
AFTER UPDATE ON bookings
FOR EACH ROW
BEGIN
    IF OLD.status != NEW.status THEN
        INSERT INTO system_logs (user_id, action, table_name, record_id, old_values, new_values)
        VALUES (
            NEW.approved_by,
            'status_change',
            'bookings',
            NEW.id,
            JSON_OBJECT('status', OLD.status),
            JSON_OBJECT('status', NEW.status, 'approved_by', NEW.approved_by, 'approved_at', NEW.approved_at)
        );
    END IF;
END //

-- Trigger to log user profile updates
CREATE TRIGGER user_profile_update_log
AFTER UPDATE ON users
FOR EACH ROW
BEGIN
    IF OLD.first_name != NEW.first_name OR OLD.last_name != NEW.last_name OR OLD.email != NEW.email THEN
        INSERT INTO system_logs (user_id, action, table_name, record_id, old_values, new_values)
        VALUES (
            NEW.id,
            'profile_update',
            'users',
            NEW.id,
            JSON_OBJECT('first_name', OLD.first_name, 'last_name', OLD.last_name, 'email', OLD.email),
            JSON_OBJECT('first_name', NEW.first_name, 'last_name', NEW.last_name, 'email', NEW.email)
        );
    END IF;
END //

DELIMITER ;

-- =====================================================
-- Create Indexes for Performance Optimization
-- =====================================================

-- Composite indexes for common queries
CREATE INDEX idx_bookings_room_date_status ON bookings(room_id, booking_date, status);
CREATE INDEX idx_bookings_user_date ON bookings(user_id, booking_date);
CREATE INDEX idx_bookings_status_request_date ON bookings(status, request_date);

-- Full-text search indexes
ALTER TABLE rooms ADD FULLTEXT(name, description);
ALTER TABLE bookings ADD FULLTEXT(meeting_title, description);

-- =====================================================
-- Database Setup Complete
-- =====================================================

-- Display summary
SELECT 'Database setup completed successfully!' AS status;
SELECT COUNT(*) AS total_departments FROM departments;
SELECT COUNT(*) AS total_buildings FROM buildings;
SELECT COUNT(*) AS total_users FROM users;
SELECT COUNT(*) AS total_rooms FROM rooms;
SELECT COUNT(*) AS total_bookings FROM bookings;
