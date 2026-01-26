<?php
session_start();
require_once('../db/dbh.php');

$error = "";
$success = false;

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password']; // Note: Storing passwords plaintext is insecure

    $query = "SELECT * FROM admin WHERE username='$username' AND password='$password'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) == 1) {
        $success = true;
        $_SESSION['admin'] = $username;
        
        // Wait a moment to show success message before redirecting
        header("refresh:2;url=index.php");
    } else {
        $error = "Invalid Username or Password";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login | Secure Access</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    
    <!-- Animate.css for additional animations -->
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
        
        /* Animated background */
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
        
        .login-container {
            width: 100%;
            max-width: 440px;
            padding: 20px;
            z-index: 10;
            position: relative;
        }
        
        .login-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 40px 35px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.25);
            border: 1px solid rgba(255, 255, 255, 0.3);
            overflow: hidden;
            position: relative;
            animation: cardAppear 0.8s cubic-bezier(0.175, 0.885, 0.32, 1.275);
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
        .login-card::before, .login-card::after {
            content: '';
            position: absolute;
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: linear-gradient(45deg, #38d39f, #2c8ef4);
            opacity: 0.1;
            z-index: 1;
        }
        
        .login-card::before {
            top: -60px;
            right: -60px;
        }
        
        .login-card::after {
            bottom: -60px;
            left: -60px;
        }
        
        .login-header {
            text-align: center;
            margin-bottom: 35px;
            position: relative;
            z-index: 2;
        }
        
        .login-header h1 {
            color: #2c3e50;
            font-size: 28px;
            margin-bottom: 8px;
            font-weight: 700;
        }
        
        .login-header p {
            color: #7f8c8d;
            font-size: 14px;
            font-weight: 500;
        }
        
        .login-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #38d39f, #2c8ef4);
            border-radius: 50%;
            margin-bottom: 15px;
            color: white;
            font-size: 24px;
            box-shadow: 0 8px 20px rgba(56, 211, 159, 0.3);
        }
        
        .login-form {
            position: relative;
            z-index: 2;
        }
        
        .form-group {
            margin-bottom: 25px;
            position: relative;
        }
        
        .form-group label {
            display: block;
            color: #2c3e50;
            font-weight: 600;
            margin-bottom: 8px;
            font-size: 14px;
            transition: color 0.3s;
        }
        
        .input-with-icon {
            position: relative;
        }
        
        .input-with-icon input {
            width: 100%;
            padding: 15px 15px 15px 50px;
            border: 2px solid #e8f0fe;
            border-radius: 12px;
            font-size: 15px;
            background-color: #f8fafc;
            color: #2c3e50;
            transition: all 0.3s;
        }
        
        .input-with-icon input:focus {
            outline: none;
            border-color: #38d39f;
            background-color: white;
            box-shadow: 0 5px 15px rgba(56, 211, 159, 0.15);
        }
        
        .input-with-icon i {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: #7f8c8d;
            font-size: 18px;
            transition: color 0.3s;
        }
        
        .input-with-icon input:focus + i {
            color: #38d39f;
        }
        
        .password-toggle {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #7f8c8d;
            cursor: pointer;
            font-size: 18px;
            transition: color 0.3s;
        }
        
        .password-toggle:hover {
            color: #2c8ef4;
        }
        
        .login-btn {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #38d39f, #2c8ef4);
            border: none;
            border-radius: 12px;
            color: white;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 10px;
            letter-spacing: 0.5px;
            box-shadow: 0 8px 20px rgba(56, 211, 159, 0.3);
            position: relative;
            overflow: hidden;
        }
        
        .login-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 25px rgba(56, 211, 159, 0.4);
        }
        
        .login-btn:active {
            transform: translateY(0);
        }
        
        .login-btn:before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: 0.5s;
        }
        
        .login-btn:hover:before {
            left: 100%;
        }
        
        /* Error message styling */
        .error-message {
            background: rgba(231, 76, 60, 0.1);
            border-left: 4px solid #e74c3c;
            color: #c0392b;
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 25px;
            font-size: 14px;
            display: flex;
            align-items: center;
            animation: errorShake 0.5s;
        }
        
        .error-message i {
            margin-right: 10px;
            font-size: 16px;
        }
        
        @keyframes errorShake {
            0%, 100% { transform: translateX(0); }
            10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
            20%, 40%, 60%, 80% { transform: translateX(5px); }
        }
        
        /* Success message styling */
        .success-message {
            background: rgba(46, 204, 113, 0.1);
            border-left: 4px solid #2ecc71;
            color: #27ae60;
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 25px;
            font-size: 14px;
            display: flex;
            align-items: center;
            animation: fadeIn 0.8s;
        }
        
        .success-message i {
            margin-right: 10px;
            font-size: 16px;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        /* Footer links */
        .login-footer {
            text-align: center;
            margin-top: 25px;
            font-size: 13px;
            color: #7f8c8d;
            position: relative;
            z-index: 2;
        }
        
        .login-footer a {
            color: #2c8ef4;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s;
        }
        
        .login-footer a:hover {
            color: #38d39f;
            text-decoration: underline;
        }
        
        /* Responsive design */
        @media (max-width: 480px) {
            .login-container {
                padding: 15px;
            }
            
            .login-card {
                padding: 30px 25px;
            }
            
            .login-header h1 {
                font-size: 24px;
            }
        }
        
        /* Loading animation */
        .btn-loading {
            pointer-events: none;
            opacity: 0.8;
        }
        
        .btn-loading:after {
            content: '';
            position: absolute;
            width: 20px;
            height: 20px;
            top: 50%;
            left: 50%;
            margin: -10px 0 0 -10px;
            border: 2px solid transparent;
            border-top-color: white;
            border-radius: 50%;
            animation: button-loading 0.8s linear infinite;
        }
        
        @keyframes button-loading {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        
        /* Hide form when success */
        .hide-form {
            display: none;
        }
        
        /* Success animation */
        .success-animation {
            text-align: center;
            margin-bottom: 20px;
            animation: fadeIn 0.8s;
        }
        
        .success-animation i {
            font-size: 48px;
            color: #38d39f;
            margin-bottom: 15px;
            animation: successScale 0.5s ease;
        }
        
        @keyframes successScale {
            0% { transform: scale(0); }
            70% { transform: scale(1.2); }
            100% { transform: scale(1); }
        }
        
        .redirect-message {
            text-align: center;
            font-size: 14px;
            color: #7f8c8d;
            margin-top: 10px;
            animation: fadeIn 1s;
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
    
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <div class="login-icon">
                    <i class="fas fa-lock"></i>
                </div>
                <h1>Admin Login</h1>
                <p>Enter your credentials to access the dashboard</p>
            </div>
            
            <?php if($success): ?>
                <div class="success-animation">
                    <i class="fas fa-check-circle"></i>
                    <h3>Login Successful!</h3>
                    <p>Redirecting to dashboard...</p>
                </div>
                <div class="redirect-message">
                    <p><i class="fas fa-spinner fa-spin"></i> Please wait...</p>
                </div>
            <?php else: ?>
                <?php if($error != ""): ?>
                    <div class="error-message animate__animated animate__shakeX">
                        <i class="fas fa-exclamation-circle"></i>
                        <?php echo $error; ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST" id="loginForm" class="login-form">
                    <div class="form-group">
                        <label for="username">Username</label>
                        <div class="input-with-icon">
                            <input type="text" name="username" id="username" placeholder="Enter admin username" required value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
                            <i class="fas fa-user-circle"></i>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="password">Password</label>
                        <div class="input-with-icon">
                            <input type="password" name="password" id="password" placeholder="Enter your password" required>
                            <i class="fas fa-key"></i>
                            <button type="button" class="password-toggle" id="togglePassword">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                    
                    <button type="submit" name="login" id="loginBtn" class="login-btn">
                        <span id="btnText">Login to Dashboard</span>
                    </button>
                </form>
            <?php endif; ?>
            
            <!-- <div class="login-footer">
                <p><i class="fas fa-shield-alt"></i> Secure Admin Access Only</p>
                <?php if(!$success): ?>
                    <p style="margin-top: 10px; font-size: 12px;">
                        <i class="fas fa-info-circle"></i> Use: <strong>admin</strong> / <strong>1234</strong> for demo
                    </p>
                <?php endif; ?>
            </div> -->
        </div>
    </div>

    <script>
        // Toggle password visibility
        const togglePassword = document.getElementById('togglePassword');
        if (togglePassword) {
            const password = document.getElementById('password');
            const eyeIcon = togglePassword.querySelector('i');
            
            togglePassword.addEventListener('click', function() {
                const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
                password.setAttribute('type', type);
                
                // Toggle eye icon
                if (type === 'password') {
                    eyeIcon.className = 'fas fa-eye';
                    togglePassword.title = "Show Password";
                } else {
                    eyeIcon.className = 'fas fa-eye-slash';
                    togglePassword.title = "Hide Password";
                }
            });
        }
        
        // Form submission loading animation (only for incorrect login attempts)
        const loginForm = document.getElementById('loginForm');
        const loginBtn = document.getElementById('loginBtn');
        const btnText = document.getElementById('btnText');
        
        if (loginForm) {
            loginForm.addEventListener('submit', function() {
                // Only show loading if form is valid
                if (loginForm.checkValidity()) {
                    // Show loading state
                    loginBtn.classList.add('btn-loading');
                    btnText.textContent = 'Authenticating...';
                    
                    // The form will submit normally after this
                    // We don't prevent default submission
                }
            });
        }
        
        // Add focus effects to inputs
        const inputs = document.querySelectorAll('.input-with-icon input');
        
        inputs.forEach(input => {
            // Add focus effect
            input.addEventListener('focus', function() {
                this.parentElement.classList.add('focused');
            });
            
            input.addEventListener('blur', function() {
                if (this.value === '') {
                    this.parentElement.classList.remove('focused');
                }
            });
            
            // Add animation on input if value exists
            if (input.value !== '') {
                input.parentElement.classList.add('focused');
            }
        });
        
        // Add some interactive effects to the card
        const card = document.querySelector('.login-card');
        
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
        
        // Auto-focus on username field when page loads
        window.addEventListener('load', function() {
            const usernameField = document.getElementById('username');
            if (usernameField) {
                usernameField.focus();
            }
        });
    </script>
</body>
</html>