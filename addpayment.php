<?php
session_start();
include 'db.php';

// Only logged-in students
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$msg = "";

// Handle file upload
if (isset($_POST['upload'])) {
    if (isset($_FILES['file']) && $_FILES['file']['error'] === 0) {
        $ext = pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION);
        $filename = "uploads/student_files/" . time() . "_{$user_id}." . $ext;
        if (!is_dir('uploads/student_files')) mkdir('uploads/student_files', 0777, true);

        if (move_uploaded_file($_FILES['file']['tmp_name'], $filename)) {
            $course_id = $_POST['course_id'];
            $stmt = $conn->prepare("INSERT INTO student_files (student_id, course_id, file_path) VALUES (?, ?, ?)");
            $stmt->bind_param("iis", $user_id, $course_id, $filename);
            $stmt->execute();
            $msg = " File uploaded successfully!";
        } else {
            $msg = "❌ Failed to upload file.";
        }
    }
}

// Handle delete
if (isset($_GET['delete_id'])) {
    $id = intval($_GET['delete_id']);
    $stmt = $conn->prepare("SELECT file_path FROM student_files WHERE id=? AND student_id=?");
    $stmt->bind_param("ii", $id, $user_id);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($row = $res->fetch_assoc()) {
        if (file_exists($row['file_path'])) unlink($row['file_path']);
        $stmt = $conn->prepare("DELETE FROM student_files WHERE id=? AND student_id=?");
        $stmt->bind_param("ii", $id, $user_id);
        $stmt->execute();
        $msg = "🗑️ File deleted successfully.";
    }
}

// Fetch student's files
$stmt = $conn->prepare("
    SELECT f.id, f.file_path, f.uploaded_at, c.title 
    FROM student_files f 
    JOIN courses c ON f.course_id=c.id 
    WHERE f.student_id=? 
    ORDER BY f.uploaded_at DESC
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$files = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Payment Files</title>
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
    max-width: 900px;
    margin: 20px auto;
    background: #1f1f1f;
    padding: 25px 30px;
    border-radius: 20px;
}
.msg { text-align:center; color:#00c6ff; margin-bottom:10px; }

/* Form */
form {
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
    margin-bottom: 30px;
}
form select, form input[type="file"], form button {
    border: none;
    outline: none;
    border-radius: 12px;
    padding: 10px;
    font-size: 14px;
}
form select, form input[type="file"] { background: #262626; color: #eee; }
form button { background: #00c6ff; color: #1a1a1a; cursor: pointer; max-width: 200px; }
form button:hover { background: #007bff; color: #fff; transform: scale(1.03); }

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
a.download { background:#10b981; color:#fff; padding:6px 12px; border-radius:12px; text-decoration:none; }
a.download:hover { background:#059669; }
a.delete { background:#dc3545; color:#fff; padding:6px 12px; border-radius:12px; text-decoration:none; }
a.delete:hover { background:#c82333; transform:scale(1.03); }

/* Responsive */
@media screen and (max-width:768px){
    form select, form input[type="file"] { width:100%; }
    table, thead, tbody, th, td, tr { display:block; }
    th { display:none; }
    td { padding:10px; border:none; position:relative; padding-left:50%; }
    td::before { content: attr(data-label); position:absolute; left:10px; font-weight:bold; color:#00c6ff; }
}
</style>
</head>
<body>

<header>
    <h1>Upload & Manage Payment Files</h1>
    <a href="student_dashboard.php" class="back-btn">Back</a>
</header>

<div class="container">
<p class="msg"><?= $msg ?></p>

<form method="post" enctype="multipart/form-data">
    <select name="course_id" required>
        <option value="">Select Course</option>
        <?php
        $courses = $conn->query("SELECT id,title FROM courses");
        while($c = $courses->fetch_assoc()){
            echo "<option value='{$c['id']}'>" . htmlspecialchars($c['title']) . "</option>";
        }
        ?>
    </select>
    <input type="file" name="file" required>
    <button type="submit" name="upload">Upload</button>
</form>

<table>
<thead>
<tr>
<th>#</th>
<th>Course</th>
<th>File</th>
<th>Uploaded At</th>
<th>Actions</th>
</tr>
</thead>
<tbody>
<?php if($files->num_rows>0): $i=1; while($f=$files->fetch_assoc()): ?>
<tr>
<td><?=$i?></td>
<td data-label="Course"><?=htmlspecialchars($f['title'])?></td>
<td data-label="File"><a href="<?=$f['file_path']?>" target="_blank">View</a></td>
<td data-label="Uploaded At"><?=$f['uploaded_at']?></td>
<td data-label="Actions">
<a href="<?=$f['file_path']?>" download class="download">Download</a>
<a href="?delete_id=<?=$f['id']?>" class="delete" onclick="return confirm('Delete this file?')">Delete</a>
</td>
</tr>
<?php $i++; endwhile; else: ?>
<tr><td colspan="5" style="text-align:center;">No files uploaded yet.</td></tr>
<?php endif; ?>
</tbody>
</table>

</div>
</body>
</html>
