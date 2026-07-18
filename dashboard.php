<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="ur" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Cyber Village Academy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body { background: #f8f9fa; }

        /* ── SIDEBAR ── */
        .sidebar {
            background: #2c3e50;
            height: 100vh;
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            width: 250px;
            z-index: 1040;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            overflow-x: hidden;
        }
        .sidebar::-webkit-scrollbar { width: 4px; }
        .sidebar::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.2); border-radius: 10px; }

        /* ── MAIN ── */
        .main-content {
            margin-left: 250px;
            padding: 30px;
        }

        /* ── TOPBAR ── */
        .topbar {
            margin-left: 250px;
            position: sticky;
            top: 0;
            z-index: 1030;
        }

        /* ── STAT CARDS ── (same as before) */
        .stat-card {
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            transition: all 0.3s;
            cursor: pointer;
            height: 160px;
        }
        .stat-card:hover { transform: translateY(-8px); }
        .students-card { background: linear-gradient(135deg, #6a11cb, #2575fc); color: white; }
        .pending-card  { background: linear-gradient(135deg, #ff6b6b, #ee5a24); color: white; }
        .course-card   { background: linear-gradient(135deg, #11998e, #38ef7d); color: white; }
        .special-card  { background: linear-gradient(135deg, #8e2de2, #4a00e0); color: white; }
    </style>
</head>
<body>

<!-- ══ TOPBAR ══ -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm topbar">
    <div class="container-fluid justify-content-center">
        <span class="navbar-brand mb-0 h5 text-center">
            <i class="fas fa-graduation-cap me-2 text-primary"></i>
            Welcome, <strong><?= htmlspecialchars($_SESSION['admin_name'] ?? 'Admin') ?></strong>
        </span>
        <a href="logout.php" class="btn btn-outline-danger btn-sm position-absolute end-0 me-3">
            <i class="fas fa-sign-out-alt"></i> Logout
        </a>
    </div>
</nav>

<div class="container-fluid p-0">
    <div class="d-flex">

        <!-- ══ SIDEBAR ══ -->
        <?php include 'sidebar.php'; ?>

        <!-- ══ MAIN CONTENT ══ -->
        <div class="main-content flex-grow-1">
            <h2><i class="fas fa-tachometer-alt"></i> Dashboard</h2>
            <small class="text-muted">Cyber Village Academy of IT Daharki</small>

            <?php
            $total_students   = $pdo->query("SELECT COUNT(*) FROM students")->fetchColumn();
            $dit_students     = $pdo->query("SELECT COUNT(*) FROM students WHERE course='DIT'")->fetchColumn();
            $cit_students     = $pdo->query("SELECT COUNT(*) FROM students WHERE course='CIT'")->fetchColumn();
            $special_students = $pdo->query("SELECT COUNT(*) FROM students WHERE course NOT IN ('DIT','CIT')")->fetchColumn();
            $total_pending    = $pdo->query("SELECT COALESCE(SUM(amount),0) FROM fees WHERE status != 'paid'")->fetchColumn();
            $pending_students = $pdo->query("SELECT COUNT(DISTINCT student_id) FROM fees WHERE status != 'paid'")->fetchColumn() ?? 0;
            ?>

            <div class="row g-4 mt-2">
                <!-- Row 1 -->
                <div class="col-md-6">
                    <div class="stat-card students-card p-4 text-center" onclick="showAllStudents()">
                        <i class="fas fa-users fa-3x mb-3"></i>
                        <h3><?= $total_students ?></h3>
                        <p>Total Students</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="stat-card pending-card p-4 text-center" onclick="showPendingStudents()">
                        <i class="fas fa-exclamation-triangle fa-3x mb-3"></i>
                        <h3>Rs. <?= number_format($total_pending) ?></h3>
                        <p><?= $pending_students ?> Students Pending</p>
                    </div>
                </div>

                <!-- Row 2 -->
                <div class="col-md-4">
                    <div class="stat-card course-card p-4 text-center" onclick="showCourseStudents('DIT')">
                        <i class="fas fa-graduation-cap fa-3x mb-3"></i>
                        <h3><?= $dit_students ?></h3>
                        <p>DIT Students</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card course-card p-4 text-center" onclick="showCourseStudents('CIT')">
                        <i class="fas fa-graduation-cap fa-3x mb-3"></i>
                        <h3><?= $cit_students ?></h3>
                        <p>CIT Students</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card special-card p-4 text-center" onclick="showCourseStudents('Special')">
                        <i class="fas fa-laptop-code fa-3x mb-3"></i>
                        <h3><?= $special_students ?></h3>
                        <p>Special Course</p>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- ══ MODAL ══ -->
<div class="modal fade" id="detailsModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="modalBody" style="max-height:70vh; overflow-y:auto;">
                Loading...
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function showAllStudents() {
    fetch('all_students.php')
        .then(res => res.text())
        .then(data => {
            document.getElementById('modalTitle').textContent = "All Students";
            document.getElementById('modalBody').innerHTML = data;
            new bootstrap.Modal(document.getElementById('detailsModal')).show();
        });
}
function showCourseStudents(course) {
    fetch('course_students.php?course=' + course)
        .then(res => res.text())
        .then(data => {
            document.getElementById('modalTitle').textContent = course + " Students";
            document.getElementById('modalBody').innerHTML = data;
            new bootstrap.Modal(document.getElementById('detailsModal')).show();
        });
}
function showPendingStudents() {
    fetch('pending_students.php')
        .then(res => res.text())
        .then(data => {
            document.getElementById('modalTitle').textContent = "Pending Fees Students";
            document.getElementById('modalBody').innerHTML = data;
            new bootstrap.Modal(document.getElementById('detailsModal')).show();
        });
}
</script>
</body>
</html>