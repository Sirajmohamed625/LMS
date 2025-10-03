<?php
session_start();
include 'db.php';

// Check if logged in & student role
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: index.php");
    exit;
}

// Fetch all courses
$sql = "SELECT * FROM courses ORDER BY created_at DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Courses</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #121212;
            color: #eee;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 90%;
            max-width: 1200px;
            margin: 30px auto;
        }
        h1, h2 {
            text-align: center;
            color: #00c6ff;
        }
        a.back-btn {
            display: inline-block;
            background: #333;
            color: #00c6ff;
            padding: 8px 15px;
            border-radius: 8px;
            text-decoration: none;
            margin-bottom: 20px;
            transition: 0.3s;
        }
        a.back-btn:hover {
            background: #00c6ff;
            color: #fff;
        }

        /* Card container */
        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
        }

        /* Individual card */
        .card {
            background: #1e1e1e;
            padding: 20px;
            border-radius: 12px;
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.5);
        }
        .card h3 {
            color: #00c6ff;
            margin-top: 0;
            margin-bottom: 10px;
        }
        .card p {
            color: #ccc;
            font-size: 14px;
            line-height: 1.4;
        }
        .card .info {
            margin: 10px 0;
        }
        .card .info span {
            display: block;
            font-weight: bold;
            color: #00c6ff;
        }
        .card .btn {
            display: inline-block;
            padding: 8px 15px;
            margin-top: 10px;
            background: #00c6ff;
            color: #fff;
            text-decoration: none;
            border-radius: 8px;
            transition: 0.3s;
        }
        .card .btn:hover {
            background: #0094cc;
        }

        /* Responsive adjustments */
        @media screen and (max-width: 480px) {
            .card {
                padding: 15px;
            }
            .card p {
                font-size: 13px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="student_dashboard.php" class="back-btn"> Back</a>
        <h2>Available Courses</h2>

        <?php if ($result->num_rows > 0): ?>
            <div class="cards">
                <?php while($row = $result->fetch_assoc()): ?>
                    <div class="card">
                        <h3><?php echo htmlspecialchars($row['title']); ?></h3>
                        <p><?php echo nl2br(htmlspecialchars($row['description'])); ?></p>
                        <div class="info">
                            <span>Fees:</span> $<?php echo number_format($row['fees'],2); ?>
                        </div>
                        <div class="info">
                            <span>Start Date:</span> <?php echo $row['start_date']; ?>
                        </div>
                        <div class="info">
                            <span>Instructor:</span> <?php echo htmlspecialchars($row['instructor']); ?>
                        </div>
                        <div class="info">
                            <span>Contact:</span> <?php echo htmlspecialchars($row['contact']); ?>
                        </div>
                        <a class="btn" href="register_course.php?id=<?php echo $row['id']; ?>">Register</a>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <p style="text-align:center; color:#ccc;">No courses available right now.</p>
        <?php endif; ?>
    </div>
</body>
</html>
