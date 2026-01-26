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
    <title>Admin Panel | Job Seeker Management</title>
    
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

        .stat-card.approved {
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

        .btn-approve {
            background: linear-gradient(135deg, #28a745, #20c997);
            color: white;
        }

        .btn-approve:hover {
            background: linear-gradient(135deg, #218838, #1e9e8a);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(40, 167, 69, 0.3);
        }

        .btn-delete {
            background: linear-gradient(135deg, #dc3545, #e63946);
            color: white;
        }

        .btn-delete:hover {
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
    <?php
    // Get statistics
    $pending_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM job_seeker WHERE status = 'pending'"))['count'];
    $approved_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM job_seeker WHERE status = 'approved'"))['count'];
    $total_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM job_seeker"))['count'];
    
    // Get pending seekers data
    $query = "SELECT * FROM job_seeker WHERE status = 'pending' ORDER BY job_seeker_id DESC";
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
                <li><a href="#" class="active">
                    <i class="fas fa-users"></i>
                    <span>Job Seekers</span>
                    <?php if($pending_count > 0): ?>
                        <span class="badge"><?php echo $pending_count; ?></span>
                    <?php endif; ?>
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
                <input type="text" placeholder="Search job seekers..." id="searchInput">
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
                    <i class="fas fa-users"></i>
                </div>
                <h4>Total Seekers</h4>
                <div class="number animated-counter"><?php echo $total_count; ?></div>
            </div>
            
            <div class="stat-card approved">
                <div class="stat-card-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h4>Approved Seekers</h4>
                <div class="number animated-counter"><?php echo $approved_count; ?></div>
            </div>
            
            <div class="stat-card pending">
                <div class="stat-card-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <h4>Pending Approval</h4>
                <div class="number animated-counter"><?php echo $pending_count; ?></div>
            </div>
        </div>

        <!-- Main Content Card -->
        <div class="content-card">
            <div class="content-card-header">
                <h3><i class="fas fa-user-clock"></i> Pending Job Seeker Approvals</h3>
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
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Contact</th>
                                    <th>Address</th>
                                    <th>Gender</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($seeker = mysqli_fetch_assoc($result)): ?>
                                <tr>
                                    <td><strong>#<?php echo htmlspecialchars($seeker['job_seeker_id']); ?></strong></td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div style="width: 36px; height: 36px; border-radius: 50%; background: linear-gradient(135deg, var(--primary), var(--secondary)); color: white; display: flex; align-items: center; justify-content: center; margin-right: 10px; font-weight: 600;">
                                                <?php echo strtoupper(substr($seeker['first_name'], 0, 1)); ?>
                                            </div>
                                            <div>
                                                <strong><?php echo htmlspecialchars($seeker['first_name'] . ' ' . $seeker['last_name']); ?></strong><br>
                                                <small class="text-muted">@<?php echo htmlspecialchars($seeker['user_name']); ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td><?php echo htmlspecialchars($seeker['email']); ?></td>
                                    <td><?php echo htmlspecialchars($seeker['contact']); ?></td>
                                    <td><?php echo htmlspecialchars($seeker['address']); ?></td>
                                    <td>
                                        <span class="badge" style="background: <?php echo $seeker['gender'] == 'male' ? '#4361ee' : '#f72585'; ?>">
                                            <?php echo ucfirst($seeker['gender']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <a href="approve.php?id=<?php echo $seeker['job_seeker_id']; ?>" 
                                               class="btn-action btn-approve" 
                                               onclick="return confirmAction('approve', '<?php echo addslashes($seeker['first_name'] . ' ' . $seeker['last_name']); ?>')">
                                                <i class="fas fa-check"></i> Approve
                                            </a>
                                            <a href="delete.php?id=<?php echo $seeker['job_seeker_id']; ?>" 
                                               class="btn-action btn-delete"
                                               onclick="return confirmAction('reject', '<?php echo addslashes($seeker['first_name'] . ' ' . $seeker['last_name']); ?>')">
                                                <i class="fas fa-times"></i> Reject
                                            </a>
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
                        <h4>No Pending Approvals</h4>
                        <p>All job seekers have been reviewed and processed.</p>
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
                    </div>
                </div>
            </div>
            
            <div class="col-md-8">
                <div class="content-card">
                    <div class="content-card-header">
                        <h3><i class="fas fa-chart-line"></i> Quick Stats</h3>
                    </div>
                    <div class="content-card-body">
                        <div class="row">
                            <div class="col-6">
                                <div class="mb-3">
                                    <small class="text-muted">Approval Rate</small>
                                    <div class="progress" style="height: 8px;">
                                        <div class="progress-bar bg-success" style="width: <?php echo $total_count > 0 ? ($approved_count / $total_count * 100) : 0; ?>%"></div>
                                    </div>
                                    <div class="d-flex justify-content-between mt-1">
                                        <small><?php echo $total_count > 0 ? round($approved_count / $total_count * 100, 1) : 0; ?>%</small>
                                        <small><?php echo $approved_count; ?>/<?php echo $total_count; ?></small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="mb-3">
                                    <small class="text-muted">Pending Rate</small>
                                    <div class="progress" style="height: 8px;">
                                        <div class="progress-bar bg-warning" style="width: <?php echo $total_count > 0 ? ($pending_count / $total_count * 100) : 0; ?>%"></div>
                                    </div>
                                    <div class="d-flex justify-content-between mt-1">
                                        <small><?php echo $total_count > 0 ? round($pending_count / $total_count * 100, 1) : 0; ?>%</small>
                                        <small><?php echo $pending_count; ?>/<?php echo $total_count; ?></small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="text-center mt-3">
                            <a href="index.php?view=all" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-list"></i> View All Seekers
                            </a>
                        </div>
                    </div>
                </div>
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

        // Confirmation for actions
        function confirmAction(action, name) {
            const messages = {
                'approve': `Are you sure you want to approve "${name}"?`,
                'reject': `Are you sure you want to reject "${name}"? This action cannot be undone.`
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
        if (urlParams.has('approved')) {
            showToast('Job seeker approved successfully!');
        }
        if (urlParams.has('rejected')) {
            showToast('Job seeker rejected successfully!');
        }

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