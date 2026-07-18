<?php
include 'config.php';

if(isset($_GET['fee_id'])) {
    $fee_id = (int)$_GET['fee_id'];

    $stmt = $pdo->prepare("SELECT f.*, s.student_name, s.phone, s.reg_number, ft.fee_name 
                           FROM fees f 
                           JOIN students s ON f.student_id = s.id 
                           JOIN fee_types ft ON f.fee_type_id = ft.id 
                           WHERE f.id = ?");
    $stmt->execute([$fee_id]);
    $data = $stmt->fetch();

    if($data && !empty($data['phone'])) {
        $pdo->prepare("UPDATE fees SET status='paid' WHERE id = ?")->execute([$fee_id]);

        $receipt_no = "RCP-" . date("Ymd") . "-" . rand(10000,99999);

        $pdo->prepare("INSERT INTO payments (receipt_no, fee_id, student_id, amount, payment_method) 
                       VALUES (?, ?, ?, ?, 'cash')")
            ->execute([$receipt_no, $fee_id, $data['student_id'], $data['amount']]);

        $phone = preg_replace('/[^0-9]/', '', $data['phone']);
        if(strlen($phone) == 11 && substr($phone, 0, 1) == '0') {
            $phone = '92' . substr($phone, 1);
        }

        $message  = "✅ *Fee Payment Received*\n\n";
        $message .= "Student: " . $data['student_name'] . "\n";
        $message .= "Reg No: " . $data['reg_number'] . "\n";
        $message .= "Fee: " . $data['fee_name'] . "\n";
        $message .= "Amount: Rs. " . number_format($data['amount']) . "\n";
        $message .= "Receipt No: " . $receipt_no . "\n";
        $message .= "Date: " . date("d-m-Y h:i A") . "\n\n";
        $message .= "Thank You! 💰";

        $encoded_message = urlencode($message);
        $success = true;
    } else {
        $error = "Phone number nahi mila! Pehle student ka phone number update karein.";
    }
} else {
    $error = "Invalid Request.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Record Payment - Cyber Village Academy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            background: #f0f4ff;
            font-family: 'Segoe UI', Arial, sans-serif;
            display: flex;
            min-height: 100vh;
        }

        /* ========== SIDEBAR ========== */
        .sidebar {
            width: 220px;
            min-width: 220px;
            background: #2c3e50;
            height: 100vh;
            position: fixed;
            top: 0; left: 0;
            overflow-y: auto;
            padding: 20px 14px;
            z-index: 100;
        }
        .sidebar h3 {
            font-size: 15px; font-weight: 700; text-align: center;
            margin-bottom: 24px; padding-bottom: 14px;
            border-bottom: 1px solid rgba(255,255,255,0.15);
            color: #fff;
        }
        .sidebar .nav { display: flex; flex-direction: column; gap: 4px; }
        .sidebar .nav a {
            display: flex; align-items: center; gap: 10px;
            padding: 9px 14px; border-radius: 8px;
            color: rgba(255,255,255,0.82); font-size: 13px;
            font-weight: 500; text-decoration: none;
            transition: background 0.15s;
        }
        .sidebar .nav a:hover { background: rgba(255,255,255,0.1); color: #fff; }
        .sidebar .nav a.active { background: #4361ee; color: #fff; }
        .sidebar .nav a i { width: 16px; text-align: center; font-size: 14px; }

        /* ========== MAIN ========== */
        .main-content {
            margin-left: 220px; flex: 1;
            display: flex; flex-direction: column;
            min-height: 100vh;
        }

        .topbar {
            background: #fff;
            border-bottom: 1px solid #e0e7ff;
            padding: 12px 28px;
            display: flex; align-items: center; gap: 8px;
        }
        .topbar .page-title {
            font-size: 16px; font-weight: 700; color: #1a1f36;
            display: flex; align-items: center; gap: 8px;
        }
        .topbar .page-title i { color: #4361ee; }

        .page-body {
            padding: 40px 28px;
            flex: 1;
            display: flex;
            align-items: flex-start;
            justify-content: center;
        }

        /* ========== SUCCESS CARD ========== */
        .result-card {
            background: #fff;
            border-radius: 16px;
            border: 1px solid #e0e7ff;
            box-shadow: 0 4px 24px rgba(67,97,238,0.08);
            width: 100%;
            max-width: 520px;
            overflow: hidden;
        }

        .card-header-success {
            background: #00b894;
            padding: 28px 24px;
            text-align: center;
        }
        .card-header-success .check-circle {
            width: 58px; height: 58px;
            background: rgba(255,255,255,0.2);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 14px;
            font-size: 26px;
            color: #fff;
        }
        .card-header-success h2 {
            color: #fff;
            font-size: 17px;
            font-weight: 700;
            margin: 0;
        }
        .card-header-success p {
            color: rgba(255,255,255,0.8);
            font-size: 12px;
            margin: 5px 0 0;
        }

        .card-header-error {
            background: #ff4757;
            padding: 28px 24px;
            text-align: center;
        }
        .card-header-error .err-circle {
            width: 58px; height: 58px;
            background: rgba(255,255,255,0.2);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 14px;
            font-size: 26px;
            color: #fff;
        }
        .card-header-error h2 { color: #fff; font-size: 17px; font-weight: 700; margin: 0; }

        /* Receipt strip */
        .receipt-strip {
            background: #f5f7ff;
            border: 1px dashed #c5d0ff;
            border-radius: 10px;
            margin: 20px 20px 0;
            padding: 16px 18px;
        }
        .receipt-strip .receipt-no {
            text-align: center;
            margin-bottom: 14px;
            padding-bottom: 12px;
            border-bottom: 1px dashed #dce6ff;
        }
        .receipt-strip .receipt-no .lbl {
            font-size: 10px; color: #8892b0; text-transform: uppercase;
            letter-spacing: 0.5px; margin-bottom: 4px;
        }
        .receipt-strip .receipt-no .val {
            font-size: 15px; font-weight: 700; color: #4361ee;
            font-family: monospace;
        }
        .info-row {
            display: flex; justify-content: space-between;
            align-items: center;
            padding: 6px 0;
            border-bottom: 1px solid #f0f4ff;
            font-size: 13px;
        }
        .info-row:last-child { border-bottom: none; }
        .info-row .key { color: #8892b0; font-weight: 500; }
        .info-row .val { color: #1a1f36; font-weight: 600; }
        .info-row .val.amount { color: #1a7a47; font-size: 15px; font-weight: 700; }

        /* Buttons */
        .card-actions {
            padding: 18px 20px;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .btn-whatsapp {
            background: #00c853;
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-size: 14px;
            font-weight: 600;
            text-align: center;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            cursor: pointer;
        }
        .btn-whatsapp:hover { background: #00a844; color: #fff; }

        .btn-row { display: flex; gap: 10px; }
        .btn-back {
            flex: 1;
            background: #eef2ff;
            color: #4361ee;
            border: 1px solid #dce6ff;
            border-radius: 10px;
            padding: 10px;
            font-size: 13px;
            font-weight: 600;
            text-align: center;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }
        .btn-back:hover { background: #dce6ff; color: #4361ee; }
        .btn-receipt {
            flex: 1;
            background: #fff8e1;
            color: #e65100;
            border: 1px solid #ffe082;
            border-radius: 10px;
            padding: 10px;
            font-size: 13px;
            font-weight: 600;
            text-align: center;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }
        .btn-receipt:hover { background: #fff3cd; color: #e65100; }

        .phone-note {
            text-align: center;
            font-size: 11px;
            color: #aab4d4;
            padding: 0 20px 14px;
        }
    </style>
</head>
<body>

    <!-- SIDEBAR -->
    <div class="sidebar">
        <h3><i class="fas fa-graduation-cap me-2"></i> My Academy</h3>
        <nav class="nav">
            <a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a>
            <a href="students.php"><i class="fas fa-users"></i> Students</a>
            <a href="fees.php" class="active"><i class="fas fa-file-invoice"></i> Fees</a>
            <a href="payments.php"><i class="fas fa-money-bill"></i> Payments</a>
            <a href="receipts.php"><i class="fas fa-receipt"></i> Receipts</a>
            <a href="reports.php"><i class="fas fa-chart-bar"></i> Reports</a>
        </nav>
    </div>

    <!-- MAIN -->
    <div class="main-content">

        <div class="topbar">
            <span class="page-title"><i class="fas fa-money-bill-wave"></i> Record Payment</span>
        </div>

        <div class="page-body">

            <?php if(isset($success)): ?>

            <div class="result-card">
                <div class="card-header-success">
                    <div class="check-circle"><i class="fas fa-check"></i></div>
                    <h2>Payment Recorded Successfully!</h2>
                    <p><?= date("d M Y — h:i A") ?></p>
                </div>

                <div class="receipt-strip">
                    <div class="receipt-no">
                        <div class="lbl">Receipt Number</div>
                        <div class="val"><?= $receipt_no ?></div>
                    </div>
                    <div class="info-row">
                        <span class="key">Student Name</span>
                        <span class="val"><?= htmlspecialchars($data['student_name']) ?></span>
                    </div>
                    <div class="info-row">
                        <span class="key">Reg No</span>
                        <span class="val"><?= $data['reg_number'] ?></span>
                    </div>
                    <div class="info-row">
                        <span class="key">Fee Type</span>
                        <span class="val"><?= htmlspecialchars($data['fee_name']) ?></span>
                    </div>
                    <div class="info-row">
                        <span class="key">Amount Paid</span>
                        <span class="val amount">Rs. <?= number_format($data['amount']) ?> /-</span>
                    </div>
                    <div class="info-row">
                        <span class="key">Payment Method</span>
                        <span class="val">Cash</span>
                    </div>
                </div>

                <div class="card-actions">
                    <a href="https://wa.me/<?= $phone ?>?text=<?= $encoded_message ?>" 
                       target="_blank" class="btn-whatsapp">
                        <i class="fab fa-whatsapp"></i> WhatsApp Par Receipt Bhejein
                    </a>
                    <div class="btn-row">
                        <a href="fees.php" class="btn-back">
                            <i class="fas fa-arrow-left"></i> Wapas Fees
                        </a>
                        <a href="receipts.php" class="btn-receipt">
                            <i class="fas fa-receipt"></i> Receipts Dekho
                        </a>
                    </div>
                </div>

                <div class="phone-note">WhatsApp number: +<?= $phone ?></div>
            </div>

            <?php else: ?>

            <div class="result-card">
                <div class="card-header-error">
                    <div class="err-circle"><i class="fas fa-times"></i></div>
                    <h2>Kuch Masla Ho Gaya!</h2>
                </div>
                <div style="padding: 24px 20px; text-align:center;">
                    <p style="font-size:13px; color:#555; margin-bottom:20px;"><?= $error ?></p>
                    <a href="fees.php" class="btn-back" style="display:inline-flex; padding:10px 24px;">
                        <i class="fas fa-arrow-left"></i> Wapas Fees Page
                    </a>
                </div>
            </div>

            <?php endif; ?>

        </div>
    </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>