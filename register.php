<?php
session_start();
include 'db.php';

// Excel library (must be installed via Composer)
require 'vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

// Only allow admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// Fetch registrations with user + course info
$sql = "
    SELECT r.*, u.username, u.city, c.title AS course_title 
    FROM registrations r
    JOIN users u ON r.student_id = u.id
    JOIN courses c ON r.course_id = c.id
    ORDER BY c.title, r.created_at DESC
";
$result = $conn->query($sql);

// Handle Excel download
if (isset($_GET['download']) && $_GET['download'] === 'excel') {
    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    // Headers
    $sheet->setCellValue('A1', 'ID')
          ->setCellValue('B1', 'Student Name')
          ->setCellValue('C1', 'Username')
          ->setCellValue('D1', 'Course')
          ->setCellValue('E1', 'Email')
          ->setCellValue('F1', 'Phone')
          ->setCellValue('G1', 'Age')
          ->setCellValue('H1', 'City')
          ->setCellValue('I1', 'Qualifications')
          ->setCellValue('J1', 'Registered At');

    // Fill data
    $row = 2;
    if ($result && $result->num_rows > 0) {
        mysqli_data_seek($result, 0); // reset pointer
        while ($reg = $result->fetch_assoc()) {
            $sheet->setCellValue('A'.$row, $reg['id']);
            $sheet->setCellValue('B'.$row, $reg['student_name']);
            $sheet->setCellValue('C'.$row, $reg['username']);
            $sheet->setCellValue('D'.$row, $reg['course_title']);
            $sheet->setCellValue('E'.$row, $reg['email']);
            $sheet->setCellValue('F'.$row, $reg['phone']);
            $sheet->setCellValue('G'.$row, $reg['age']);
            $sheet->setCellValue('H'.$row, $reg['city']);
            $sheet->setCellValue('I'.$row, $reg['qualifications']);
            $sheet->setCellValue('J'.$row, $reg['created_at']);
            $row++;
        }
    }

    // Download Excel
    header('Content-Type: application/vnd.ms-excel');
    header('Content-Disposition: attachment;filename="registrations.xlsx"');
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
    <title>Registrations - Admin</title>
    <style>
        body {
            background-color: #121212;
            color: #f1f1f1;
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
        }
        h2 {
            text-align: center;
            color: #00bcd4;
        }
        .btn {
            display: inline-block;
            padding: 10px 15px;
            margin: 10px 5px;
            background-color: #00bcd4;
            color: white;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            font-size: 14px;
        }
        .btn:hover {
            background-color: #008c9e;
        }
        .table-container {
            overflow-x: auto;
            margin-top: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background-color: #1e1e1e;
        }
        th, td {
            border: 1px solid #333;
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #00bcd4;
            color: #fff;
        }
        tr:nth-child(even) {
            background-color: #2a2a2a;
        }
        tr:hover {
            background-color: #333;
        }
        @media(max-width: 768px) {
            table, thead, tbody, th, td, tr {
                display: block;
            }
            th {
                position: sticky;
                top: 0;
            }
            td {
                padding: 10px;
                border: none;
                border-bottom: 1px solid #333;
            }
        }
    </style>
</head>
<body>
    <h2>Student Registrations</h2>
    <a href="register.php?download=excel" class="btn">Download Excel</a>
    <a href="admin_dashboard.php" class="btn">Back</a>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Student Name</th>
                    <th>Username</th>
                    <th>Course</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Age</th>
                    <th>City</th>
                    <th>Qualifications</th>
                    <th>Registered At</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php while ($reg = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $reg['id'] ?></td>
                            <td><?= htmlspecialchars($reg['student_name']) ?></td>
                            <td><?= htmlspecialchars($reg['username']) ?></td>
                            <td><?= htmlspecialchars($reg['course_title']) ?></td>
                            <td><?= htmlspecialchars($reg['email']) ?></td>
                            <td><?= htmlspecialchars($reg['phone']) ?></td>
                            <td><?= $reg['age'] ?></td>
                            <td><?= htmlspecialchars($reg['city']) ?></td>
                            <td><?= htmlspecialchars($reg['qualifications']) ?></td>
                            <td><?= $reg['created_at'] ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="10">No registrations found</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
