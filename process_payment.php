<?php
include 'config.php';

if(isset($_POST['fee_id']) && isset($_POST['amount'])) {

    $fee_id         = (int)$_POST['fee_id'];
    $paid_amount    = (float)$_POST['amount'];
    $payment_method = $_POST['payment_method'];
    $remarks        = trim($_POST['remarks'] ?? '');

    // Get Fee & Student Details
    $stmt = $pdo->prepare("SELECT f.*, s.student_name, s.phone, s.reg_number, ft.fee_name 
                           FROM fees f 
                           JOIN students s ON f.student_id = s.id 
                           JOIN fee_types ft ON f.fee_type_id = ft.id 
                           WHERE f.id = ?");
    $stmt->execute([$fee_id]);
    $data = $stmt->fetch();

    if($data) {

        // Mark Fee as Paid
        $pdo->prepare("UPDATE fees SET status='paid' WHERE id = ?")->execute([$fee_id]);

        // Generate Receipt Number
        $receipt_no = "RCP-" . date("Ymd") . "-" . rand(10000,99999);

        // Insert Payment Record
        $pdo->prepare("INSERT INTO payments (receipt_no, fee_id, student_id, amount, payment_method, remarks) 
                       VALUES (?, ?, ?, ?, ?, ?)")
            ->execute([$receipt_no, $fee_id, $data['student_id'], $paid_amount, $payment_method, $remarks]);

        // Phone Fix for WhatsApp
        $phone = preg_replace('/[^0-9]/', '', $data['phone']);
        if(strlen($phone) == 11 && substr($phone, 0, 1) == '0') {
            $phone = '92' . substr($phone, 1);
        }

        $message = urlencode("✅ *Payment Received - Cyber Village Academy*\n\n".
            "Student: {$data['student_name']}\n".
            "Reg No: {$data['reg_number']}\n".
            "Fee: {$data['fee_name']}\n".
            "Amount Paid: Rs. " . number_format($paid_amount) . "\n".
            "Receipt No: {$receipt_no}\n".
            "Date: " . date("d-m-Y h:i A") . "\n\n".
            "Thank You!");

?>

<!DOCTYPE html>
<html lang="ur" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receipt - Cyber Village Academy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body { background: #f8f9fa; font-family: Arial, sans-serif; }
        .receipt {
            max-width: 700px;
            margin: 40px auto;
            background: white;
            padding: 40px;
            border: 2px solid #6a11cb;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .academy-name {
            color: #6a11cb;
            font-size: 24px;
            font-weight: bold;
        }
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body>
<div class="receipt">
    <div class="text-center">
        <h2 class="academy-name">CYBER VILLAGE ACADEMY OF IT</h2>
        <p class="text-muted">Daharki | Since 2026</p>
        <hr>
        <h4>OFFICIAL RECEIPT</h4>
    </div>

    <table class="table table-borderless">
        <tr><td><strong>Receipt No:</strong></td><td><?= $receipt_no ?></td></tr>
        <tr><td><strong>Date:</strong></td><td><?= date("d-m-Y h:i A") ?></td></tr>
        <tr><td><strong>Student Name:</strong></td><td><?= htmlspecialchars($data['student_name']) ?></td></tr>
        <tr><td><strong>Reg No:</strong></td><td><?= $data['reg_number'] ?></td></tr>
        <tr><td><strong>Fee Type:</strong></td><td><?= htmlspecialchars($data['fee_name']) ?></td></tr>
        <tr><td><strong>Paid Amount:</strong></td><td><b>Rs. <?= number_format($paid_amount) ?></b></td></tr>
        <tr><td><strong>Payment Method:</strong></td><td><?= ucfirst($payment_method) ?></td></tr>
        <?php if($remarks): ?>
        <tr><td><strong>Remarks:</strong></td><td><?= htmlspecialchars($remarks) ?></td></tr>
        <?php endif; ?>
    </table>

    <div class="text-center mt-4 no-print">
        <button onclick="window.print()" class="btn btn-primary btn-lg me-3">
            <i class="fas fa-print"></i> Print Receipt
        </button>
        <a href="fees.php" class="btn btn-success btn-lg">
            <i class="fas fa-check"></i> Back to Fees
        </a>
    </div>

    <div class="text-center mt-4 no-print">
        <a href="https://wa.me/<?= $phone ?>?text=<?= $message ?>" target="_blank" class="btn btn-success btn-lg">
            <i class="fab fa-whatsapp"></i> Send Receipt on WhatsApp
        </a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
    } else {
        echo "Record not found!";
    }
} else {
    echo "Invalid Request";
}
?>