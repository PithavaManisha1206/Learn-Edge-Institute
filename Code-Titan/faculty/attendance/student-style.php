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

<style>
:root {
    --primary: #4f46e5;
    --secondary: #6366f1;
    --bg: #f1f5f9;
    --card-bg: rgba(255, 255, 255, 0.85);
    --text-dark: #1e293b;
    --radius: 14px;
}

/* ================= PAGE ================= */
body {
    margin: 0;
    font-family: 'Segoe UI', system-ui, sans-serif;
    background: linear-gradient(135deg, #c7d2fe, #e0e7ff);
    min-height: 100vh;
}

/* ================= CONTAINER ================= */
.container {
    max-width: 720px;
    margin: 50px auto;
    padding: 30px;
    background: var(--card-bg);
    backdrop-filter: blur(10px);
    border-radius: var(--radius);
    box-shadow: 0 20px 40px rgba(0,0,0,.15);
    animation: fadeIn 0.6s ease;
}

/* ================= TITLE ================= */
h2 {
    text-align: center;
    margin-bottom: 30px;
    color: var(--text-dark);
    font-size: 26px;
    letter-spacing: .5px;
}

/* ================= FORM GRID ================= */
.filter {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 20px;
}

/* ================= FLOATING INPUT ================= */
.form-group {
    position: relative;
}

.form-group select,
.form-group input {
    width: 100%;
    padding: 14px 12px;
    border-radius: 10px;
    border: 1px solid #c7d2fe;
    outline: none;
    background: #fff;
    font-size: 15px;
    transition: all .3s ease;
}

.form-group label {
    position: absolute;
    top: -9px;
    left: 12px;
    background: white;
    padding: 0 6px;
    font-size: 13px;
    color: var(--primary);
}

/* ================= INPUT FOCUS ================= */
.form-group select:focus,
.form-group input:focus {
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(79,70,229,.2);
}

/* ================= BUTTON ================= */
.submit-box {
    text-align: center;
    margin-top: 35px;
}

.submit-box button {
    background: linear-gradient(135deg, var(--primary), var(--secondary));
    color: #fff;
    border: none;
    padding: 14px 45px;
    font-size: 16px;
    font-weight: 600;
    border-radius: 999px;
    cursor: pointer;
    transition: all .35s ease;
    box-shadow: 0 12px 30px rgba(79,70,229,.4);
}

.submit-box button:hover {
    transform: translateY(-2px) scale(1.02);
    box-shadow: 0 18px 40px rgba(79,70,229,.6);
}

/* ================= ANIMATION ================= */
@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* ================= RESPONSIVE ================= */
@media (max-width: 600px) {
    .filter {
        grid-template-columns: 1fr;
    }
}
</style>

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
