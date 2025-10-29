<?php
/**
 * FaCET-RMS Database Functions
 * Faculty of Computing and Engineering Technology - Room Management System
 * 
 * This file contains reusable CRUD functions for all database operations
 * with proper error handling, validation, and security measures.
 * 
 * @author FaCET Development Team
 * @version 1.0
 * @since 2025
 */

// Include database configuration
require_once 'db_config.php';

/**
 * User Management Functions
 */

/**
 * Create a new user
 * 
 * @param array $userData User data array
 * @return array Result array with success status and data
 */
function createUser($userData) {
    try {
        // Validate required fields
        $required = ['id_number', 'first_name', 'last_name', 'email', 'password'];
        foreach ($required as $field) {
            if (empty($userData[$field])) {
                return ['success' => false, 'message' => "Field '{$field}' is required"];
            }
        }
        
        // Validate email format
        if (!validateEmail($userData['email'])) {
            return ['success' => false, 'message' => 'Invalid email format'];
        }
        
        // Check if email or ID number already exists
        if (recordExists('users', 'email', $userData['email'])) {
            return ['success' => false, 'message' => 'Email already exists'];
        }
        
        if (recordExists('users', 'id_number', $userData['id_number'])) {
            return ['success' => false, 'message' => 'ID number already exists'];
        }
        
        // Hash password
        $userData['password_hash'] = hashPassword($userData['password']);
        unset($userData['password']); // Remove plain password
        
        // Prepare SQL
        $sql = "INSERT INTO users (id_number, first_name, middle_name, last_name, email, password_hash, 
                contact_number, birthdate, profile_picture, role, status, department_id) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $params = [
            $userData['id_number'],
            $userData['first_name'],
            $userData['middle_name'] ?? null,
            $userData['last_name'],
            $userData['email'],
            $userData['password_hash'],
            $userData['contact_number'] ?? null,
            $userData['birthdate'] ?? null,
            $userData['profile_picture'] ?? null,
            $userData['role'] ?? 'teacher',
            $userData['status'] ?? 'active',
            $userData['department_id'] ?? null
        ];
        
        $userId = insertAndGetId($sql, $params);
        
        // Log activity
        logActivity($userId, 'user_created', 'users', $userId, null, $userData);
        
        return ['success' => true, 'message' => 'User created successfully', 'user_id' => $userId];
        
    } catch (Exception $e) {
        error_log("Error creating user: " . $e->getMessage());
        return ['success' => false, 'message' => 'Failed to create user'];
    }
}

/**
 * Get user by ID
 * 
 * @param int $userId User ID
 * @return array|false User data or false if not found
 */
function getUserById($userId) {
    try {
        $sql = "SELECT u.*, d.name as department_name 
                FROM users u 
                LEFT JOIN departments d ON u.department_id = d.id 
                WHERE u.id = ?";
        
        return fetchRow($sql, [$userId]);
    } catch (Exception $e) {
        error_log("Error getting user by ID: " . $e->getMessage());
        return false;
    }
}

/**
 * Get user by email
 * 
 * @param string $email User email
 * @return array|false User data or false if not found
 */
function getUserByEmail($email) {
    try {
        $sql = "SELECT u.*, d.name as department_name 
                FROM users u 
                LEFT JOIN departments d ON u.department_id = d.id 
                WHERE u.email = ?";
        
        return fetchRow($sql, [$email]);
    } catch (Exception $e) {
        error_log("Error getting user by email: " . $e->getMessage());
        return false;
    }
}

/**
 * Get all users with optional filters
 * 
 * @param array $filters Optional filters
 * @return array Array of users
 */
