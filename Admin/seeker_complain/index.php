<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit();
}

$admin_name = $_SESSION['admin'];
require_once('../../db/dbh.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel | Job Seeker Complaints</title>
    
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
            --seeker: #00b4d8;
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
            background: var(--seeker);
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
            border-color: var(--seeker);
            box-shadow: 0 0 0 2px rgba(0, 180, 216, 0.2);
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
            position: relative;
            overflow: hidden;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        }

        .stat-card.pending {
            border-color: var(--warning);
        }

        .stat-card.total {
            border-color: var(--seeker);
        }

        .stat-card.resolved {
            border-color: var(--success);
        }

        .stat-card.new {
            border-color: #00bbf9;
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

        .stat-card .trend {
            font-size: 12px;
            color: #28a745;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .stat-card .trend.down {
            color: var(--danger);
        }

        /* Main Content Card */
        .content-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.07);
            overflow: hidden;
            margin-bottom: 30px;
            border: 1px solid rgba(0, 180, 216, 0.1);
        }

        .content-card-header {
            padding: 20px 25px;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: linear-gradient(135deg, rgba(0, 180, 216, 0.05), rgba(0, 119, 182, 0.05));
        }

        .content-card-header h3 {
            color: var(--dark);
            margin: 0;
            font-size: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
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
            background: linear-gradient(135deg, var(--seeker), #0077b6);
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
            background-color: rgba(0, 180, 216, 0.05);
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

        /* Complaint Status */
        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-pending {
            background: linear-gradient(135deg, rgba(255, 193, 7, 0.1), rgba(255, 193, 7, 0.2));
            color: #ff9800;
            border: 1px solid rgba(255, 193, 7, 0.3);
        }

        .status-resolved {
            background: linear-gradient(135deg, rgba(76, 175, 80, 0.1), rgba(76, 175, 80, 0.2));
            color: #4caf50;
            border: 1px solid rgba(76, 175, 80, 0.3);
        }

        .status-new {
            background: linear-gradient(135deg, rgba(0, 180, 216, 0.1), rgba(0, 180, 216, 0.2));
            color: var(--seeker);
            border: 1px solid rgba(0, 180, 216, 0.3);
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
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
            white-space: nowrap;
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
            background: linear-gradient(135deg, var(--seeker), #0077b6);
            color: white;
        }

        .btn-view:hover {
            background: linear-gradient(135deg, #0096c7, #023e8a);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 180, 216, 0.3);
        }

        .btn-contact {
            background: linear-gradient(135deg, #6c757d, #495057);
            color: white;
        }

        .btn-contact:hover {
            background: linear-gradient(135deg, #5a6268, #343a40);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(108, 117, 125, 0.3);
        }

        .btn-archive {
            background: linear-gradient(135deg, #dc3545, #e63946);
            color: white;
        }

        .btn-archive:hover {
            background: linear-gradient(135deg, #c82333, #d32f2f);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(220, 53, 69, 0.3);
        }

        /* User Info Card */
        .user-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.07);
            margin-bottom: 20px;
            text-align: center;
            border-top: 4px solid var(--seeker);
        }

        .user-avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            margin: 0 auto 15px;
            border: 3px solid var(--seeker);
            padding: 3px;
        }

        .user-name {
            font-size: 18px;
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 5px;
        }

        .user-role {
            color: var(--seeker);
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 15px;
            background: rgba(0, 180, 216, 0.1);
            padding: 4px 12px;
            border-radius: 20px;
            display: inline-block;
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
            color: var(--seeker);
            margin-right: 10px;
        }

        /* Complaint Card */
        .complaint-card {
            background: white;
            border-radius: 12px;
            padding: 15px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.05);
            margin-bottom: 15px;
            border-left: 4px solid var(--seeker);
            transition: all 0.3s;
        }

        .complaint-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(0,0,0,0.1);
        }

        .complaint-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }

        .complaint-title {
            font-weight: 600;
            color: var(--dark);
            font-size: 15px;
        }

        .complaint-date {
            font-size: 12px;
            color: #999;
        }

        .complaint-body {
            color: #666;
            font-size: 14px;
            line-height: 1.5;
            margin-bottom: 10px;
            max-height: 60px;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 50px 20px;
        }

        .empty-state-icon {
            font-size: 64px;
            color: rgba(0, 180, 216, 0.2);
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
            border: 4px solid rgba(0, 180, 216, 0.1);
            border-left-color: var(--seeker);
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

        /* Gradient Text */
        .gradient-text {
            background: linear-gradient(135deg, var(--seeker), #0077b6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Complaint Details Modal */
        .complaint-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 10001;
            align-items: center;
            justify-content: center;
        }

        .modal-content {
            background: white;
            border-radius: 15px;
            width: 90%;
            max-width: 600px;
            max-height: 80vh;
            overflow-y: auto;
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
        }

        .modal-header {
            padding: 20px;
            border-bottom: 1px solid #eee;
            background: linear-gradient(135deg, var(--seeker), #0077b6);
            color: white;
            border-radius: 15px 15px 0 0;
        }

        .modal-body {
            padding: 20px;
        }

        .modal-footer {
            padding: 15px 20px;
            border-top: 1px solid #eee;
            text-align: right;
        }

        /* Time Badge */
        .time-badge {
            display: inline-block;
            background: rgba(0, 0, 0, 0.05);
            color: #666;
            padding: 3px 8px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 500;
        }
    </style>
</head>
<body>
    <?php
    // Get statistics for job seeker complaints
    $total_seeker_complaints = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM seeker_complain"))['count'];
    $pending_complaints = $total_seeker_complaints; // Since we don't have status column, all are pending
    $resolved_complaints = 0; // You might want to add a status column to track this
    
    // FIXED: Removed the incorrect query for today's complaints since there's no created_at column
    // For now, we'll show 0 or use a different approach
    $today_complaints = 0;
    
    // Get seeker complaints data with seeker info
    $query = "SELECT sc.*, js.first_name, js.last_name, js.contact as seeker_contact, js.email as seeker_email 
              FROM seeker_complain sc 
              LEFT JOIN job_seeker js ON sc.seeker_id = js.job_seeker_id 
              ORDER BY sc.complain_id DESC";
    $result = mysqli_query($conn, $query);
    ?>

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
                <li><a href="../job seeker/index.php">
                    <i class="fas fa-users"></i>
                    <span>Job Seekers</span>
                </a></li>
                <li><a href="../recruiter/index.php">
                    <i class="fas fa-briefcase"></i>
                    <span>Recruiters</span>
                </a></li>
                <li><a href="#" class="active">
                    <i class="fas fa-exclamation-triangle"></i>
                    <span>Seeker Complaints</span>
                    <?php if($pending_complaints > 0): ?>
                        <span class="badge"><?php echo $pending_complaints; ?></span>
                    <?php endif; ?>
                </a></li>
                <li><a href="../recruiter_complain/index.php">
                    <i class="fas fa-flag"></i>
                    <span>Recruiter Complaints</span>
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
                <input type="text" placeholder="Search complaints or seekers..." id="searchInput">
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
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <h4>Total Complaints</h4>
                <div class="number animated-counter"><?php echo $total_seeker_complaints; ?></div>
                <div class="trend">
                    <i class="fas fa-chart-line"></i>
                    <span>All job seeker complaints</span>
                </div>
            </div>
            
            <div class="stat-card pending">
                <div class="stat-card-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <h4>Pending Review</h4>
                <div class="number animated-counter"><?php echo $pending_complaints; ?></div>
                <div class="trend">
                    <i class="fas fa-exclamation-circle"></i>
                    <span>Requires attention</span>
                </div>
            </div>
            
            <div class="stat-card resolved">
                <div class="stat-card-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h4>Resolved</h4>
                <div class="number animated-counter"><?php echo $resolved_complaints; ?></div>
                <div class="trend">
                    <i class="fas fa-thumbs-up"></i>
                    <span>Successfully handled</span>
                </div>
            </div>
            
            <div class="stat-card new">
                <div class="stat-card-icon">
                    <i class="fas fa-calendar-day"></i>
                </div>
                <h4>Recent Activity</h4>
                <div class="number animated-counter"><?php echo $total_seeker_complaints; ?></div>
                <div class="trend">
                    <i class="fas fa-bolt"></i>
                    <span>All complaints active</span>
                </div>
            </div>
        </div>

        <!-- Main Content Card -->
        <div class="content-card">
            <div class="content-card-header">
                <h3><i class="fas fa-exclamation-triangle"></i> Job Seeker Complaints & Issues</h3>
                <div class="header-actions">
                    <button class="btn btn-sm btn-action btn-view" onclick="refreshTable()">
                        <i class="fas fa-sync-alt"></i> Refresh
                    </button>
                    <button class="btn btn-sm btn-action btn-resolve" onclick="exportComplaints()">
                        <i class="fas fa-download"></i> Export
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
                                    <th>Job Seeker</th>
                                    <th>Contact Info</th>
                                    <th>Complaint Details</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($complaint = mysqli_fetch_assoc($result)): 
                                    $seeker_name = $complaint['first_name'] && $complaint['last_name'] 
                                        ? $complaint['first_name'] . ' ' . $complaint['last_name']
                                        : $complaint['user_name'];
                                    
                                    // All complaints are pending since we don't have status column
                                    $status_class = 'status-pending';
                                ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div style="width: 36px; height: 36px; border-radius: 50%; background: linear-gradient(135deg, var(--seeker), #0077b6); color: white; display: flex; align-items: center; justify-content: center; margin-right: 10px; font-weight: 600;">
                                                <?php echo strtoupper(substr($seeker_name, 0, 1)); ?>
                                            </div>
                                            <div>
                                                <strong>#<?php echo htmlspecialchars($complaint['complain_id']); ?></strong><br>
                                                <small class="time-badge">No date</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <strong><?php echo htmlspecialchars($seeker_name); ?></strong><br>
                                            <small class="text-muted">@<?php echo htmlspecialchars($complaint['user_name']); ?></small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <small><i class="fas fa-envelope"></i> <?php echo htmlspecialchars($complaint['email']); ?></small><br>
                                            <?php if($complaint['seeker_contact']): ?>
                                            <small><i class="fas fa-phone"></i> <?php echo htmlspecialchars($complaint['seeker_contact']); ?></small>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td style="max-width: 300px;">
                                        <div class="complaint-preview">
                                            <?php 
                                            $complaint_text = $complaint['complain_details'] ?? 'No details provided';
                                            $preview = strlen($complaint_text) > 100 ? substr($complaint_text, 0, 100) . '...' : $complaint_text;
                                            echo htmlspecialchars($preview);
                                            ?>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="status-badge <?php echo $status_class; ?>">
                                            <i class="fas fa-clock"></i> Pending
                                        </span>
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <button class="btn-action btn-view" onclick="viewComplaintDetails(<?php echo htmlspecialchars(json_encode($complaint)); ?>)">
                                                <i class="fas fa-eye"></i> View
                                            </button>
                                            <button class="btn-action btn-resolve" onclick="resolveComplaint(<?php echo $complaint['complain_id']; ?>)">
                                                <i class="fas fa-check"></i> Resolve
                                            </button>
                                            <button class="btn-action btn-contact" onclick="contactSeeker(<?php echo $complaint['seeker_id']; ?>)">
                                                <i class="fas fa-comment"></i> Contact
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
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <h4>No Job Seeker Complaints</h4>
                        <p>All job seeker issues have been reviewed and resolved.</p>
                        <a href="../../Admin/index.php" class="btn btn-action btn-view">
                            <i class="fas fa-home"></i> Back to Dashboard
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Bottom Section -->
        <div class="row">
            <div class="col-md-4">
                <div class="user-card">
                    <img src="../images/undraw_male_avatar_323b.svg" alt="Admin" class="user-avatar">
                    <div class="user-name">MD. Hasan Rifat</div>
                    <div class="user-role">Support Manager</div>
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
                            <i class="fas fa-headset"></i>
                            <span>Seeker Support</span>
                        </div>
                    </div>
                </div>
                
                <!-- Quick Stats -->
                <div class="complaint-card">
                    <div class="complaint-header">
                        <div class="complaint-title gradient-text">
                            <i class="fas fa-chart-pie"></i> Complaint Overview
                        </div>
                    </div>
                    <div class="complaint-body">
                        <div class="mb-2">
                            <small class="text-muted">Total Complaints: <?php echo $total_seeker_complaints; ?></small>
                        </div>
                        <div class="mb-2">
                            <small class="text-muted">Pending Resolution: <?php echo $pending_complaints; ?></small>
                        </div>
                        <div class="mb-2">
                            <small class="text-muted">Response Time: Immediate</small>
                        </div>
                    </div>
                </div>
                
                <!-- Recent Activity -->
                <div class="complaint-card">
                    <div class="complaint-header">
                        <div class="complaint-title gradient-text">
                            <i class="fas fa-history"></i> Recent Activity
                        </div>
                    </div>
                    <div class="complaint-body">
                        <small class="text-muted">Last checked: Just now</small><br>
                        <small class="text-muted">Pending: <?php echo $pending_complaints; ?> complaints</small><br>
                        <small class="text-muted">Need immediate attention</small>
                    </div>
                </div>
            </div>
            
            <div class="col-md-8">
                <div class="content-card">
                    <div class="content-card-header">
                        <h3><i class="fas fa-chart-bar"></i> Complaint Analytics</h3>
                    </div>
                    <div class="content-card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <small class="text-muted d-block mb-2">Complaint Statistics</small>
                                    <div class="d-flex align-items-center mb-2">
                                        <div style="width: 12px; height: 12px; background: var(--seeker); border-radius: 2px; margin-right: 8px;"></div>
                                        <small>Total Complaints: <?php echo $total_seeker_complaints; ?></small>
                                    </div>
                                    <div class="d-flex align-items-center mb-2">
                                        <div style="width: 12px; height: 12px; background: #ff9800; border-radius: 2px; margin-right: 8px;"></div>
                                        <small>Pending: <?php echo $pending_complaints; ?> (100%)</small>
                                    </div>
                                    <div class="d-flex align-items-center">
                                        <div style="width: 12px; height: 12px; background: #4caf50; border-radius: 2px; margin-right: 8px;"></div>
                                        <small>Resolved: <?php echo $resolved_complaints; ?> (0%)</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <small class="text-muted d-block mb-2">Quick Actions</small>
                                    <div class="d-grid gap-2">
                                        <button class="btn btn-outline-primary btn-sm" onclick="markAllAsRead()">
                                            <i class="fas fa-check-double"></i> Mark All as Read
                                        </button>
                                        <a href="../../Admin/index.php" class="btn btn-outline-secondary btn-sm">
                                            <i class="fas fa-dashboard"></i> Back to Dashboard
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="alert alert-info mt-3" style="background: rgba(0, 180, 216, 0.1); border-color: rgba(0, 180, 216, 0.3);">
                            <i class="fas fa-info-circle"></i>
                            <small>You have <strong><?php echo $pending_complaints; ?></strong> job seeker complaint(s) waiting for review. All complaints require immediate attention.</small>
                        </div>
                        
                        <div class="progress mt-3" style="height: 10px;">
                            <div class="progress-bar" style="width: 100%; background: linear-gradient(135deg, #ff9800, #ff5722);"></div>
                        </div>
                        <div class="text-center mt-1">
                            <small class="text-muted">All complaints are currently pending resolution</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Complaint Details Modal -->
    <div class="complaint-modal" id="complaintModal">
        <div class="modal-content">
            <div class="modal-header">
                <h5 id="modalTitle"><i class="fas fa-exclamation-triangle"></i> Complaint Details</h5>
                <button onclick="closeModal()" style="background: none; border: none; color: white; font-size: 20px; cursor: pointer;">×</button>
            </div>
            <div class="modal-body" id="modalBody">
                <!-- Dynamic content will be loaded here -->
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" onclick="closeModal()">Close</button>
                <button class="btn btn-success" onclick="resolveCurrentComplaint()">Mark as Resolved</button>
                <button class="btn btn-info" onclick="contactCurrentSeeker()">Contact Seeker</button>
            </div>
        </div>
    </div>

    <!-- Toast Notification -->
    <div class="toast" id="toast">
        <i class="fas fa-check-circle"></i>
        <span id="toastMessage">Action completed successfully!</span>
    </div>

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

        // View complaint details
        function viewComplaintDetails(complaint) {
            const modal = document.getElementById('complaintModal');
            const modalBody = document.getElementById('modalBody');
            
            const seekerName = complaint.first_name && complaint.last_name 
                ? complaint.first_name + ' ' + complaint.last_name
                : complaint.user_name;
            
            modalBody.innerHTML = `
                <div class="mb-4">
                    <h6>Complaint Information</h6>
                    <div class="complaint-card">
                        <div class="complaint-header">
                            <div class="complaint-title">Complaint ID: #${complaint.complain_id}</div>
                            <div class="status-badge status-pending">
                                <i class="fas fa-clock"></i> Pending
                            </div>
                        </div>
                        <div class="complaint-body">
                            <p>${complaint.complain_details || 'No details provided'}</p>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <h6>Job Seeker Details</h6>
                            <div class="user-detail-item">
                                <i class="fas fa-user"></i>
                                <span>${seekerName}</span>
                            </div>
                            <div class="user-detail-item">
                                <i class="fas fa-at"></i>
                                <span>Username: @${complaint.user_name}</span>
                            </div>
                            <div class="user-detail-item">
                                <i class="fas fa-envelope"></i>
                                <span>${complaint.email || 'N/A'}</span>
                            </div>
                            <div class="user-detail-item">
                                <i class="fas fa-phone"></i>
                                <span>${complaint.contact || complaint.seeker_contact || 'N/A'}</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <h6>Complaint Information</h6>
                            <div class="user-detail-item">
                                <i class="fas fa-id-badge"></i>
                                <span>Seeker ID: ${complaint.seeker_id}</span>
                            </div>
                            <div class="user-detail-item">
                                <i class="fas fa-calendar"></i>
                                <span>Submitted: No date available</span>
                            </div>
                            <div class="user-detail-item">
                                <i class="fas fa-tag"></i>
                                <span>Type: General Complaint</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="mb-3">
                    <h6>Admin Response</h6>
                    <textarea id="responseText" class="form-control" rows="4" placeholder="Enter your response to the job seeker here..."></textarea>
                </div>
                
                <div class="alert alert-warning">
                    <i class="fas fa-lightbulb"></i>
                    <small>Tip: Always respond professionally and offer solutions to help the job seeker.</small>
                </div>
            `;
            
            modal.style.display = 'flex';
            currentComplaintId = complaint.complain_id;
            currentSeekerId = complaint.seeker_id;
        }

        // Close modal
        function closeModal() {
            document.getElementById('complaintModal').style.display = 'none';
        }

        // Resolve complaint
        function resolveComplaint(id) {
            if (confirm('Are you sure you want to mark this complaint as resolved?')) {
                // In a real application, you would make an AJAX call here
                // For now, we'll just show a success message
                showToast('Complaint marked as resolved!', 'success');
                
                // Reload the page after a short delay
                setTimeout(() => {
                    window.location.reload();
                }, 1500);
            }
        }

        // Contact seeker
        function contactSeeker(seekerId) {
            alert(`Opening contact form for job seeker ID: ${seekerId}. This would open an email or messaging interface.`);
        }

        // Mark all as read
        function markAllAsRead() {
            if (confirm('Are you sure you want to mark all complaints as read?')) {
                showToast('All complaints marked as read!', 'success');
            }
        }

        // Resolve current complaint from modal
        function resolveCurrentComplaint() {
            const responseText = document.getElementById('responseText')?.value;
            if (responseText && confirm('Are you sure you want to mark this complaint as resolved?')) {
                // Here you would send the response to the server
                showToast('Complaint resolved with response sent to job seeker!', 'success');
                closeModal();
                
                // Reload the page after a short delay
                setTimeout(() => {
                    window.location.reload();
                }, 1500);
            } else if (!responseText) {
                alert('Please enter a response before marking as resolved.');
            }
        }

        // Contact current seeker from modal
        function contactCurrentSeeker() {
            alert(`Contacting job seeker ID: ${currentSeekerId}. This would open a communication interface.`);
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

        // Export complaints
        function exportComplaints() {
            alert('Exporting job seeker complaint data... This would generate a CSV/PDF report.');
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

        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(event) {
            if (window.innerWidth <= 768) {
                if (!sidebar.contains(event.target) && !menuToggle.contains(event.target) && sidebar.classList.contains('active')) {
                    sidebar.classList.remove('active');
                }
            }
        });

        // Close modal when clicking outside
        document.getElementById('complaintModal').addEventListener('click', function(event) {
            if (event.target === this) {
                closeModal();
            }
        });

        // Auto-focus search on page load
        window.addEventListener('load', function() {
            searchInput.focus();
        });

        // Global variables for modal
        let currentComplaintId = null;
        let currentSeekerId = null;
    </script>
</body>
</html>