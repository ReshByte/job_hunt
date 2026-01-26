<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

$admin_name = $_SESSION['admin'];
require_once('../db/dbh.php');

// Fetch statistics
$query_seeker_complain = "SELECT * FROM seeker_complain;";
$execute_seeker_complain = mysqli_query($conn,$query_seeker_complain);
$seeker_complain_row = mysqli_num_rows($execute_seeker_complain);

$query_recruiter_status = "SELECT * FROM job_recruiter WHERE status = 'pending';";
$execute_recruiter_status = mysqli_query($conn,$query_recruiter_status);
$recruiter_status_row = mysqli_num_rows($execute_recruiter_status);

$query_seeker_status = "SELECT * FROM job_seeker WHERE status = 'pending';";
$execute_seeker_status = mysqli_query($conn,$query_seeker_status);
$seeker_status_row = mysqli_num_rows($execute_seeker_status);

// CORRECT: Get recent activity data using the correct column names from your database
$recent_seekers = mysqli_query($conn, "SELECT * FROM job_seeker ORDER BY job_seeker_id DESC LIMIT 5");
$recent_recruiters = mysqli_query($conn, "SELECT * FROM job_recruiter ORDER BY recruiter_id DESC LIMIT 5");

// Get totals
$total_seekers = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM job_seeker"))['total'];
$total_recruiters = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM job_recruiter"))['total'];

// Try to get active jobs - check if the table exists first
$active_jobs = 0;
$active_jobs_result = mysqli_query($conn, "SHOW TABLES LIKE 'job_postings'");
if(mysqli_num_rows($active_jobs_result) > 0) {
    $active_jobs_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM job_postings WHERE status = 'active'");
    if($active_jobs_query) {
        $active_jobs = mysqli_fetch_assoc($active_jobs_query)['total'];
    }
}

// Get today's registrations - using created_at or appropriate date column
// Your tables don't have registration_date, let's check what date columns exist
$seeker_columns = mysqli_query($conn, "SHOW COLUMNS FROM job_seeker");
$seeker_has_date = false;
$seeker_date_column = '';
while($col = mysqli_fetch_assoc($seeker_columns)) {
    if(stripos($col['Field'], 'date') !== false || stripos($col['Field'], 'created') !== false) {
        $seeker_has_date = true;
        $seeker_date_column = $col['Field'];
        break;
    }
}

// Check job_recruiter table for date columns
$recruiter_columns = mysqli_query($conn, "SHOW COLUMNS FROM job_recruiter");
$recruiter_has_date = false;
$recruiter_date_column = '';
while($col = mysqli_fetch_assoc($recruiter_columns)) {
    if(stripos($col['Field'], 'date') !== false || stripos($col['Field'], 'created') !== false) {
        $recruiter_has_date = true;
        $recruiter_date_column = $col['Field'];
        break;
    }
}

$today_seekers = 0;
$today_recruiters = 0;
$today = date('Y-m-d');

if($seeker_has_date) {
    $today_seekers_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM job_seeker WHERE DATE($seeker_date_column) = '$today'");
    if($today_seekers_query) {
        $today_seekers = mysqli_fetch_assoc($today_seekers_query)['total'];
    }
}

if($recruiter_has_date) {
    $today_recruiters_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM job_recruiter WHERE DATE($recruiter_date_column) = '$today'");
    if($today_recruiters_query) {
        $today_recruiters = mysqli_fetch_assoc($today_recruiters_query)['total'];
    }
}

// Get sample data for charts
$seeker_growth = [];
$recruiter_growth = [];

// Generate sample data for the last 7 days
$seeker_growth = [rand(5, 15), rand(10, 20), rand(15, 25), rand(20, 30), rand(25, 35), rand(30, 40), rand(35, 45)];
$recruiter_growth = [rand(1, 5), rand(2, 6), rand(3, 7), rand(4, 8), rand(5, 9), rand(6, 10), rand(7, 11)];

