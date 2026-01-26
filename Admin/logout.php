<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

$admin_name = $_SESSION['admin'];

// Handle logout action
if (isset($_GET['confirm']) && $_GET['confirm'] == 'yes') {
    // Destroy all session data
    session_unset();
    session_destroy();
    
    // Redirect to login page
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Logout | Admin Panel</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    
    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', 'Poppins', sans-serif;
        }
        
        body {
            height: 100vh;
            background: linear-gradient(135deg, #1a2a6c, #2c8ef4, #38d39f);
            background-size: 400% 400%;
            animation: gradientBG 15s ease infinite;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
            position: relative;
        }
        
        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        
        /* Floating elements in background */
        .floating-elements {
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            overflow: hidden;
            z-index: 0;
        }
        
        .floating-elements div {
            position: absolute;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            animation: float 15s infinite linear;
        }
        
        .floating-elements div:nth-child(1) {
            width: 80px;
            height: 80px;
            top: 10%;
            left: 20%;
            animation-delay: 0s;
        }
        
        .floating-elements div:nth-child(2) {
            width: 120px;
            height: 120px;
            top: 70%;
            left: 80%;
            animation-delay: 5s;
        }
        
        .floating-elements div:nth-child(3) {
            width: 60px;
            height: 60px;
            top: 20%;
            left: 85%;
            animation-delay: 10s;
        }
        
        .floating-elements div:nth-child(4) {
            width: 100px;
            height: 100px;
            top: 80%;
            left: 10%;
            animation-delay: 3s;
        }
        
        @keyframes float {
            0% { transform: translateY(0) rotate(0deg); opacity: 0.8; }
            50% { transform: translateY(-100px) rotate(180deg); opacity: 0.4; }
            100% { transform: translateY(0) rotate(360deg); opacity: 0.8; }
        }
        
        .logout-container {
            width: 100%;
            max-width: 500px;
            padding: 20px;
            z-index: 10;
            position: relative;
        }
        
        .logout-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 40px 35px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.25);
            border: 1px solid rgba(255, 255, 255, 0.3);
            overflow: hidden;
            position: relative;
            animation: cardAppear 0.8s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            text-align: center;
        }
        
        @keyframes cardAppear {
            from { 
                opacity: 0; 
                transform: translateY(30px) scale(0.95); 
            }
            to { 
                opacity: 1; 
                transform: translateY(0) scale(1); 
            }
        }
        
        /* Decorative corner elements */
        .logout-card::before, .logout-card::after {
            content: '';
            position: absolute;
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: linear-gradient(45deg, #ff6b6b, #ffa726);
            opacity: 0.1;
            z-index: 1;
        }
        
        .logout-card::before {
            top: -60px;
            right: -60px;
        }
        
        .logout-card::after {
            bottom: -60px;
            left: -60px;
        }
        
        .logout-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #ff6b6b, #ffa726);
            border-radius: 50%;
            margin-bottom: 20px;
            color: white;
            font-size: 32px;
            box-shadow: 0 8px 20px rgba(255, 107, 107, 0.3);
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0% { box-shadow: 0 0 0 0 rgba(255, 107, 107, 0.4); }
            70% { box-shadow: 0 0 0 15px rgba(255, 107, 107, 0); }
            100% { box-shadow: 0 0 0 0 rgba(255, 107, 107, 0); }
        }
        
        .logout-header h1 {
            color: #2c3e50;
            font-size: 28px;
            margin-bottom: 10px;
            font-weight: 700;
        }
        
        .logout-header p {
            color: #7f8c8d;
            font-size: 16px;
            margin-bottom: 30px;
            line-height: 1.6;
        }
        
        .user-info {
            background: rgba(56, 211, 159, 0.1);
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 30px;
            text-align: left;
        }
        
        .user-info p {
            margin: 5px 0;
            display: flex;
            align-items: center;
        }
        
        .user-info i {
            width: 24px;
            color: #38d39f;
            margin-right: 10px;
        }
        
        .username {
            font-weight: 600;
            color: #2c3e50;
        }
        
        .logout-message {
            font-size: 15px;
            color: #7f8c8d;
            margin-bottom: 30px;
            line-height: 1.6;
        }
        
        .warning-box {
            background: rgba(255, 193, 7, 0.1);
            border-left: 4px solid #ffc107;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 30px;
            text-align: left;
        }
        
        .warning-box i {
            color: #ff9800;
            margin-right: 10px;
        }
        
        .button-group {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }
        
        .btn {
            flex: 1;
            padding: 16px;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            text-decoration: none;
        }
        
        .btn-logout {
            background: linear-gradient(135deg, #ff6b6b, #ffa726);
            color: white;
            box-shadow: 0 8px 20px rgba(255, 107, 107, 0.3);
        }
        
        .btn-logout:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 25px rgba(255, 107, 107, 0.4);
        }
        
        .btn-cancel {
            background: #f8f9fa;
            color: #6c757d;
            border: 2px solid #e9ecef;
        }
        
        .btn-cancel:hover {
            background: #e9ecef;
            transform: translateY(-3px);
        }
        
        .logout-progress {
            display: none;
            margin-top: 20px;
            text-align: center;
        }
        
        .progress-bar {
            width: 100%;
            height: 6px;
            background: #e9ecef;
            border-radius: 3px;
            overflow: hidden;
            margin-bottom: 15px;
        }
        
        .progress-fill {
            width: 0%;
            height: 100%;
            background: linear-gradient(90deg, #ff6b6b, #ffa726);
            border-radius: 3px;
            transition: width 0.3s;
        }
        
        .countdown {
            font-size: 14px;
            color: #7f8c8d;
        }
        
        .auto-logout {
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid #e9ecef;
            font-size: 13px;
            color: #6c757d;
        }
        
        .auto-logout i {
            color: #ff6b6b;
            margin-right: 5px;
        }
        
        /* Success logout state */
        .logout-success {
            text-align: center;
            padding: 20px 0;
        }
        
        .success-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #38d39f, #2c8ef4);
            border-radius: 50%;
            margin-bottom: 20px;
            color: white;
            font-size: 32px;
            animation: successScale 0.5s ease;
        }
        
        @keyframes successScale {
            0% { transform: scale(0); }
            70% { transform: scale(1.2); }
            100% { transform: scale(1); }
        }
        
        .logout-success h2 {
            color: #2c3e50;
            margin-bottom: 10px;
        }
        
        .redirecting {
            font-size: 14px;
            color: #7f8c8d;
            margin-top: 20px;
        }
        
        .redirecting i {
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        /* Responsive design */
        @media (max-width: 480px) {
            .logout-container {
                padding: 15px;
            }
            
            .logout-card {
                padding: 30px 25px;
            }
            
            .logout-header h1 {
                font-size: 24px;
            }
            
            .button-group {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>
    <!-- Background floating elements -->
    <div class="floating-elements">
        <div></div>
        <div></div>
        <div></div>
        <div></div>
    </div>
    
    <div class="logout-container">
        <div class="logout-card">
            <?php if(isset($_GET['confirm']) && $_GET['confirm'] == 'yes'): ?>
                <!-- Success/Logging out screen -->
                <div class="logout-success">
                    <div class="success-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <h2>Logged Out Successfully</h2>
                    <p>You have been securely logged out of the admin panel.</p>
                    <div class="redirecting">
                        <i class="fas fa-spinner"></i> Redirecting to login page...
                    </div>
                </div>
                
                <script>
                    // Auto redirect after 3 seconds
                    setTimeout(function() {
                        window.location.href = 'login.php';
                    }, 3000);
                </script>
            <?php else: ?>
                <!-- Confirmation screen -->
                <div class="logout-icon">
                    <i class="fas fa-sign-out-alt"></i>
                </div>
                
                <div class="logout-header">
                    <h1>Confirm Logout</h1>
                    <p>Are you sure you want to log out from the admin panel?</p>
                </div>
                
                <div class="user-info">
                    <p><i class="fas fa-user"></i> <span class="username">Currently logged in as: <strong><?php echo htmlspecialchars($admin_name); ?></strong></span></p>
                    <p><i class="fas fa-clock"></i> Session started: <strong><?php echo date('F j, Y, g:i a'); ?></strong></p>
                </div>
                
                <div class="warning-box">
                    <p><i class="fas fa-exclamation-triangle"></i> You will need to log in again to access the admin panel.</p>
                </div>
                
                <div class="logout-message">
                    Any unsaved changes will be lost. Make sure you have saved all your work before logging out.
                </div>
                
                <div class="button-group">
                    <a href="index.php" class="btn btn-cancel">
                        <i class="fas fa-arrow-left"></i> Cancel & Go Back
                    </a>
                    
                    <a href="logout.php?confirm=yes" class="btn btn-logout" id="logoutBtn">
                        <i class="fas fa-sign-out-alt"></i> Yes, Logout
                    </a>
                </div>
                
                <div class="logout-progress" id="logoutProgress">
                    <div class="progress-bar">
                        <div class="progress-fill" id="progressFill"></div>
                    </div>
                    <div class="countdown" id="countdown">Logging out in 3 seconds...</div>
                </div>
                
                <div class="auto-logout">
                    <i class="fas fa-info-circle"></i> You will be automatically logged out after 15 minutes of inactivity.
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        // Confirmation with countdown
        const logoutBtn = document.getElementById('logoutBtn');
        const logoutProgress = document.getElementById('logoutProgress');
        const progressFill = document.getElementById('progressFill');
        const countdown = document.getElementById('countdown');
        
        if (logoutBtn) {
            logoutBtn.addEventListener('click', function(e) {
                e.preventDefault();
                
                // Show progress bar
                logoutProgress.style.display = 'block';
                
                // Start countdown
                let seconds = 3;
                const countdownUrl = this.href;
                
                const timer = setInterval(function() {
                    seconds--;
                    countdown.textContent = `Logging out in ${seconds} second${seconds !== 1 ? 's' : ''}...`;
                    progressFill.style.width = `${((3 - seconds) / 3) * 100}%`;
                    
                    if (seconds <= 0) {
                        clearInterval(timer);
                        window.location.href = countdownUrl;
                    }
                }, 1000);
            });
        }
        
        // Add some interactive effects to the card
        const card = document.querySelector('.logout-card');
        
        if (card) {
            card.addEventListener('mousemove', function(e) {
                const xAxis = (window.innerWidth / 2 - e.pageX) / 25;
                const yAxis = (window.innerHeight / 2 - e.pageY) / 25;
                
                card.style.transform = `rotateY(${xAxis}deg) rotateX(${yAxis}deg)`;
            });
            
            // Reset card position when mouse leaves
            card.addEventListener('mouseleave', function() {
                card.style.transform = 'rotateY(0deg) rotateX(0deg)';
                card.style.transition = 'transform 0.5s ease';
            });
            
            // Reset transition when mouse enters
            card.addEventListener('mouseenter', function() {
                card.style.transition = 'none';
            });
        }
        
        // Auto logout warning (for demo purposes)
        setTimeout(function() {
            if (!document.querySelector('.logout-success')) {
                const autoLogout = document.querySelector('.auto-logout');
                if (autoLogout) {
                    autoLogout.innerHTML = '<i class="fas fa-exclamation-triangle"></i> <strong>Security Note:</strong> For security, sessions expire after 15 minutes.';
                    autoLogout.style.color = '#ff6b6b';
                    autoLogout.style.background = 'rgba(255, 107, 107, 0.05)';
                    autoLogout.style.padding = '10px';
                    autoLogout.style.borderRadius = '6px';
                    autoLogout.style.border = '1px solid rgba(255, 107, 107, 0.2)';
                }
            }
        }, 5000);
    </script>
</body>
</html>