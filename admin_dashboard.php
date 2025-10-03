<?php
session_start();
include 'db.php';

// Only allow admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/dashboard.css">

</head>
<body>

<div class="sidebar">
    <h2>Admin Panel</h2>
    <a href="#manageusers">Manage Users</a>
    <a href="#courses">Courses</a>
  
</div>

<header>
    <h1>Welcome, Admin!</h1>
    <a href="logout.php">Logout</a>
</header>

<div class="main">
        <!-- Manage users -->
        
    <div class="card" id="manageusers">
        <h3>Manage Users</h3>
        <div class="actions">
                <a href="manageusers.php">Update Users</a>  
        </div>
    </div>



    <!-- Manage courses -->
    <div class="card" id="courses">
        <h3> Courses</h3>
        <div class="actions">
            <a href="managecourses.php">Update Courses</a>
            <a href="register.php">Courses Enrollments</a>
        </div>
    </div>



</div>

</body>
</html>
