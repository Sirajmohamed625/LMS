<?php
session_start();
include 'db.php';

// PhpSpreadsheet
require 'vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

// Only staff/admin allowed
if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['admin','staff'])) {
    header("Location: login.php");
    exit;
}

// Fetch students and courses
$students = $conn->query("SELECT id, username FROM users WHERE role='student' ORDER BY username ASC");
$courses = $conn->query("SELECT id, title FROM courses ORDER BY title ASC");

// Initialize message
$msg = "";

// Handle form submission (insert/update)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['student_ids']) && isset($_POST['course_ids'])) {
    $student_ids = $_POST['student_ids'];
    $course_ids = $_POST['course_ids'];
    $total_amount = floatval($_POST['total_amount']);
    $paid_amount = floatval($_POST['paid_amount']);
    $status = $_POST['status'];

    foreach ($student_ids as $student_id) {
        $student_id = intval($student_id);
        foreach ($course_ids as $course_id) {
            $course_id = intval($course_id);

            // Check if payment exists for current month/year
            $stmt = $conn->prepare("SELECT id FROM payments WHERE student_id=? AND course_id=? AND MONTH(payment_date)=MONTH(CURDATE()) AND YEAR(payment_date)=YEAR(CURDATE())");
            $stmt->bind_param("ii",$student_id,$course_id);
            $stmt->execute();
            $res = $stmt->get_result();

            if($res->num_rows > 0){
                // Update existing
                $upd = $conn->prepare("UPDATE payments SET total_amount=?, paid_amount=?, status=?, payment_date=CURDATE() WHERE student_id=? AND course_id=? AND MONTH(payment_date)=MONTH(CURDATE()) AND YEAR(payment_date)=YEAR(CURDATE())");
                $upd->bind_param("dssii",$total_amount,$paid_amount,$status,$student_id,$course_id);
                $upd->execute();
            } else {
                // Insert new
                $ins = $conn->prepare("INSERT INTO payments (student_id, course_id, total_amount, paid_amount, status, payment_date) VALUES (?, ?, ?, ?, ?, CURDATE())");
                $ins->bind_param("iidds",$student_id,$course_id,$total_amount,$paid_amount,$status);
                $ins->execute();
            }
        }
    }
    $msg = "Payments updated successfully!";
}

// Fetch all payments
$payments_stmt = $conn->prepare("SELECT p.*, u.username, c.title AS course_title FROM payments p JOIN users u ON p.student_id=u.id JOIN courses c ON p.course_id=c.id ORDER BY p.payment_date DESC");
$payments_stmt->execute();
$payments = $payments_stmt->get_result();

// Excel download
if(isset($_GET['download']) && $_GET['download']=='excel'){
    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();
    $sheet->setCellValue('A1','Student');
    $sheet->setCellValue('B1','Course');
    $sheet->setCellValue('C1','Total');
    $sheet->setCellValue('D1','Paid');
    $sheet->setCellValue('E1','Due');
    $sheet->setCellValue('F1','Status');
    $sheet->setCellValue('G1','Payment Date');

    $row=2;
    while($p = $payments->fetch_assoc()){
        $sheet->setCellValue("A$row",$p['username']);
        $sheet->setCellValue("B$row",$p['course_title']);
        $sheet->setCellValue("C$row",$p['total_amount']);
        $sheet->setCellValue("D$row",$p['paid_amount']);
        $sheet->setCellValue("E$row",($p['total_amount']-$p['paid_amount']));
        $sheet->setCellValue("F$row",$p['status']);
        $sheet->setCellValue("G$row",$p['payment_date']);
        $row++;
    }

    header('Content-Type: application/vnd.ms-excel');
    header('Content-Disposition: attachment;filename="payments.xlsx"');
    header('Cache-Control: max-age=0');
    $writer = new Xlsx($spreadsheet);
    $writer->save('php://output');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Update Payments</title>
<style>
body{background:#121212;color:#f5f5f5;font-family:Arial,sans-serif;margin:0;padding:0;}
.container{width:95%;margin:auto;padding:20px;}
h2{text-align:center;color:#00bcd4;}
form{background:#1e1e1e;padding:20px;border-radius:10px;margin-bottom:30px;}
label{display:block;margin-top:10px;color:#ccc;}
select,input,button{width:100%;padding:10px;margin-top:5px;border-radius:6px;border:none;font-size:16px;}
select,input{background:#2c2c2c;color:#fff;}
button{background:#00bcd4;color:#fff;font-weight:bold;cursor:pointer;margin-top:15px;}
button:hover{background:#0097a7;}
table{width:100%;border-collapse:collapse;background:#1e1e1e;border-radius:10px;overflow:hidden;}
table th, table td{padding:12px;text-align:left;}
table th{background:#00bcd4;color:#fff;}
table tr:nth-child(even){background:#2c2c2c;}
.msg{text-align:center;padding:10px;background:#2e7d32;margin-bottom:15px;border-radius:6px;}
.back-btn{display:inline-block;padding:8px 15px;background:#444;color:#fff;border-radius:6px;text-decoration:none;margin-bottom:20px;}
.back-btn:hover{background:#666;}
a.update-btn{color:#00e676;text-decoration:none;}
a.update-btn:hover{text-decoration:underline;}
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
<a href="staff_dashboard.php" class="back-btn">⬅ Back</a>
<h2>Add/Update Payments</h2>
<?php if(!empty($msg)) echo "<div class='msg'>$msg</div>"; ?>

<form method="POST">
<label>Select Students</label>
<select name="student_ids[]" multiple required>
<?php 
$students->data_seek(0);
while($s = $students->fetch_assoc()):
?>
<option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['username']) ?></option>
<?php endwhile; ?>
</select>

<label>Select Courses</label>
<select name="course_ids[]" multiple required>
<?php 
$courses->data_seek(0);
while($c = $courses->fetch_assoc()):
?>
<option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['title']) ?></option>
<?php endwhile; ?>
</select>

<label>Total Amount</label>
<input type="number" step="0.01" name="total_amount" required>

<label>Paid Amount</label>
<input type="number" step="0.01" name="paid_amount" required>

<label>Status</label>
<select name="status" required>
<option value="pending">Pending</option>
<option value="finished">Finished</option>
</select>

<button type="submit">Add/Update Payment</button>
</form>

<a href="updatepayment.php?download=excel" class="back-btn">Download Excel</a>

<h2>Payment History</h2>
<table>
<tr>
<th>Student</th>
<th>Course</th>
<th>Total</th>
<th>Paid</th>
<th>Due</th>
<th>Status</th>
<th>Payment Date</th>
<th>Action</th>
</tr>
<?php while($p = $payments->fetch_assoc()): ?>
<tr>
<td><?= htmlspecialchars($p['username']) ?></td>
<td><?= htmlspecialchars($p['course_title']) ?></td>
<td><?= number_format($p['total_amount'],2) ?></td>
<td><?= number_format($p['paid_amount'],2) ?></td>
<td><?= number_format($p['total_amount']-$p['paid_amount'],2) ?></td>
<td><?= ucfirst($p['status']) ?></td>
<td><?= $p['payment_date'] ?></td>
<td><a href="updatepayment.php?edit_id=<?= $p['id'] ?>" class="update-btn">Update</a></td>
</tr>
<?php endwhile; ?>
</table>
</div>
</body>
</html>
