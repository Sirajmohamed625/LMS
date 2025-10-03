<?php
session_start();
include 'db.php';

// Only staff can access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'staff') {
    die("Access denied. Staff only.");
}

$msg = "";

// Handle delete
if (isset($_GET['delete_id'])) {
    $id = intval($_GET['delete_id']);
    $stmt = $conn->prepare("SELECT file_path FROM student_files WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($row = $res->fetch_assoc()) {
        if (file_exists($row['file_path'])) unlink($row['file_path']);
        $stmt = $conn->prepare("DELETE FROM student_files WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $msg = "🗑️ File deleted successfully.";
    }
}

// Fetch all student files with student and course info
$stmt = $conn->prepare("
    SELECT f.id, f.file_path, f.uploaded_at, c.title AS course_title, u.username AS student_name
    FROM student_files f
    JOIN courses c ON f.course_id=c.id
    JOIN users u ON f.student_id=u.id
    ORDER BY f.uploaded_at DESC
");
$stmt->execute();
$files = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>All Student Payment Files</title>
<style>
body {
    font-family: 'Poppins', sans-serif;
    background: #262626;
    color: #eee;
    margin: 0;
    padding: 0;
}
header {
    background: #1f1f1f;
    padding: 20px;
    text-align: center;
    border-bottom: 1px solid #333;
}
header h1 {
    color: #00c6ff;
    margin: 0;
}
.back-btn {
    display: inline-block;
    margin-top: 10px;
    color: #00c6ff;
    text-decoration: none;
    font-weight: bold;
    background: #262626;
    padding: 6px 12px;
    border-radius: 12px;
    transition: 0.3s;
}
.back-btn:hover { background: #1f1f1f; color: #fff; transform: scale(1.03); }
.container {
    max-width: 1000px;
    margin: 20px auto;
    background: #1f1f1f;
    padding: 25px 30px;
    border-radius: 20px;
}
.msg { text-align:center; color:#00c6ff; margin-bottom:10px; }

/* Table */
table {
    width:100%;
    border-collapse: collapse;
}
th, td {
    padding:12px 10px;
    border-bottom:1px solid #333;
    text-align:left;
}
th { background:#262626; color:#00c6ff; }
tr:nth-child(even) { background:#1f1f1f; }

/* Links */
a.download { background:#10b981; color:#fff; padding:6px 12px; border-radius:12px; text-decoration:none; margin-right:5px; }
a.download:hover { background:#059669; }
a.delete { background:#dc3545; color:#fff; padding:6px 12px; border-radius:12px; text-decoration:none; }
a.delete:hover { background:#c82333; transform:scale(1.03); }

/* Responsive */
@media screen and (max-width:768px){
    table, thead, tbody, th, td, tr { display:block; }
    th { display:none; }
    td { padding:10px; border:none; position:relative; padding-left:50%; }
    td::before { content: attr(data-label); position:absolute; left:10px; font-weight:bold; color:#00c6ff; }
}
</style>
</head>
<body>

<header>
    <h1>All Student Payment Files</h1>
    <a href="staff_dashboard.php" class="back-btn"> Back </a>
</header>

<div class="container">
<p class="msg"><?= $msg ?></p>

<table>
<thead>
<tr>
<th>#</th>
<th>Student</th>
<th>Course</th>
<th>File</th>
<th>Uploaded At</th>
<th>Actions</th>
</tr>
</thead>
<tbody>
<?php if($files->num_rows>0): $i=1; while($f=$files->fetch_assoc()): ?>
<tr>
<td data-label="#"><?=$i?></td>
<td data-label="Student"><?=htmlspecialchars($f['student_name'])?></td>
<td data-label="Course"><?=htmlspecialchars($f['course_title'])?></td>
<td data-label="File"><a href="<?=$f['file_path']?>" target="_blank">View</a></td>
<td data-label="Uploaded At"><?=$f['uploaded_at']?></td>
<td data-label="Actions">
<a href="<?=$f['file_path']?>" download class="download">Download</a>
<a href="?delete_id=<?=$f['id']?>" class="delete" onclick="return confirm('Delete this file?')">Delete</a>
</td>
</tr>
<?php $i++; endwhile; else: ?>
<tr><td colspan="6" style="text-align:center;">No files uploaded yet.</td></tr>
<?php endif; ?>
</tbody>
</table>

</div>
</body>
</html>
