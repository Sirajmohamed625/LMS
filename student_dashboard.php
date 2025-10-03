<?php
session_start();
include 'db.php';

// Only allow students
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'student') {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Student Dashboard</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/dashboard.css">
</head>
<body>

<div class="sidebar">
    <h2>Student Panel</h2>
    <a href="#profile">Update Profile</a>
    <a href="#Courses">View Courses</a>
    <a href="#payment">Payments</a>
</div>

<header>
    <h1>Welcome, <?= $_SESSION['username']; ?>!</h1>
    <a href="logout.php">Logout</a>
</header>

<div class="main">
         <!-- Manage profile -->

    <div class="card" id="profile">
        <h3>Profile</h3>
        <div class="actions">
            <a href="profile.php">Update Profile</a>
        </div>
    </div>
    <!-- View Courses -->
    <div class="card" id="Courses">
        <h3>View Courses</h3>
        <div class="actions">
            <a href="viewcourses.php">View Courses</a>
            <a href="viewplaylist.php">View playlist</a>
        </div>
    </div>



    <div class="card" id="payment">
        <h3>View Payments</h3>
        <div class="actions">
            <a href="viewpayments.php">View Payments</a>
            <a href="addpayment.php">Make Payments</a>
        </div>
    </div>
</div>

</body>
</html>
