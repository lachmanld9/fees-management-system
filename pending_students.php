<?php include 'config.php'; ?>

<h5>Pending Fees Students (<?= $pdo->query("SELECT COUNT(DISTINCT student_id) FROM fees WHERE status != 'paid'")->fetchColumn() ?> Students)</h5>

<input type="text" id="pendingSearch" class="form-control mb-3" placeholder="Search by Name, Reg No or Course...">

<table class="table table-bordered table-hover" id="pendingTable">
    <thead class="table-dark">
        <tr>
            <th>Reg No</th>
            <th>Student Name</th>
            <th>Course</th>
            <th>Pending Fees</th>
            <th>Total Pending Amount</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $sql = "SELECT 
                    s.reg_number, 
                    s.student_name, 
                    s.course,
                    GROUP_CONCAT(
                        DISTINCT CONCAT(
                            ft.fee_name,
                            CASE WHEN f.month_year IS NOT NULL THEN CONCAT(' (', f.month_year, ')') ELSE '' END,
                            ' → ',
                            CASE WHEN f.status = 'paid' THEN 'Paid' ELSE '<strong>Pending</strong>' END
                        ) 
                        SEPARATOR '<br>'
                    ) as fee_details,
                    SUM(CASE WHEN f.status != 'paid' THEN f.amount ELSE 0 END) as total_pending
                FROM students s
                JOIN fees f ON s.id = f.student_id
                JOIN fee_types ft ON f.fee_type_id = ft.id
                WHERE EXISTS (
                    SELECT 1 FROM fees f2 
                    WHERE f2.student_id = s.id AND f2.status != 'paid'
                )
                GROUP BY s.id, s.reg_number, s.student_name, s.course
                ORDER BY total_pending DESC";

        $stmt = $pdo->query($sql);

        if($stmt->rowCount() == 0){
            echo "<tr><td colspan='5' class='text-center py-4 text-muted'>Koi pending fees nahi hai.</td></tr>";
        }

        while($row = $stmt->fetch()){
        ?>
            <tr>
                <td><strong><?= $row['reg_number'] ?></strong></td>
                <td><?= htmlspecialchars($row['student_name']) ?></td>
                <td>
                    <span class="badge bg-info"><?= htmlspecialchars($row['course']) ?></span>
                </td>
                <td><?= $row['fee_details'] ?></td>
                <td class="text-danger"><strong>Rs. <?= number_format($row['total_pending']) ?></strong></td>
            </tr>
        <?php } ?>
    </tbody>
</table>

<script>
document.getElementById('pendingSearch').addEventListener('keyup', function() {
    let filter = this.value.toUpperCase();
    let rows = document.querySelectorAll("#pendingTable tbody tr");
    rows.forEach(row => {
        row.style.display = row.textContent.toUpperCase().indexOf(filter) > -1 ? "" : "none";
    });
});
</script>