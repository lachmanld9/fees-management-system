<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="ur" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fees Management - Cyber Village Academy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body { background: #f8f9fa; overflow-x: hidden; }
        .sidebar { background: #2c3e50; height: 100vh; color: white; position: fixed; width: 250px; }
        .main-content { margin-left: 250px; padding: 25px; }
        .header-title { color: #6a11cb; font-weight: bold; }
        .paid-row { background-color: #d4edda !important; }
        .card { border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.08); }
        table th { background: #2c3e50; color: white; }
        
        .add-fee-card { max-width: 1000px; margin: 0 auto; }
        .form-control { height: 50px; }
        .btn-add {
            height: 50px;
            font-size: 1.1rem;
            padding: 0 30px;
            white-space: nowrap;
        }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <?php include 'sidebar.php'; ?>

        <div class="col-md-9 col-lg-10 main-content">
            <h2 class="header-title"><i class="fas fa-file-invoice"></i> Fees Management</h2>
            <small class="text-muted">Cyber Village Academy of IT Daharki</small>

            <div class="mb-4">
                <input type="text" id="searchInput" class="form-control" placeholder="Search by Student Name, Reg No or Fee Type...">
            </div>

            <!-- Add Fee Form -->
            <div class="add-fee-card">
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white text-center py-3">
                        <i class="fas fa-plus"></i> Add New Fee Manually
                    </div>
                    <div class="card-body pt-4">
                        <form action="add_fees.php" method="POST" class="row g-3 align-items-end">
                            <div class="col-lg-4">
                                <label class="form-label">Student</label>
                                <input type="text" id="studentSearch" class="form-control mb-2" placeholder="Search student name or reg no...">
                                <select name="student_id" id="studentSelect" class="form-control" required>
                                    <option value="">Select Student</option>
                                    <?php
                                    $students = $pdo->query("SELECT id, reg_number, student_name, course FROM students ORDER BY reg_number");
                                    while($s = $students->fetch()) {
                                        $course = $s['course'] ? " ({$s['course']})" : "";
                                        echo "<option value='{$s['id']}'>{$s['reg_number']} - {$s['student_name']}{$course}</option>";
                                    }
                                    ?>
                                </select>
                            </div>

                            <div class="col-lg-3">
                                <label class="form-label">Fee Type</label>
                                <select name="fee_type_id" class="form-control" required>
                                    <option value="">Select Fee Type</option>
                                    <option value="1">Admission Fee</option>
                                    <option value="2">Monthly Tuition Fee</option>
                                    <option value="3">Board Registration Fee</option>
                                    <option value="4">Examination Sem-1</option>
                                    <option value="5">Examination Sem-2</option>
                                </select>
                            </div>

                            <div class="col-lg-2">
                                <label class="form-label">Amount (Rs.)</label>
                                <input type="number" name="amount" class="form-control" placeholder="5000" step="0.01" required>
                            </div>

                            <div class="col-lg-2">
                                <label class="form-label">Due Date</label>
                                <input type="date" name="due_date" class="form-control" value="<?= date('Y-m-d', strtotime('+15 days')) ?>" required>
                            </div>

                            <div class="col-lg-1 d-flex align-items-end">
                                <button type="submit" class="btn btn-success btn-add w-100">
                                    <i class="fas fa-plus"></i> Add
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Fees Table -->
            <div class="card">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0">All Fees Records</h5>
                </div>
                <div class="card-body p-0">
                    <table class="table table-bordered table-hover mb-0" id="feesTable">
                        <thead class="table-dark">
                            <tr>
                                <th>Reg No</th>
                                <th>Student Name</th>
                                <th>Course</th>
                                <th>Fee Type</th>
                                <th>Amount</th>
                                <th>Due Date</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $sql = "SELECT f.*, s.student_name, s.reg_number, s.course, ft.fee_name 
                                    FROM fees f 
                                    JOIN students s ON f.student_id = s.id 
                                    JOIN fee_types ft ON f.fee_type_id = ft.id 
                                    ORDER BY s.reg_number, f.due_date";
                            $stmt = $pdo->query($sql);
                            while($row = $stmt->fetch()){
                                $status_class = $row['status']=='paid' ? 'success' : 'danger';
                                echo "<tr class='".($row['status']=='paid' ? 'paid-row' : '')."'>
                                    <td>{$row['reg_number']}</td>
                                    <td>{$row['student_name']}</td>
                                    <td>{$row['course']}</td>
                                    <td>{$row['fee_name']}</td>
                                    <td>Rs. ".number_format($row['amount'])."</td>
                                    <td>{$row['due_date']}</td>
                                    <td><span class='badge bg-{$status_class}'>".ucfirst($row['status'])."</span></td>
                                    <td>";
                                if($row['status'] != 'paid'){
                                    echo "<a href='record_payment.php?fee_id={$row['id']}' class='btn btn-sm btn-primary'>Pay Now</a>";
                                } else {
                                    echo "<span class='text-success'>Paid</span>";
                                }
                                echo "</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Main Search
document.getElementById('searchInput').addEventListener('keyup', function() {
    let filter = this.value.toUpperCase();
    document.querySelectorAll("#feesTable tbody tr").forEach(row => {
        row.style.display = row.textContent.toUpperCase().indexOf(filter) > -1 ? "" : "none";
    });
});

// Student Dropdown Live Search
document.getElementById('studentSearch').addEventListener('keyup', function() {
    let filter = this.value.toUpperCase();
    let options = document.getElementById('studentSelect').options;
    for(let i = 1; i < options.length; i++) {
        options[i].style.display = options[i].text.toUpperCase().indexOf(filter) > -1 ? "" : "none";
    }
});
</script>
</body>
</html>