function getAllUsers($filters = []) {
    try {
        $sql = "SELECT u.*, d.name as department_name 
                FROM users u 
                LEFT JOIN departments d ON u.department_id = d.id";
        
        $params = [];
        $conditions = [];
        
        // Apply filters
        if (!empty($filters['role'])) {
            $conditions[] = "u.role = ?";
            $params[] = $filters['role'];
        }
        
        if (!empty($filters['status'])) {
            $conditions[] = "u.status = ?";
            $params[] = $filters['status'];
        }
        
        if (!empty($filters['department_id'])) {
            $conditions[] = "u.department_id = ?";
            $params[] = $filters['department_id'];
        }
        
        if (!empty($filters['search'])) {
            $conditions[] = "(u.first_name LIKE ? OR u.last_name LIKE ? OR u.email LIKE ? OR u.id_number LIKE ?)";
            $searchTerm = "%{$filters['search']}%";
            $params = array_merge($params, [$searchTerm, $searchTerm, $searchTerm, $searchTerm]);
        }
        
        if (!empty($conditions)) {
            $sql .= " WHERE " . implode(" AND ", $conditions);
        }
        
        $sql .= " ORDER BY u.last_name, u.first_name";
        
        return fetchAll($sql, $params);
    } catch (Exception $e) {
        error_log("Error getting all users: " . $e->getMessage());
        return [];
    }
}

/**
 * Update user
 * 
 * @param int $userId User ID
 * @param array $userData Updated user data
 * @return array Result array with success status
 */
function updateUser($userId, $userData) {
    try {
        // Get old user data for logging
        $oldUser = getUserById($userId);
        if (!$oldUser) {
            return ['success' => false, 'message' => 'User not found'];
        }
        
        // Validate email if provided
        if (!empty($userData['email']) && !validateEmail($userData['email'])) {
            return ['success' => false, 'message' => 'Invalid email format'];
        }
        
        // Check email uniqueness if email is being changed
        if (!empty($userData['email']) && $userData['email'] !== $oldUser['email']) {
            if (recordExists('users', 'email', $userData['email'])) {
                return ['success' => false, 'message' => 'Email already exists'];
            }
        }
        
        // Hash password if provided
        if (!empty($userData['password'])) {
            $userData['password_hash'] = hashPassword($userData['password']);
            unset($userData['password']);
        }
        
        // Build update query
        $updateFields = [];
        $params = [];
        
        $allowedFields = ['first_name', 'middle_name', 'last_name', 'email', 'password_hash', 
                         'contact_number', 'birthdate', 'profile_picture', 'role', 'status', 'department_id'];
        
        foreach ($allowedFields as $field) {
            if (isset($userData[$field])) {
                $updateFields[] = "{$field} = ?";
                $params[] = $userData[$field];
            }
        }
        
        if (empty($updateFields)) {
            return ['success' => false, 'message' => 'No valid fields to update'];
        }
        
        $params[] = $userId;
        $sql = "UPDATE users SET " . implode(", ", $updateFields) . " WHERE id = ?";
        
        $affectedRows = updateData($sql, $params);
        
        if ($affectedRows > 0) {
            // Log activity
            logActivity($userId, 'user_updated', 'users', $userId, $oldUser, $userData);
            
            return ['success' => true, 'message' => 'User updated successfully'];
        } else {
            return ['success' => false, 'message' => 'No changes made'];
        }
        
    } catch (Exception $e) {
        error_log("Error updating user: " . $e->getMessage());
        return ['success' => false, 'message' => 'Failed to update user'];
    }
}

/**
 * Delete user (soft delete by setting status to inactive)
 * 
 * @param int $userId User ID
 * @return array Result array with success status
 */
function deleteUser($userId) {
    try {
        $user = getUserById($userId);
        if (!$user) {
            return ['success' => false, 'message' => 'User not found'];
        }
        
        // Soft delete by setting status to inactive
        $sql = "UPDATE users SET status = 'inactive' WHERE id = ?";
        $affectedRows = updateData($sql, [$userId]);
        
        if ($affectedRows > 0) {
            // Log activity
            logActivity($userId, 'user_deleted', 'users', $userId, $user, ['status' => 'inactive']);
            
            return ['success' => true, 'message' => 'User deleted successfully'];
        } else {
            return ['success' => false, 'message' => 'Failed to delete user'];
        }
        
    } catch (Exception $e) {
        error_log("Error deleting user: " . $e->getMessage());
        return ['success' => false, 'message' => 'Failed to delete user'];
    }
}

