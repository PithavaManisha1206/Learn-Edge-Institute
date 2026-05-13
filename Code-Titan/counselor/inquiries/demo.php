<?php
include('../../config/connect.php');
include('../../layouts/header.php');
include('../../layouts/sidebar_admin.php');

/* ===============================
   1. Get Inquiry ID
   =============================== */
$inquiry_id = $_GET['id'] ?? '';

if (!$inquiry_id) {
    die("<p style='color:red'>Invalid Inquiry ID</p>");
}

/* ===============================
   2. Fetch Inquiry Details
   =============================== */
$inqQuery = "SELECT student_name FROM inquiries WHERE id = '$inquiry_id'";
$inqResult = mysqli_query($conn, $inqQuery);
$inquiry = mysqli_fetch_assoc($inqResult);

/* ===============================
   3. Save Demo Class
   =============================== */
if (isset($_POST['save_demo'])) {

    $batch_id          = $_POST['batch_id'];
    $faculty_id        = $_POST['faculty_id'];
    $demo_date         = $_POST['demo_date'];
    $attendance        = $_POST['attendance'];
    $feedback          = trim($_POST['feedback']);
    $conversion_status = $_POST['conversion_status'];

    $insertQuery = "
        INSERT INTO demo_classes
        (inquiry_id, batch_id, faculty_id, demo_date, attendance, feedback, conversion_status)
        VALUES
        ('$inquiry_id', '$batch_id', '$faculty_id', '$demo_date', '$attendance', '$feedback', '$conversion_status')
    ";

 if (mysqli_query($conn, $insertQuery)) {
            echo "<script>
                alert('Demo class added successfully');
                window.location='list.php';
            </script>";
        } else {
            $error = mysqli_error($conn);
        }
    }


?>

<style>
/* ===============================
   General Styles
   =============================== */
body {
    background: #f4f6f8;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

.main-content {
    padding: 40px 20px;
    display: flex;
    justify-content: center;
}

.page-title {
    text-align: center;
    font-size: 28px;
    color: #0c1565ff;
    margin-bottom: 25px;
}

/* ===============================
   Card Styles
   =============================== */
.card {
    background: #ffffff;
    padding: 30px 35px;
    border-radius: 12px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.08);
    width: 100%;
    max-width: 600px;
}

.card label {
    display: block;
    margin-bottom: 6px;
    font-weight: 600;
    color: #444;
}

.card input,
.card select,
.card textarea {
    width: 100%;
    padding: 10px 12px;
    margin-bottom: 18px;
    border-radius: 8px;
    border: 1px solid #ccc;
    font-size: 14px;
    box-sizing: border-box;
}

.card input:focus,
.card select:focus,
.card textarea:focus {
    outline: none;
    border-color: #4a5cff;
    box-shadow: 0 0 5px rgba(74,92,255,0.3);
}

/* ===============================
   Button Styles
   =============================== */
.btn {
    padding: 12px 20px;
    border-radius: 8px;
    border: none;
    cursor: pointer;
    font-weight: 500;
    margin-right: 10px;
    transition: 0.3s;
    text-decoration: none;
    display: inline-block;
    text-align: center;
}

.btn-success {
    background: linear-gradient(135deg, #171e5eff, #6c63ff);
    color: white;
}

.btn-success:hover {
    background: linear-gradient(135deg, #1d1a55ff, #4a5cff);
    transform: translateY(-2px);
}

.btn-secondary {
    background: #777;
    color: white;
}

.btn-secondary:hover {
    background: #555;
    transform: translateY(-2px);
}

/* ===============================
   Messages
   =============================== */
.success-msg {
    background: #d4edda;
    color: #155724;
    padding: 10px 15px;
    border-radius: 8px;
    margin-bottom: 20px;
    text-align: center;
}

.error-msg {
    background: #f8d7da;
    color: #721c24;
    padding: 10px 15px;
    border-radius: 8px;
    margin-bottom: 20px;
    text-align: center;
}

</style>

<div class="main-content">

    <div class="card">

        <h1 class="page-title">Demo Class – <?= htmlspecialchars($inquiry['student_name']); ?></h1>

        <?php if (!empty($success)) { ?>
            <div class="success-msg"><?= $success; ?></div>
        <?php } ?>

        <?php if (!empty($error)) { ?>
            <div class="error-msg"><?= $error; ?></div>
        <?php } ?>

        <form method="post">

            <!-- Batch -->
            <label>Batch</label>
            <select name="batch_id" required>
                <option value="">-- Select Batch --</option>
                <?php
                $batchRes = mysqli_query($conn, "SELECT id, batch_name FROM batches");
                while ($b = mysqli_fetch_assoc($batchRes)) {
                    echo "<option value='{$b['id']}'>{$b['batch_name']}</option>";
                }
                ?>
            </select>

            <!-- Faculty -->
            <label>Faculty</label>
            <select name="faculty_id" required>
                <option value="">-- Select Faculty --</option>
                <?php
                $facultyRes = mysqli_query($conn, "
                    SELECT id, employee_code, specialization 
                    FROM faculty_profiles
                ");
                while ($f = mysqli_fetch_assoc($facultyRes)) {
                    echo "<option value='{$f['id']}'>{$f['employee_code']} ({$f['specialization']})</option>";
                }
                ?>
            </select>

            <!-- Demo Date -->
            <label>Demo Date</label>
            <input type="datetime-local" name="demo_date" value="<?= date('Y-m-d\TH:i'); ?>" required>

            <!-- Attendance -->
            <label>Attendance</label>
            <select name="attendance" required>
                <option value="present">Present</option>
                <option value="absent">Absent</option>
            </select>

            <!-- Feedback -->
            <label>Feedback</label>
            <textarea name="feedback" rows="4"></textarea>

            <!-- Conversion Status -->
            <label>Conversion Status</label>
            <select name="conversion_status" required>
                <option value="yes">Yes</option>
                <option value="no">No</option>
                <option value="pending">Pending</option>
            </select>

            <div style="text-align:center; margin-top:10px;">
                <button type="submit" name="save_demo" class="btn btn-success">Save Demo</button>
                <a href="list.php" class="btn btn-secondary">Back</a>
            </div>

        </form>

    </div>

</div>

<?php include('../../layouts/footer.php'); ?>
