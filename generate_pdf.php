<?php
include 'config.php';

if(!isset($_GET['receipt_id'])) {
    die("Invalid Request");
}

$receipt_id = (int)$_GET['receipt_id'];

$stmt = $pdo->prepare("SELECT p.*, s.student_name, s.father_name, s.phone, s.reg_number, ft.fee_name 
                       FROM payments p 
                       JOIN students s ON p.student_id = s.id 
                       JOIN fees f ON p.fee_id = f.id 
                       JOIN fee_types ft ON f.fee_type_id = ft.id 
                       WHERE p.id = ?");
$stmt->execute([$receipt_id]);
$row = $stmt->fetch();

if(!$row) {
    die("Receipt Not Found");
}
?>

<!DOCTYPE html>
<html lang="ur">
<head>
    <meta charset="UTF-8">
    <title>Receipt #<?= $row['receipt_no'] ?></title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap');
        
        body {
            font-family: 'Roboto', Arial, sans-serif;
            background: #f4f4f4;
            margin: 0;
            padding: 20px;
        }
        .receipt {
            width: 900px;
            margin: 20px auto;
            background: white;
            border: 12px solid #1a0033;
            padding: 60px 70px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.2);
            position: relative;
        }
        .header {
            text-align: center;
            border-bottom: 6px double #1a0033;
            padding-bottom: 30px;
            margin-bottom: 40px;
        }
        .academy-name {
            font-size: 38px;
            font-weight: 700;
            color: #1a0033;
            letter-spacing: 3px;
        }
        .tagline {
            font-size: 17px;
            color: #444;
            margin-top: 8px;
        }
        .receipt-no {
            position: absolute;
            top: 55px;
            right: 70px;
            font-size: 19px;
            color: #c62828;
            font-weight: bold;
        }
        table {
            width: 100%;
            margin: 35px 0;
            border-collapse: collapse;
        }
        th, td {
            padding: 16px 15px;
            border-bottom: 1px solid #ddd;
        }
        th {
            background: #f8f9fa;
            color: #1a0033;
            width: 40%;
        }
        .amount {
            font-size: 29px;
            font-weight: 700;
            color: #1b5e20;
        }
        .stamp {
            position: absolute;
            top: 220px;
            right: 100px;
            color: #c62828;
            font-size: 52px;
            font-weight: bold;
            border: 8px solid #c62828;
            padding: 15px 45px;
            border-radius: 50%;
            transform: rotate(-18deg);
            opacity: 0.8;
        }
        .footer {
            margin-top: 80px;
            text-align: center;
            color: #555;
            font-size: 15px;
        }
    </style>
</head>
<body>
    <div class="receipt">
        <div class="receipt-no">
            Receipt No: <b><?= $row['receipt_no'] ?></b>
        </div>

        <div class="header">
            <h1 class="academy-name">CYBER VILLAGE ACADEMY OF IT</h1>
            <p class="tagline">Daharki, Sindh | Recognized Institute</p>
        </div>

        <div class="stamp">PAID</div>

        <table>
            <tr>
                <th>Student Name</th>
                <td><?= htmlspecialchars($row['student_name']) ?></td>
            </tr>
            <tr>
                <th>Father Name</th>
                <td><?= htmlspecialchars($row['father_name']) ?></td>
            </tr>
            <tr>
                <th>Registration No</th>
                <td><?= $row['reg_number'] ?></td>
            </tr>
            <tr>
                <th>Fee Type</th>
                <td><?= htmlspecialchars($row['fee_name']) ?></td>
            </tr>
            <tr>
                <th>Payment Date</th>
                <td><?= date('d-m-Y | h:i A', strtotime($row['paid_at'])) ?></td>
            </tr>
            <tr>
                <th>Amount Paid</th>
                <td class="amount">Rs. <?= number_format($row['amount']) ?> /-</td>
            </tr>
        </table>

        <div class="footer">
            <p>This is a computer generated official receipt.</p>
            <p><strong>Cyber Village Academy of IT Daharki</strong></p>
            <p>Thank you for your payment!</p>
        </div>
    </div>
</body>
</html>