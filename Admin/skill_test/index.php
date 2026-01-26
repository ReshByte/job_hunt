<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit();
}

$admin_name = $_SESSION['admin'];
require_once('../../db/dbh.php');

// Get statistics - Using correct column names
$pending_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM test_result WHERE result = 'Pending'"))['count'];
$passed_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM test_result WHERE result = 'Pass'"))['count'];
$failed_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM test_result WHERE result = 'Fail'"))['count'];
$total_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM test_result"))['count'];

// First, let's check the table structure
$table_check = mysqli_query($conn, "DESCRIBE test_result");
$columns = [];
while($col = mysqli_fetch_assoc($table_check)) {
    $columns[] = $col['Field'];
}

// Debug: Check what columns exist
// echo "<pre>Columns in test_result table: ";
// print_r($columns);
// echo "</pre>";

// Get pending test results - Using correct column names based on your original query
// First try to get all columns and see what we have
$query = "SELECT * FROM test_result WHERE result = 'Pending' ORDER BY seeker_id DESC";
$result = mysqli_query($conn, $query);

// Check if we have the expected columns
$first_row = $result ? mysqli_fetch_assoc($result) : null;
if ($result && $first_row) {
    // Reset pointer
    mysqli_data_seek($result, 0);
}

// Try to get seeker names if possible
$test_results = [];
if ($result && mysqli_num_rows($result) > 0) {
    while($row = mysqli_fetch_assoc($result)) {
        // Try to get seeker name
        $seeker_id = $row['seeker_id'];
        $seeker_query = mysqli_query($conn, "SELECT first_name, last_name FROM job_seeker WHERE job_seeker_id = $seeker_id");
        $seeker_data = mysqli_fetch_assoc($seeker_query);
        
        $test_results[] = [
            'data' => $row,
            'seeker_name' => $seeker_data ? $seeker_data['first_name'] . ' ' . $seeker_data['last_name'] : 'Unknown Seeker',
            'first_name' => $seeker_data ? $seeker_data['first_name'] : '',
            'last_name' => $seeker_data ? $seeker_data['last_name'] : ''
        ];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel | Skill Test Management</title>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    
    <style>
        :root {
            --primary: #4361ee;
            --secondary: #3a0ca3;
            --success: #4cc9f0;
            --warning: #f72585;
            --danger: #e63946;
            --light: #f8f9fa;
            --dark: #212529;
            --sidebar: #1a1d29;
            --card-bg: #ffffff;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', 'Poppins', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
        }

        /* Sidebar Styles */
        .sidebar {
            width: 260px;
            background: var(--sidebar);
            color: white;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            overflow-y: auto;
            transition: all 0.3s;
            box-shadow: 3px 0 20px rgba(0,0,0,0.1);
            z-index: 1000;
        }

        .sidebar-header {
            padding: 25px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            text-align: center;
        }

        .sidebar-header img {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            border: 3px solid var(--success);
            padding: 2px;
        }

        .sidebar-header h3 {
            margin-top: 10px;
            font-size: 18px;
            color: white;
        }

        .sidebar-header p {
            font-size: 12px;
            color: #aaa;
            margin-top: 5px;
        }

        .sidebar-menu {
            padding: 20px 0;
        }

        .sidebar-menu ul {
            list-style: none;
        }

        .sidebar-menu li {
            margin-bottom: 5px;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            padding: 14px 25px;
            color: #b0b3b8;
            text-decoration: none;
            transition: all 0.3s;
            position: relative;
        }

        .sidebar-menu a:hover {
            background: rgba(255,255,255,0.05);
            color: white;
            padding-left: 30px;
        }

        .sidebar-menu a.active {
            background: var(--primary);
            color: white;
            border-left: 4px solid var(--success);
        }

        .sidebar-menu i {
            width: 24px;
            margin-right: 15px;
            font-size: 18px;
        }

        .badge {
            right: 20px;
            background: var(--warning);
            color: white;
            padding: 2px 8px;
            border-radius: 10px;
            font-size: 12px;
        }

        /* Main Content */
        .main-content {
            flex: 1;
            margin-left: 260px;
            padding: 20px;
        }

        /* Top Navigation */
        .top-nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: white;
            padding: 15px 25px;
            border-radius: 12px;
            margin-bottom: 25px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }

        .search-box {
            position: relative;
            width: 300px;
        }

        .search-box input {
            width: 100%;
            padding: 10px 40px 10px 15px;
            border: 1px solid #ddd;
            border-radius: 25px;
            outline: none;
            transition: all 0.3s;
        }

        .search-box input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 2px rgba(67, 97, 238, 0.2);
        }

        .search-box i {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #999;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .notification {
            position: relative;
            cursor: pointer;
        }

        .notification i {
            font-size: 22px;
            color: #666;
        }

        .notification-count {
            position: absolute;
            top: -5px;
            right: -5px;
            background: var(--danger);
            color: white;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            font-size: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.07);
            transition: all 0.3s;
            border-top: 4px solid;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        }

        .stat-card.pending {
            border-color: var(--warning);
        }

        .stat-card.total {
            border-color: var(--primary);
        }

        .stat-card.passed {
            border-color: var(--success);
        }

        .stat-card.failed {
            border-color: var(--danger);
        }

        .stat-card-icon {
            font-size: 32px;
            margin-bottom: 10px;
            opacity: 0.8;
        }

        .stat-card h4 {
            font-size: 14px;
            color: #666;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .stat-card .number {
            font-size: 24px;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 5px;
        }

        /* Main Content Card */
        .content-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.07);
            overflow: hidden;
            margin-bottom: 30px;
        }

        .content-card-header {
            padding: 20px 25px;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .content-card-header h3 {
            color: var(--dark);
            margin: 0;
            font-size: 20px;
        }

        .content-card-body {
            padding: 25px;
        }

        /* Table Styles */
        .data-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }

        .data-table thead th {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            font-weight: 600;
            padding: 15px;
            text-align: left;
            border: none;
            position: sticky;
            top: 0;
        }

        .data-table tbody tr {
            transition: all 0.3s;
        }

        .data-table tbody tr:hover {
            background-color: rgba(67, 97, 238, 0.05);
            transform: translateX(5px);
        }

        .data-table tbody td {
            padding: 15px;
            border-bottom: 1px solid #eee;
            color: #555;
            vertical-align: middle;
        }

        .data-table tbody tr:last-child td {
            border-bottom: none;
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 8px;
        }

        .btn-action {
            padding: 6px 12px;
            border-radius: 6px;
            border: none;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 5px;
            text-decoration: none;
        }

        .btn-approve {
            background: linear-gradient(135deg, #28a745, #20c997);
            color: white;
        }

        .btn-approve:hover {
            background: linear-gradient(135deg, #218838, #1e9e8a);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(40, 167, 69, 0.3);
        }

        .btn-view {
            background: linear-gradient(135deg, #4361ee, #3a0ca3);
            color: white;
        }

        .btn-view:hover {
            background: linear-gradient(135deg, #3a56d4, #2d0a7e);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(67, 97, 238, 0.3);
        }

        .btn-reject {
            background: linear-gradient(135deg, #dc3545, #e63946);
            color: white;
        }

        .btn-reject:hover {
            background: linear-gradient(135deg, #c82333, #d32f2f);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(220, 53, 69, 0.3);
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 50px 20px;
        }

        .empty-state-icon {
            font-size: 64px;
            color: #ddd;
            margin-bottom: 20px;
        }

        .empty-state h4 {
            color: #666;
            margin-bottom: 10px;
        }

        .empty-state p {
            color: #999;
            margin-bottom: 20px;
        }

        /* Status Badges */
        .status-badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-pending {
            background: rgba(247, 37, 133, 0.1);
            color: var(--warning);
        }

        .status-pass {
            background: rgba(76, 201, 240, 0.1);
            color: var(--success);
        }

        .status-fail {
            background: rgba(230, 57, 70, 0.1);
            color: var(--danger);
        }

        /* Mobile Menu Toggle */
        .menu-toggle {
            display: none;
            font-size: 24px;
            cursor: pointer;
            color: var(--dark);
        }

        /* Responsive Design */
        @media (max-width: 1024px) {
            .sidebar {
                width: 80px;
            }
            
            .sidebar-header h3,
            .sidebar-menu span,
            .badge {
                display: none;
            }
            
            .sidebar-menu a {
                justify-content: center;
                padding: 15px;
            }
            
            .sidebar-menu i {
                margin-right: 0;
                font-size: 22px;
            }
            
            .main-content {
                margin-left: 80px;
            }
        }

        @media (max-width: 768px) {
            .menu-toggle {
                display: block;
            }
            
            .sidebar {
                transform: translateX(-100%);
            }
            
            .sidebar.active {
                transform: translateX(0);
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .search-box {
                width: 200px;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .data-table {
                display: block;
                overflow-x: auto;
            }
            
            .action-buttons {
                flex-direction: column;
                gap: 5px;
            }
            
            .btn-action {
                width: 100%;
                justify-content: center;
            }
        }

        /* Animation for counters */
        @keyframes countUp {
            from { transform: scale(0.5); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }

        .animated-counter {
            animation: countUp 0.5s ease-out;
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <img src="../images/undraw_male_avatar_323b.svg" alt="Admin Avatar">
            <h3>MD. Hasan Rifat</h3>
            <p>Super Admin</p>
        </div>
        
        <div class="sidebar-menu">
            <ul>
                <li><a href="../../Admin/index.php">
                    <i class="fas fa-home"></i>
                    <span>Dashboard</span>
                </a></li>
                <li><a href="../index.php">
                    <i class="fas fa-users"></i>
                    <span>Job Seekers</span>
                </a></li>
                <li><a href="../recruiter/index.php">
                    <i class="fas fa-briefcase"></i>
                    <span>Recruiters</span>
                </a></li>
                <li><a href="../seeker_complain/index.php">
                    <i class="fas fa-exclamation-triangle"></i>
                    <span>Seeker Complaints</span>
                </a></li>
                <li><a href="../recruiter_complain/index.php">
                    <i class="fas fa-flag"></i>
                    <span>Recruiter Complaints</span>
                </a></li>
                <li><a href="#" class="active">
                    <i class="fas fa-chart-bar"></i>
                    <span>Skill Tests</span>
                    <?php if($pending_count > 0): ?>
                        <span class="badge"><?php echo $pending_count; ?></span>
                    <?php endif; ?>
                </a></li>
                <li><a href="../../Admin/logout.php">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </a></li>
            </ul>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Navigation -->
        <div class="top-nav">
            <div class="menu-toggle" id="menuToggle">
                <i class="fas fa-bars"></i>
            </div>
            
            <div class="search-box">
                <input type="text" placeholder="Search test results..." id="searchInput">
                <i class="fas fa-search"></i>
            </div>
            
            <div class="user-info">
                <div class="notification">
                    <i class="fas fa-bell"></i>
                    <?php if($pending_count > 0): ?>
                        <span class="notification-count"><?php echo $pending_count; ?></span>
                    <?php endif; ?>
                </div>
                <div class="user">
                    <span>Welcome, <strong><?php echo htmlspecialchars($admin_name); ?></strong></span>
                </div>
            </div>
        </div>

        <!-- Stats Grid -->
        <div class="stats-grid">
            <div class="stat-card total">
                <div class="stat-card-icon">
                    <i class="fas fa-clipboard-check"></i>
                </div>
                <h4>Total Tests</h4>
                <div class="number animated-counter"><?php echo $total_count; ?></div>
            </div>
            
            <div class="stat-card passed">
                <div class="stat-card-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h4>Passed Tests</h4>
                <div class="number animated-counter"><?php echo $passed_count; ?></div>
            </div>
            
            <div class="stat-card failed">
                <div class="stat-card-icon">
                    <i class="fas fa-times-circle"></i>
                </div>
                <h4>Failed Tests</h4>
                <div class="number animated-counter"><?php echo $failed_count; ?></div>
            </div>
            
            <div class="stat-card pending">
                <div class="stat-card-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <h4>Pending Review</h4>
                <div class="number animated-counter"><?php echo $pending_count; ?></div>
            </div>
        </div>

        <!-- Main Content Card -->
        <div class="content-card">
            <div class="content-card-header">
                <h3><i class="fas fa-clipboard-list"></i> Pending Skill Test Results</h3>
                <div class="header-actions">
                    <button class="btn btn-sm btn-primary" onclick="refreshTable()">
                        <i class="fas fa-sync-alt"></i> Refresh
                    </button>
                </div>
            </div>
            
            <div class="content-card-body">
                <?php if(count($test_results) > 0): ?>
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Seeker ID</th>
                                    <th>Job Seeker</th>
                                    <th>Test Name</th>
                                    <th>Marks</th>
                                    <th>Result</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($test_results as $test_item): 
                                    $test = $test_item['data'];
                                    $percentage = isset($test['total_marks']) && $test['total_marks'] > 0 ? ($test['marks'] / $test['total_marks'] * 100) : ($test['marks'] / 100 * 100);
                                ?>
                                <tr>
                                    <td><strong>#<?php echo htmlspecialchars($test['seeker_id']); ?></strong></td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div style="width: 36px; height: 36px; border-radius: 50%; background: linear-gradient(135deg, var(--primary), var(--secondary)); color: white; display: flex; align-items: center; justify-content: center; margin-right: 10px; font-weight: 600;">
                                                <?php echo strtoupper(substr($test_item['first_name'], 0, 1)); ?>
                                            </div>
                                            <div>
                                                <strong><?php echo htmlspecialchars($test_item['seeker_name']); ?></strong><br>
                                                <small class="text-muted">ID: <?php echo htmlspecialchars($test['seeker_id']); ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <strong><?php echo htmlspecialchars($test['test_name']); ?></strong>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div style="font-weight: 700; font-size: 18px; color: <?php echo $percentage >= 70 ? '#28a745' : ($percentage >= 40 ? '#ffc107' : '#dc3545'); ?>;">
                                                <?php echo htmlspecialchars($test['marks']); ?>
                                                <?php if(isset($test['total_marks'])): ?>
                                                    /<?php echo htmlspecialchars($test['total_marks']); ?>
                                                <?php endif; ?>
                                            </div>
                                            <div class="ms-2">
                                                <div class="progress" style="width: 100px; height: 6px;">
                                                    <div class="progress-bar" style="width: <?php echo min(100, $percentage); ?>%; background-color: <?php echo $percentage >= 70 ? '#28a745' : ($percentage >= 40 ? '#ffc107' : '#dc3545'); ?>;"></div>
                                                </div>
                                                <small class="text-muted"><?php echo round($percentage, 1); ?>%</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="status-badge status-pending">
                                            <i class="fas fa-clock"></i>
                                            <?php echo ucfirst($test['result']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <button class="btn-action btn-view" 
                                                    onclick="viewTestDetails(<?php echo htmlspecialchars(json_encode($test)); ?>, '<?php echo addslashes($test_item['seeker_name']); ?>')">
                                                <i class="fas fa-eye"></i> View
                                            </button>
                                            <a href="approve.php?id=<?php echo $test['seeker_id']; ?>&test_name=<?php echo urlencode($test['test_name']); ?>&result=Pass" 
                                               class="btn-action btn-approve"
                                               onclick="return confirmAction('approve', '<?php echo addslashes($test_item['seeker_name']); ?>')">
                                                <i class="fas fa-check"></i> Pass
                                            </a>
                                            <a href="approve.php?id=<?php echo $test['seeker_id']; ?>&test_name=<?php echo urlencode($test['test_name']); ?>&result=Fail" 
                                               class="btn-action btn-reject"
                                               onclick="return confirmAction('reject', '<?php echo addslashes($test_item['seeker_name']); ?>')">
                                                <i class="fas fa-times"></i> Fail
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <div class="empty-state-icon">
                            <i class="fas fa-clipboard-check"></i>
                        </div>
                        <h4>No Pending Tests</h4>
                        <p>All skill tests have been reviewed and processed.</p>
                        <div class="mt-3">
                            <a href="index.php?view=all" class="btn btn-outline-primary me-2">
                                <i class="fas fa-list"></i> View All Tests
                            </a>
                            <a href="../../Admin/index.php" class="btn btn-primary">
                                <i class="fas fa-home"></i> Back to Dashboard
                            </a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Menu Toggle
        const menuToggle = document.getElementById('menuToggle');
        const sidebar = document.getElementById('sidebar');
        
        menuToggle.addEventListener('click', () => {
            sidebar.classList.toggle('active');
        });

        // Search functionality
        const searchInput = document.getElementById('searchInput');
        if (searchInput) {
            searchInput.addEventListener('keyup', function() {
                const searchTerm = this.value.toLowerCase();
                const rows = document.querySelectorAll('.data-table tbody tr');
                
                rows.forEach(row => {
                    const text = row.textContent.toLowerCase();
                    row.style.display = text.includes(searchTerm) ? '' : 'none';
                });
            });
        }

        // Confirmation for actions
        function confirmAction(action, name) {
            const messages = {
                'approve': `Are you sure you want to mark "${name}"'s test as Pass?`,
                'reject': `Are you sure you want to mark "${name}"'s test as Fail?`
            };
            
            return confirm(messages[action]);
        }

        // Refresh table
        function refreshTable() {
            window.location.reload();
        }

        // View test details
        function viewTestDetails(test, seekerName) {
            const percentage = test.total_marks > 0 ? (test.marks / test.total_marks * 100) : (test.marks / 100 * 100);
            const passStatus = percentage >= 70 ? 'High Chance of Passing' : 
                              percentage >= 40 ? 'Borderline' : 'Likely to Fail';
            
            const details = `
                <div style="background: #f8f9fa; border-radius: 8px; padding: 15px;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 8px; padding-bottom: 8px; border-bottom: 1px solid #eee;">
                        <span style="font-weight: 600; color: #666;">Seeker Name:</span>
                        <span style="color: #333;">${seekerName}</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 8px; padding-bottom: 8px; border-bottom: 1px solid #eee;">
                        <span style="font-weight: 600; color: #666;">Test Name:</span>
                        <span style="color: #333;">${test.test_name}</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 8px; padding-bottom: 8px; border-bottom: 1px solid #eee;">
                        <span style="font-weight: 600; color: #666;">Marks Obtained:</span>
                        <span style="font-weight: 700; color: ${percentage >= 70 ? '#28a745' : (percentage >= 40 ? '#ffc107' : '#dc3545')}">
                            ${test.marks} ${test.total_marks ? '/' + test.total_marks : ''}
                        </span>
                    </div>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 8px; padding-bottom: 8px; border-bottom: 1px solid #eee;">
                        <span style="font-weight: 600; color: #666;">Percentage:</span>
                        <span style="font-weight: 700; color: ${percentage >= 70 ? '#28a745' : (percentage >= 40 ? '#ffc107' : '#dc3545')}">
                            ${percentage.toFixed(1)}%
                        </span>
                    </div>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 8px; padding-bottom: 8px; border-bottom: 1px solid #eee;">
                        <span style="font-weight: 600; color: #666;">Current Status:</span>
                        <span style="color: ${test.result === 'Pending' ? '#f72585' : (test.result === 'Pass' ? '#4cc9f0' : '#e63946')}; font-weight: 600;">
                            ${test.result}
                        </span>
                    </div>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                        <span style="font-weight: 600; color: #666;">Performance Analysis:</span>
                        <span style="color: ${percentage >= 70 ? '#28a745' : (percentage >= 40 ? '#ffc107' : '#dc3545')}; font-weight: 600;">
                            ${passStatus}
                        </span>
                    </div>
                    <div style="margin-top: 15px;">
                        <h6>Performance Indicator:</h6>
                        <div class="progress" style="height: 20px;">
                            <div class="progress-bar bg-success" style="width: ${percentage >= 70 ? percentage : 0}%">Excellent (70%+)</div>
                            <div class="progress-bar bg-warning" style="width: ${percentage >= 40 && percentage < 70 ? percentage : 0}%">Average (40-69%)</div>
                            <div class="progress-bar bg-danger" style="width: ${percentage < 40 ? percentage : 0}%">Poor (Below 40%)</div>
                        </div>
                    </div>
                </div>
            `;
            
            alert('Test Details:\n\n' + 
                  'Seeker: ' + seekerName + '\n' +
                  'Test: ' + test.test_name + '\n' +
                  'Marks: ' + test.marks + (test.total_marks ? '/' + test.total_marks : '') + '\n' +
                  'Percentage: ' + percentage.toFixed(1) + '%\n' +
                  'Status: ' + test.result + '\n' +
                  'Performance: ' + passStatus);
        }

        // Animated counters
        const counters = document.querySelectorAll('.animated-counter');
        counters.forEach(counter => {
            const target = parseInt(counter.innerText);
            let current = 0;
            const increment = target / 50;
            
            const updateCounter = () => {
                if (current < target) {
                    current += increment;
                    counter.innerText = Math.ceil(current);
                    setTimeout(updateCounter, 20);
                } else {
                    counter.innerText = target;
                }
            };
            
            updateCounter();
        });

        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(event) {
            if (window.innerWidth <= 768) {
                if (!sidebar.contains(event.target) && !menuToggle.contains(event.target) && sidebar.classList.contains('active')) {
                    sidebar.classList.remove('active');
                }
            }
        });
    </script>
</body>
</html>