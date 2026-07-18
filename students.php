<?php
include 'config.php';
if(isset($_GET['success'])) {
    if($_GET['success'] == 'added') {
        echo "<div class='alert alert-success'>✅ Student successfully added!</div>";
    } elseif($_GET['success'] == 'updated') {
        echo "<div class='alert alert-success'>✅ Student successfully updated!</div>";
    }
}
if(isset($_GET['deleted'])) {
    echo "<div class='alert alert-success'>✅ Student successfully deleted!</div>";
}
if(isset($_GET['error'])) {
    if($_GET['error'] == 'empty_fields') {
        echo "<div class='alert alert-danger'>❌ All required fields must be filled!</div>";
    } elseif($_GET['error'] == 'update_failed') {
        echo "<div class='alert alert-danger'>❌ Update failed! Try again.</div>";
    } elseif($_GET['error'] == 'delete_failed') {
        echo "<div class='alert alert-danger'>❌ Delete failed!</div>";
    } else {
        echo "<div class='alert alert-warning'>❌ Something went wrong!</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="ur" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Students - Academy Fees</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body { background: #f8f9fa; }
        .sidebar { background: #2c3e50; height: 100vh; color: white; }
        .table th { background: #2c3e50; color: white; }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <?php include 'sidebar.php'; ?>

        <div class="col-md-9 col-lg-10 p-4">
            <h2><i class="fas fa-users"></i> Students Management</h2>

            <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#addStudentModal">
                <i class="fas fa-plus"></i> New Student Add Karein
            </button>

            <input type="text" id="search" class="form-control mb-3" placeholder="Search by Name, Reg No, Course...">

            <table class="table table-bordered table-hover" id="studentsTable">
                <thead class="table-dark">
                    <tr>
                        <th>Reg No</th>
                        <th>Student Name</th>
                        <th>Father Name</th>
                        <th>Course</th>
                        <th>Phone</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $stmt = $pdo->query("SELECT * FROM students ORDER BY created_at DESC");
                    while($row = $stmt->fetch()){
                        echo "<tr>
                            <td>{$row['reg_number']}</td>
                            <td>{$row['student_name']}</td>
                            <td>{$row['father_name']}</td>
                            <td>{$row['course']}</td>
                            <td>{$row['phone']}</td>
                            <td><span class='badge bg-".($row['status']=='active'?'success':'secondary')."'>".ucfirst($row['status'])."</span></td>
                            <td>
                                <button class='btn btn-sm btn-warning edit-btn' 
                                        data-id='{$row['id']}'
                                        data-name='{$row['student_name']}'
                                        data-father='{$row['father_name']}'
                                        data-course='{$row['course']}'
                                        data-phone='{$row['phone']}'
                                        data-address='{$row['address']}'>
                                    <i class='fas fa-edit'></i> Edit
                                </button>
                                <a href='student_action.php?delete_id={$row['id']}' 
                                   onclick=\"return confirm('Kya aap is student ko delete karna chahte hain?')\" 
                                   class='btn btn-sm btn-danger'>
                                    <i class='fas fa-trash'></i> Delete
                                </a>
                            </td>
                        </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Student Modal -->
<div class="modal fade" id="addStudentModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="student_action.php" method="POST">
                <div class="modal-header">
                    <h5>New Student Add Karein</h5>
                </div>
                <div class="modal-body">
                    <input type="text" name="student_name" class="form-control mb-2" placeholder="Student Name" required>
                    <input type="text" name="father_name" class="form-control mb-2" placeholder="Father Name" required>
                    
                    <label class="form-label">Course</label>
                    <select name="course" class="form-control mb-3" required>
                        <option value="DIT">DIT</option>
                        <option value="CIT">CIT</option>
                        <option value="Web Development">Web Development</option>
                        <option value="Graphic Designing">Graphic Designing</option>
                        <option value="AI">AI (Artificial Intelligence)</option>
                        <option value="Programming">Programming</option>
                    </select>

                    <input type="tel" name="phone" class="form-control mb-2" placeholder="03xxxxxxxxx" maxlength="11" pattern="[0-9]{11}" required>
                    <textarea name="address" class="form-control" placeholder="Address"></textarea>
                </div>
                <div class="modal-footer">
                    <button type="submit" name="add_student" class="btn btn-success">Save Student</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Student Modal -->
<div class="modal fade" id="editStudentModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="student_action.php" method="POST">
                <input type="hidden" name="edit_id" id="edit_id">
                <div class="modal-header">
                    <h5>Edit Student</h5>
                </div>
                <div class="modal-body">
                    <input type="text" name="student_name" id="edit_name" class="form-control mb-2" required>
                    <input type="text" name="father_name" id="edit_father" class="form-control mb-2" required>
                    
                    <label class="form-label">Course</label>
                    <select name="course" id="edit_course" class="form-control mb-3" required>
                        <option value="DIT">DIT</option>
                        <option value="CIT">CIT</option>
                        <option value="Web Development">Web Development</option>
                        <option value="Graphic Designing">Graphic Designing</option>
                        <option value="AI">AI (Artificial Intelligence)</option>
                        <option value="Programming">Programming</option>
                    </select>

                    <input type="tel" name="phone" id="edit_phone" class="form-control mb-2" maxlength="11" pattern="[0-9]{11}" required>
                    <textarea name="address" id="edit_address" class="form-control"></textarea>
                </div>
                <div class="modal-footer">
                    <button type="submit" name="edit_student" class="btn btn-warning">Update Student</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Search Functionality
document.getElementById('search').addEventListener('keyup', function() {
    let filter = this.value.toUpperCase();
    let rows = document.querySelectorAll("#studentsTable tbody tr");
    rows.forEach(row => {
        row.style.display = row.textContent.toUpperCase().indexOf(filter) > -1 ? "" : "none";
    });
});

// Edit Button Functionality
document.querySelectorAll('.edit-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        document.getElementById('edit_id').value = this.dataset.id;
        document.getElementById('edit_name').value = this.dataset.name;
        document.getElementById('edit_father').value = this.dataset.father;
        document.getElementById('edit_course').value = this.dataset.course;
        document.getElementById('edit_phone').value = this.dataset.phone;
        document.getElementById('edit_address').value = this.dataset.address;
        
        new bootstrap.Modal(document.getElementById('editStudentModal')).show();
    });
});
</script>
</body>
</html>