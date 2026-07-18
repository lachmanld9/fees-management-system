<?php
include 'config.php';

if(isset($_POST['student_id']) && isset($_POST['fee_type_id']) && isset($_POST['amount']) && isset($_POST['due_date'])) {

    $student_id   = (int)$_POST['student_id'];
    $fee_type_id  = (int)$_POST['fee_type_id'];
    $amount       = (float)$_POST['amount'];
    $due_date     = $_POST['due_date'];

    // Validation
    if($student_id <= 0 || $fee_type_id <= 0 || $amount <= 0 || empty($due_date)) {
        header("Location: fees.php?error=Invalid Data");
        exit();
    }

    // Check karein ke fee_type exist karta hai
    $check = $pdo->prepare("SELECT id FROM fee_types WHERE id = ?");
    $check->execute([$fee_type_id]);
    
    if($check->rowCount() == 0) {
        header("Location: fees.php?error=Invalid Fee Type Selected");
        exit();
    }

    $sql = "INSERT INTO fees (student_id, fee_type_id, amount, due_date, status) 
            VALUES (?, ?, ?, ?, 'unpaid')";
    
    $stmt = $pdo->prepare($sql);

    if($stmt->execute([$student_id, $fee_type_id, $amount, $due_date])) {
        header("Location: fees.php?success=Fee Added Successfully");
    } else {
        header("Location: fees.php?error=Failed to Add Fee");
    }
    exit();

} else {
    header("Location: fees.php?error=Invalid Request");
}
?>