<?php
session_start();
include 'db.php';

// Only allow admin or staff
if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['admin','staff'])) {
    header("Location: index.php");
    exit;
}

// Delete registration if requested
if (isset($_GET['delete'])) {
    $del_id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM registrations WHERE id = ?");
    $stmt->bind_param("i", $del_id);
    $stmt->execute();
    header("Location: viewenrollment.php");
    exit;
}

// Fetch all registrations
$stmt = $conn->prepare("
    SELECT r.id AS reg_id, r.student_name, r.age, r.phone, r.email, r.qualifications, r.file_path, r.created_at,
           c.title AS course_title
    FROM registrations r
    JOIN courses c ON r.course_id = c.id
    ORDER BY r.created_at DESC
");
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>View Enrollments</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">
<style>
body {
    font-family: 'Poppins', sans-serif;
    background: #1a1a1a;
    color: #eee;
    margin: 0;
    padding: 0;
}
.container {
    width: 95%;
    max-width: 1000px;
    margin: 30px auto;
}
h1 {
    text-align: center;
    color: #00c6ff;
    margin-bottom: 20px;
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
.card {
    background: #262626;
    padding: 20px;
    border-radius: 15px;
    margin-bottom: 20px;
}
.card h3 {
    color: #00c6ff;
    margin-bottom: 10px;
}
.card p {
    margin: 5px 0;
}
.actions a {
    display: inline-block;
    padding: 8px 15px;
    border-radius: 8px;
    text-decoration: none;
    margin-right: 10px;
    font-size: 14px;
    transition: 0.3s;
}
.download-btn {
    background: #00c6ff;
    color: #1a1a1a;
}
.download-btn:hover { background: #007bff; color: #fff; }
.delete-btn {
    background: #e74c3c;
    color: #fff;
}
.delete-btn:hover { background: #c0392b; }

/* Responsive */
@media screen and (max-width:768px) {
    .card { padding: 15px; }
    .actions a { padding: 6px 12px; font-size: 12px; margin-bottom: 5px; display: inline-block; }
}
</style>
</head>
<body>
<div class="container">
<a href="javascript:history.back()" class="back-btn"> Back</a>

    <h1>All Student Enrollments</h1>

    <?php while($row = $result->fetch_assoc()): ?>
    <div class="card">
        <h3><?= htmlspecialchars($row['student_name']) ?> (<?= htmlspecialchars($row['course_title']) ?>)</h3>
        <p><strong>Age:</strong> <?= htmlspecialchars($row['age']) ?></p>
        <p><strong>Phone:</strong> <?= htmlspecialchars($row['phone']) ?></p>
        <p><strong>Email:</strong> <?= htmlspecialchars($row['email']) ?></p>
        <p><strong>Qualifications:</strong> <?= nl2br(htmlspecialchars($row['qualifications'])) ?></p>
        <?php if(!empty($row['file_path'])): ?>
            <p><strong>File:</strong> <a href="<?= htmlspecialchars($row['file_path']) ?>" class="actions download-btn" download>Download</a></p>
        <?php endif; ?>
        <p><strong>Registered At:</strong> <?= $row['created_at'] ?></p>
        <div class="actions">
            <a href="viewenrollment.php?delete=<?= $row['reg_id'] ?>" class="delete-btn" onclick="return confirm('Are you sure you want to delete this enrollment?')">Delete</a>
        </div>
    </div>
    <?php endwhile; ?>
</div>
</body>
</html>
