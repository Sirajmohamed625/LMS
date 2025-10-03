<?php
session_start();
include 'db.php';

$message = "";

// Fetch students
$studentsArray = [];
$result = $conn->query("SELECT id, username FROM users WHERE role='student'");
while($row = $result->fetch_assoc()) $studentsArray[] = $row;

// Fetch courses
$coursesArray = [];
$result2 = $conn->query("SELECT id, title FROM courses");
while($row2 = $result2->fetch_assoc()) $coursesArray[] = $row2;

// Add video
if(isset($_POST['add_video'])){
    $title = trim($_POST['title']);
    $link = trim($_POST['video_link']);
    $student_ids = $_POST['student_ids']; // array of students
    $course_id = $_POST['course_id'];
    $expiry_date = $_POST['expiry_date'];

    foreach($student_ids as $student_id){
        $stmt = $conn->prepare("INSERT INTO vdo (title, video_link, student_id, course_id, expiry_date) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssiis", $title, $link, $student_id, $course_id, $expiry_date);
        $stmt->execute();
    }
    $message = "✅ Video added successfully for selected students!";
}

// Delete video
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    $conn->query("DELETE FROM vdo WHERE id=$id");
    header("Location: addplaylist.php");
    exit;
}

// Edit video
if(isset($_POST['edit_video'])){
    $id = $_POST['video_id'];
    $title = trim($_POST['title']);
    $link = trim($_POST['video_link']);
    $student_id = $_POST['student_id'];
    $course_id = $_POST['course_id'];
    $expiry_date = $_POST['expiry_date'];

    $stmt = $conn->prepare("UPDATE vdo SET title=?, video_link=?, student_id=?, course_id=?, expiry_date=? WHERE id=?");
    $stmt->bind_param("ssiiii", $title, $link, $student_id, $course_id, $expiry_date, $id);
    $stmt->execute();
    $message = "✅ Video updated successfully!";
}

