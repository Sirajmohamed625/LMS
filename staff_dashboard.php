<?php
session_start();
include 'db.php';

// Only allow staff
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'staff') {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Staff Dashboard</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/dashboard.css">
</head>
<body>

<div class="sidebar">
    <h2>Staff Panel</h2>
    <a href="#courses">Courses</a>
    <a href="#Video">Play List</a>
    <a href="#payment">Update Payment</a>
  
</div>

<header>
    <h1>Welcome, <?= $_SESSION['username']; ?>!</h1>
    <a href="logout.php">Logout</a>
</header>

<div class="main">

    <!-- Manage courses --> 
    <div class="card" id="courses">
        <h3> Courses</h3>
        <div class="actions">
            <a href="viewenrollment.php">All Courses</a>
        </div>
    </div>
    <!-- Manage Play List -->

    <div class="card" id="Video">
        <h3>Play List</h3>
        <div class="actions">
            <a href="addplaylist.php">Menage Playlist</a>
        </div>
    </div>
    
    <!-- Update Payment -->
    <div class="card" id="payment">
        <h3>Update Payment</h3>
        <div class="actions">
            <a href="updatepayment.php">Update Payment Status</a>
            <a href="viewpayment.php">View Payment</a>
        </div>
    </div>



</div>

</body>
</html>
