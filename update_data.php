<?php
/**
 * FaCET-RMS Update Data Example
 * Faculty of Computing and Engineering Technology - Room Management System
 * 
 * This page demonstrates how to handle form submissions for updating existing data
 * with proper validation, error handling, and security measures.
 * 
 * @author FaCET Development Team
 * @version 1.0
 * @since 2025
 */

// Include required files
require_once 'db_config.php';
require_once 'database_functions.php';

// Set content type and character encoding
header('Content-Type: text/html; charset=UTF-8');

// Start session for user authentication (optional)
session_start();

// Initialize variables
$success_message = '';
$error_message = '';
$form_data = [];
$current_record = null;

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $action = $_POST['action'] ?? '';
        
        switch ($action) {
            case 'update_user':
                $userId = $_POST['user_id'] ?? '';
                if (!$userId) {
                    throw new Exception('User ID is required');
                }
                
                $result = updateUser($userId, $_POST);
                if ($result['success']) {
                    $success_message = $result['message'];
                } else {
                    $error_message = $result['message'];
                    $form_data = $_POST; // Keep form data for correction
                }
                break;
                
            case 'update_room':
                $roomId = $_POST['room_id'] ?? '';
                if (!$roomId) {
                    throw new Exception('Room ID is required');
                }
                
                $result = updateRoom($roomId, $_POST);
                if ($result['success']) {
                    $success_message = $result['message'];
                } else {
                    $error_message = $result['message'];
                    $form_data = $_POST; // Keep form data for correction
                }
                break;
                
            case 'update_booking_status':
                $bookingId = $_POST['booking_id'] ?? '';
                $status = $_POST['status'] ?? '';
                $approvedBy = $_POST['approved_by'] ?? null;
                $rejectionReason = $_POST['rejection_reason'] ?? null;
                
                if (!$bookingId || !$status) {
                    throw new Exception('Booking ID and status are required');
                }
                
                $result = updateBookingStatus($bookingId, $status, $approvedBy, $rejectionReason);
                if ($result['success']) {
                    $success_message = $result['message'];
                } else {
                    $error_message = $result['message'];
                }
                break;
                
            default:
                $error_message = 'Invalid action specified';
        }
        
    } catch (Exception $e) {
        $error_message = 'An error occurred: ' . $e->getMessage();
        error_log("Update data error: " . $e->getMessage());
    }
}

// Get record ID from URL parameter
$record_id = $_GET['id'] ?? '';
$record_type = $_GET['type'] ?? '';

// Load record data if ID is provided
if ($record_id && $record_type) {
    switch ($record_type) {
        case 'user':
            $current_record = getUserById($record_id);
            break;
        case 'room':
            $current_record = getRoomById($record_id);
            break;
        case 'booking':
            $current_record = getBookingById($record_id);
            break;
    }
    
    if (!$current_record) {
        $error_message = 'Record not found';
    }
}