/**
 * Room Management Functions
 */

/**
 * Create a new room
 * 
 * @param array $roomData Room data array
 * @return array Result array with success status and data
 */
function createRoom($roomData) {
    try {
        // Validate required fields
        $required = ['name', 'capacity', 'building_id', 'floor'];
        foreach ($required as $field) {
            if (empty($roomData[$field])) {
                return ['success' => false, 'message' => "Field '{$field}' is required"];
            }
        }
        
        // Validate capacity
        if (!is_numeric($roomData['capacity']) || $roomData['capacity'] <= 0) {
            return ['success' => false, 'message' => 'Capacity must be a positive number'];
        }
        
        // Check if room name already exists in the same building and floor
        $sql = "SELECT COUNT(*) FROM rooms WHERE name = ? AND building_id = ? AND floor = ?";
        $stmt = executeQuery($sql, [$roomData['name'], $roomData['building_id'], $roomData['floor']]);
        if ($stmt->fetchColumn() > 0) {
            return ['success' => false, 'message' => 'Room with this name already exists in the same building and floor'];
        }
        
        // Prepare SQL
        $sql = "INSERT INTO rooms (name, description, capacity, building_id, floor, status, 
                start_time, end_time, wifi_available, power_socket_available, projector_available) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $params = [
            $roomData['name'],
            $roomData['description'] ?? null,
            $roomData['capacity'],
            $roomData['building_id'],
            $roomData['floor'],
            $roomData['status'] ?? 'available',
            $roomData['start_time'] ?? null,
            $roomData['end_time'] ?? null,
            $roomData['wifi_available'] ?? true,
            $roomData['power_socket_available'] ?? true,
            $roomData['projector_available'] ?? true
        ];
        
        $roomId = insertAndGetId($sql, $params);
        
        // Log activity
        logActivity(null, 'room_created', 'rooms', $roomId, null, $roomData);
        
        return ['success' => true, 'message' => 'Room created successfully', 'room_id' => $roomId];
        
    } catch (Exception $e) {
        error_log("Error creating room: " . $e->getMessage());
        return ['success' => false, 'message' => 'Failed to create room'];
    }
}

/**
 * Get room by ID
 * 
 * @param int $roomId Room ID
 * @return array|false Room data or false if not found
 */
function getRoomById($roomId) {
    try {
        $sql = "SELECT r.*, b.name as building_name, b.location as building_location 
                FROM rooms r 
                JOIN buildings b ON r.building_id = b.id 
                WHERE r.id = ?";
        
        return fetchRow($sql, [$roomId]);
    } catch (Exception $e) {
        error_log("Error getting room by ID: " . $e->getMessage());
        return false;
    }
}

/**
 * Get all rooms with optional filters
 * 
 * @param array $filters Optional filters
 * @return array Array of rooms
 */
function getAllRooms($filters = []) {
    try {
        $sql = "SELECT r.*, b.name as building_name, b.location as building_location 
                FROM rooms r 
                JOIN buildings b ON r.building_id = b.id";
        
        $params = [];
        $conditions = [];
        
        // Apply filters
        if (!empty($filters['status'])) {
            $conditions[] = "r.status = ?";
            $params[] = $filters['status'];
        }
        
        if (!empty($filters['building_id'])) {
            $conditions[] = "r.building_id = ?";
            $params[] = $filters['building_id'];
        }
        
        if (!empty($filters['min_capacity'])) {
            $conditions[] = "r.capacity >= ?";
            $params[] = $filters['min_capacity'];
        }
        
        if (!empty($filters['max_capacity'])) {
            $conditions[] = "r.capacity <= ?";
            $params[] = $filters['max_capacity'];
        }
        
        if (!empty($filters['search'])) {
            $conditions[] = "(r.name LIKE ? OR r.description LIKE ? OR b.name LIKE ?)";
            $searchTerm = "%{$filters['search']}%";
            $params = array_merge($params, [$searchTerm, $searchTerm, $searchTerm]);
        }
        
        if (!empty($conditions)) {
            $sql .= " WHERE " . implode(" AND ", $conditions);
        }
        
        $sql .= " ORDER BY b.name, r.floor, r.name";
        
        return fetchAll($sql, $params);
    } catch (Exception $e) {
        error_log("Error getting all rooms: " . $e->getMessage());
        return [];
    }
}