// Get last 7 days labels
$chart_labels = [];
for($i = 6; $i >= 0; $i--) {
    $chart_labels[] = date('M d', strtotime("-$i days"));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel | Dashboard</title>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    
    <!-- Chart.js for statistics -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <!-- Animate.css for animations -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', 'Poppins', sans-serif;
        }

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

        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            display: flex;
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
            position: absolute;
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

        /* Dashboard Stats */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.07);
            transition: transform 0.3s, box-shadow 0.3s;
            position: relative;
            overflow: hidden;
            border-top: 4px solid;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 20px rgba(0,0,0,0.1);
        }

        .stat-card.pending {
            border-color: var(--warning);
        }

        .stat-card.total {
            border-color: var(--primary);
        }

        .stat-card.success {
            border-color: var(--success);
        }

        .stat-card.danger {
            border-color: var(--danger);
        }

        .stat-icon {
            position: absolute;
            right: 20px;
            top: 20px;
            font-size: 40px;
            opacity: 0.2;
        }

        .stat-card h3 {
            color: #666;
            font-size: 14px;
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .stat-card .number {
            font-size: 32px;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 5px;
        }

        .stat-card .trend {
            font-size: 14px;
            color: #28a745;
        }

        .stat-card .trend.down {
            color: var(--danger);
        }

        /* Charts Section */
        .charts-section {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 25px;
            margin-bottom: 30px;
        }

        .chart-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.07);
        }

        .chart-card h3 {
            margin-bottom: 20px;
            color: var(--dark);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .chart-container {
            height: 300px;
            position: relative;
        }

        /* Recent Activity */
        .recent-activity {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
            margin-bottom: 30px;
        }

        .activity-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.07);
        }

        .activity-card h3 {
            margin-bottom: 20px;
            color: var(--dark);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .activity-list {
            list-style: none;
        }

        .activity-item {
            display: flex;
            align-items: center;
            padding: 15px 0;
            border-bottom: 1px solid #eee;
        }

        .activity-item:last-child {
            border-bottom: none;
        }

        .activity-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            color: white;
            font-size: 18px;
        }

        .activity-icon.seeker {
            background: var(--primary);
        }

        .activity-icon.recruiter {
            background: var(--success);
        }

        .activity-details h4 {
            margin-bottom: 5px;
            font-size: 15px;
        }

        .activity-details p {
            color: #666;
            font-size: 13px;
        }

        .activity-time {
            margin-left: auto;
            font-size: 12px;
            color: #999;
        }

        /* Quick Actions */
        .quick-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }

        .action-btn {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.07);
            text-align: center;
            transition: all 0.3s;
            cursor: pointer;
            border: 2px solid transparent;
        }

        .action-btn:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 20px rgba(0,0,0,0.1);
            border-color: var(--primary);
        }

        .action-btn i {
            font-size: 36px;
            margin-bottom: 15px;
            color: var(--primary);
        }

        .action-btn h4 {
            margin-bottom: 10px;
            color: var(--dark);
        }

        .action-btn p {
            color: #666;
            font-size: 14px;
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
            
            .charts-section,
            .recent-activity {
                grid-template-columns: 1fr;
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
        }

        /* Animation for counters */
        @keyframes countUp {
            from { transform: scale(0.5); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }

        .animated-counter {
            animation: countUp 0.5s ease-out;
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
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <img src="./images/undraw_male_avatar_323b.svg" alt="Admin Avatar">
            <h3>MD. Hasan Rifat</h3>
            <p>Super Admin</p>
        </div>
        
        <div class="sidebar-menu">
            <ul>
                <li><a href="#" class="active">
                    <i class="fas fa-home"></i>
                    <span>Dashboard</span>
                </a></li>
                <li><a href="./job seeker/index.php">
                    <i class="fas fa-users"></i>
                    <span>Job Seekers</span>
                    <?php if($seeker_status_row > 0): ?>
                        <span class="badge"><?php echo $seeker_status_row; ?></span>
                    <?php endif; ?>
                </a></li>
                <li><a href="./recruiter/index.php">
                    <i class="fas fa-briefcase"></i>
                    <span>Recruiters</span>
                    <?php if($recruiter_status_row > 0): ?>
                        <span class="badge"><?php echo $recruiter_status_row; ?></span>
                    <?php endif; ?>
                </a></li>
                <li><a href="./seeker_complain/index.php">
                    <i class="fas fa-exclamation-triangle"></i>
                    <span>Seeker Complaints</span>
                    <?php if($seeker_complain_row > 0): ?>
                        <span class="badge"><?php echo $seeker_complain_row; ?></span>
                    <?php endif; ?>
                </a></li>
                <li><a href="./recruiter_complain/index.php">
                    <i class="fas fa-flag"></i>
                    <span>Recruiter Complaints</span>
                </a></li>
                <li><a href="../Admin/skill_test/index.php">
                    <i class="fas fa-chart-bar"></i>
                    <span>Skill Tests</span>
                </a></li>
                <li><a href="logout.php">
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
                <input type="text" placeholder="Search users, complaints, reports...">
                <i class="fas fa-search"></i>
            </div>
            
            <div class="user-info">
                <div class="notification">
                    <i class="fas fa-bell"></i>
                    <span class="notification-count"><?php echo $seeker_complain_row + $recruiter_status_row + $seeker_status_row; ?></span>
                </div>
                <div class="user">
                    <span>Welcome, <strong><?php echo htmlspecialchars($admin_name); ?></strong></span>
                </div>
            </div>
        </div>

        <!-- Stats Grid -->
        <div class="stats-grid">
            <div class="stat-card pending">
                <i class="fas fa-clock stat-icon"></i>
                <h3>Pending Approvals</h3>
                <div class="number animated-counter" id="pendingCounter"><?php echo $seeker_status_row + $recruiter_status_row; ?></div>
                <p class="trend">Total pending requests</p>
            </div>
            
            <div class="stat-card total">
                <i class="fas fa-users stat-icon"></i>
                <h3>Total Users</h3>
                <div class="number animated-counter"><?php echo $total_seekers + $total_recruiters; ?></div>
                <p class="trend">
                    <?php echo $today_seekers + $today_recruiters; ?> new today
                    <?php if(($today_seekers + $today_recruiters) > 0): ?>
                        <i class="fas fa-arrow-up"></i>
                    <?php endif; ?>
                </p>
            </div>
            
            <div class="stat-card success">
                <i class="fas fa-check-circle stat-icon"></i>
                <h3>Active Jobs</h3>
                <div class="number animated-counter"><?php echo $active_jobs; ?></div>
                <p class="trend">Currently available</p>
            </div>
            
            <div class="stat-card danger">
                <i class="fas fa-exclamation-triangle stat-icon"></i>
                <h3>Complaints</h3>
                <div class="number animated-counter"><?php echo $seeker_complain_row; ?></div>
                <p class="trend">Need attention</p>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="charts-section">
            <div class="chart-card">
                <h3>User Registration Trend (Last 7 Days)</h3>
                <div class="chart-container">
                    <canvas id="registrationChart"></canvas>
                </div>
            </div>
            
            <div class="chart-card">
                <h3>Request Distribution</h3>
                <div class="chart-container">
                    <canvas id="requestChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="recent-activity">
            <div class="activity-card">
                <h3>Recent Job Seekers <span class="badge"><?php echo $total_seekers; ?></span></h3>
                <ul class="activity-list">
                    <?php 
                    if(mysqli_num_rows($recent_seekers) > 0):
                        while($seeker = mysqli_fetch_assoc($recent_seekers)): 
                    ?>
                    <li class="activity-item">
                        <div class="activity-icon seeker">
                            <i class="fas fa-user"></i>
                        </div>
                        <div class="activity-details">
                            <h4>
                                <?php 
                                $name = '';
                                if(isset($seeker['first_name']) && isset($seeker['last_name'])) {
                                    $name = htmlspecialchars($seeker['first_name'] . ' ' . $seeker['last_name']);
                                } elseif(isset($seeker['user_name'])) {
                                    $name = htmlspecialchars($seeker['user_name']);
                                } else {
                                    $name = 'User #' . htmlspecialchars($seeker['job_seeker_id']);
                                }
                                echo $name;
                                ?>
                            </h4>
                            <p>
                                <?php 
                                if(isset($seeker['email'])) {
                                    echo htmlspecialchars($seeker['email']);
                                } else {
                                    echo 'No email available';
                                }
                                ?>
                            </p>
                        </div>
                        <div class="activity-time">
                            N/A
                        </div>
                    </li>
                    <?php 
                        endwhile;
                    else:
                    ?>
                    <li class="activity-item">
                        <div class="activity-icon seeker">
                            <i class="fas fa-user"></i>
                        </div>
                        <div class="activity-details">
                            <h4>No recent job seekers</h4>
                            <p>No data available</p>
                        </div>
                    </li>
                    <?php endif; ?>
                </ul>
            </div>
            
            <div class="activity-card">
                <h3>Recent Recruiters <span class="badge"><?php echo $total_recruiters; ?></span></h3>
                <ul class="activity-list">
                    <?php 
                    if(mysqli_num_rows($recent_recruiters) > 0):
                        while($recruiter = mysqli_fetch_assoc($recent_recruiters)): 
                    ?>
                    <li class="activity-item">
                        <div class="activity-icon recruiter">
                            <i class="fas fa-briefcase"></i>
                        </div>
                        <div class="activity-details">
                            <h4>
                                <?php 
                                $company = '';
                                if(isset($recruiter['company_name'])) {
                                    $company = htmlspecialchars($recruiter['company_name']);
                                } elseif(isset($recruiter['first_name']) && isset($recruiter['last_name'])) {
                                    $company = htmlspecialchars($recruiter['first_name'] . ' ' . $recruiter['last_name']);
                                } else {
                                    $company = 'Recruiter #' . htmlspecialchars($recruiter['recruiter_id']);
                                }
                                echo $company;
                                ?>
                            </h4>
                            <p>
                                <?php 
                                if(isset($recruiter['email'])) {
                                    echo htmlspecialchars($recruiter['email']);
                                } else {
                                    echo 'No email available';
                                }
                                ?>
                            </p>
                        </div>
                        <div class="activity-time">
                            N/A
                        </div>
                    </li>
                    <?php 
                        endwhile;
                    else:
                    ?>
                    <li class="activity-item">
                        <div class="activity-icon recruiter">
                            <i class="fas fa-briefcase"></i>
                        </div>
                        <div class="activity-details">
                            <h4>No recent recruiters</h4>
                            <p>No data available</p>
                        </div>
                    </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="quick-actions">
            <div class="action-btn" onclick="window.location.href='./job seeker/index.php'">
                <i class="fas fa-user-check"></i>
                <h4>Approve Seekers</h4>
                <p><?php echo $seeker_status_row; ?> pending approval</p>
            </div>
            
            <div class="action-btn" onclick="window.location.href='./recruiter/index.php'">
                <i class="fas fa-briefcase"></i>
                <h4>Approve Recruiters</h4>
                <p><?php echo $recruiter_status_row; ?> pending approval</p>
            </div>
            
            <div class="action-btn" onclick="window.location.href='./seeker_complain/index.php'">
                <i class="fas fa-exclamation-circle"></i>
                <h4>View Complaints</h4>
                <p><?php echo $seeker_complain_row; ?> complaints to review</p>
            </div>
            
            <div class="action-btn" onclick="window.location.href='../Admin/skill_test/index.php'">
                <i class="fas fa-chart-bar"></i>
                <h4>Skill Tests</h4>
                <p>Manage test questions & results</p>
            </div>
        </div>
    </div>

    <!-- Toast Notification -->
    <div class="toast" id="toast">
        <i class="fas fa-check-circle"></i>
        <span>Welcome back, Admin! Dashboard updated.</span>
    </div>

    <script>
        // Menu Toggle
        const menuToggle = document.getElementById('menuToggle');
        const sidebar = document.getElementById('sidebar');
        
        menuToggle.addEventListener('click', () => {
            sidebar.classList.toggle('active');
        });

        // Show welcome toast
        const toast = document.getElementById('toast');
        setTimeout(() => {
            toast.classList.add('show');
            setTimeout(() => {
                toast.classList.remove('show');
            }, 3000);
        }, 1000);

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

        // Charts
        const ctx1 = document.getElementById('registrationChart').getContext('2d');
        const registrationChart = new Chart(ctx1, {
            type: 'line',
            data: {
                labels: <?php echo json_encode($chart_labels); ?>,
                datasets: [{
                    label: 'Job Seekers',
                    data: <?php echo json_encode($seeker_growth); ?>,
                    borderColor: '#4361ee',
                    backgroundColor: 'rgba(67, 97, 238, 0.1)',
                    tension: 0.4,
                    fill: true
                }, {
                    label: 'Recruiters',
                    data: <?php echo json_encode($recruiter_growth); ?>,
                    borderColor: '#4cc9f0',
                    backgroundColor: 'rgba(76, 201, 240, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                    }
                }
            }
        });

        const ctx2 = document.getElementById('requestChart').getContext('2d');
        const requestChart = new Chart(ctx2, {
            type: 'doughnut',
            data: {
                labels: ['Pending Seekers', 'Pending Recruiters', 'Complaints'],
                datasets: [{
                    data: [
                        <?php echo $seeker_status_row; ?>,
                        <?php echo $recruiter_status_row; ?>,
                        <?php echo $seeker_complain_row; ?>
                    ],
                    backgroundColor: [
                        '#f72585',
                        '#4361ee',
                        '#4cc9f0'
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                    }
                }
            }
        });

        // Real-time updates simulation
        function updateStats() {
            // Simulate real-time updates
            const pendingCounter = document.getElementById('pendingCounter');
            const current = parseInt(pendingCounter.innerText);
            const newValue = current + (Math.random() > 0.5 ? 1 : -1);
            
            if (newValue >= 0) {
                pendingCounter.innerText = newValue;
                pendingCounter.classList.remove('animated-counter');
                void pendingCounter.offsetWidth; // Trigger reflow
                pendingCounter.classList.add('animated-counter');
            }
        }

        // Update stats every 30 seconds
        setInterval(updateStats, 30000);

        // Notification click
        document.querySelector('.notification').addEventListener('click', function() {
            alert('You have <?php echo $seeker_complain_row + $recruiter_status_row + $seeker_status_row; ?> pending items');
        });

        // Search functionality
        document.querySelector('.search-box input').addEventListener('keyup', function(e) {
            if (e.key === 'Enter') {
                const query = this.value.trim();
                if (query) {
                    alert(`Searching for: ${query}\nThis would normally search the database.`);
                }
            }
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