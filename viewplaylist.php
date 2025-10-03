<?php
session_start();
include 'db.php';

// Only allow students
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
    header("Location: index.php");
    exit;
}

$student_id = $_SESSION['user_id'];

// Fetch courses for which student has videos
$stmt = $conn->prepare("
    SELECT DISTINCT c.id, c.title
    FROM vdo v
    JOIN courses c ON v.course_id = c.id
    WHERE v.student_id = ?
");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$courses_result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Playlist</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
body {
    font-family: Arial, sans-serif;
    background: #1a1a1a;
    color: #eee;
    margin: 0;
    padding: 0;
}
.container {
    width: 95%;
    max-width: 900px;
    margin: 20px auto;
    background: #262626;
    padding: 25px;
    border-radius: 15px;
}
h2, h3 {
    color: #00c6ff;
    text-align: center;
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
.video-card {
    background: #1f1f1f;
    margin: 15px 0;
    padding: 15px;
    border-radius: 12px;
}
.video-card iframe, .video-card a {
    width: 100%;
    max-width: 100%;
    border-radius: 8px;
}
.video-title {
    margin-bottom: 8px;
    color: #00c6ff;
}
@media screen and (max-width:768px) {
    .container { padding: 15px; }
    .video-card { padding: 10px; }
}
</style>
</head>
<body>
<div class="container">
    <a class="back-btn" href="javascript:history.back()">← Back</a>
    <h2>My Playlist</h2>

    <?php while($course = $courses_result->fetch_assoc()): ?>
        <h3><?= htmlspecialchars($course['title']) ?></h3>
        <?php
        $stmt2 = $conn->prepare("
            SELECT * FROM vdo 
            WHERE student_id = ? AND course_id = ? AND expiry_date >= CURDATE()
        ");
        $stmt2->bind_param("ii", $student_id, $course['id']);
        $stmt2->execute();
        $videos = $stmt2->get_result();
        if($videos->num_rows === 0){
            echo "<p>No available videos.</p>";
        } else {
            while($video = $videos->fetch_assoc()):
        ?>
            <div class="video-card">
                <div class="video-title"><?= htmlspecialchars($video['title']) ?></div>
                <?php
                $link = $video['video_link'];
                // YouTube link embed
                if(strpos($link,'youtube.com') !== false || strpos($link,'youtu.be') !== false){
                    // Convert to embed link if needed
                    if(preg_match("/(?:v=|\/)([a-zA-Z0-9_-]{11})/", $link, $matches)){
                        $video_id = $matches[1];
                        echo "<iframe src='https://www.youtube.com/embed/$video_id' frameborder='0' allowfullscreen></iframe>";
                    } else {
                        echo "<a href='$link' target='_blank'>Watch Video</a>";
                    }
                }
                // Google Drive embed
                elseif(strpos($link,'drive.google.com') !== false){
                    if(preg_match("/file\/d\/([a-zA-Z0-9_-]+)\//", $link, $matches)){
                        $file_id = $matches[1];
                        echo "<iframe src='https://drive.google.com/file/d/$file_id/preview' frameborder='0' allowfullscreen></iframe>";
                    } else {
                        echo "<a href='$link' target='_blank'>Watch Video</a>";
                    }
                }
                else{
                    echo "<a href='$link' target='_blank'>Watch Video</a>";
                }
                ?>
            </div>
        <?php endwhile; } ?>
    <?php endwhile; ?>
</div>
</body>
</html>