// Fetch videos
$videos = $conn->query("SELECT v.*, u.username, c.title as course_title FROM vdo v JOIN users u ON v.student_id=u.id JOIN courses c ON v.course_id=c.id ORDER BY v.created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Playlist - LMS</title>
<link rel="stylesheet" href="css/dashboard.css">
<style>
body { background:#1a1a1a; color:#eee; font-family: Arial,sans-serif; }
.container { width:90%; max-width:1100px; margin:20px auto; background:#262626; padding:25px; border-radius:12px; }
h2 { text-align:center; color:#00c6ff; margin-bottom:20px; }
a.back-btn { display:inline-block; background:#333; color:#00c6ff; padding:8px 15px; border-radius:8px; text-decoration:none; margin-bottom:20px; transition:0.3s; }
a.back-btn:hover { background:#00c6ff; color:#fff; }

/* Form */
form { background:#1f1f1f; padding:20px; border-radius:10px; margin-bottom:30px; display:flex; flex-wrap:wrap; gap:10px; }
input, select, button { padding:10px; border-radius:6px; border:none; outline:none; font-size:14px; }
input, select { background:#333; color:#eee; flex:1; min-width:140px; }
select[multiple] { height:120px; }
/* Multi-select scroll */
select[multiple] option { padding:5px; }
button { background:#00c6ff; color:#fff; cursor:pointer; transition:0.3s; }
button:hover { background:#0094cc; }

/* Table */
table { width:100%; border-collapse:collapse; background:#2a2a2a; border-radius:10px; overflow:hidden; }
th, td { padding:12px; text-align:left; border-bottom:1px solid #444; }
th { background:#333; color:#00c6ff; }
.actions a, .actions button { display:inline-block; padding:6px 12px; border-radius:6px; text-decoration:none; margin-right:8px; font-size:14px; cursor:pointer; }
.edit-btn { background:#00c6ff; color:#fff; border:none; }
.edit-btn:hover { background:#0094cc; }
.delete-btn { background:#e74c3c; color:#fff; border:none; }
.delete-btn:hover { background:#c0392b; }
.download-btn { background:#00ff99; color:#1a1a1a; text-decoration:none; padding:6px 12px; border-radius:6px; }
.download-btn:hover { background:#00cc77; }

/* Modal */
.modal { display:none; position:fixed; z-index:10; left:0; top:0; width:100%; height:100%; overflow:auto; background:rgba(0,0,0,0.8); }
.modal-content { background:#262626; margin:10% auto; padding:20px; border-radius:10px; width:90%; max-width:500px; }
.close { color:#ccc; float:right; font-size:28px; font-weight:bold; cursor:pointer; }
.close:hover { color:#fff; }

/* Responsive */
@media screen and (max-width:768px){
    form input, form select, form button, table, th, td { width:100%; display:block; }
    th { display:none; }
    td { padding-left:50%; position:relative; }
    td::before { content: attr(data-label); position:absolute; left:10px; font-weight:bold; color:#00c6ff; }
}
</style>
</head>
<body>
<div class="container">
<a href="javascript:history.back()" class="back-btn">← Back</a>
<h2>Add / Manage Videos</h2>
<?php if($message != "") echo "<p style='color:#00ff99;'>$message</p>"; ?>

<!-- Add Video Form -->
<form method="POST" action="">
    <input type="text" name="title" placeholder="Video Title" required>
    <input type="text" name="video_link" placeholder="YouTube / Google Drive Link" required>
    <select name="student_ids[]" multiple required>
        <?php foreach($studentsArray as $student){ ?>
            <option value="<?= $student['id'] ?>"><?= $student['username'] ?></option>
        <?php } ?>
    </select>
    <select name="course_id" required>
        <option value="">Select Course</option>
        <?php foreach($coursesArray as $course){ ?>
            <option value="<?= $course['id'] ?>"><?= $course['title'] ?></option>
        <?php } ?>
    </select>
    <input type="date" name="expiry_date" required>
    <button type="submit" name="add_video">Add Video</button>
</form>

<!-- Videos Table -->
<table>
<tr>
<th>ID</th>
<th>Title</th>
<th>Student</th>
<th>Course</th>
<th>Link</th>
<th>Expiry</th>
<th>Actions</th>
</tr>
<?php foreach($videos as $video){ ?>
<tr>
<td data-label="ID"><?= $video['id'] ?></td>
<td data-label="Title"><?= $video['title'] ?></td>
<td data-label="Student"><?= $video['username'] ?></td>
<td data-label="Course"><?= $video['course_title'] ?></td>
<td data-label="Link"><a href="<?= $video['video_link'] ?>" target="_blank" class="download-btn">Watch</a></td>
<td data-label="Expiry"><?= $video['expiry_date'] ?></td>
<td data-label="Actions" class="actions">
    <button class="edit-btn" onclick="openModal(<?= $video['id'] ?>)">Edit</button>
    <a href="addplaylist.php?delete=<?= $video['id'] ?>" class="delete-btn" onclick="return confirm('Delete this video?')">Delete</a>
</td>
</tr>
<?php } ?>
</table>
</div>

<!-- Edit Modal (same as before, single student selection) -->
<div id="editModal" class="modal">
  <div class="modal-content">
    <span class="close" onclick="closeModal()">&times;</span>
    <form method="POST" id="editForm">
        <input type="hidden" name="video_id" id="video_id">
        <input type="text" name="title" id="video_title" placeholder="Video Title" required>
        <input type="text" name="video_link" id="video_link" placeholder="YouTube / Google Drive Link" required>
        <select name="student_id" id="video_student" required></select>
        <select name="course_id" id="video_course" required></select>
        <input type="date" name="expiry_date" id="video_expiry" required>
        <button type="submit" name="edit_video">Update Video</button>
    </form>
  </div>
</div>

<script>
let students = <?php echo json_encode($studentsArray); ?>;
let courses = <?php echo json_encode($coursesArray); ?>;
let videos = <?php echo json_encode($videos); ?>;

function openModal(id){
    let video = videos.find(v => v.id == id);
    document.getElementById('video_id').value = video.id;
    document.getElementById('video_title').value = video.title;
    document.getElementById('video_link').value = video.video_link;
    document.getElementById('video_expiry').value = video.expiry_date;

    // Populate students
    let studentSelect = document.getElementById('video_student');
    studentSelect.innerHTML = "";
    students.forEach(s => {
        let selected = (s.id==video.student_id) ? "selected" : "";
        studentSelect.innerHTML += `<option value="${s.id}" ${selected}>${s.username}</option>`;
    });

    // Populate courses
    let courseSelect = document.getElementById('video_course');
    courseSelect.innerHTML = "";
    courses.forEach(c => {
        let selected = (c.id==video.course_id) ? "selected" : "";
        courseSelect.innerHTML += `<option value="${c.id}" ${selected}>${c.title}</option>`;
    });

    document.getElementById('editModal').style.display = "block";
}

function closeModal(){
    document.getElementById('editModal').style.display = "none";
}

window.onclick = function(event) {
  if(event.target == document.getElementById('editModal')){
      closeModal();
  }
}
</script>
</body>
</html>
