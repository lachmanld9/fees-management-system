<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receipts - Cyber Village Academy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script src="https://html2canvas.hertzen.com/dist/html2canvas.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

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
            top: 0;
            left: 0;
            overflow-y: auto;
            color: white;
            padding: 20px 14px;
            z-index: 100;
        }
        .sidebar h3 {
            font-size: 15px;
            font-weight: 700;
            text-align: center;
            margin-bottom: 24px;
            padding-bottom: 14px;
            border-bottom: 1px solid rgba(255,255,255,0.15);
            color: #fff;
        }
        .sidebar .nav { gap: 4px; }
        .sidebar .nav a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 14px;
            border-radius: 8px;
            color: rgba(255,255,255,0.82);
            font-size: 13px;
            font-weight: 500;
            text-decoration: none;
            border: 1px solid transparent;
            transition: background 0.15s, color 0.15s;
        }
        .sidebar .nav a:hover {
            background: rgba(255,255,255,0.1);
            color: #fff;
        }
        .sidebar .nav a.active {
            background: #4361ee;
            color: #fff;
            border-color: transparent;
        }
        .sidebar .nav a i {
            width: 16px;
            text-align: center;
            font-size: 14px;
        }

        /* ========== MAIN CONTENT ========== */
        .main-content {
            margin-left: 220px;
            flex: 1;
            padding: 28px 32px;
            min-height: 100vh;
        }
        .main-content h2 {
            font-size: 20px;
            font-weight: 700;
            color: #1a1f36;
            margin-bottom: 24px;
        }

        /* ========== RECEIPT CARD ========== */
        .receipt-card {
            background: #fff;
            max-width: 500px;
            margin: 0 auto 24px;
            border-radius: 14px;
            border: 1px solid #dce6ff;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(67,97,238,0.09);
        }

        .rec-header {
            background: #4361ee;
            padding: 20px 24px;
            text-align: center;
        }
        .rec-header .school-icon {
            width: 74px;
            height: 44px;
            border-radius: 50%;
            background: rgba(255,255,255,0.18);
            margin: 0 auto 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            object-fit: cover;
        }
        .img-fluid{
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .rec-header h2 {
            color: #fff;
            font-size: 15px;
            font-weight: 700;
            margin: 0;
            letter-spacing: 0.5px;
        }
        .rec-header p {
            color: rgba(255,255,255,0.75);
            font-size: 11px;
            margin: 4px 0 0;
            letter-spacing: 0.3px;
        }

        .rec-meta {
            background: #eef2ff;
            padding: 8px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #dce6ff;
        }
        .rec-meta .rec-no {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 11.5px;
            color: #3451c7;
            font-weight: 600;
        }
        .rec-meta .rec-no::before {
            content: '';
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #4361ee;
            display: inline-block;
            flex-shrink: 0;
        }
        .rec-meta .rec-date {
            font-size: 10.5px;
            color: #8892b0;
            background: #fff;
            border: 1px solid #dce6ff;
            border-radius: 20px;
            padding: 2px 10px;
        }

        .rec-body {
            padding: 18px 20px 14px;
        }
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-bottom: 14px;
        }
        .info-box {
            background: #f8f9ff;
            border: 1px solid #e8ecff;
            border-radius: 8px;
            padding: 9px 12px;
        }
        .info-box .lbl {
            font-size: 10px;
            color: #8892b0;
            margin: 0 0 3px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .info-box .val {
            font-size: 12.5px;
            font-weight: 600;
            color: #1a1f36;
            margin: 0;
        }

        .amount-box {
            background: #e8fff4;
            border: 1px solid #a8dfc0;
            border-radius: 10px;
            padding: 12px 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .amount-box .amt-left .lbl {
            font-size: 10px;
            color: #1e7a4a;
            margin: 0 0 2px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: 600;
        }
        .amount-box .amt-left .status {
            font-size: 10px;
            color: #52a87a;
            margin: 0;
        }
        .amount-box .amt-value {
            font-size: 22px;
            font-weight: 700;
            color: #148a4e;
            margin: 0;
        }

        .action-buttons {
            padding: 10px 20px 14px;
            border-top: 1px dashed #dce6ff;
            display: flex;
            gap: 10px;
            justify-content: center;
        }
        .btn {
            border-radius: 50px;
            padding: 8px 20px;
            font-size: 11.5px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            letter-spacing: 0.3px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .btn-pdf  { background: #ff4757; color: #fff; }
        .btn-whatsapp { background: #00c853; color: #fff; }

        .rec-footer {
            background: #f8f9ff;
            padding: 7px 20px;
            text-align: center;
            border-top: 1px solid #eef0ff;
        }
        .rec-footer p {
            font-size: 10px;
            color: #aab4d4;
            margin: 0;
            letter-spacing: 0.3px;
        }

        .hide-for-pdf .action-buttons { display: none !important; }
        .hide-for-pdf .rec-footer     { display: none !important; }
    </style>
</head>
<body>

    <!-- SIDEBAR -->
    <div class="sidebar">
        <h3><i class="fas fa-graduation-cap me-2"></i> My Academy</h3>
        <nav class="nav flex-column">
            <a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a>
            <a href="students.php"><i class="fas fa-users"></i> Students</a>
            <a href="fees.php"><i class="fas fa-file-invoice"></i> Fees</a>
            <a href="payments.php"><i class="fas fa-money-bill"></i> Payments</a>
            <a href="receipts.php" class="active"><i class="fas fa-receipt"></i> Receipts</a>
            <a href="reports.php"><i class="fas fa-chart-bar"></i> Reports</a>
        </nav>
    </div>

    <!-- MAIN CONTENT -->
    <div class="main-content">
        <h2><i class="fas fa-receipt me-2"></i> All Receipts</h2>

        <?php
        $stmt = $pdo->query("SELECT p.*, s.student_name, s.father_name, s.phone, s.reg_number, ft.fee_name 
                             FROM payments p 
                             JOIN students s ON p.student_id = s.id 
                             JOIN fees f ON p.fee_id = f.id 
                             JOIN fee_types ft ON f.fee_type_id = ft.id 
                             ORDER BY p.paid_at DESC");

        while($row = $stmt->fetch()){
            $phone = preg_replace('/[^0-9]/', '', $row['phone']);
            if(strlen($phone) == 11 && substr($phone, 0, 1) == '0') {
                $phone = '92' . substr($phone, 1);
            }
        ?>
            <div class="receipt-card" id="receipt-<?= $row['id'] ?>">

                <div class="rec-header">
                    <!-- <div class="school-icon">🏫</div> -->
                    <div class="school-icon">
                        <img class="img-fluid" src="./logo/cv_logo.png" alt="Logo">
                    </div>
                    <h2>CYBER VILLAGE ACADEMY OF IT</h2>
                    <p>Daharki, Sindh &nbsp;·&nbsp; Official Fee Receipt</p>
                </div>

                <div class="rec-meta">
                    <span class="rec-no">Receipt No: <?= $row['receipt_no'] ?></span>
                    <span class="rec-date"><?= date('d-m-Y', strtotime($row['paid_at'])) ?> &nbsp;·&nbsp; <?= date('h:i A', strtotime($row['paid_at'])) ?></span>
                </div>

                <div class="rec-body">
                    <div class="info-grid">
                        <div class="info-box">
                            <p class="lbl">Student Name</p>
                            <p class="val"><?= htmlspecialchars($row['student_name']) ?></p>
                        </div>
                        <div class="info-box">
                            <p class="lbl">Father Name</p>
                            <p class="val"><?= htmlspecialchars($row['father_name']) ?></p>
                        </div>
                        <div class="info-box">
                            <p class="lbl">Registration No</p>
                            <p class="val"><?= $row['reg_number'] ?></p>
                        </div>
                        <div class="info-box">
                            <p class="lbl">Fee Type</p>
                            <p class="val"><?= htmlspecialchars($row['fee_name']) ?></p>
                        </div>
                    </div>

                    <div class="amount-box">
                        <div class="amt-left">
                            <p class="lbl">Amount Paid</p>
                            <p class="status">✓ Payment Received</p>
                        </div>
                        <p class="amt-value">Rs. <?= number_format($row['amount']) ?> /-</p>
                    </div>
                </div>

                <div class="action-buttons">
                    <button onclick="generatePDF(<?= $row['id'] ?>)" class="btn btn-pdf">
                        <i class="fas fa-file-pdf"></i> Download PDF
                    </button>
                    <a href="https://wa.me/<?= $phone ?>?text=✅ *Cyber Village Academy*%0AReceipt No: *<?= $row['receipt_no'] ?>*%0AAmount: Rs. <?= number_format($row['amount']) ?>%0AStudent: <?= urlencode($row['student_name']) ?>" 
                       target="_blank" class="btn btn-whatsapp">
                        <i class="fab fa-whatsapp"></i> Send on WhatsApp
                    </a>
                </div>

                <div class="rec-footer">
                    <p>This is a computer-generated receipt &middot; No signature required</p>
                </div>

            </div>
        <?php } ?>
    </div>

<script>
async function generatePDF(id) {
    const receipt = document.getElementById('receipt-' + id);
    receipt.classList.add('hide-for-pdf');

    const { jsPDF } = window.jspdf;

    html2canvas(receipt, {
        scale: 3,
        useCORS: true,
        backgroundColor: '#ffffff'
    }).then(canvas => {
        receipt.classList.remove('hide-for-pdf');

        const imgData = canvas.toDataURL('image/png');
        const pdf = new jsPDF('p', 'mm', 'a4');

        const pdfWidth  = pdf.internal.pageSize.getWidth();
        const pdfHeight = pdf.internal.pageSize.getHeight();

        const ratio      = Math.min(pdfWidth / canvas.width, pdfHeight / canvas.height * 0.95);
        const finalWidth  = canvas.width  * ratio;
        const finalHeight = canvas.height * ratio;

        const x = (pdfWidth - finalWidth) / 2;
        const y = 10;

        pdf.addImage(imgData, 'PNG', x, y, finalWidth, finalHeight);
        pdf.save(`Receipt-${id}.pdf`);

        alert('✅ Receipt PDF Downloaded Successfully!');
    }).catch(err => {
        receipt.classList.remove('hide-for-pdf');
        console.error(err);
    });
}
</script>
</body>
</html>