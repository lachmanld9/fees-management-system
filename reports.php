<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="ur" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports & Analytics - Cyber Village Academy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { background: #f8f9fa; }
        .sidebar { background: #2c3e50; height: 100vh; color: white; position: fixed; width: 250px; }
        .main-content { margin-left: 250px; padding: 25px; }
        .analysis-card { background: white; border-radius: 15px; padding: 22px; box-shadow: 0 5px 20px rgba(0,0,0,0.08); }
        table th { background: #2c3e50; color: white; text-align: center; }
        .paid { background: #d4edda; color: #155724; padding: 6px 12px; border-radius: 6px; }
        .unpaid { background: #f8d7da; color: #721c24; padding: 6px 12px; border-radius: 6px; }
        .modal-body { max-height: 70vh; overflow-y: auto; }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <?php include 'sidebar.php'; ?>

        <div class="col-md-9 col-lg-10 main-content">
            <h2><i class="fas fa-chart-bar"></i> Reports & Analytics</h2>
            <small class="text-muted">Cyber Village Academy of IT Daharki</small>

            <!-- Summary Cards -->
            <?php
            $total_students = $pdo->query("SELECT COUNT(*) FROM students")->fetchColumn();
            $paid_fees = $pdo->query("SELECT COUNT(*) FROM fees WHERE status='paid'")->fetchColumn();
            $unpaid_fees = $pdo->query("SELECT COUNT(*) FROM fees WHERE status != 'paid'")->fetchColumn();
            $total_collected = $pdo->query("SELECT SUM(amount) FROM payments")->fetchColumn() ?? 0;
            ?>
            <div class="row mb-4">
                <div class="col-md-3"><div class="analysis-card text-center"><h3 class="text-primary"><?= $total_students ?></h3><p>Total Students</p></div></div>
                <div class="col-md-3"><div class="analysis-card text-center"><h3 class="text-success"><?= $paid_fees ?></h3><p>Paid Fees</p></div></div>
                <div class="col-md-3"><div class="analysis-card text-center"><h3 class="text-danger"><?= $unpaid_fees ?></h3><p>Pending Fees</p></div></div>
                <div class="col-md-3"><div class="analysis-card text-center"><h3>Rs. <?= number_format($total_collected) ?></h3><p>Total Collection</p></div></div>
            </div>

            <!-- Student Wise Detailed Report -->
            <h4 class="mb-3">Student Wise Fee Details</h4>
            <div class="analysis-card">
                <input type="text" id="studentSearch" class="form-control mb-3" placeholder="Search by Name or Reg No...">

                <table class="table table-bordered table-hover" id="feeStatusTable">
                    <thead class="table-dark">
                        <tr>
                            <th>Reg No</th>
                            <th>Student Name</th>
                            <th>Course</th>
                            <th>Admission</th>
                            <th>Monthly</th>
                            <th>Board Reg</th>
                            <th>Exam Sem-1</th>
                            <th>Exam Sem-2</th>
                            <th>Total Paid</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $students = $pdo->query("SELECT 
                            s.id, s.reg_number, s.student_name, s.course,
                            MAX(CASE WHEN f.fee_type_id = 1 THEN f.status END) as admission,
                            MAX(CASE WHEN f.fee_type_id = 2 THEN f.status END) as monthly,
                            MAX(CASE WHEN f.fee_type_id = 3 THEN f.status END) as board,
                            MAX(CASE WHEN f.fee_type_id = 4 THEN f.status END) as sem1,
                            MAX(CASE WHEN f.fee_type_id = 5 THEN f.status END) as sem2,
                            COALESCE(SUM(CASE WHEN f.status='paid' THEN f.amount ELSE 0 END), 0) as total_paid
                        FROM students s
                        LEFT JOIN fees f ON s.id = f.student_id
                        GROUP BY s.id, s.reg_number, s.student_name, s.course
                        ORDER BY s.reg_number");

                        while($row = $students->fetch()){
                        ?>
                            <tr>
                                <td><strong><?= $row['reg_number'] ?></strong></td>
                                <td><?= htmlspecialchars($row['student_name']) ?></td>
                                <td><?= $row['course'] ?></td>
                                <td class="text-center"><?= ($row['admission']=='paid') ? '<span class="paid">Paid</span>' : '<span class="unpaid">Pending</span>' ?></td>
                                <td class="text-center"><?= ($row['monthly']=='paid') ? '<span class="paid">Paid</span>' : '<span class="unpaid">Pending</span>' ?></td>
                                <td class="text-center"><?= ($row['board']=='paid') ? '<span class="paid">Paid</span>' : '<span class="unpaid">Pending</span>' ?></td>
                                <td class="text-center"><?= ($row['sem1']=='paid') ? '<span class="paid">Paid</span>' : '<span class="unpaid">Pending</span>' ?></td>
                                <td class="text-center"><?= ($row['sem2']=='paid') ? '<span class="paid">Paid</span>' : '<span class="unpaid">Pending</span>' ?></td>
                                <td class="text-success"><b>Rs. <?= number_format($row['total_paid']) ?></b></td>
                                <td>
                                    <button class="btn btn-sm btn-info" onclick="viewStudentDetails(<?= $row['id'] ?>, '<?= htmlspecialchars($row['student_name']) ?>')">
                                        <i class="fas fa-eye"></i> Details
                                    </button>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Student Details Modal -->
<div class="modal fade" id="studentDetailsModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="modalStudentName"></h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="modalBody">
                <!-- Dynamic content from AJAX or PHP -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Search
document.getElementById('studentSearch').addEventListener('keyup', function() {
    let filter = this.value.toUpperCase();
    document.querySelectorAll("#feeStatusTable tbody tr").forEach(row => {
        row.style.display = row.textContent.toUpperCase().indexOf(filter) > -1 ? "" : "none";
    });
});

function viewStudentDetails(studentId, studentName) {
    document.getElementById('modalStudentName').textContent = studentName + " - Payment History";
    
    fetch('student_details.php?student_id=' + studentId)
        .then(response => response.text())
        .then(data => {
            document.getElementById('modalBody').innerHTML = data;
            new bootstrap.Modal(document.getElementById('studentDetailsModal')).show();
        });
}
</script>
</body>
</html>