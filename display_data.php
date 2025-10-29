<?php
/**
 * FaCET-RMS Display Data Example
 * Faculty of Computing and Engineering Technology - Room Management System
 * 
 * This page demonstrates how to fetch and display data from the database
 * with proper error handling and security measures.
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

// Check if user is logged in (optional - remove if not needed)
// if (!isset($_SESSION['user_id'])) {
//     header('Location: signin.php');
//     exit;
// }

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FaCET-RMS - Data Display</title>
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
            border-bottom: 3px solid #3498db;
            padding-bottom: 10px;
        }
        h2 {
            color: #34495e;
            margin-top: 40px;
            margin-bottom: 20px;
            padding-left: 10px;
            border-left: 4px solid #3498db;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .stat-card h3 {
            margin: 0 0 10px 0;
            font-size: 14px;
            opacity: 0.9;
        }
        .stat-card .number {
            font-size: 2.5em;
            font-weight: bold;
            margin: 0;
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
        .loading {
            text-align: center;
            padding: 40px;
            color: #7f8c8d;
        }
        .no-data {
            text-align: center;
            padding: 40px;
            color: #95a5a6;
            font-style: italic;
        }
        .action-buttons {
            margin: 20px 0;
            text-align: center;
        }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            margin: 5px;
            background: #3498db;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            border: none;
            cursor: pointer;
            font-size: 14px;
            transition: background 0.3s;
        }
        .btn:hover {
            background: #2980b9;
        }
        .btn-success { background: #27ae60; }
        .btn-success:hover { background: #229954; }
        .btn-warning { background: #f39c12; }
        .btn-warning:hover { background: #e67e22; }
        .btn-danger { background: #e74c3c; }
        .btn-danger:hover { background: #c0392b; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🏢 FaCET-RMS Data Display</h1>
        <p style="text-align: center; color: #7f8c8d; margin-bottom: 30px;">
            Faculty of Computing and Engineering Technology - Room Management System
        </p>

        <?php
        try {
            // Test database connection
            $db = DatabaseConfig::getInstance();
            if (!$db->testConnection()) {
                throw new Exception("Database connection failed");
            }
            
            echo '<div class="success-message">✅ Database connection successful!</div>';
            
            // Get admin dashboard statistics
            $stats = getAdminDashboardStats();
            
            if (!empty($stats)) {
                echo '<h2>📊 System Statistics</h2>';
                echo '<div class="stats-grid">';
                echo '<div class="stat-card"><h3>Active Users</h3><p class="number">' . ($stats['total_users'] ?? 0) . '</p></div>';
                echo '<div class="stat-card"><h3>Total Rooms</h3><p class="number">' . ($stats['total_rooms'] ?? 0) . '</p></div>';
                echo '<div class="stat-card"><h3>Total Bookings</h3><p class="number">' . ($stats['total_bookings'] ?? 0) . '</p></div>';
                echo '<div class="stat-card"><h3>Pending Requests</h3><p class="number">' . ($stats['pending_bookings'] ?? 0) . '</p></div>';
                echo '<div class="stat-card"><h3>Today\'s Bookings</h3><p class="number">' . ($stats['today_bookings'] ?? 0) . '</p></div>';
                echo '<div class="stat-card"><h3>This Week</h3><p class="number">' . ($stats['week_bookings'] ?? 0) . '</p></div>';
                echo '</div>';
            }
            
            // Display Users
            echo '<h2>👥 Users</h2>';
            $users = getAllUsers();
            
            if (!empty($users)) {
                echo '<table class="data-table">';
                echo '<thead><tr><th>ID Number</th><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Department</th><th>Last Login</th></tr></thead>';
                echo '<tbody>';
                
                foreach ($users as $user) {
                    $fullName = $user['last_name'] . ', ' . $user['first_name'];
                    if (!empty($user['middle_name'])) {
                        $fullName .= ' ' . $user['middle_name'];
                    }
                    
                    $lastLogin = $user['last_login'] ? date('M j, Y g:i A', strtotime($user['last_login'])) : 'Never';
                    
                    echo '<tr>';
                    echo '<td>' . htmlspecialchars($user['id_number']) . '</td>';
                    echo '<td>' . htmlspecialchars($fullName) . '</td>';
                    echo '<td>' . htmlspecialchars($user['email']) . '</td>';
                    echo '<td>' . ucfirst(htmlspecialchars($user['role'])) . '</td>';
                    echo '<td><span class="status-badge status-' . $user['status'] . '">' . ucfirst($user['status']) . '</span></td>';
                    echo '<td>' . htmlspecialchars($user['department_name'] ?? 'N/A') . '</td>';
                    echo '<td>' . $lastLogin . '</td>';
                    echo '</tr>';
                }
                
                echo '</tbody></table>';
            } else {
                echo '<div class="no-data">No users found</div>';
            }
            
            // Display Rooms
            echo '<h2>🏠 Rooms</h2>';
            $rooms = getAllRooms();
            
            if (!empty($rooms)) {
                echo '<table class="data-table">';
                echo '<thead><tr><th>Room Name</th><th>Building</th><th>Floor</th><th>Capacity</th><th>Status</th><th>Amenities</th><th>Operating Hours</th></tr></thead>';
                echo '<tbody>';
                
                foreach ($rooms as $room) {
                    $amenities = [];
                    if ($room['wifi_available']) $amenities[] = 'WiFi';
                    if ($room['power_socket_available']) $amenities[] = 'Power';
                    if ($room['projector_available']) $amenities[] = 'Projector';
                    
                    $operatingHours = 'N/A';
                    if ($room['start_time'] && $room['end_time']) {
                        $operatingHours = date('g:i A', strtotime($room['start_time'])) . ' - ' . date('g:i A', strtotime($room['end_time']));
                    }
                    
                    echo '<tr>';
                    echo '<td>' . htmlspecialchars($room['name']) . '</td>';
                    echo '<td>' . htmlspecialchars($room['building_name']) . '</td>';
                    echo '<td>' . htmlspecialchars($room['floor']) . '</td>';
                    echo '<td>' . $room['capacity'] . ' people</td>';
                    echo '<td><span class="status-badge status-' . $room['status'] . '">' . ucfirst($room['status']) . '</span></td>';
                    echo '<td>' . implode(', ', $amenities) . '</td>';
                    echo '<td>' . $operatingHours . '</td>';
                    echo '</tr>';
                }
                
                echo '</tbody></table>';
            } else {
                echo '<div class="no-data">No rooms found</div>';
            }
            
            // Display Recent Bookings
            echo '<h2>📅 Recent Bookings</h2>';
            $bookings = getAllBookings(['date_from' => date('Y-m-d', strtotime('-30 days'))]);
            
            if (!empty($bookings)) {
                // Limit to 10 most recent
                $bookings = array_slice($bookings, 0, 10);
                
                echo '<table class="data-table">';
                echo '<thead><tr><th>Meeting Title</th><th>Room</th><th>Date & Time</th><th>Requestor</th><th>Status</th><th>Attendees</th></tr></thead>';
                echo '<tbody>';
                
                foreach ($bookings as $booking) {
                    $dateTime = date('M j, Y', strtotime($booking['booking_date'])) . ' at ' . 
                               date('g:i A', strtotime($booking['start_time'])) . ' - ' . 
                               date('g:i A', strtotime($booking['end_time']));
                    
                    echo '<tr>';
                    echo '<td>' . htmlspecialchars($booking['meeting_title']) . '</td>';
                    echo '<td>' . htmlspecialchars($booking['room_name']) . '</td>';
                    echo '<td>' . $dateTime . '</td>';
                    echo '<td>' . htmlspecialchars($booking['requestor_name']) . '</td>';
                    echo '<td><span class="status-badge status-' . $booking['status'] . '">' . ucfirst($booking['status']) . '</span></td>';
                    echo '<td>' . ($booking['expected_attendees'] ?? 'N/A') . '</td>';
                    echo '</tr>';
                }
                
                echo '</tbody></table>';
            } else {
                echo '<div class="no-data">No recent bookings found</div>';
            }
            
            // Display Departments
            echo '<h2>🏛️ Departments</h2>';
            $departments = getAllDepartments();
            
            if (!empty($departments)) {
                echo '<table class="data-table">';
                echo '<thead><tr><th>Code</th><th>Name</th><th>Description</th><th>Created</th></tr></thead>';
                echo '<tbody>';
                
                foreach ($departments as $dept) {
                    echo '<tr>';
                    echo '<td>' . htmlspecialchars($dept['code']) . '</td>';
                    echo '<td>' . htmlspecialchars($dept['name']) . '</td>';
                    echo '<td>' . htmlspecialchars($dept['description'] ?? 'N/A') . '</td>';
                    echo '<td>' . date('M j, Y', strtotime($dept['created_at'])) . '</td>';
                    echo '</tr>';
                }
                
                echo '</tbody></table>';
            } else {
                echo '<div class="no-data">No departments found</div>';
            }
            
            // Display Buildings
            echo '<h2>🏢 Buildings</h2>';
            $buildings = getAllBuildings();
            
            if (!empty($buildings)) {
                echo '<table class="data-table">';
                echo '<thead><tr><th>Code</th><th>Name</th><th>Location</th><th>Description</th></tr></thead>';
                echo '<tbody>';
                
                foreach ($buildings as $building) {
                    echo '<tr>';
                    echo '<td>' . htmlspecialchars($building['code']) . '</td>';
                    echo '<td>' . htmlspecialchars($building['name']) . '</td>';
                    echo '<td>' . htmlspecialchars($building['location'] ?? 'N/A') . '</td>';
                    echo '<td>' . htmlspecialchars($building['description'] ?? 'N/A') . '</td>';
                    echo '</tr>';
                }
                
                echo '</tbody></table>';
            } else {
                echo '<div class="no-data">No buildings found</div>';
            }
            
        } catch (Exception $e) {
            echo '<div class="error-message">❌ Error: ' . htmlspecialchars($e->getMessage()) . '</div>';
            error_log("Display data error: " . $e->getMessage());
        }
        ?>
        
        <div class="action-buttons">
            <a href="insert_data.php" class="btn btn-success">➕ Add New Data</a>
            <a href="update_data.php" class="btn btn-warning">✏️ Update Data</a>
            <a href="delete_data.php" class="btn btn-danger">🗑️ Delete Data</a>
            <a href="index.html" class="btn">🏠 Back to Home</a>
        </div>
        
        <div style="margin-top: 40px; padding: 20px; background: #ecf0f1; border-radius: 5px; text-align: center; color: #7f8c8d;">
            <p><strong>Database Information:</strong></p>
            <?php
            try {
                $dbInfo = DatabaseConfig::getInstance()->getDatabaseInfo();
                if ($dbInfo) {
                    echo '<p>Database: ' . htmlspecialchars($dbInfo['database_name']) . '</p>';
                    echo '<p>MySQL Version: ' . htmlspecialchars($dbInfo['version']) . '</p>';
                }
            } catch (Exception $e) {
                echo '<p>Unable to retrieve database information</p>';
            }
            ?>
            <p>Last updated: <?php echo date('F j, Y \a\t g:i A'); ?></p>
        </div>
    </div>
</body>
</html>
