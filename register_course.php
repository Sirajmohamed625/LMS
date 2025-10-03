<?php
session_start();
include 'db.php';

// Ensure student is logged in
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
    header("Location: index.php");
    exit;
}

$student_id = $_SESSION['user_id'];
$message = "";

// Handle course registration submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $course_id = $_POST['course_id'];
    $student_name = trim($_POST['student_name']);
    $age = intval($_POST['age']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    $qualifications = trim($_POST['qualifications']);
    $file_path = NULL;

    // Handle file upload
    if (!empty($_FILES['file']['name'])) {
        $target_dir = "uploads/";
        if(!is_dir($target_dir)) mkdir($target_dir, 0777, true);
        $file_path = $target_dir . time() . "_" . basename($_FILES["file"]["name"]);
        move_uploaded_file($_FILES["file"]["tmp_name"], $file_path);
    }

    $stmt = $conn->prepare("INSERT INTO registrations (student_id, course_id, student_name, age, phone, email, qualifications, file_path) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iississs", $student_id, $course_id, $student_name, $age, $phone, $email, $qualifications, $file_path);
    $stmt->execute();
    $message = "✅ Course registered successfully!";
}

// Handle deletion
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    $stmt = $conn->prepare("DELETE FROM registrations WHERE id=? AND student_id=?");
    $stmt->bind_param("ii", $delete_id, $student_id);
    $stmt->execute();
    header("Location: register_course.php");
    exit;
}

// Fetch all courses for dropdown
$courses = $conn->query("SELECT * FROM courses ORDER BY title ASC");

// Fetch student registrations
$registrations = $conn->query("
    SELECT r.*, c.title 
    FROM registrations r
    JOIN courses c ON r.course_id = c.id
    WHERE r.student_id = $student_id
    ORDER BY r.id DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register Courses</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">
<style>
body {
    font-family: 'Poppins', sans-serif;
    background: #1e1e1e;
    color: #eee;
    margin: 0;
    padding: 0;
}
.container {
    width: 90%;
    max-width: 1000px;
    margin: 30px auto;
    background: #2a2a2a;
    padding: 20px;
    border-radius: 12px;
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
form {
    background: #2a2a2a;
    padding: 20px;
    border-radius: 10px;
    margin-bottom: 30px;
}
form input, form textarea, form select, form button {
    width: 100%;
    padding: 10px;
    margin: 6px 0;
    border-radius: 6px;
    border: none;
    background: #333;
    color: #eee;
    font-size: 14px;
}
form button {
    background: #00c6ff;
    color: #fff;
    cursor: pointer;
    transition: 0.3s;
}
form button:hover {
    background: #0094cc;
}
table {
    width: 100%;
    border-collapse: collapse;
    background: #2a2a2a;
    border-radius: 10px;
    overflow: hidden;
}
table th, table td {
    padding: 12px;
    text-align: left;
    border-bottom: 1px solid #444;
}
table th {
    background: #333;
    color: #00c6ff;
}
.actions a {
    display: inline-block;
    padding: 8px 14px;
    border-radius: 8px;
    text-decoration: none;
    margin-right: 10px; /* Gap between buttons */
    font-size: 14px;
    font-weight: 500;
    transition: 0.3s;
}

.download-btn {
    background: #00c6ff;
    color: #1e1e1e;
    border: 1px solid #00c6ff;
}

.download-btn:hover {
    background: #0094cc;
    color: #fff;
}

.delete-btn {
    background: #e74c3c;
    color: #fff;
    border: 1px solid #e74c3c;
}

.delete-btn:hover {
    background: #c0392b;
    transform: scale(1.05);
}


@media screen and (max-width:768px) {
    table, thead, tbody, th, td, tr { display:block; }
    th { display:none; }
    td { padding:10px; border:none; position:relative; padding-left:50%; }
    td::before { content: attr(data-label); position:absolute; left:10px; font-weight:bold; color:#00c6ff; }
    form input, form textarea, form select, form button { width:100%; }
}
.msg {
    text-align:center;
    margin-bottom:15px;
    color:#00ff00;
}
</style>
</head>
<body>
<div class="container">
    <a href="student_dashboard.php" class="back-btn"> Back</a>
    <h1>Register for Courses</h1>
    <?php if($message) echo "<div class='msg'>$message</div>"; ?>
    
    <form method="POST" enctype="multipart/form-data">
        <select name="course_id" required>
            <option value="">-- Select Course --</option>
            <?php while($course = $courses->fetch_assoc()): ?>
                <option value="<?= $course['id'] ?>"><?= htmlspecialchars($course['title']) ?></option>
            <?php endwhile; ?>
        </select>
        <input type="text" name="student_name" placeholder="Your Name" required>
        <input type="number" name="age" placeholder="Age" required>
        <input type="text" name="phone" placeholder="Phone Number" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="text" name="qualifications" placeholder="Qualifications" required>
        <input type="file" name="file">
        <button type="submit">Register Course</button>
    </form>

    <h2>Your Registered Courses</h2>
    <table>
        <thead>
            <tr>
                <th>Course</th>
                <th>Name</th>
                <th>Age</th>
                <th>Phone</th>
                <th>Email</th>
                <th>Qualifications</th>
                <th>File</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $registrations->fetch_assoc()): ?>
            <tr>
                <td data-label="Course"><?= htmlspecialchars($row['title']) ?></td>
                <td data-label="Name"><?= htmlspecialchars($row['student_name']) ?></td>
                <td data-label="Age"><?= $row['age'] ?></td>
                <td data-label="Phone"><?= htmlspecialchars($row['phone']) ?></td>
                <td data-label="Email"><?= htmlspecialchars($row['email']) ?></td>
                <td data-label="Qualifications"><?= htmlspecialchars($row['qualifications']) ?></td>
                <td data-label="File">
                    <?php if($row['file_path']): ?>
                        <a href="<?= htmlspecialchars($row['file_path']) ?>" class="download-btn" download>Download</a>
                    <?php else: echo "N/A"; endif; ?>
                </td>
                <td data-label="Action">
                    <a href="register_course.php?delete_id=<?= $row['id'] ?>" class="delete-btn">Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
</body>
</html>