/**
 * Update room
 * 
 * @param int $roomId Room ID
 * @param array $roomData Updated room data
 * @return array Result array with success status
 */
function updateRoom($roomId, $roomData) {
    try {
        // Get old room data for logging
        $oldRoom = getRoomById($roomId);
        if (!$oldRoom) {
            return ['success' => false, 'message' => 'Room not found'];
        }
        
        // Validate capacity if provided
        if (isset($roomData['capacity']) && (!is_numeric($roomData['capacity']) || $roomData['capacity'] <= 0)) {
            return ['success' => false, 'message' => 'Capacity must be a positive number'];
        }
        
        // Check room name uniqueness if name is being changed
        if (!empty($roomData['name']) && $roomData['name'] !== $oldRoom['name']) {
            $buildingId = $roomData['building_id'] ?? $oldRoom['building_id'];
            $floor = $roomData['floor'] ?? $oldRoom['floor'];
            
            $sql = "SELECT COUNT(*) FROM rooms WHERE name = ? AND building_id = ? AND floor = ? AND id != ?";
            $stmt = executeQuery($sql, [$roomData['name'], $buildingId, $floor, $roomId]);
            if ($stmt->fetchColumn() > 0) {
                return ['success' => false, 'message' => 'Room with this name already exists in the same building and floor'];
            }
        }
        
        // Build update query
        $updateFields = [];
        $params = [];
        
        $allowedFields = ['name', 'description', 'capacity', 'building_id', 'floor', 'status', 
                         'start_time', 'end_time', 'wifi_available', 'power_socket_available', 'projector_available'];
        
        foreach ($allowedFields as $field) {
            if (isset($roomData[$field])) {
                $updateFields[] = "{$field} = ?";
                $params[] = $roomData[$field];
            }
        }
        
        if (empty($updateFields)) {
            return ['success' => false, 'message' => 'No valid fields to update'];
        }
        
        $params[] = $roomId;
        $sql = "UPDATE rooms SET " . implode(", ", $updateFields) . " WHERE id = ?";
        
        $affectedRows = updateData($sql, $params);
        
        if ($affectedRows > 0) {
            // Log activity
            logActivity(null, 'room_updated', 'rooms', $roomId, $oldRoom, $roomData);
            
            return ['success' => true, 'message' => 'Room updated successfully'];
        } else {
            return ['success' => false, 'message' => 'No changes made'];
        }
        
    } catch (Exception $e) {
        error_log("Error updating room: " . $e->getMessage());
        return ['success' => false, 'message' => 'Failed to update room'];
    }
}

/**
 * Delete room
 * 
 * @param int $roomId Room ID
 * @return array Result array with success status
 */
function deleteRoom($roomId) {
    try {
        $room = getRoomById($roomId);
        if (!$room) {
            return ['success' => false, 'message' => 'Room not found'];
        }
        
        // Check if room has active bookings
        $sql = "SELECT COUNT(*) FROM bookings WHERE room_id = ? AND status IN ('pending', 'approved') AND booking_date >= CURDATE()";
        $stmt = executeQuery($sql, [$roomId]);
        if ($stmt->fetchColumn() > 0) {
            return ['success' => false, 'message' => 'Cannot delete room with active bookings'];
        }
        
        $sql = "DELETE FROM rooms WHERE id = ?";
        $affectedRows = deleteData($sql, [$roomId]);
        
        if ($affectedRows > 0) {
            // Log activity
            logActivity(null, 'room_deleted', 'rooms', $roomId, $room, null);
            
            return ['success' => true, 'message' => 'Room deleted successfully'];
        } else {
            return ['success' => false, 'message' => 'Failed to delete room'];
        }
        
    } catch (Exception $e) {
        error_log("Error deleting room: " . $e->getMessage());
        return ['success' => false, 'message' => 'Failed to delete room'];
    }
}

