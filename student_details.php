<?php 
include 'config.php';

$student_id = isset($_GET['student_id']) ? (int)$_GET['student_id'] : 0;

if($student_id <= 0) {
    echo "<p class='text-danger p-3'>Invalid Student ID</p>";
    exit();
}

$stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
$stmt->execute([$student_id]);
$student = $stmt->fetch();

if(!$student) {
    echo "<p class='text-danger p-3'>Student not found</p>";
    exit();
}
?>

<div class="mb-4">
    <h5><i class="fas fa-user"></i> <?= htmlspecialchars($student['student_name']) ?> (<?= $student['reg_number'] ?>)</h5>
    <p><strong>Course:</strong> <?= htmlspecialchars($student['course']) ?> | 
       <strong>Father:</strong> <?= htmlspecialchars($student['father_name'] ?? 'N/A') ?></p>
</div>

<hr>

<h6 class="mb-3"><i class="fas fa-history"></i> Fee Payment History</h6>

<table class="table table-bordered table-hover">
    <thead class="table-dark">
        <tr>
            <th>Fee Type</th>
            <th>Amount</th>
            <th>Due Date</th>
            <th>Status</th>
            <th>Paid On</th>
            <th>Receipt No</th>
            <th>Unpaid Since</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $sql = "SELECT 
                    ft.fee_name,
                    f.amount,
                    f.due_date,
                    f.status as fee_status,
                    p.paid_at,
                    p.receipt_no
                FROM fees f
                JOIN fee_types ft ON f.fee_type_id = ft.id
                LEFT JOIN payments p ON f.id = p.fee_id
                WHERE f.student_id = ?
                ORDER BY f.due_date DESC";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$student_id]);

        while($row = $stmt->fetch()){
            $status_class = ($row['fee_status'] == 'paid') ? 'success' : 'danger';
            $paid_date = $row['paid_at'] ? date('d-m-Y', strtotime($row['paid_at'])) : '-';
            $receipt = $row['receipt_no'] ? $row['receipt_no'] : '-';

            // Improved Unpaid Since Logic
            $unpaid_text = '';
            if($row['fee_status'] != 'paid'){
                $due_date = new DateTime($row['due_date']);
                $today = new DateTime();
                $interval = $today->diff($due_date);
                $months = ($interval->y * 12) + $interval->m;
                $days = $interval->d;

                if($months == 0 && $days <= 30){
                    $unpaid_text = '<span class="badge bg-warning">This Month</span>';
                } elseif($months == 1){
                    $unpaid_text = '<span class="badge bg-warning">1 Month Ago</span>';
                } else {
                    $unpaid_text = '<span class="badge bg-danger">'.$months.' Months Ago</span>';
                }
            } else {
                $unpaid_text = '<span class="badge bg-success">Paid</span>';
            }
        ?>
            <tr>
                <td><strong><?= htmlspecialchars($row['fee_name']) ?></strong></td>
                <td>Rs. <?= number_format($row['amount']) ?></td>
                <td><?= $row['due_date'] ?></td>
                <td><span class="badge bg-<?= $status_class ?>"><?= ucfirst($row['fee_status']) ?></span></td>
                <td><?= $paid_date ?></td>
                <td><?= $receipt ?></td>
                <td><?= $unpaid_text ?></td>
            </tr>
        <?php } ?>
    </tbody>
</table>

<div class="mt-3 p-3 bg-light rounded text-end">
    <strong>Total Paid: Rs. 
        <?php
        $total = $pdo->prepare("SELECT COALESCE(SUM(amount), 0) FROM payments WHERE student_id = ?");
        $total->execute([$student_id]);
        echo number_format($total->fetchColumn());
        ?>
    </strong>
</div>