<?php
require_once $_SERVER['DOCUMENT_ROOT'].'/Code-Titan/config/connect.php';

$message = "";

// Get student_id from URL
$student_id = isset($_GET['student_id']) ? intval($_GET['student_id']) : 0;

if($student_id <= 0){
    die("Student ID not found");
}

// Fetch student + course + total fees (for display only)
$info_q = mysqli_query($conn, "
    SELECT s.student_name, c.course_name, f.total_amount
    FROM inquiries s
    LEFT JOIN courses c ON s.course_id = c.id
    LEFT JOIN fee_structures f ON c.id = f.course_id
    WHERE s.id = '$student_id'
");

$student = mysqli_fetch_assoc($info_q);

// Handle form submit
if(isset($_POST['submit'])){

    $amount1   = floatval($_POST['amount1']);
    $due_date1 = $_POST['due_date1'];

    $amount2   = floatval($_POST['amount2']);
    $due_date2 = $_POST['due_date2'];

    if($amount1 <= 0 || $amount2 <= 0){
        $message = "<div class='error-msg'>Installment amount must be greater than zero</div>";
    } else {

        // Insert 1st installment
        mysqli_query($conn, "
            INSERT INTO fee_installments (student_id, amount, due_date, status)
            VALUES ('$student_id', '$amount1', '$due_date1', 'pending')
        ");

        // Insert 2nd installment
        mysqli_query($conn, "
            INSERT INTO fee_installments (student_id, amount, due_date, status)
            VALUES ('$student_id', '$amount2', '$due_date2', 'pending')
        ");

        $message = "<div class='success-msg'>2 Installments saved successfully</div>";
    }
}

// Layouts
include($_SERVER['DOCUMENT_ROOT'].'/Code-Titan/layouts/header.php');
include($_SERVER['DOCUMENT_ROOT'].'/Code-Titan/layouts/sidebar_counselor.php');
?>

<div class="content-wrapper">
    <div class="form-card">
        <h2>Generate Installments</h2>

        <?= $message; ?>

        <!-- Student Info -->
        <div class="info-box">
            <p><strong>Student:</strong> <?= $student['student_name'] ?? 'N/A'; ?></p>
            <p><strong>Course:</strong> <?= $student['course_name'] ?? 'N/A'; ?></p>
            <p><strong>Total Fees:</strong> ₹<?= number_format($student['total_amount'] ?? 0,2); ?></p>
        </div>

        <!-- Installment Form -->
        <form method="post">

            <div class="form-group">
                <label>Installment 1 Amount</label>
                <input type="number" name="amount1" step="0.01" required>
            </div>

            <div class="form-group">
                <label>Installment 1 Due Date</label>
                <input type="date" name="due_date1" required>
            </div>

            <hr>

            <div class="form-group">
                <label>Installment 2 Amount</label>
                <input type="number" name="amount2" step="0.01" required>
            </div>

            <div class="form-group">
                <label>Installment 2 Due Date</label>
                <input type="date" name="due_date2" required>
            </div>

            <button type="submit" name="submit" class="form-btn">
                Save Installments
            </button>

        </form>
    </div>
</div>

<?php
$conn->close();
include($_SERVER['DOCUMENT_ROOT'].'/Code-Titan/layouts/footer.php');
?>