/**
 * Booking Management Functions
 */

/**
 * Create a new booking
 * 
 * @param array $bookingData Booking data array
 * @return array Result array with success status and data
 */
function createBooking($bookingData) {
    try {
        // Validate required fields
        $required = ['meeting_title', 'room_id', 'user_id', 'booking_date', 'start_time', 'end_time'];
        foreach ($required as $field) {
            if (empty($bookingData[$field])) {
                return ['success' => false, 'message' => "Field '{$field}' is required"];
            }
        }
        
        // Validate date and time
        $bookingDate = new DateTime($bookingData['booking_date']);
        $today = new DateTime();
        if ($bookingDate < $today) {
            return ['success' => false, 'message' => 'Cannot book for past dates'];
        }
        
        // Validate time format
        $startTime = DateTime::createFromFormat('H:i:s', $bookingData['start_time']);
        $endTime = DateTime::createFromFormat('H:i:s', $bookingData['end_time']);
        
        if (!$startTime || !$endTime) {
            return ['success' => false, 'message' => 'Invalid time format'];
        }
        
        if ($startTime >= $endTime) {
            return ['success' => false, 'message' => 'End time must be after start time'];
        }
        
        // Check room availability
        $db = getDB();
        $stmt = $db->prepare("CALL CheckRoomAvailability(?, ?, ?, ?, @is_available, @conflict_message)");
        $stmt->execute([$bookingData['room_id'], $bookingData['booking_date'], $bookingData['start_time'], $bookingData['end_time']]);
        
        $result = $db->query("SELECT @is_available as is_available, @conflict_message as conflict_message")->fetch();
        
        if (!$result['is_available']) {
            return ['success' => false, 'message' => $result['conflict_message']];
        }
        
        // Prepare SQL
        $sql = "INSERT INTO bookings (meeting_title, description, room_id, user_id, booking_date, 
                start_time, end_time, expected_attendees, recurring_pattern, recurring_days, status) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $params = [
            $bookingData['meeting_title'],
            $bookingData['description'] ?? null,
            $bookingData['room_id'],
            $bookingData['user_id'],
            $bookingData['booking_date'],
            $bookingData['start_time'],
            $bookingData['end_time'],
            $bookingData['expected_attendees'] ?? null,
            $bookingData['recurring_pattern'] ?? 'none',
            $bookingData['recurring_days'] ?? null,
            $bookingData['status'] ?? 'pending'
        ];
        
        $bookingId = insertAndGetId($sql, $params);
        
        // Log activity
        logActivity($bookingData['user_id'], 'booking_created', 'bookings', $bookingId, null, $bookingData);
        
        // Send notification to admins
        $admins = getAllUsers(['role' => 'admin']);
        foreach ($admins as $admin) {
            sendNotification($admin['id'], 'New Booking Request', 
                "A new booking request has been submitted by {$bookingData['meeting_title']}", 
                'info', 'bookings', $bookingId);
        }
        
        return ['success' => true, 'message' => 'Booking created successfully', 'booking_id' => $bookingId];
        
    } catch (Exception $e) {
        error_log("Error creating booking: " . $e->getMessage());
        return ['success' => false, 'message' => 'Failed to create booking'];
    }
}

/**
 * Get booking by ID
 * 
 * @param int $bookingId Booking ID
 * @return array|false Booking data or false if not found
 */
function getBookingById($bookingId) {
    try {
        $sql = "SELECT * FROM booking_details WHERE id = ?";
        return fetchRow($sql, [$bookingId]);
    } catch (Exception $e) {
        error_log("Error getting booking by ID: " . $e->getMessage());
        return false;
    }
}

