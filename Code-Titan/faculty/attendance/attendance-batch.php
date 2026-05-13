<?php
include('../../config/connect.php');
include('../../layouts/header.php');
include('../../layouts/sidebar_faculty.php');

// ================= FILTER VALUES =================
$batch_id = isset($_GET['batch_id']) ? (int)$_GET['batch_id'] : 0;
$date     = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');

// ================= FETCH BATCHES =================
$batches = $conn->query("
    SELECT b.id, b.batch_name, c.course_name
    FROM batches b
    INNER JOIN courses c ON c.id = b.course_id
    WHERE b.status='Active'
    ORDER BY b.batch_name
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Select Batch</title>



</head>

<body>

<div class="container">
<h2>Select Batch</h2>

<form method="GET" action="student-attendance.php">

<div class="filter">

    <div>
        <label>Batch</label>
        <select name="batch_id" required>
            <option value="">Select Batch</option>
            <?php while ($b = $batches->fetch_assoc()): ?>
                <option value="<?= $b['id']; ?>" <?= ($batch_id == $b['id'])?'selected':''; ?>>
                    <?= $b['batch_name']; ?> (<?= $b['course_name']; ?>)
                </option>
            <?php endwhile; ?>
        </select>
    </div>

    <div>
        <label>Date</label>
        <input type="date" name="date" value="<?= $date; ?>">
    </div>

</div>

<div class="submit-box">
    <button type="submit">
        Proceed to Attendance
    </button>
</div>

</form>

</div>

<?php include('../../layouts/footer.php'); ?>
