<?php
include 'config.php';

// ====================== ADD NEW STUDENT ======================
if(isset($_POST['add_student'])) {

    $student_name = trim($_POST['student_name']);
    $father_name  = trim($_POST['father_name']);
    $course       = $_POST['course'];
    $phone        = trim($_POST['phone']);
    $address      = trim($_POST['address']);

    if(empty($student_name) || empty($father_name) || empty($course)) {
        header("Location: students.php?error=All fields are required");
        exit();
    }

    // Auto Reg Number
    $year = date("Y");
    $last = $pdo->query("SELECT MAX(id) as last_id FROM students")->fetch();
    $next = ($last['last_id'] ?? 0) + 1;
    $reg_number = "STU-{$year}-" . str_pad($next, 4, '0', STR_PAD_LEFT);

    $sql = "INSERT INTO students (reg_number, student_name, father_name, course, phone, address) 
            VALUES (?, ?, ?, ?, ?, ?)";
    
    $stmt = $pdo->prepare($sql);
    
    if($stmt->execute([$reg_number, $student_name, $father_name, $course, $phone, $address])){
        header("Location: students.php?success=Student Added Successfully");
    } else {
        header("Location: students.php?error=Failed to Add Student");
    }
    exit();
}


// ====================== EDIT STUDENT ======================
if(isset($_POST['edit_student'])) {
    $id           = (int)$_POST['edit_id'];
    $student_name = trim($_POST['student_name']);
    $father_name  = trim($_POST['father_name']);
    $course       = $_POST['course'];
    $phone        = trim($_POST['phone']);
    $address      = trim($_POST['address']);

    if($id == 0 || empty($student_name) || empty($father_name)) {
        header("Location: students.php?error=Required fields missing");
        exit();
    }

    $sql = "UPDATE students SET student_name=?, father_name=?, course=?, phone=?, address=? WHERE id=?";
    $stmt = $pdo->prepare($sql);

    if($stmt->execute([$student_name, $father_name, $course, $phone, $address, $id])){
        header("Location: students.php?success=Student Updated Successfully");
    } else {
        header("Location: students.php?error=Update Failed");
    }
    exit();
}


// ====================== DELETE STUDENT ======================
if(isset($_GET['delete_id'])) {
    $id = (int)$_GET['delete_id'];

    if($id > 0) {
        try {
            $pdo->beginTransaction();
            $pdo->prepare("DELETE FROM payments WHERE fee_id IN (SELECT id FROM fees WHERE student_id = ?)")->execute([$id]);
            $pdo->prepare("DELETE FROM fees WHERE student_id = ?")->execute([$id]);
            $pdo->prepare("DELETE FROM students WHERE id = ?")->execute([$id]);
            $pdo->commit();
            
            header("Location: students.php?success=Student Deleted Successfully");
        } catch(Exception $e) {
            $pdo->rollBack();
            header("Location: students.php?error=Delete Failed");
        }
    }
    exit();
}

header("Location: students.php");
exit();
?>