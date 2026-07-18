<?php 
include 'config.php';
$course = $_GET['course'] ?? '';

if($course == 'Special'){
    $where = "WHERE course NOT IN ('DIT','CIT')";
    $title = "Special Course Students";
    $countQuery = "SELECT COUNT(*) FROM students $where";
    $dataQuery = "SELECT * FROM students $where ORDER BY reg_number";
    
    $total = $pdo->query($countQuery)->fetchColumn();
    $stmt = $pdo->query($dataQuery);
} else {
    $title = $course . " Students";
    $countQuery = "SELECT COUNT(*) FROM students WHERE course = ?";
    $dataQuery = "SELECT * FROM students WHERE course = ? ORDER BY reg_number";
    
    $total = $pdo->prepare($countQuery);
    $total->execute([$course]);
    $total = $total->fetchColumn();
    
    $stmt = $pdo->prepare($dataQuery);
    $stmt->execute([$course]);
}
?>

<div class="p-3">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">
                <i class="fas fa-graduation-cap text-primary me-2"></i> 
                <?= htmlspecialchars($title) ?>
            </h4>
            <p class="text-muted mb-0"><?= $total ?> Students</p>
        </div>
        <span class="badge bg-primary fs-6 px-3 py-2"><?= htmlspecialchars($course) ?></span>
    </div>

    <!-- Search -->
    <div class="position-relative mb-4">
        <i class="fas fa-search position-absolute top-50 start-0 translate-middle-y ms-4 text-muted"></i>
        <input type="text" id="courseSearch" class="form-control search-input" 
               placeholder="Search by Name, Reg No or Phone...">
    </div>

    <!-- Table -->
    <div class="table-responsive">
        <table class="table table-hover" id="courseTable">
            <thead>
                <tr>
                    <th>Reg No</th>
                    <th>Student Name</th>
                    <th>Father Name</th>
                    <th>Course</th>
                    <th>Phone</th>
                    <th>Address</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $stmt->fetch()): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($row['reg_number']) ?></strong></td>
                        <td><?= htmlspecialchars($row['student_name']) ?></td>
                        <td><?= htmlspecialchars($row['father_name'] ?? 'N/A') ?></td>
                        <td><span class="badge bg-info"><?= htmlspecialchars($row['course']) ?></span></td>
                        <td><?= htmlspecialchars($row['phone'] ?? 'N/A') ?></td>
                        <td class="text-muted small"><?= htmlspecialchars($row['address'] ?? 'N/A') ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <?php if($total == 0): ?>
        <div class="text-center py-5 text-muted">
            <i class="fas fa-users fa-3x mb-3"></i>
            <h6>No students found.</h6>
        </div>
    <?php endif; ?>
</div>

<script>
// Search Functionality
document.getElementById('courseSearch').addEventListener('keyup', function() {
    let filter = this.value.toUpperCase();
    let rows = document.querySelectorAll("#courseTable tbody tr");
    rows.forEach(row => {
        row.style.display = row.textContent.toUpperCase().indexOf(filter) > -1 ? "" : "none";
    });
});
</script>

<style>
    .search-input {
        border-radius: 50px;
        padding: 12px 20px 12px 48px;
        border: 2px solid #e2e8f0;
    }
    .search-input:focus {
        border-color: #6366f1;
        box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.15);
    }
</style>