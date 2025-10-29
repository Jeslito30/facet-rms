<?php
/**
 * FaCET-RMS Delete Data Example
 * Faculty of Computing and Engineering Technology - Room Management System
 * 
 * This page demonstrates how to handle data deletion with proper validation,
 * error handling, and security measures.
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
$records_to_delete = [];

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $action = $_POST['action'] ?? '';
        
        switch ($action) {
            case 'delete_user':
                $userId = $_POST['user_id'] ?? '';
                if (!$userId) {
                    throw new Exception('User ID is required');
                }
                
                $result = deleteUser($userId);
                if ($result['success']) {
                    $success_message = $result['message'];
                } else {
                    $error_message = $result['message'];
                }
                break;
                
            case 'delete_room':
                $roomId = $_POST['room_id'] ?? '';
                if (!$roomId) {
                    throw new Exception('Room ID is required');
                }
                
                $result = deleteRoom($roomId);
                if ($result['success']) {
                    $success_message = $result['message'];
                } else {
                    $error_message = $result['message'];
                }
                break;
                
            case 'delete_booking':
                $bookingId = $_POST['booking_id'] ?? '';
                if (!$bookingId) {
                    throw new Exception('Booking ID is required');
                }
                
                $result = deleteBooking($bookingId);
                if ($result['success']) {
                    $success_message = $result['message'];
                } else {
                    $error_message = $result['message'];
                }
                break;
                
            case 'bulk_delete':
                $recordType = $_POST['record_type'] ?? '';
                $recordIds = $_POST['record_ids'] ?? [];
                
                if (!$recordType || empty($recordIds)) {
                    throw new Exception('Record type and IDs are required');
                }
                
                $deletedCount = 0;
                $errors = [];
                
                foreach ($recordIds as $recordId) {
                    switch ($recordType) {
                        case 'user':
                            $result = deleteUser($recordId);
                            break;
                        case 'room':
                            $result = deleteRoom($recordId);
                            break;
                        case 'booking':
                            $result = deleteBooking($recordId);
                            break;
                        default:
                            $result = ['success' => false, 'message' => 'Invalid record type'];
                    }
                    
                    if ($result['success']) {
                        $deletedCount++;
                    } else {
                        $errors[] = "ID {$recordId}: " . $result['message'];
                    }
                }
                
                if ($deletedCount > 0) {
                    $success_message = "Successfully deleted {$deletedCount} record(s)";
                }
                
                if (!empty($errors)) {
                    $error_message = "Some deletions failed: " . implode('; ', $errors);
                }
                break;
                
            default:
                $error_message = 'Invalid action specified';
        }
        
    } catch (Exception $e) {
        $error_message = 'An error occurred: ' . $e->getMessage();
        error_log("Delete data error: " . $e->getMessage());
    }
}

// Get record type and search term from URL parameters
$record_type = $_GET['type'] ?? '';
$search_term = $_GET['search'] ?? '';

// Get records based on type and search term
$records = [];
if ($record_type) {
    $filters = [];
    if ($search_term) {
        $filters['search'] = $search_term;
    }
    
    switch ($record_type) {
        case 'user':
            $records = getAllUsers($filters);
            break;
        case 'room':
            $records = getAllRooms($filters);
            break;
        case 'booking':
            $records = getAllBookings($filters);
            break;
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FaCET-RMS - Delete Data</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f5f5f5;
            color: #333;
        }
        .container {
            max-width: 1200px;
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
            border-bottom: 3px solid #e74c3c;
            padding-bottom: 10px;
        }
        h2 {
            color: #34495e;
            margin-top: 40px;
            margin-bottom: 20px;
            padding-left: 10px;
            border-left: 4px solid #e74c3c;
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
        .form-group select {
            width: 100%;
            padding: 12px;
            border: 2px solid #ecf0f1;
            border-radius: 5px;
            font-size: 14px;
            transition: border-color 0.3s;
            box-sizing: border-box;
        }
        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #e74c3c;
        }
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 20px;
            align-items: end;
        }
        .btn {
            display: inline-block;
            padding: 12px 24px;
            margin: 5px;
            background: #e74c3c;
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
            background: #c0392b;
        }
        .btn-secondary {
            background: #95a5a6;
        }
        .btn-secondary:hover {
            background: #7f8c8d;
        }
        .btn-success {
            background: #27ae60;
        }
        .btn-success:hover {
            background: #229954;
        }
        .btn-warning {
            background: #f39c12;
        }
        .btn-warning:hover {
            background: #e67e22;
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
        .warning-message {
            background: #f39c12;
            color: white;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
            text-align: center;
        }
        .search-section {
            background: #f8f9fa;
            padding: 25px;
            border-radius: 8px;
            margin-bottom: 30px;
            border: 1px solid #ecf0f1;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .data-table th {
            background: #34495e;
            color: white;
            padding: 15px;
            text-align: left;
            font-weight: 600;
        }
        .data-table td {
            padding: 12px 15px;
            border-bottom: 1px solid #ecf0f1;
        }
        .data-table tr:hover {
            background-color: #f8f9fa;
        }
        .data-table tr.selected {
            background-color: #ffe6e6;
        }
        .status-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .status-pending { background: #f39c12; color: white; }
        .status-approved { background: #27ae60; color: white; }
        .status-rejected { background: #e74c3c; color: white; }
        .status-active { background: #27ae60; color: white; }
        .status-inactive { background: #95a5a6; color: white; }
        .status-available { background: #27ae60; color: white; }
        .status-occupied { background: #e74c3c; color: white; }
        .status-maintenance { background: #f39c12; color: white; }
        .action-buttons {
            text-align: center;
            margin-top: 30px;
        }
        .delete-confirmation {
            background: #ffe6e6;
            border: 2px solid #e74c3c;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            text-align: center;
        }
        .checkbox-column {
            width: 50px;
            text-align: center;
        }
        .no-data {
            text-align: center;
            padding: 40px;
            color: #95a5a6;
            font-style: italic;
        }
        .bulk-actions {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            display: none;
        }
        .bulk-actions.show {
            display: block;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🗑️ FaCET-RMS Delete Data</h1>
        <p style="text-align: center; color: #7f8c8d; margin-bottom: 30px;">
            <strong>⚠️ WARNING:</strong> This action cannot be undone. Please be careful when deleting records.
        </p>

        <?php if ($success_message): ?>
            <div class="success-message">✅ <?php echo htmlspecialchars($success_message); ?></div>
        <?php endif; ?>

        <?php if ($error_message): ?>
            <div class="error-message">❌ <?php echo htmlspecialchars($error_message); ?></div>
        <?php endif; ?>

        <!-- Search Section -->
        <div class="search-section">
            <h2>🔍 Search Records to Delete</h2>
            <form method="GET" action="">
                <div class="form-row">
                    <div class="form-group">
                        <label for="type">Record Type</label>
                        <select id="type" name="type" required>
                            <option value="">Select Type</option>
                            <option value="user" <?php echo ($record_type == 'user') ? 'selected' : ''; ?>>Users</option>
                            <option value="room" <?php echo ($record_type == 'room') ? 'selected' : ''; ?>>Rooms</option>
                            <option value="booking" <?php echo ($record_type == 'booking') ? 'selected' : ''; ?>>Bookings</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="search">Search Term (Optional)</label>
                        <input type="text" id="search" name="search" 
                               value="<?php echo htmlspecialchars($search_term); ?>" 
                               placeholder="Search by name, email, etc.">
                    </div>
                    <div class="form-group">
                        <button type="submit" class="btn">Search Records</button>
                    </div>
                </div>
            </form>
        </div>

        <?php if (!empty($records)): ?>
            <div class="warning-message">
                ⚠️ <strong>Warning:</strong> Deleting records will permanently remove them from the database. 
                This action cannot be undone. Please review the records carefully before proceeding.
            </div>

            <!-- Bulk Actions -->
            <div class="bulk-actions" id="bulkActions">
                <h3>Bulk Actions</h3>
                <p>Selected <span id="selectedCount">0</span> record(s)</p>
                <form method="POST" action="" id="bulkDeleteForm" onsubmit="return confirmBulkDelete()">
                    <input type="hidden" name="action" value="bulk_delete">
                    <input type="hidden" name="record_type" value="<?php echo htmlspecialchars($record_type); ?>">
                    <input type="hidden" name="record_ids" id="selectedIds" value="">
                    <button type="submit" class="btn">Delete Selected Records</button>
                    <button type="button" class="btn btn-secondary" onclick="clearSelection()">Clear Selection</button>
                </form>
            </div>

            <!-- Records Table -->
            <h2>📋 Records Found (<?php echo count($records); ?>)</h2>
            <table class="data-table">
                <thead>
                    <tr>
                        <th class="checkbox-column">
                            <input type="checkbox" id="selectAll" onchange="toggleAllSelection()">
                        </th>
                        <?php if ($record_type === 'user'): ?>
                            <th>ID Number</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Department</th>
                            <th>Actions</th>
                        <?php elseif ($record_type === 'room'): ?>
                            <th>Room Name</th>
                            <th>Building</th>
                            <th>Floor</th>
                            <th>Capacity</th>
                            <th>Status</th>
                            <th>Actions</th>
                        <?php elseif ($record_type === 'booking'): ?>
                            <th>Meeting Title</th>
                            <th>Room</th>
                            <th>Date & Time</th>
                            <th>Requestor</th>
                            <th>Status</th>
                            <th>Actions</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($records as $record): ?>
                        <tr id="row_<?php echo $record['id']; ?>">
                            <td class="checkbox-column">
                                <input type="checkbox" class="record-checkbox" 
                                       value="<?php echo $record['id']; ?>" 
                                       onchange="updateSelection()">
                            </td>
                            <?php if ($record_type === 'user'): ?>
                                <td><?php echo htmlspecialchars($record['id_number']); ?></td>
                                <td><?php echo htmlspecialchars($record['last_name'] . ', ' . $record['first_name']); ?></td>
                                <td><?php echo htmlspecialchars($record['email']); ?></td>
                                <td><?php echo ucfirst(htmlspecialchars($record['role'])); ?></td>
                                <td>
                                    <span class="status-badge status-<?php echo $record['status']; ?>">
                                        <?php echo ucfirst($record['status']); ?>
                                    </span>
                                </td>
                                <td><?php echo htmlspecialchars($record['department_name'] ?? 'N/A'); ?></td>
                                <td>
                                    <button class="btn" onclick="confirmDelete('user', <?php echo $record['id']; ?>, '<?php echo htmlspecialchars($record['last_name'] . ', ' . $record['first_name']); ?>')">
                                        Delete
                                    </button>
                                </td>
                            <?php elseif ($record_type === 'room'): ?>
                                <td><?php echo htmlspecialchars($record['name']); ?></td>
                                <td><?php echo htmlspecialchars($record['building_name']); ?></td>
                                <td><?php echo htmlspecialchars($record['floor']); ?></td>
                                <td><?php echo $record['capacity']; ?> people</td>
                                <td>
                                    <span class="status-badge status-<?php echo $record['status']; ?>">
                                        <?php echo ucfirst($record['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <button class="btn" onclick="confirmDelete('room', <?php echo $record['id']; ?>, '<?php echo htmlspecialchars($record['name']); ?>')">
                                        Delete
                                    </button>
                                </td>
                            <?php elseif ($record_type === 'booking'): ?>
                                <td><?php echo htmlspecialchars($record['meeting_title']); ?></td>
                                <td><?php echo htmlspecialchars($record['room_name']); ?></td>
                                <td>
                                    <?php echo date('M j, Y', strtotime($record['booking_date'])); ?><br>
                                    <?php echo date('g:i A', strtotime($record['start_time'])); ?> - 
                                    <?php echo date('g:i A', strtotime($record['end_time'])); ?>
                                </td>
                                <td><?php echo htmlspecialchars($record['requestor_name']); ?></td>
                                <td>
                                    <span class="status-badge status-<?php echo $record['status']; ?>">
                                        <?php echo ucfirst($record['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <button class="btn" onclick="confirmDelete('booking', <?php echo $record['id']; ?>, '<?php echo htmlspecialchars($record['meeting_title']); ?>')">
                                        Delete
                                    </button>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php elseif ($record_type): ?>
            <div class="no-data">No records found matching your criteria.</div>
        <?php endif; ?>

        <div class="action-buttons">
            <a href="display_data.php" class="btn btn-secondary">📊 View All Data</a>
            <a href="insert_data.php" class="btn btn-success">➕ Add New Data</a>
            <a href="update_data.php" class="btn btn-warning">✏️ Update Data</a>
            <a href="index.html" class="btn btn-secondary">🏠 Back to Home</a>
        </div>
    </div>

    <!-- Hidden form for individual deletions -->
    <form id="deleteForm" method="POST" action="" style="display: none;">
        <input type="hidden" name="action" id="deleteAction" value="">
        <input type="hidden" name="user_id" id="deleteUserId" value="">
        <input type="hidden" name="room_id" id="deleteRoomId" value="">
        <input type="hidden" name="booking_id" id="deleteBookingId" value="">
    </form>

    <script>
        function toggleAllSelection() {
            const selectAll = document.getElementById('selectAll');
            const checkboxes = document.querySelectorAll('.record-checkbox');
            
            checkboxes.forEach(checkbox => {
                checkbox.checked = selectAll.checked;
            });
            
            updateSelection();
        }
        
        function updateSelection() {
            const checkboxes = document.querySelectorAll('.record-checkbox');
            const selectedCheckboxes = document.querySelectorAll('.record-checkbox:checked');
            const selectedCount = selectedCheckboxes.length;
            const bulkActions = document.getElementById('bulkActions');
            const selectedCountSpan = document.getElementById('selectedCount');
            const selectedIdsInput = document.getElementById('selectedIds');
            
            selectedCountSpan.textContent = selectedCount;
            
            if (selectedCount > 0) {
                bulkActions.classList.add('show');
                
                const selectedIds = Array.from(selectedCheckboxes).map(cb => cb.value);
                selectedIdsInput.value = selectedIds.join(',');
                
                // Update row styling
                checkboxes.forEach(checkbox => {
                    const row = checkbox.closest('tr');
                    if (checkbox.checked) {
                        row.classList.add('selected');
                    } else {
                        row.classList.remove('selected');
                    }
                });
            } else {
                bulkActions.classList.remove('show');
                
                // Remove row styling
                checkboxes.forEach(checkbox => {
                    const row = checkbox.closest('tr');
                    row.classList.remove('selected');
                });
            }
            
            // Update select all checkbox
            const selectAll = document.getElementById('selectAll');
            selectAll.checked = selectedCount === checkboxes.length;
            selectAll.indeterminate = selectedCount > 0 && selectedCount < checkboxes.length;
        }
        
        function clearSelection() {
            const checkboxes = document.querySelectorAll('.record-checkbox');
            const selectAll = document.getElementById('selectAll');
            
            checkboxes.forEach(checkbox => {
                checkbox.checked = false;
            });
            
            selectAll.checked = false;
            selectAll.indeterminate = false;
            
            updateSelection();
        }
        
        function confirmDelete(type, id, name) {
            const message = `Are you sure you want to delete "${name}"?\n\nThis action cannot be undone!`;
            
            if (confirm(message)) {
                const form = document.getElementById('deleteForm');
                const actionInput = document.getElementById('deleteAction');
                
                actionInput.value = 'delete_' + type;
                
                // Clear all ID inputs
                document.getElementById('deleteUserId').value = '';
                document.getElementById('deleteRoomId').value = '';
                document.getElementById('deleteBookingId').value = '';
                
                // Set the appropriate ID input
                switch (type) {
                    case 'user':
                        document.getElementById('deleteUserId').value = id;
                        break;
                    case 'room':
                        document.getElementById('deleteRoomId').value = id;
                        break;
                    case 'booking':
                        document.getElementById('deleteBookingId').value = id;
                        break;
                }
                
                form.submit();
            }
        }
        
        function confirmBulkDelete() {
            const selectedCount = document.getElementById('selectedCount').textContent;
            const message = `Are you sure you want to delete ${selectedCount} record(s)?\n\nThis action cannot be undone!`;
            
            return confirm(message);
        }
        
        // Initialize selection on page load
        document.addEventListener('DOMContentLoaded', function() {
            updateSelection();
        });
    </script>
</body>
</html>
