<?php
require_once $_SERVER['DOCUMENT_ROOT'].'/Code-Titan/config/connect.php';

// Check if a student is selected to generate installments
$selected_student_id = isset($_GET['student_id']) ? intval($_GET['student_id']) : 0;

if($selected_student_id > 0){
    // Fetch student info
    $student_query = "SELECT s.id AS student_id, s.student_name, c.id AS course_id, c.course_name, f.total_amount AS total_fees
        FROM inquiries s
        LEFT JOIN courses c ON s.course_id = c.id
        LEFT JOIN fee_structures f ON c.id = f.course_id
        WHERE s.id=$selected_student_id LIMIT 1";

    $student_result = mysqli_query($conn, $student_query);
    if(!$student_result){
        die("Query Failed: " . mysqli_error($conn));
    }

    $student = mysqli_fetch_assoc($student_result);

    // Handle form submission
    if(isset($_POST['generate_now'])){
        $installment_count = intval($_POST['installment_count']);
        $installment_amount = round($student['total_fees'] / $installment_count, 2);

        for($i=1; $i <= $installment_count; $i++){
            $due_date = date('Y-m-d', strtotime("+$i month"));
            mysqli_query($conn, "INSERT INTO fee_installments (student_id, amount, due_date, status) 
                                 VALUES ('{$student['student_id']}', '$installment_amount', '$due_date', 'Pending')");
        }

        echo "<script>alert('Installments generated successfully!'); window.location.href='generate_installments.php';</script>";
        exit;
    }
}

// Fetch all students for the list
$sql = "SELECT s.id AS student_id, s.student_name, c.id AS course_id, c.course_name, f.total_amount AS total_fees
        FROM inquiries s
        LEFT JOIN courses c ON s.course_id = c.id
        LEFT JOIN fee_structures f ON c.id = f.course_id
        ORDER BY s.created_at DESC";

$result = mysqli_query($conn, $sql);
if(!$result) die("Query Failed: ".mysqli_error($conn));

?>
<!DOCTYPE html>
<html>
<head>
<title>Generate Fee Installments</title>
<style>
body{font-family:Arial;background:#f4f6f9;}
h2{text-align:center;margin-top:20px;}
table{width:70%;margin:20px auto;border-collapse:collapse;background:#fff;}
th, td{border:1px solid #ddd;padding:10px;text-align:center;}
th{background:#f2f2f2;}
.btn{padding:6px 12px;background:#007bff;color:#fff;text-decoration:none;border-radius:4px;font-size:14px;}
.form-box{width:500px;margin:20px auto;background:#fff;padding:20px;border-radius:8px;box-shadow:0 0 10px rgba(0,0,0,0.1);}
input[type=number]{width:60px;padding:5px;text-align:center;}
input[type=submit]{padding:6px 12px;background:#28a745;color:#fff;border:none;border-radius:4px;cursor:pointer;}
</style>
</head>
<body>

<h2>Generate Fee Installments</h2>

<?php
// Display the selected student installment form
if($selected_student_id > 0 && $student){
?>
<div class="form-box">
    <h3>Student: <?= htmlspecialchars($student['student_name']); ?></h3>
    <p>Course: <?= htmlspecialchars($student['course_name']); ?></p>
    <p>Total Fees: ₹<?= number_format($student['total_fees'],2); ?></p>

    <form method="POST">
        <label>Number of Installments:</label>
        <input type="number" name="installment_count" value="3" min="1" max="12" required>
        <input type="submit" name="generate_now" value="Generate Now">
    </form>

    <h4>Installments Preview</h4>
    <?php
    $installment_count = 3; // default preview
    $installment_amount = round($student['total_fees'] / $installment_count, 2);
    ?>
    <table>
        <tr><th>Installment No.</th><th>Amount</th><th>Due Date</th></tr>
        <?php
        for($i=1; $i<=$installment_count; $i++){
            $due_date = date('Y-m-d', strtotime("+$i month"));
            echo "<tr>";
            echo "<td>$i</td>";
            echo "<td>₹".number_format($installment_amount,2)."</td>";
            echo "<td>$due_date</td>";
            echo "</tr>";
        }
        ?>
    </table>
</div>
<?php
} // end if selected student
?>

<!-- Students List -->
<table>
<tr>
    <th>Student Name</th>
    <th>Course Name</th>
    <th>Total Fees</th>
    <th>Action</th>
</tr>
<?php
if(mysqli_num_rows($result) > 0){
    while($row = mysqli_fetch_assoc($result)){
        echo "<tr>";
        echo "<td>".htmlspecialchars($row['student_name'])."</td>";
        echo "<td>".htmlspecialchars($row['course_name'])."</td>";
        echo "<td>₹".number_format($row['total_fees'] ?? 0,2)."</td>";
        echo "<td><a class='btn' href='generate_installments.php?student_id={$row['student_id']}'>Generate Installments</a></td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='4'>No students found</td></tr>";
}
?>
</table>

</body>
</html>
