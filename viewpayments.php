<?php
session_start();
include 'db.php';

// Only allow students
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'student') {
    header("Location: login.php");
    exit;
}

$student_id = $_SESSION['user_id'] ?? 0;

// Fetch only this student's payments
$stmt = $conn->prepare("
    SELECT p.total_amount, p.paid_amount, p.status, p.payment_date, c.title AS course_title
    FROM payments p
    JOIN courses c ON p.course_id = c.id
    WHERE p.student_id=?
    ORDER BY p.payment_date DESC
");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$payments = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Payments</title>
<style>
body{background:#121212;color:#f5f5f5;font-family:Arial,sans-serif;margin:0;padding:0;}
.container{width:95%;margin:auto;padding:20px;}
h2{text-align:center;color:#00bcd4;margin-bottom:20px;}
.back-btn{display:inline-block;padding:8px 15px;background:#444;color:#fff;border-radius:6px;text-decoration:none;margin-bottom:20px;}
.back-btn:hover{background:#666;}
table{width:100%;border-collapse:collapse;background:#1e1e1e;border-radius:10px;overflow:hidden;}
table th, table td{padding:12px;text-align:left;}
table th{background:#00bcd4;color:#fff;}
table tr:nth-child(even){background:#2c2c2c;}
@media (max-width:768px){
table,thead,tbody,th,td,tr{display:block;}
table th{display:none;}
table td{padding:10px;border-bottom:1px solid #333;}
table tr{margin-bottom:15px;background:#2c2c2c;border-radius:8px;}
}
</style>
</head>
<body>
<div class="container">
<a href="student_dashboard.php" class="back-btn">⬅ Back</a>
<h2>My Payment Status</h2>
<table>
<tr>
<th>Course</th>
<th>Total</th>
<th>Paid</th>
<th>Due</th>
<th>Status</th>
<th>Payment Date</th>
</tr>
<?php if($payments->num_rows > 0): ?>
<?php while($p = $payments->fetch_assoc()): ?>
<tr>
<td><?= htmlspecialchars($p['course_title']) ?></td>
<td><?= number_format($p['total_amount'],2) ?></td>
<td><?= number_format($p['paid_amount'],2) ?></td>
<td><?= number_format($p['total_amount']-$p['paid_amount'],2) ?></td>
<td><?= ucfirst($p['status']) ?></td>
<td><?= $p['payment_date'] ?></td>
</tr>
<?php endwhile; ?>
<?php else: ?>
<tr><td colspan="6" style="text-align:center;">No payment records found.</td></tr>
<?php endif; ?>
</table>
</div>
</body>
</html>