/**
 * Get all bookings with optional filters
 * 
 * @param array $filters Optional filters
 * @return array Array of bookings
 */
function getAllBookings($filters = []) {
    try {
        $sql = "SELECT * FROM booking_details";
        
        $params = [];
        $conditions = [];
        
        // Apply filters
        if (!empty($filters['status'])) {
            $conditions[] = "status = ?";
            $params[] = $filters['status'];
        }
        
        if (!empty($filters['user_id'])) {
            $conditions[] = "user_id = ?";
            $params[] = $filters['user_id'];
        }
        
        if (!empty($filters['room_id'])) {
            $conditions[] = "room_id = ?";
            $params[] = $filters['room_id'];
        }
        
        if (!empty($filters['booking_date'])) {
            $conditions[] = "booking_date = ?";
            $params[] = $filters['booking_date'];
        }
        
        if (!empty($filters['date_from'])) {
            $conditions[] = "booking_date >= ?";
            $params[] = $filters['date_from'];
        }
        
        if (!empty($filters['date_to'])) {
            $conditions[] = "booking_date <= ?";
            $params[] = $filters['date_to'];
        }
        
        if (!empty($conditions)) {
            $sql .= " WHERE " . implode(" AND ", $conditions);
        }
        
        $sql .= " ORDER BY booking_date DESC, start_time DESC";
        
        return fetchAll($sql, $params);
    } catch (Exception $e) {
        error_log("Error getting all bookings: " . $e->getMessage());
        return [];
    }
}

/**
 * Update booking status
 * 
 * @param int $bookingId Booking ID
 * @param string $status New status
 * @param int $approvedBy User ID who approved/rejected
 * @param string $rejectionReason Reason for rejection (if applicable)
 * @return array Result array with success status
 */
function updateBookingStatus($bookingId, $status, $approvedBy = null, $rejectionReason = null) {
    try {
        // Get old booking data for logging
        $oldBooking = getBookingById($bookingId);
        if (!$oldBooking) {
            return ['success' => false, 'message' => 'Booking not found'];
        }
        
        // Validate status
        $validStatuses = ['pending', 'approved', 'rejected', 'cancelled'];
        if (!in_array($status, $validStatuses)) {
            return ['success' => false, 'message' => 'Invalid status'];
        }
        
        $sql = "UPDATE bookings SET status = ?, approved_by = ?, approved_at = ?, rejection_reason = ? WHERE id = ?";
        $params = [$status, $approvedBy, ($status !== 'pending') ? date('Y-m-d H:i:s') : null, $rejectionReason, $bookingId];
        
        $affectedRows = updateData($sql, $params);
        
        if ($affectedRows > 0) {
            // Log activity
            logActivity($approvedBy, 'booking_status_updated', 'bookings', $bookingId, $oldBooking, ['status' => $status]);
            
            // Send notification to user
            $message = "Your booking '{$oldBooking['meeting_title']}' has been {$status}";
            if ($status === 'rejected' && $rejectionReason) {
                $message .= ". Reason: {$rejectionReason}";
            }
            
            sendNotification($oldBooking['user_id'], 'Booking Status Update', $message, 
                $status === 'approved' ? 'success' : ($status === 'rejected' ? 'error' : 'info'), 
                'bookings', $bookingId);
            
            return ['success' => true, 'message' => 'Booking status updated successfully'];
        } else {
            return ['success' => false, 'message' => 'No changes made'];
        }
        
    } catch (Exception $e) {
        error_log("Error updating booking status: " . $e->getMessage());
        return ['success' => false, 'message' => 'Failed to update booking status'];
    }
}

/**
 * Delete booking
 * 
 * @param int $bookingId Booking ID
 * @return array Result array with success status
 */
