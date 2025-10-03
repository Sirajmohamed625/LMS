<?php
session_start();
include 'db.php';

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$message = "";

// Fetch current user details
$stmt = $conn->prepare("SELECT username, email, city FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $new_username = trim($_POST['username']);
    $new_city = trim($_POST['city']);
    $new_password = trim($_POST['password']);

    if (!empty($new_password)) {
        $hashed_password = password_hash($new_password, PASSWORD_BCRYPT);
        $update = $conn->prepare("UPDATE users SET username=?, city=?, password=? WHERE id=?");
        $update->bind_param("sssi", $new_username, $new_city, $hashed_password, $user_id);
    } else {
        $update = $conn->prepare("UPDATE users SET username=?, city=? WHERE id=?");
        $update->bind_param("ssi", $new_username, $new_city, $user_id);
    }

    if ($update->execute()) {
        $message = "✅ Profile updated successfully!";
        $_SESSION['username'] = $new_username;
    } else {
        $message = "❌ Error updating profile!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Profile</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #121212;
            color: #eee;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .profile-container {
            background: #1e1e1e;
            padding: 30px;
            border-radius: 15px;
            width: 400px;
        }
        h2 {
            text-align: center;
            color: #00c6ff;
            margin-bottom: 20px;
        }
        .msg {
            text-align: center;
            margin-bottom: 15px;
            color: #0f0;
        }
        form input {
            width: 100%;
            padding: 12px;
            margin: 8px 0;
            border: none;
            border-radius: 10px;
            background: #262626;
            color: #eee;
        }
        form input::placeholder {
            color: #aaa;
        }
        button {
            width: 100%;
            padding: 12px;
            background: #00c6ff;
            border: none;
            border-radius: 10px;
            font-weight: bold;
            cursor: pointer;
        }
        button:hover {
            background: #0099cc;
            color: #fff;
        }
        .footer-text {
            text-align: center;
            margin-top: 15px;
            font-size: 12px;
            color: #888;
        }
        .back-btn {
            display: block;
            text-align: center;
            margin-top: 10px;
            color: #00c6ff;
            text-decoration: none;
        }
        .back-btn:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="profile-container">
        <h2>Update Profile</h2>
        <?php if ($message != "") { echo "<div class='msg'>$message</div>"; } ?>

        <form method="POST">
            <input type="text" name="username" value="<?= htmlspecialchars($user['username']) ?>" required>
            <input type="email" value="<?= htmlspecialchars($user['email']) ?>" disabled>
            <input type="text" name="city" value="<?= htmlspecialchars($user['city']) ?>" placeholder="Enter your city">
            <input type="password" name="password" placeholder="New Password (leave blank to keep old)">
            <button type="submit">Update Profile</button>
        </form>
        <a href="student_dashboard.php" class="back-btn"> Back</a>
        <p class="footer-text">© <?= date("Y") ?> LMS</p>
    </div>
</body>
</html>
