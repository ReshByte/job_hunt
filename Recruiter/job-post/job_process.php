<?php
require_once('../../db/dbh.php');
session_start();

if (!isset($_SESSION['recruiter_id'])) {
    header("Location: ../index.html");
    exit();
}

$recruiter_id  = $_SESSION['recruiter_id'];

$title         = $_POST['title'];
$Tag           = $_POST['Tag'];
$State_Region  = $_POST['State_Region'];
$Job_position  = $_POST['Job_position'];
$Job_type      = $_POST['Job_type'];
$category      = $_POST['category'];
$content       = $_POST['content'];

/* get company name */
$query = "SELECT company_name FROM job_recruiter WHERE recruiter_id = ?";
$stmt  = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $recruiter_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($result);

$company_name = $row['company_name'];

/* insert job post (PREPARED STATEMENT) */
$insert = "INSERT INTO job_post
(recruiter_id, company_name, title, tag, state_region, job_position, job_type, category, content)
VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt2 = mysqli_prepare($conn, $insert);
mysqli_stmt_bind_param(
    $stmt2,
    "issssssss",
    $recruiter_id,
    $company_name,
    $title,
    $Tag,
    $State_Region,
    $Job_position,
    $Job_type,
    $category,
    $content
);

mysqli_stmt_execute($stmt2);

/* redirect after success */
header("Location: index.php");
exit();
?>