function deleteBooking($bookingId) {
    try {
        $booking = getBookingById($bookingId);
        if (!$booking) {
            return ['success' => false, 'message' => 'Booking not found'];
        }
        
        // Only allow deletion of pending or cancelled bookings
        if (!in_array($booking['status'], ['pending', 'cancelled'])) {
            return ['success' => false, 'message' => 'Cannot delete approved or rejected bookings'];
        }
        
        $sql = "DELETE FROM bookings WHERE id = ?";
        $affectedRows = deleteData($sql, [$bookingId]);
        
        if ($affectedRows > 0) {
            // Log activity
            logActivity($booking['user_id'], 'booking_deleted', 'bookings', $bookingId, $booking, null);
            
            return ['success' => true, 'message' => 'Booking deleted successfully'];
        } else {
            return ['success' => false, 'message' => 'Failed to delete booking'];
        }
        
    } catch (Exception $e) {
        error_log("Error deleting booking: " . $e->getMessage());
        return ['success' => false, 'message' => 'Failed to delete booking'];
    }
}

/**
 * Department Management Functions
 */

/**
 * Get all departments
 * 
 * @return array Array of departments
 */
function getAllDepartments() {
    try {
        $sql = "SELECT * FROM departments ORDER BY name";
        return fetchAll($sql);
    } catch (Exception $e) {
        error_log("Error getting all departments: " . $e->getMessage());
        return [];
    }
}

/**
 * Get department by ID
 * 
 * @param int $departmentId Department ID
 * @return array|false Department data or false if not found
 */
function getDepartmentById($departmentId) {
    try {
        $sql = "SELECT * FROM departments WHERE id = ?";
        return fetchRow($sql, [$departmentId]);
    } catch (Exception $e) {
        error_log("Error getting department by ID: " . $e->getMessage());
        return false;
    }
}

/**
 * Building Management Functions
 */

/**
 * Get all buildings
 * 
 * @return array Array of buildings
 */
function getAllBuildings() {
    try {
        $sql = "SELECT * FROM buildings ORDER BY name";
        return fetchAll($sql);
    } catch (Exception $e) {
        error_log("Error getting all buildings: " . $e->getMessage());
        return [];
    }
}

/**
 * Get building by ID
 * 
 * @param int $buildingId Building ID
 * @return array|false Building data or false if not found
 */
function getBuildingById($buildingId) {
    try {
        $sql = "SELECT * FROM buildings WHERE id = ?";
        return fetchRow($sql, [$buildingId]);
    } catch (Exception $e) {
        error_log("Error getting building by ID: " . $e->getMessage());
        return false;
    }
}

/**
 * Dashboard and Statistics Functions
 */

/**
 * Get dashboard statistics for a user
 * 
 * @param int $userId User ID
 * @return array Dashboard statistics
 */
function getUserDashboardStats($userId) {
    try {
        $db = getDB();
        $stmt = $db->prepare("CALL GetUserDashboardStats(?)");
        $stmt->execute([$userId]);
        $result = $stmt->fetch();
        $stmt->closeCursor();
        
        return $result ?: [
            'total_bookings' => 0,
            'pending_bookings' => 0,
            'approved_bookings' => 0,
            'rejected_bookings' => 0,
            'upcoming_bookings' => 0
        ];
    } catch (Exception $e) {
        error_log("Error getting user dashboard stats: " . $e->getMessage());
        return [
            'total_bookings' => 0,
            'pending_bookings' => 0,
            'approved_bookings' => 0,
            'rejected_bookings' => 0,
            'upcoming_bookings' => 0
        ];
    }
}

/**
 * Get admin dashboard statistics
 * 
 * @return array Admin dashboard statistics
 */
