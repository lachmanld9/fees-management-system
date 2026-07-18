<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="ur" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payments - Academy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body { background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%); }
        .sidebar { background: #2c3e50; height: 100vh; color: white; }
        .card { border-radius: 15px; box-shadow: 0 8px 25px rgba(0,0,0,0.1); }
        table { background: white; border-radius: 10px; }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <?php include 'sidebar.php'; ?>

        <div class="col-md-9 col-lg-10 p-4">
            <h2><i class="fas fa-money-bill-wave"></i> All Payments</h2>

            <div class="card p-4">
                <table class="table table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Receipt No</th>
                            <th>Student</th>
                            <th>Amount</th>
                            <th>Method</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql = "SELECT p.*, s.student_name, s.reg_number 
                                FROM payments p 
                                JOIN students s ON p.student_id = s.id 
                                ORDER BY p.paid_at DESC";
                        $stmt = $pdo->query($sql);
                        while($row = $stmt->fetch()){
                            echo "<tr>
                                <td><b>{$row['receipt_no']}</b></td>
                                <td>{$row['reg_number']} - {$row['student_name']}</td>
                                <td class='text-success'><b>Rs. ".number_format($row['amount'])."</b></td>
                                <td>".ucfirst($row['payment_method'])."</td>
                                <td>".date('d M Y', strtotime($row['paid_at']))."</td>
                            </tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>