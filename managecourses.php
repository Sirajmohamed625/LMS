<?php
include 'db.php';

// Handle Add / Update Course
if (isset($_POST['save_course'])) {
    $id = $_POST['id'] ?? '';
    $title = $_POST['title'];
    $description = $_POST['description'];
    $fees = $_POST['fees'];
    $start_date = $_POST['start_date'];
    $instructor = $_POST['instructor'];
    $contact = $_POST['contact'];

    if ($id) {
        // Update
        $stmt = $conn->prepare("UPDATE courses SET title=?, description=?, fees=?, start_date=?, instructor=?, contact=? WHERE id=?");
        $stmt->bind_param("ssdsssi", $title, $description, $fees, $start_date, $instructor, $contact, $id);
        $stmt->execute();
    } else {
        // Insert
        $stmt = $conn->prepare("INSERT INTO courses (title, description, fees, start_date, instructor, contact) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssdsss", $title, $description, $fees, $start_date, $instructor, $contact);
        $stmt->execute();
    }
    header("Location: managecourses.php");
    exit;
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM courses WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: managecourses.php");
    exit;
}

// Fetch courses
$result = $conn->query("SELECT * FROM courses ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Courses</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #eee;
            color: #eee;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 85%;
            margin: 30px auto;
            background: #1e1e1e;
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
        input, textarea {
            width: 100%;
            padding: 10px;
            margin: 6px 0;
            border-radius: 6px;
            border: none;
            background: #333;
            color: #eee;
        }
        button {
            background: #00c6ff;
            color: #fff;
            border: none;
            padding: 10px 18px;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.3s;
        }
        button:hover {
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
            padding: 6px 12px;
            border-radius: 6px;
            text-decoration: none;
            margin-right: 8px; /* Gap between buttons */
            font-size: 14px;
        }
        .edit-btn {
            background: #00c6ff;
            color: #fff;
        }
        .edit-btn:hover {
            background: #0094cc;
        }
        .delete-btn {
            background: #e74c3c;
            color: #fff;
        }
        .delete-btn:hover {
            background: #c0392b;
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="admin_dashboard.php" class="back-btn">⬅ Back</a>
        <h1>Manage Courses / Packages</h1>

        <h2>Add / Update Course</h2>
        <form method="POST">
            <input type="hidden" name="id" id="course_id">
            <input type="text" name="title" id="title" placeholder="Course Title" required>
            <textarea name="description" id="description" placeholder="Course Description" required></textarea>
            <input type="number" step="0.01" name="fees" id="fees" placeholder="Course Fees" required>
            <input type="date" name="start_date" id="start_date" required>
            <input type="text" name="instructor" id="instructor" placeholder="Instructor Name" required>
            <input type="text" name="contact" id="contact" placeholder="Contact Number" required>
            <button type="submit" name="save_course">Save Course</button>
        </form>

        <h2>Existing Courses</h2>
        <table>
            <tr>
                <th>Title</th>
                <th>Description</th>
                <th>Fees</th>
                <th>Start Date</th>
                <th>Instructor</th>
                <th>Contact</th>
                <th>Actions</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['title']) ?></td>
                <td><?= htmlspecialchars($row['description']) ?></td>
                <td><?= htmlspecialchars($row['fees']) ?></td>
                <td><?= htmlspecialchars($row['start_date']) ?></td>
                <td><?= htmlspecialchars($row['instructor']) ?></td>
                <td><?= htmlspecialchars($row['contact']) ?></td>
                <td class="actions">
                    <a href="javascript:void(0)" class="edit-btn" 
                       onclick="editCourse(<?= $row['id'] ?>, '<?= htmlspecialchars(addslashes($row['title'])) ?>', '<?= htmlspecialchars(addslashes($row['description'])) ?>', '<?= $row['fees'] ?>', '<?= $row['start_date'] ?>', '<?= htmlspecialchars(addslashes($row['instructor'])) ?>', '<?= htmlspecialchars(addslashes($row['contact'])) ?>')">Edit</a>
                    <a href="?delete=<?= $row['id'] ?>" class="delete-btn" onclick="return confirm('Delete this course?')">Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>

    <script>
        function editCourse(id, title, description, fees, start_date, instructor, contact) {
            document.getElementById('course_id').value = id;
            document.getElementById('title').value = title;
            document.getElementById('description').value = description;
            document.getElementById('fees').value = fees;
            document.getElementById('start_date').value = start_date;
            document.getElementById('instructor').value = instructor;
            document.getElementById('contact').value = contact;
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    </script>
</body>
</html>
