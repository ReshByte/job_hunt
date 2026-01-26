<?php
session_start();
require_once('../../db/dbh.php');

$error = "";

if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = "SELECT * FROM job_seeker 
              WHERE user_name='$username' AND pass='$password'";

    $result = mysqli_query($conn, $query);

    if(mysqli_num_rows($result) == 1){
        $row = mysqli_fetch_assoc($result);
        $_SESSION['job_seeker_id'] = $row['job_seeker_id'];
        $_SESSION['job_seeker_username'] = $row['user_name'];

        header("Location: ../job_seeker_Home/index.php");
        exit();
    }else{
        $error = "Invalid Username or Password";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
	<title>Job Seeker Login</title>
	<link rel="stylesheet" type="text/css" href="css/style.css">
	<link href="https://fonts.googleapis.com/css?family=Poppins:600&display=swap" rel="stylesheet">
	<script src="https://kit.fontawesome.com/a81368914c.js"></script>
	<meta name="viewport" content="width=device-width, initial-scale=1">
</head>

<body>

<header class="header">
	<div class="section">
		<div class="header_container">
			<nav class="navbar">
				<h2 class="logo">
					<a href="#">
						<img src="../../images/logo.png" alt="">
					</a>
				</h2>
				<ul>
					<li><a href="../../index.php">Home</a></li>
					<li><a href="#">Job seeker</a></li>
					<li><a href="../job_seeker_registration/index.html">Sign up</a></li>
					<li><a href="#">Contact</a></li>
				</ul>
				<a href="#" class="post_job">Apply job</a>
			</nav>
		</div>
	</div>
</header>

<img class="wave" src="img/wave.png">

<div class="container">
	<div class="img">
		<img src="./img/bg.svg">
	</div>

	<div class="login-content">
		<form method="POST">

			<img src="./img/avatar.svg">
			<h2 class="title">Welcome</h2>

			<?php if($error != ""){ ?>
				<p style="color:red; text-align:center;"><?php echo $error; ?></p>
			<?php } ?>

			<div class="input-div one">
				<div class="i">
					<i class="fas fa-user"></i>
				</div>
				<div class="div">
					<h5>Username</h5>
					<input type="text" name="username" class="input" required>
				</div>
			</div>

			<div class="input-div pass">
				<div class="i">
					<i class="fas fa-lock"></i>
				</div>
				<div class="div">
					<h5>Password</h5>
					<input type="password" name="password" class="input" required>
				</div>
			</div>

			<div class="register">
				<a href="../job_seeker_registration/index.html">Did You Registered?</a>
			</div>

			<a href="#">Forgot Password?</a>

			<input type="submit" name="login" class="btn" value="Login">

		</form>
	</div>
</div>

<script type="text/javascript" src="js/main.js"></script>
</body>
</html>