function getAdminDashboardStats() {
    try {
        $stats = [];
        
        // Total users
        $stats['total_users'] = getRecordCount('users', 'status = ?', ['active']);
        
        // Total rooms
        $stats['total_rooms'] = getRecordCount('rooms');
        
        // Total bookings
        $stats['total_bookings'] = getRecordCount('bookings');
        
        // Pending bookings
        $stats['pending_bookings'] = getRecordCount('bookings', 'status = ?', ['pending']);
        
        // Approved bookings
        $stats['approved_bookings'] = getRecordCount('bookings', 'status = ?', ['approved']);
        
        // Rejected bookings
        $stats['rejected_bookings'] = getRecordCount('bookings', 'status = ?', ['rejected']);
        
        // Today's bookings
        $stats['today_bookings'] = getRecordCount('bookings', 'booking_date = CURDATE()');
        
        // This week's bookings
        $stats['week_bookings'] = getRecordCount('bookings', 'booking_date >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)');
        
        return $stats;
    } catch (Exception $e) {
        error_log("Error getting admin dashboard stats: " . $e->getMessage());
        return [];
    }
}

/**
 * Get room availability for a specific date and time
 * 
 * @param string $date Date in Y-m-d format
 * @param string $startTime Start time in H:i:s format
 * @param string $endTime End time in H:i:s format
 * @return array Available rooms
 */
function getAvailableRooms($date, $startTime, $endTime) {
    try {
        $sql = "SELECT r.*, b.name as building_name, b.location as building_location 
                FROM rooms r 
                JOIN buildings b ON r.building_id = b.id 
                WHERE r.status = 'available' 
                AND r.id NOT IN (
                    SELECT room_id FROM bookings 
                    WHERE booking_date = ? 
                    AND status IN ('pending', 'approved')
                    AND (
                        (? < end_time AND ? > start_time)
                    )
                )
                ORDER BY b.name, r.floor, r.name";
        
        return fetchAll($sql, [$date, $startTime, $endTime]);
    } catch (Exception $e) {
        error_log("Error getting available rooms: " . $e->getMessage());
        return [];
    }
}

/**
 * Authentication Functions
 */

/**
 * Authenticate user login
 * 
 * @param string $email User email
 * @param string $password User password
 * @return array Result array with success status and user data
 */
function authenticateUser($email, $password) {
    try {
        $user = getUserByEmail($email);
        
        if (!$user) {
            return ['success' => false, 'message' => 'Invalid email or password'];
        }
        
        if ($user['status'] !== 'active') {
            return ['success' => false, 'message' => 'Account is not active'];
        }
        
        if (!verifyPassword($password, $user['password_hash'])) {
            return ['success' => false, 'message' => 'Invalid email or password'];
        }
        
        // Update last login
        $sql = "UPDATE users SET last_login = NOW() WHERE id = ?";
        updateData($sql, [$user['id']]);
        
        // Remove password hash from response
        unset($user['password_hash']);
        
        // Log activity
        logActivity($user['id'], 'user_login', 'users', $user['id']);
        
        return ['success' => true, 'message' => 'Login successful', 'user' => $user];
        
    } catch (Exception $e) {
        error_log("Error authenticating user: " . $e->getMessage());
        return ['success' => false, 'message' => 'Authentication failed'];
    }
}

/**
 * Change user password
 * 
 * @param int $userId User ID
 * @param string $currentPassword Current password
 * @param string $newPassword New password
 * @return array Result array with success status
 */
function changePassword($userId, $currentPassword, $newPassword) {
    try {
        $user = getUserById($userId);
        if (!$user) {
            return ['success' => false, 'message' => 'User not found'];
        }
        
        if (!verifyPassword($currentPassword, $user['password_hash'])) {
            return ['success' => false, 'message' => 'Current password is incorrect'];
        }
        
        $newPasswordHash = hashPassword($newPassword);
        $sql = "UPDATE users SET password_hash = ? WHERE id = ?";
        $affectedRows = updateData($sql, [$newPasswordHash, $userId]);
        
        if ($affectedRows > 0) {
            // Log activity
            logActivity($userId, 'password_changed', 'users', $userId);
            
            return ['success' => true, 'message' => 'Password changed successfully'];
        } else {
            return ['success' => false, 'message' => 'Failed to change password'];
        }
        
    } catch (Exception $e) {
        error_log("Error changing password: " . $e->getMessage());
        return ['success' => false, 'message' => 'Failed to change password'];
    }
}

?>
