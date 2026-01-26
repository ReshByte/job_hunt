<?php
    require_once('../../../../../../db/dbh.php');
    session_start();
    if (!isset($_SESSION['job_seeker_id'])){
        header('location: ../../../job_seeker_login/index.html');
    }
    $job_seeker_id = $_SESSION['job_seeker_id'];
    
    // Use prepared statement for SELECT query
    $query = "SELECT * FROM job_seeker WHERE job_seeker_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $job_seeker_id);
    $stmt->execute();
    $execute = $stmt->get_result();
    $jobSeekerResult = mysqli_fetch_array($execute);
    $stmt->close();

    // Validate test ID
    $testid = isset($_GET['test']) ? (int)$_GET['test'] : 0;
    $testname = array('Administration', 'Development', 'Design', 'Programmer', 'Security', 'Engineering', 'System Analysts', 'Data Science');
    
    // Validate test ID is within range
    if ($testid < 0 || $testid >= count($testname)) {
        die("Invalid test selection");
    }
    
    $test_name = $testname[$testid];
    $current_date = date('Y-m-d H:i:s');
    $success = false;
    $error_message = '';

    // Check if already registered for this test
    $check_query = "SELECT * FROM skill_test_registration WHERE seeker_id = ? AND test_name = ?";
    $check_stmt = $conn->prepare($check_query);
    $check_stmt->bind_param("is", $job_seeker_id, $test_name);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();
    
    if ($check_result->num_rows > 0) {
        $error_message = "You are already registered for this skill test!";
        $already_registered = true;
    } else {
        // Use prepared statement for INSERT query
        $query1 = "INSERT INTO skill_test_registration (seeker_id, test_name, test_date) VALUES(?, ?, ?)";
        $stmt = $conn->prepare($query1);
        
        if (!$stmt) {
            $error_message = "Database error: " . $conn->error;
        } else {
            $stmt->bind_param("iss", $job_seeker_id, $test_name, $current_date);
            
            if ($stmt->execute()) {
                $success = true;
            } else {
                $error_message = "Failed to register: " . $stmt->error;
            }
            $stmt->close();
        }
    }
    $check_stmt->close();

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Skill test</title>
    <!-- link css -->
    <link rel="stylesheet" href="style.css">
</head>
<body>
  <header class="header">
      <div class="section">
          <div class="header_container">
              <nav class="navbar">
                  <h2 class="logo">
                      <a href="#">
                          <img src="../../../../images/logo.png" alt="">
                      </a>
                  </h2>
                  <ul>
                      <li><a href="../../index.php">Home</a></li>
                      <li><a href="./status/index.php">Status</a></li>
                      <li><a href="../../../job_seeker_logout/logoutprocess.php">Log Out</a></li>
                  </ul>
              </nav>
          </div>
      </div>
  </header>
  <!-- Header End -->
  <img class="wave" src="../img/wave.png">
	<div class="container">
		<div class="img">
			<img src="../img/bg.svg">
		</div>
		<div class="login-content">
      <?php if ($error_message): ?>
        <p style="color: red;"><?php echo htmlspecialchars($error_message); ?></p>
        <p><a href="../../index.php">Back to Home</a></p>
      <?php elseif ($success): ?>
        <p>Give Exam Schedule and time</p><br>
        <p>
          Your skill test registration is confirmed at <?php echo htmlspecialchars($current_date); ?>. <?php echo htmlspecialchars($testname[$testid]); ?>
        </p>
      <?php endif; ?>
		</div>
  </div>
</body>
</html>