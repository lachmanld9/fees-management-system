<?php include 'config.php'; ?>

<h5>All Students (<?= $pdo->query("SELECT COUNT(*) FROM students")->fetchColumn() ?>)</h5>

<input type="text" id="allSearch" class="form-control mb-3" placeholder="Search by Name or Reg No...">

<table class="table table-bordered table-hover" id="allTable">
    <thead class="table-dark">
        <tr>
            <th>Reg No</th>
            <th>Student Name</th>
            <th>Father Name</th>
            <th>Course</th>
            <th>Phone</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $stmt = $pdo->query("SELECT * FROM students ORDER BY reg_number");
        while($row = $stmt->fetch()){
        ?>
            <tr>
                <td><strong><?= $row['reg_number'] ?></strong></td>
                <td><?= htmlspecialchars($row['student_name']) ?></td>
                <td><?= htmlspecialchars($row['father_name'] ?? 'N/A') ?></td>
                <td><?= $row['course'] ?></td>
                <td><?= $row['phone'] ?? 'N/A' ?></td>
            </tr>
        <?php } ?>
    </tbody>
</table>

<script>
document.getElementById('allSearch').addEventListener('keyup', function() {
    let filter = this.value.toUpperCase();
    let rows = document.querySelectorAll("#allTable tbody tr");
    rows.forEach(row => {
        row.style.display = row.textContent.toUpperCase().indexOf(filter) > -1 ? "" : "none";
    });
});
</script>