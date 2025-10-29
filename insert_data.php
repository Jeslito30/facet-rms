<?php
/**
 * FaCET-RMS Insert Data Example
 * Faculty of Computing and Engineering Technology - Room Management System
 * 
 * This page demonstrates how to handle form submissions for inserting new data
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

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $action = $_POST['action'] ?? '';
        
        switch ($action) {
            case 'create_user':
                $result = createUser($_POST);
                if ($result['success']) {
                    $success_message = $result['message'];
                    $form_data = []; // Clear form
                } else {
                    $error_message = $result['message'];
                    $form_data = $_POST; // Keep form data for correction
                }
                break;
                
            case 'create_room':
                $result = createRoom($_POST);
                if ($result['success']) {
                    $success_message = $result['message'];
                    $form_data = []; // Clear form
                } else {
                    $error_message = $result['message'];
                    $form_data = $_POST; // Keep form data for correction
                }
                break;
                
            case 'create_booking':
                $result = createBooking($_POST);
                if ($result['success']) {
                    $success_message = $result['message'];
                    $form_data = []; // Clear form
                } else {
                    $error_message = $result['message'];
                    $form_data = $_POST; // Keep form data for correction
                }
                break;
                
            default:
                $error_message = 'Invalid action specified';
        }
        
    } catch (Exception $e) {
        $error_message = 'An error occurred: ' . $e->getMessage();
        error_log("Insert data error: " . $e->getMessage());
    }
}

// Get data for dropdowns
$departments = getAllDepartments();
$buildings = getAllBuildings();
$rooms = getAllRooms(['status' => 'available']);
$users = getAllUsers(['status' => 'active']);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FaCET-RMS - Insert Data</title>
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
            border-bottom: 3px solid #27ae60;
            padding-bottom: 10px;
        }
        h2 {
            color: #34495e;
            margin-top: 40px;
            margin-bottom: 20px;
            padding-left: 10px;
            border-left: 4px solid #27ae60;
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
            border-color: #27ae60;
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
            background: #27ae60;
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
            background: #229954;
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
        .tabs {
            display: flex;
            margin-bottom: 20px;
            border-bottom: 2px solid #ecf0f1;
        }
        .tab {
            padding: 12px 24px;
            background: none;
            border: none;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            color: #7f8c8d;
            border-bottom: 3px solid transparent;
            transition: all 0.3s;
        }
        .tab.active {
            color: #27ae60;
            border-bottom-color: #27ae60;
        }
        .tab-content {
            display: none;
        }
        .tab-content.active {
            display: block;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>➕ FaCET-RMS Insert Data</h1>
        <p style="text-align: center; color: #7f8c8d; margin-bottom: 30px;">
            Add new records to the system with proper validation
        </p>

        <?php if ($success_message): ?>
            <div class="success-message">✅ <?php echo htmlspecialchars($success_message); ?></div>
        <?php endif; ?>

        <?php if ($error_message): ?>
            <div class="error-message">❌ <?php echo htmlspecialchars($error_message); ?></div>
        <?php endif; ?>

        <!-- Tab Navigation -->
        <div class="tabs">
            <button class="tab active" onclick="showTab('user')">👤 Add User</button>
            <button class="tab" onclick="showTab('room')">🏠 Add Room</button>
            <button class="tab" onclick="showTab('booking')">📅 Add Booking</button>
        </div>

        <!-- Add User Form -->
        <div id="user-tab" class="tab-content active">
            <div class="form-section">
                <h2>👤 Create New User</h2>
                <form method="POST" action="">
                    <input type="hidden" name="action" value="create_user">
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="id_number">ID Number <span class="required">*</span></label>
                            <input type="text" id="id_number" name="id_number" 
                                   value="<?php echo htmlspecialchars($form_data['id_number'] ?? ''); ?>" 
                                   required>
                            <div class="help-text">Unique identifier for the user</div>
                        </div>
                        <div class="form-group">
                            <label for="email">Email Address <span class="required">*</span></label>
                            <input type="email" id="email" name="email" 
                                   value="<?php echo htmlspecialchars($form_data['email'] ?? ''); ?>" 
                                   required>
                        </div>
                    </div>
                    
                    <div class="form-row-3">
                        <div class="form-group">
                            <label for="first_name">First Name <span class="required">*</span></label>
                            <input type="text" id="first_name" name="first_name" 
                                   value="<?php echo htmlspecialchars($form_data['first_name'] ?? ''); ?>" 
                                   required>
                        </div>
                        <div class="form-group">
                            <label for="middle_name">Middle Name</label>
                            <input type="text" id="middle_name" name="middle_name" 
                                   value="<?php echo htmlspecialchars($form_data['middle_name'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label for="last_name">Last Name <span class="required">*</span></label>
                            <input type="text" id="last_name" name="last_name" 
                                   value="<?php echo htmlspecialchars($form_data['last_name'] ?? ''); ?>" 
                                   required>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="password">Password <span class="required">*</span></label>
                            <input type="password" id="password" name="password" required>
                            <div class="help-text">Minimum 8 characters</div>
                        </div>
                        <div class="form-group">
                            <label for="contact_number">Contact Number</label>
                            <input type="tel" id="contact_number" name="contact_number" 
                                   value="<?php echo htmlspecialchars($form_data['contact_number'] ?? ''); ?>">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="birthdate">Birthdate</label>
                            <input type="date" id="birthdate" name="birthdate" 
                                   value="<?php echo htmlspecialchars($form_data['birthdate'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label for="department_id">Department</label>
                            <select id="department_id" name="department_id">
                                <option value="">Select Department</option>
                                <?php foreach ($departments as $dept): ?>
                                    <option value="<?php echo $dept['id']; ?>" 
                                            <?php echo (($form_data['department_id'] ?? '') == $dept['id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($dept['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="role">Role</label>
                            <select id="role" name="role">
                                <option value="teacher" <?php echo (($form_data['role'] ?? 'teacher') == 'teacher') ? 'selected' : ''; ?>>Teacher</option>
                                <option value="admin" <?php echo (($form_data['role'] ?? '') == 'admin') ? 'selected' : ''; ?>>Admin</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="status">Status</label>
                            <select id="status" name="status">
                                <option value="active" <?php echo (($form_data['status'] ?? 'active') == 'active') ? 'selected' : ''; ?>>Active</option>
                                <option value="inactive" <?php echo (($form_data['status'] ?? '') == 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="action-buttons">
                        <button type="submit" class="btn">Create User</button>
                        <button type="reset" class="btn btn-secondary">Reset Form</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Add Room Form -->
        <div id="room-tab" class="tab-content">
            <div class="form-section">
                <h2>🏠 Create New Room</h2>
                <form method="POST" action="">
                    <input type="hidden" name="action" value="create_room">
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="room_name">Room Name <span class="required">*</span></label>
                            <input type="text" id="room_name" name="name" 
                                   value="<?php echo htmlspecialchars($form_data['name'] ?? ''); ?>" 
                                   required>
                        </div>
                        <div class="form-group">
                            <label for="building_id">Building <span class="required">*</span></label>
                            <select id="building_id" name="building_id" required>
                                <option value="">Select Building</option>
                                <?php foreach ($buildings as $building): ?>
                                    <option value="<?php echo $building['id']; ?>" 
                                            <?php echo (($form_data['building_id'] ?? '') == $building['id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($building['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="room_description">Description</label>
                        <textarea id="room_description" name="description" rows="3"><?php echo htmlspecialchars($form_data['description'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="form-row-3">
                        <div class="form-group">
                            <label for="capacity">Capacity <span class="required">*</span></label>
                            <input type="number" id="capacity" name="capacity" min="1" 
                                   value="<?php echo htmlspecialchars($form_data['capacity'] ?? ''); ?>" 
                                   required>
                        </div>
                        <div class="form-group">
                            <label for="floor">Floor <span class="required">*</span></label>
                            <input type="text" id="floor" name="floor" 
                                   value="<?php echo htmlspecialchars($form_data['floor'] ?? ''); ?>" 
                                   required>
                        </div>
                        <div class="form-group">
                            <label for="room_status">Status</label>
                            <select id="room_status" name="status">
                                <option value="available" <?php echo (($form_data['status'] ?? 'available') == 'available') ? 'selected' : ''; ?>>Available</option>
                                <option value="occupied" <?php echo (($form_data['status'] ?? '') == 'occupied') ? 'selected' : ''; ?>>Occupied</option>
                                <option value="maintenance" <?php echo (($form_data['status'] ?? '') == 'maintenance') ? 'selected' : ''; ?>>Maintenance</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="start_time">Operating Start Time</label>
                            <input type="time" id="start_time" name="start_time" 
                                   value="<?php echo htmlspecialchars($form_data['start_time'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label for="end_time">Operating End Time</label>
                            <input type="time" id="end_time" name="end_time" 
                                   value="<?php echo htmlspecialchars($form_data['end_time'] ?? ''); ?>">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Amenities</label>
                        <div class="checkbox-group">
                            <div class="checkbox-item">
                                <input type="checkbox" id="wifi_available" name="wifi_available" value="1" 
                                       <?php echo (($form_data['wifi_available'] ?? '1') == '1') ? 'checked' : ''; ?>>
                                <label for="wifi_available">WiFi Available</label>
                            </div>
                            <div class="checkbox-item">
                                <input type="checkbox" id="power_socket_available" name="power_socket_available" value="1" 
                                       <?php echo (($form_data['power_socket_available'] ?? '1') == '1') ? 'checked' : ''; ?>>
                                <label for="power_socket_available">Power Socket Available</label>
                            </div>
                            <div class="checkbox-item">
                                <input type="checkbox" id="projector_available" name="projector_available" value="1" 
                                       <?php echo (($form_data['projector_available'] ?? '1') == '1') ? 'checked' : ''; ?>>
                                <label for="projector_available">Projector Available</label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="action-buttons">
                        <button type="submit" class="btn">Create Room</button>
                        <button type="reset" class="btn btn-secondary">Reset Form</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Add Booking Form -->
        <div id="booking-tab" class="tab-content">
            <div class="form-section">
                <h2>📅 Create New Booking</h2>
                <form method="POST" action="">
                    <input type="hidden" name="action" value="create_booking">
                    
                    <div class="form-group">
                        <label for="meeting_title">Meeting Title <span class="required">*</span></label>
                        <input type="text" id="meeting_title" name="meeting_title" 
                               value="<?php echo htmlspecialchars($form_data['meeting_title'] ?? ''); ?>" 
                               required>
                    </div>
                    
                    <div class="form-group">
                        <label for="booking_description">Description</label>
                        <textarea id="booking_description" name="description" rows="3"><?php echo htmlspecialchars($form_data['description'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="room_id">Room <span class="required">*</span></label>
                            <select id="room_id" name="room_id" required>
                                <option value="">Select Room</option>
                                <?php foreach ($rooms as $room): ?>
                                    <option value="<?php echo $room['id']; ?>" 
                                            <?php echo (($form_data['room_id'] ?? '') == $room['id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($room['name'] . ' - ' . $room['building_name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="user_id">Requestor <span class="required">*</span></label>
                            <select id="user_id" name="user_id" required>
                                <option value="">Select User</option>
                                <?php foreach ($users as $user): ?>
                                    <option value="<?php echo $user['id']; ?>" 
                                            <?php echo (($form_data['user_id'] ?? '') == $user['id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($user['last_name'] . ', ' . $user['first_name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-row-3">
                        <div class="form-group">
                            <label for="booking_date">Booking Date <span class="required">*</span></label>
                            <input type="date" id="booking_date" name="booking_date" 
                                   value="<?php echo htmlspecialchars($form_data['booking_date'] ?? ''); ?>" 
                                   min="<?php echo date('Y-m-d'); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="start_time">Start Time <span class="required">*</span></label>
                            <input type="time" id="start_time" name="start_time" 
                                   value="<?php echo htmlspecialchars($form_data['start_time'] ?? ''); ?>" 
                                   required>
                        </div>
                        <div class="form-group">
                            <label for="end_time">End Time <span class="required">*</span></label>
                            <input type="time" id="end_time" name="end_time" 
                                   value="<?php echo htmlspecialchars($form_data['end_time'] ?? ''); ?>" 
                                   required>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="expected_attendees">Expected Attendees</label>
                            <input type="number" id="expected_attendees" name="expected_attendees" min="1" 
                                   value="<?php echo htmlspecialchars($form_data['expected_attendees'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label for="recurring_pattern">Recurring Pattern</label>
                            <select id="recurring_pattern" name="recurring_pattern">
                                <option value="none" <?php echo (($form_data['recurring_pattern'] ?? 'none') == 'none') ? 'selected' : ''; ?>>None</option>
                                <option value="daily" <?php echo (($form_data['recurring_pattern'] ?? '') == 'daily') ? 'selected' : ''; ?>>Daily</option>
                                <option value="weekly" <?php echo (($form_data['recurring_pattern'] ?? '') == 'weekly') ? 'selected' : ''; ?>>Weekly</option>
                                <option value="monthly" <?php echo (($form_data['recurring_pattern'] ?? '') == 'monthly') ? 'selected' : ''; ?>>Monthly</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="recurring_days">Recurring Days (for weekly pattern)</label>
                        <input type="text" id="recurring_days" name="recurring_days" 
                               value="<?php echo htmlspecialchars($form_data['recurring_days'] ?? ''); ?>"
                               placeholder="e.g., MWF, TTh">
                        <div class="help-text">Use abbreviations: M, T, W, Th, F, S, Su</div>
                    </div>
                    
                    <div class="action-buttons">
                        <button type="submit" class="btn">Create Booking</button>
                        <button type="reset" class="btn btn-secondary">Reset Form</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="action-buttons">
            <a href="display_data.php" class="btn btn-secondary">📊 View All Data</a>
            <a href="index.html" class="btn btn-secondary">🏠 Back to Home</a>
        </div>
    </div>

    <script>
        function showTab(tabName) {
            // Hide all tab contents
            const tabContents = document.querySelectorAll('.tab-content');
            tabContents.forEach(content => content.classList.remove('active'));
            
            // Remove active class from all tabs
            const tabs = document.querySelectorAll('.tab');
            tabs.forEach(tab => tab.classList.remove('active'));
            
            // Show selected tab content
            document.getElementById(tabName + '-tab').classList.add('active');
            
            // Add active class to clicked tab
            event.target.classList.add('active');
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
