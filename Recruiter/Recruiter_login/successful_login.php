<?php
    require_once('../../db/dbh.php');
    session_start();

    if (!isset($_SESSION['recruiter_id'])) {
        header('location:index.html');
        exit();
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Successful Login</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css?family=Poppins:600&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <script src="https://kit.fontawesome.com/a81368914c.js" crossorigin="anonymous"></script>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Existing CSS -->
    <link rel="stylesheet" href="./css/successfull_login.css">

    <!-- Extra CSS (added) -->
    <style>
        .dashboard-box{
            text-align: center;
            margin-top: 30px;
        }

        .dashboard-box h2{
            color: #333;
            margin-bottom: 5px;
        }

        .dashboard-box p{
            color: #666;
            font-size: 14px;
            margin-bottom: 25px;
        }

        .card-container{
            display: flex;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        .card{
            background: #fff;
            width: 200px;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.08);
            transition: 0.3s;
        }

        .card:hover{
            transform: translateY(-6px);
        }

        .card i{
            font-size: 30px;
            color: #38d39f;
            margin-bottom: 10px;
        }

        .card h3{
            font-size: 16px;
            margin-bottom: 10px;
            color: #333;
        }

        .card a{
            display: inline-block;
            padding: 6px 16px;
            background: #38d39f;
            color: #fff;
            border-radius: 20px;
            font-size: 13px;
            text-decoration: none;
        }

        footer{
            text-align: center;
            margin-top: 40px;
            font-size: 13px;
            color: #777;
        }
    </style>
</head>

<body>

<!-- Sweet Alert -->
<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
<script>
    swal({
        title: "Well Done!",
        text: "Successfully Logged In",
        icon: "success",
        button: "Okay",
    });
</script>

<!-- Header -->
<header class="header">
    <div class="section">
        <div class="header_container">
            <nav class="navbar">
                <h2 class="logo">
                    <a href="#">
                        <img src="../../images/logo.png" alt="Logo">
                    </a>
                </h2>
                <ul>
                    <li><a href="../Recruiter_login/successful_login.php">Home</a></li>
                    <li><a href="../profile/index.php">Profile</a></li>
                    <li><a href="../Recruiter_logout/logoutprocess.php">Logout</a></li>
                    <li><a href="../../Home/contact/contact.php">Contact</a></li>
                </ul>
                <a href="../../Recruiter/job-post/index.php" class="post_job">POST A JOB</a>
            </nav>
        </div>
    </div>
</header>
<!-- End Header -->

<img class="wave" src="img/wave.png">

<div class="container">
    <div class="img">
        <img src="img/undraw_business_deal_cpi9.svg">
    </div>

    <div class="login-content">
        <!-- Dashboard Section -->
        <div class="dashboard-box">
            <h2>Welcome Back 👋</h2>
            <p>You are logged in as a Recruiter</p>

            <div class="card-container">
                <div class="card">
                    <i class="fas fa-briefcase"></i>
                    <h3>Post a Job</h3>
                    <a href="../../Recruiter/job-post/index.php">Go</a>
                </div>

                <div class="card">
                    <i class="fas fa-users"></i>
                    <h3>Applicants</h3>
                    <a href="#">View</a>
                </div>

                <div class="card">
                    <i class="fas fa-user"></i>
                    <h3>Profile</h3>
                    <a href="../profile/index.php">Manage</a>
                </div>
            </div>
        </div>
    </div>
</div>

<footer>
    © <?php echo date("Y"); ?> Job Hunt | Recruiter Panel
</footer>

<script type="text/javascript" src="js/main.js"></script>

</body>
</html>