// Get data for dropdowns
$departments = getAllDepartments();
$buildings = getAllBuildings();
$rooms = getAllRooms();
$users = getAllUsers(['status' => 'active']);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FaCET-RMS - Update Data</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f5f5f5;
            color: #333;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #2c3e50;
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #f39c12;
            padding-bottom: 10px;
        }
        h2 {
            color: #34495e;
            margin-top: 40px;
            margin-bottom: 20px;
            padding-left: 10px;
            border-left: 4px solid #f39c12;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
            color: #2c3e50;
        }
        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 2px solid #ecf0f1;
            border-radius: 5px;
            font-size: 14px;
            transition: border-color 0.3s;
            box-sizing: border-box;
        }
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #f39c12;
        }
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        .form-row-3 {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 20px;
        }
        .checkbox-group {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }
        .checkbox-item {
            display: flex;
            align-items: center;
            gap: 5px;
        }
        .checkbox-item input[type="checkbox"] {
            width: auto;
        }
        .btn {
            display: inline-block;
            padding: 12px 24px;
            margin: 5px;
            background: #f39c12;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            border: none;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            transition: background 0.3s;
        }
        .btn:hover {
            background: #e67e22;
        }
        .btn-secondary {
            background: #95a5a6;
        }
        .btn-secondary:hover {
            background: #7f8c8d;
        }
        .btn-danger {
            background: #e74c3c;
        }
        .btn-danger:hover {
            background: #c0392b;
        }
        .btn-success {
            background: #27ae60;
        }
        .btn-success:hover {
            background: #229954;
        }
        .error-message {
            background: #e74c3c;
            color: white;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
            text-align: center;
        }
        .success-message {
            background: #27ae60;
            color: white;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
            text-align: center;
        }
        .form-section {
            background: #f8f9fa;
            padding: 25px;
            border-radius: 8px;
            margin-bottom: 30px;
            border: 1px solid #ecf0f1;
        }
        .required {
            color: #e74c3c;
        }
        .help-text {
            font-size: 12px;
            color: #7f8c8d;
            margin-top: 5px;
        }
        .action-buttons {
            text-align: center;
            margin-top: 30px;
        }
        .record-selector {
            background: #ecf0f1;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
        }
        .record-selector h3 {
            margin-top: 0;
            color: #2c3e50;
        }
        .selector-row {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 15px;
            align-items: end;
        }
        .status-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
            display: inline-block;
            margin-left: 10px;
        }
        .status-pending { background: #f39c12; color: white; }
        .status-approved { background: #27ae60; color: white; }
        .status-rejected { background: #e74c3c; color: white; }
        .status-active { background: #27ae60; color: white; }
        .status-inactive { background: #95a5a6; color: white; }
        .status-available { background: #27ae60; color: white; }
        .status-occupied { background: #e74c3c; color: white; }
        .status-maintenance { background: #f39c12; color: white; }
        .current-record {
            background: #e8f5e8;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            border-left: 4px solid #27ae60;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>✏️ FaCET-RMS Update Data</h1>
        <p style="text-align: center; color: #7f8c8d; margin-bottom: 30px;">
            Update existing records in the system
        </p>

        <?php if ($success_message): ?>
            <div class="success-message">✅ <?php echo htmlspecialchars($success_message); ?></div>
        <?php endif; ?>

        <?php if ($error_message): ?>
            <div class="error-message">❌ <?php echo htmlspecialchars($error_message); ?></div>
        <?php endif; ?>

        <!-- Record Selector -->
        <div class="record-selector">
            <h3>🔍 Select Record to Update</h3>
            <form method="GET" action="">
                <div class="selector-row">
                    <div class="form-group">
                        <label for="type">Record Type</label>
                        <select id="type" name="type" onchange="this.form.submit()">
                            <option value="">Select Type</option>
                            <option value="user" <?php echo ($record_type == 'user') ? 'selected' : ''; ?>>User</option>
                            <option value="room" <?php echo ($record_type == 'room') ? 'selected' : ''; ?>>Room</option>
                            <option value="booking" <?php echo ($record_type == 'booking') ? 'selected' : ''; ?>>Booking</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="id">Record ID</label>
                        <input type="text" id="id" name="id" value="<?php echo htmlspecialchars($record_id); ?>" 
                               placeholder="Enter ID">
                    </div>
                    <div class="form-group">
                        <button type="submit" class="btn">Load Record</button>
                    </div>
                </div>
            </form>
        </div>

        <?php if ($current_record): ?>
            <div class="current-record">
                <strong>Current Record:</strong> 
                <?php
                switch ($record_type) {
                    case 'user':
                        echo htmlspecialchars($current_record['last_name'] . ', ' . $current_record['first_name'] . ' (' . $current_record['id_number'] . ')');
                        break;
                    case 'room':
                        echo htmlspecialchars($current_record['name'] . ' - ' . $current_record['building_name']);
                        break;
                    case 'booking':
                        echo htmlspecialchars($current_record['meeting_title'] . ' - ' . $current_record['room_name']);
                        break;
                }
                ?>
            </div>
        <?php endif; ?>

        <?php if ($current_record && $record_type === 'user'): ?>
            <!-- Update User Form -->
            <div class="form-section">
                <h2>👤 Update User</h2>
                <form method="POST" action="">
                    <input type="hidden" name="action" value="update_user">
                    <input type="hidden" name="user_id" value="<?php echo $current_record['id']; ?>">
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="id_number">ID Number <span class="required">*</span></label>
                            <input type="text" id="id_number" name="id_number" 
                                   value="<?php echo htmlspecialchars($form_data['id_number'] ?? $current_record['id_number']); ?>" 
                                   required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email Address <span class="required">*</span></label>
                            <input type="email" id="email" name="email" 
                                   value="<?php echo htmlspecialchars($form_data['email'] ?? $current_record['email']); ?>" 
                                   required>
                        </div>
                    </div>
                    
                    <div class="form-row-3">
                        <div class="form-group">
                            <label for="first_name">First Name <span class="required">*</span></label>
                            <input type="text" id="first_name" name="first_name" 
                                   value="<?php echo htmlspecialchars($form_data['first_name'] ?? $current_record['first_name']); ?>" 
                                   required>
                        </div>
                        <div class="form-group">
                            <label for="middle_name">Middle Name</label>
                            <input type="text" id="middle_name" name="middle_name" 
                                   value="<?php echo htmlspecialchars($form_data['middle_name'] ?? $current_record['middle_name']); ?>">
                        </div>
                        <div class="form-group">
                            <label for="last_name">Last Name <span class="required">*</span></label>
                            <input type="text" id="last_name" name="last_name" 
                                   value="<?php echo htmlspecialchars($form_data['last_name'] ?? $current_record['last_name']); ?>" 
                                   required>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="contact_number">Contact Number</label>
                            <input type="tel" id="contact_number" name="contact_number" 
                                   value="<?php echo htmlspecialchars($form_data['contact_number'] ?? $current_record['contact_number']); ?>">
                        </div>
                        <div class="form-group">
                            <label for="birthdate">Birthdate</label>
                            <input type="date" id="birthdate" name="birthdate" 
                                   value="<?php echo htmlspecialchars($form_data['birthdate'] ?? $current_record['birthdate']); ?>">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="department_id">Department</label>
                            <select id="department_id" name="department_id">
                                <option value="">Select Department</option>
                                <?php foreach ($departments as $dept): ?>
                                    <option value="<?php echo $dept['id']; ?>" 
                                            <?php echo (($form_data['department_id'] ?? $current_record['department_id']) == $dept['id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($dept['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="role">Role</label>
                            <select id="role" name="role">
                                <option value="teacher" <?php echo (($form_data['role'] ?? $current_record['role']) == 'teacher') ? 'selected' : ''; ?>>Teacher</option>
                                <option value="admin" <?php echo (($form_data['role'] ?? $current_record['role']) == 'admin') ? 'selected' : ''; ?>>Admin</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="status">Status</label>
                        <select id="status" name="status">
                            <option value="active" <?php echo (($form_data['status'] ?? $current_record['status']) == 'active') ? 'selected' : ''; ?>>Active</option>
                            <option value="inactive" <?php echo (($form_data['status'] ?? $current_record['status']) == 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                            <option value="suspended" <?php echo (($form_data['status'] ?? $current_record['status']) == 'suspended') ? 'selected' : ''; ?>>Suspended</option>
                        </select>
                    </div>
                    
                    <div class="action-buttons">
                        <button type="submit" class="btn">Update User</button>
                        <a href="update_data.php" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        <?php endif; ?>

        <?php if ($current_record && $record_type === 'room'): ?>
            <!-- Update Room Form -->
            <div class="form-section">
                <h2>🏠 Update Room</h2>
                <form method="POST" action="">
                    <input type="hidden" name="action" value="update_room">
                    <input type="hidden" name="room_id" value="<?php echo $current_record['id']; ?>">
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="room_name">Room Name <span class="required">*</span></label>
                            <input type="text" id="room_name" name="name" 
                                   value="<?php echo htmlspecialchars($form_data['name'] ?? $current_record['name']); ?>" 
                                   required>
                        </div>
                        <div class="form-group">
                            <label for="building_id">Building <span class="required">*</span></label>
                            <select id="building_id" name="building_id" required>
                                <option value="">Select Building</option>
                                <?php foreach ($buildings as $building): ?>
                                    <option value="<?php echo $building['id']; ?>" 
                                            <?php echo (($form_data['building_id'] ?? $current_record['building_id']) == $building['id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($building['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="room_description">Description</label>
                        <textarea id="room_description" name="description" rows="3"><?php echo htmlspecialchars($form_data['description'] ?? $current_record['description']); ?></textarea>
                    </div>
                    
                    <div class="form-row-3">
                        <div class="form-group">
                            <label for="capacity">Capacity <span class="required">*</span></label>
                            <input type="number" id="capacity" name="capacity" min="1" 
                                   value="<?php echo htmlspecialchars($form_data['capacity'] ?? $current_record['capacity']); ?>" 
                                   required>
                        </div>
                        <div class="form-group">
                            <label for="floor">Floor <span class="required">*</span></label>
                            <input type="text" id="floor" name="floor" 
                                   value="<?php echo htmlspecialchars($form_data['floor'] ?? $current_record['floor']); ?>" 
                                   required>
                        </div>
                        <div class="form-group">
                            <label for="room_status">Status</label>
                            <select id="room_status" name="status">
                                <option value="available" <?php echo (($form_data['status'] ?? $current_record['status']) == 'available') ? 'selected' : ''; ?>>Available</option>
                                <option value="occupied" <?php echo (($form_data['status'] ?? $current_record['status']) == 'occupied') ? 'selected' : ''; ?>>Occupied</option>
                                <option value="maintenance" <?php echo (($form_data['status'] ?? $current_record['status']) == 'maintenance') ? 'selected' : ''; ?>>Maintenance</option>
                                <option value="unavailable" <?php echo (($form_data['status'] ?? $current_record['status']) == 'unavailable') ? 'selected' : ''; ?>>Unavailable</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="start_time">Operating Start Time</label>
                            <input type="time" id="start_time" name="start_time" 
                                   value="<?php echo htmlspecialchars($form_data['start_time'] ?? $current_record['start_time']); ?>">
                        </div>
                        <div class="form-group">
                            <label for="end_time">Operating End Time</label>
                            <input type="time" id="end_time" name="end_time" 
                                   value="<?php echo htmlspecialchars($form_data['end_time'] ?? $current_record['end_time']); ?>">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Amenities</label>
                        <div class="checkbox-group">
                            <div class="checkbox-item">
                                <input type="checkbox" id="wifi_available" name="wifi_available" value="1" 
                                       <?php echo (($form_data['wifi_available'] ?? $current_record['wifi_available']) == 1) ? 'checked' : ''; ?>>
                                <label for="wifi_available">WiFi Available</label>
                            </div>
                            <div class="checkbox-item">
                                <input type="checkbox" id="power_socket_available" name="power_socket_available" value="1" 
                                       <?php echo (($form_data['power_socket_available'] ?? $current_record['power_socket_available']) == 1) ? 'checked' : ''; ?>>
                                <label for="power_socket_available">Power Socket Available</label>
                            </div>
                            <div class="checkbox-item">
                                <input type="checkbox" id="projector_available" name="projector_available" value="1" 
                                       <?php echo (($form_data['projector_available'] ?? $current_record['projector_available']) == 1) ? 'checked' : ''; ?>>
                                <label for="projector_available">Projector Available</label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="action-buttons">
                        <button type="submit" class="btn">Update Room</button>
                        <a href="update_data.php" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        <?php endif; ?>

        <?php if ($current_record && $record_type === 'booking'): ?>
            <!-- Update Booking Status Form -->
            <div class="form-section">
                <h2>📅 Update Booking Status</h2>
                
                <div style="background: #f8f9fa; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
                    <h4>Booking Details:</h4>
                    <p><strong>Title:</strong> <?php echo htmlspecialchars($current_record['meeting_title']); ?></p>
                    <p><strong>Room:</strong> <?php echo htmlspecialchars($current_record['room_name']); ?></p>
                    <p><strong>Date:</strong> <?php echo date('M j, Y', strtotime($current_record['booking_date'])); ?></p>
                    <p><strong>Time:</strong> <?php echo date('g:i A', strtotime($current_record['start_time'])); ?> - <?php echo date('g:i A', strtotime($current_record['end_time'])); ?></p>
                    <p><strong>Requestor:</strong> <?php echo htmlspecialchars($current_record['requestor_name']); ?></p>
                    <p><strong>Current Status:</strong> 
                        <span class="status-badge status-<?php echo $current_record['status']; ?>">
                            <?php echo ucfirst($current_record['status']); ?>
                        </span>
                    </p>
                </div>
                
                <form method="POST" action="">
                    <input type="hidden" name="action" value="update_booking_status">
                    <input type="hidden" name="booking_id" value="<?php echo $current_record['id']; ?>">
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="status">New Status <span class="required">*</span></label>
                            <select id="status" name="status" required onchange="toggleRejectionReason()">
                                <option value="">Select Status</option>
                                <option value="pending">Pending</option>
                                <option value="approved">Approved</option>
                                <option value="rejected">Rejected</option>
                                <option value="cancelled">Cancelled</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="approved_by">Approved By</label>
                            <select id="approved_by" name="approved_by">
                                <option value="">Select Admin</option>
                                <?php 
                                $admins = getAllUsers(['role' => 'admin']);
                                foreach ($admins as $admin): 
                                ?>
                                    <option value="<?php echo $admin['id']; ?>">
                                        <?php echo htmlspecialchars($admin['last_name'] . ', ' . $admin['first_name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group" id="rejection_reason_group" style="display: none;">
                        <label for="rejection_reason">Rejection Reason</label>
                        <textarea id="rejection_reason" name="rejection_reason" rows="3" 
                                  placeholder="Please provide a reason for rejection..."></textarea>
                    </div>
                    
                    <div class="action-buttons">
                        <button type="submit" class="btn">Update Status</button>
                        <a href="update_data.php" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        <?php endif; ?>

        <div class="action-buttons">
            <a href="display_data.php" class="btn btn-secondary">📊 View All Data</a>
            <a href="insert_data.php" class="btn btn-success">➕ Add New Data</a>
            <a href="index.html" class="btn btn-secondary">🏠 Back to Home</a>
        </div>
    </div>

    <script>
        function toggleRejectionReason() {
            const statusSelect = document.getElementById('status');
            const rejectionGroup = document.getElementById('rejection_reason_group');
            const rejectionReason = document.getElementById('rejection_reason');
            
            if (statusSelect.value === 'rejected') {
                rejectionGroup.style.display = 'block';
                rejectionReason.required = true;
            } else {
                rejectionGroup.style.display = 'none';
                rejectionReason.required = false;
                rejectionReason.value = '';
            }
        }
        
        // Form validation
        document.addEventListener('DOMContentLoaded', function() {
            const forms = document.querySelectorAll('form');
            forms.forEach(form => {
                form.addEventListener('submit', function(e) {
                    // Basic validation
                    const requiredFields = form.querySelectorAll('[required]');
                    let isValid = true;
                    
                    requiredFields.forEach(field => {
                        if (!field.value.trim()) {
                            field.style.borderColor = '#e74c3c';
                            isValid = false;
                        } else {
                            field.style.borderColor = '#ecf0f1';
                        }
                    });
                    
                    if (!isValid) {
                        e.preventDefault();
                        alert('Please fill in all required fields.');
                    }
                });
            });
        });
    </script>
</body>
</html>
