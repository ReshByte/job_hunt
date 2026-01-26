<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit();
}

$admin_name = $_SESSION['admin'];
require_once('../../db/dbh.php');

// Get statistics
$total_complaints = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM recruiter_complain"))['count'];
$resolved_complaints = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM recruiter_complain WHERE status = 'resolved'"))['count'];
$pending_complaints = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM recruiter_complain WHERE status = 'pending'"))['count'];

// Get recruiter complaints data
$query = "SELECT rc.*, jr.company_name FROM recruiter_complain rc 
          LEFT JOIN job_recruiter jr ON rc.recruiter_id = jr.recruiter_id 
          ORDER BY rc.complain_id DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel | Recruiter Complaints</title>
    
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
            border-left: 4px solid var(--warning);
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

        .stat-card.resolved {
            border-color: var(--success);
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

        .btn-resolve {
            background: linear-gradient(135deg, #28a745, #20c997);
            color: white;
        }

        .btn-resolve:hover {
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

        /* User Info Card */
        .user-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.07);
            margin-bottom: 20px;
            text-align: center;
        }

        .user-avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            margin: 0 auto 15px;
            border: 3px solid var(--primary);
            padding: 3px;
        }

        .user-name {
            font-size: 18px;
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 5px;
        }

        .user-role {
            color: #666;
            font-size: 14px;
            margin-bottom: 15px;
        }

        .user-details {
            text-align: left;
        }

        .user-detail-item {
            display: flex;
            align-items: center;
            margin-bottom: 8px;
            color: #555;
            font-size: 14px;
        }

        .user-detail-item i {
            width: 20px;
            color: var(--primary);
            margin-right: 10px;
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

        /* Loading Animation */
        .loading {
            opacity: 0.6;
            pointer-events: none;
        }

        .spinner {
            width: 40px;
            height: 40px;
            border: 4px solid rgba(67, 97, 238, 0.1);
            border-left-color: var(--primary);
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: 20px auto;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Toast Notification */
        .toast {
            position: fixed;
            top: 20px;
            right: 20px;
            background: var(--success);
            color: white;
            padding: 15px 25px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            display: flex;
            align-items: center;
            gap: 10px;
            z-index: 10000;
            transform: translateX(150%);
            transition: transform 0.3s;
        }

        .toast.show {
            transform: translateX(0);
        }

        .toast i {
            font-size: 20px;
        }

        /* Mobile Menu Toggle */
        .menu-toggle {
            display: none;
            font-size: 24px;
            cursor: pointer;
            color: var(--dark);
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

        .status-resolved {
            background: rgba(76, 201, 240, 0.1);
            color: var(--success);
        }

        /* Complain Details Modal */
        .complain-details {
            max-height: 150px;
            overflow-y: auto;
            padding: 10px;
            background: #f8f9fa;
            border-radius: 8px;
            border: 1px solid #eee;
            font-size: 14px;
            line-height: 1.5;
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

        /* Modal Styles */
        .modal-content {
            border-radius: 15px;
            border: none;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .modal-header {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            border-radius: 15px 15px 0 0;
            border: none;
        }

        .modal-header .btn-close {
            filter: brightness(0) invert(1);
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
                <li><a href="#" class="active">
                    <i class="fas fa-flag"></i>
                    <span>Recruiter Complaints</span>
                    <?php if($pending_complaints > 0): ?>
                        <span class="badge"><?php echo $pending_complaints; ?></span>
                    <?php endif; ?>
                </a></li>
                <li><a href="../../Admin/skill_test/index.php">
                    <i class="fas fa-chart-bar"></i>
                    <span>Skill Tests</span>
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
                <input type="text" placeholder="Search complaints..." id="searchInput">
                <i class="fas fa-search"></i>
            </div>
            
            <div class="user-info">
                <div class="notification">
                    <i class="fas fa-bell"></i>
                    <?php if($pending_complaints > 0): ?>
                        <span class="notification-count"><?php echo $pending_complaints; ?></span>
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
                    <i class="fas fa-flag"></i>
                </div>
                <h4>Total Complaints</h4>
                <div class="number animated-counter"><?php echo $total_complaints; ?></div>
            </div>
            
            <div class="stat-card resolved">
                <div class="stat-card-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h4>Resolved Complaints</h4>
                <div class="number animated-counter"><?php echo $resolved_complaints; ?></div>
            </div>
            
            <div class="stat-card pending">
                <div class="stat-card-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <h4>Pending Complaints</h4>
                <div class="number animated-counter"><?php echo $pending_complaints; ?></div>
            </div>
        </div>

        <!-- Main Content Card -->
        <div class="content-card">
            <div class="content-card-header">
                <h3><i class="fas fa-flag"></i> Recruiter Complaints Management</h3>
                <div class="header-actions">
                    <button class="btn btn-sm btn-primary" onclick="refreshTable()">
                        <i class="fas fa-sync-alt"></i> Refresh
                    </button>
                </div>
            </div>
            
            <div class="content-card-body">
                <?php if(mysqli_num_rows($result) > 0): ?>
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Recruiter</th>
                                    <th>Company</th>
                                    <th>Email</th>
                                    <th>Complaint Details</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($complain = mysqli_fetch_assoc($result)): 
                                    $status = isset($complain['status']) ? $complain['status'] : 'pending';
                                    $date = isset($complain['created_at']) ? date('M d, Y', strtotime($complain['created_at'])) : 'N/A';
                                ?>
                                <tr>
                                    <td><strong>#<?php echo htmlspecialchars($complain['complain_id']); ?></strong></td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div style="width: 36px; height: 36px; border-radius: 50%; background: linear-gradient(135deg, #f72585, #3a0ca3); color: white; display: flex; align-items: center; justify-content: center; margin-right: 10px; font-weight: 600;">
                                                <?php echo strtoupper(substr($complain['user_name'], 0, 1)); ?>
                                            </div>
                                            <div>
                                                <strong><?php echo htmlspecialchars($complain['user_name']); ?></strong><br>
                                                <small class="text-muted">ID: <?php echo htmlspecialchars($complain['recruiter_id']); ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <strong><?php echo htmlspecialchars($complain['company_name'] ?? 'N/A'); ?></strong>
                                    </td>
                                    <td><?php echo htmlspecialchars($complain['email']); ?></td>
                                    <td>
                                        <div class="complain-details">
                                            <?php echo htmlspecialchars(substr($complain['complain_details'], 0, 100)); ?>
                                            <?php if(strlen($complain['complain_details']) > 100): ?>
                                                ... <a href="#" onclick="showComplainDetails('<?php echo addslashes($complain['complain_details']); ?>', '<?php echo htmlspecialchars($complain['user_name']); ?>')">Read more</a>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="status-badge <?php echo $status == 'resolved' ? 'status-resolved' : 'status-pending'; ?>">
                                            <i class="fas <?php echo $status == 'resolved' ? 'fa-check' : 'fa-clock'; ?>"></i>
                                            <?php echo ucfirst($status); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <small class="text-muted"><?php echo $date; ?></small>
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <?php if($status == 'pending'): ?>
                                                <a href="resolve.php?id=<?php echo $complain['complain_id']; ?>" 
                                                   class="btn-action btn-resolve" 
                                                   onclick="return confirmAction('resolve', '<?php echo addslashes($complain['user_name']); ?>')">
                                                    <i class="fas fa-check"></i> Resolve
                                                </a>
                                            <?php endif; ?>
                                            <button class="btn-action btn-view" 
                                                    onclick="showComplainDetails('<?php echo addslashes($complain['complain_details']); ?>', '<?php echo htmlspecialchars($complain['user_name']); ?>', '<?php echo htmlspecialchars($complain['email']); ?>', '<?php echo htmlspecialchars($complain['company_name'] ?? 'N/A'); ?>')">
                                                <i class="fas fa-eye"></i> View
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <div class="empty-state-icon">
                            <i class="fas fa-flag"></i>
                        </div>
                        <h4>No Complaints Found</h4>
                        <p>There are no recruiter complaints to display.</p>
                        <a href="../../Admin/index.php" class="btn btn-primary">
                            <i class="fas fa-home"></i> Back to Dashboard
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="row">
            <div class="col-md-4">
                <div class="user-card">
                    <img src="../images/undraw_male_avatar_323b.svg" alt="Admin" class="user-avatar">
                    <div class="user-name">MD. Hasan Rifat</div>
                    <div class="user-role">Super Admin</div>
                    <div class="user-details">
                        <div class="user-detail-item">
                            <i class="fas fa-envelope"></i>
                            <span>contact@hasan.com</span>
                        </div>
                        <div class="user-detail-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <span>Dhaka, Bangladesh</span>
                        </div>
                        <div class="user-detail-item">
                            <i class="fas fa-phone"></i>
                            <span>+880 1234 567890</span>
                        </div>
                        <div class="user-detail-item">
                            <i class="fas fa-calendar"></i>
                            <span>Joined: Jan 2024</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-8">
                <div class="content-card">
                    <div class="content-card-header">
                        <h3><i class="fas fa-chart-pie"></i> Complaint Statistics</h3>
                    </div>
                    <div class="content-card-body">
                        <div class="row">
                            <div class="col-6">
                                <div class="mb-3">
                                    <small class="text-muted">Resolution Rate</small>
                                    <div class="progress" style="height: 8px;">
                                        <div class="progress-bar bg-success" style="width: <?php echo $total_complaints > 0 ? ($resolved_complaints / $total_complaints * 100) : 0; ?>%"></div>
                                    </div>
                                    <div class="d-flex justify-content-between mt-1">
                                        <small><?php echo $total_complaints > 0 ? round($resolved_complaints / $total_complaints * 100, 1) : 0; ?>%</small>
                                        <small><?php echo $resolved_complaints; ?>/<?php echo $total_complaints; ?></small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="mb-3">
                                    <small class="text-muted">Pending Rate</small>
                                    <div class="progress" style="height: 8px;">
                                        <div class="progress-bar bg-warning" style="width: <?php echo $total_complaints > 0 ? ($pending_complaints / $total_complaints * 100) : 0; ?>%"></div>
                                    </div>
                                    <div class="d-flex justify-content-between mt-1">
                                        <small><?php echo $total_complaints > 0 ? round($pending_complaints / $total_complaints * 100, 1) : 0; ?>%</small>
                                        <small><?php echo $pending_complaints; ?>/<?php echo $total_complaints; ?></small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="text-center mt-3">
                            <button class="btn btn-outline-primary btn-sm" onclick="exportToCSV()">
                                <i class="fas fa-download"></i> Export CSV
                            </button>
                            <button class="btn btn-outline-success btn-sm" data-bs-toggle="modal" data-bs-target="#statsModal">
                                <i class="fas fa-chart-bar"></i> View Detailed Stats
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Complain Details Modal -->
    <div class="modal fade" id="complainModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="complainModalLabel">Complaint Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Recruiter Name:</strong>
                            <p id="modalRecruiterName" class="text-muted"></p>
                        </div>
                        <div class="col-md-6">
                            <strong>Email:</strong>
                            <p id="modalEmail" class="text-muted"></p>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Company:</strong>
                            <p id="modalCompany" class="text-muted"></p>
                        </div>
                        <div class="col-md-6">
                            <strong>Status:</strong>
                            <p id="modalStatus" class="text-muted"></p>
                        </div>
                    </div>
                    <div class="mb-3">
                        <strong>Complaint Details:</strong>
                        <div class="complain-details mt-2" id="modalComplainDetails" style="max-height: 300px;"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" onclick="markAsResolved()">
                        <i class="fas fa-check"></i> Mark as Resolved
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Toast Notification -->
    <div class="toast" id="toast">
        <i class="fas fa-check-circle"></i>
        <span id="toastMessage">Action completed successfully!</span>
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
        searchInput.addEventListener('keyup', function() {
            const searchTerm = this.value.toLowerCase();
            const rows = document.querySelectorAll('.data-table tbody tr');
            
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchTerm) ? '' : 'none';
            });
        });

        // Confirmation for actions
        function confirmAction(action, name) {
            const messages = {
                'resolve': `Are you sure you want to mark "${name}"'s complaint as resolved?`,
                'delete': `Are you sure you want to delete "${name}"'s complaint? This action cannot be undone.`
            };
            
            return confirm(messages[action]);
        }

        // Refresh table
        function refreshTable() {
            const tableBody = document.querySelector('.data-table tbody');
            const spinner = document.createElement('div');
            spinner.className = 'spinner';
            tableBody.parentElement.appendChild(spinner);
            
            setTimeout(() => {
                window.location.reload();
            }, 1000);
        }

        // Show complain details in modal
        let currentComplainId = null;
        
        function showComplainDetails(details, recruiterName, email = '', company = '') {
            document.getElementById('modalRecruiterName').textContent = recruiterName;
            document.getElementById('modalEmail').textContent = email || 'N/A';
            document.getElementById('modalCompany').textContent = company || 'N/A';
            document.getElementById('modalComplainDetails').textContent = details;
            
            const modal = new bootstrap.Modal(document.getElementById('complainModal'));
            modal.show();
        }

        // Mark as resolved
        function markAsResolved() {
            if (currentComplainId) {
                // Implement API call to mark as resolved
                showToast('Complaint marked as resolved!', 'success');
                const modal = bootstrap.Modal.getInstance(document.getElementById('complainModal'));
                modal.hide();
                setTimeout(() => {
                    window.location.reload();
                }, 1500);
            }
        }

        // Show toast notification
        function showToast(message, type = 'success') {
            const toast = document.getElementById('toast');
            const toastMessage = document.getElementById('toastMessage');
            
            toastMessage.textContent = message;
            toast.style.background = type === 'success' ? '#28a745' : '#dc3545';
            
            toast.classList.add('show');
            setTimeout(() => {
                toast.classList.remove('show');
            }, 3000);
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

        // Check URL for success messages
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.has('resolved')) {
            showToast('Complaint resolved successfully!');
        }
        if (urlParams.has('error')) {
            showToast('An error occurred. Please try again.', 'error');
        }

        // Export to CSV
        function exportToCSV() {
            // Implement CSV export functionality
            showToast('Export feature coming soon!', 'info');
        }

        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(event) {
            if (window.innerWidth <= 768) {
                if (!sidebar.contains(event.target) && !menuToggle.contains(event.target) && sidebar.classList.contains('active')) {
                    sidebar.classList.remove('active');
                }
            }
        });

        // Initialize tooltips
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    </script>
</body>
</html>