<?php
// 1️⃣ Database Connection
include('../../config/database.php');

// 2️⃣ Layouts
include('../../layouts/header.php');
include('../../layouts/sidebar_admin.php');

// 3️⃣ Form Submit Logic
if (isset($_POST['save_demo'])) {

    $inquiry_id          = $_POST['inquiry_id'];
    $batch_id            = $_POST['batch_id'];
    $faculty_id          = $_POST['faculty_id'];
    $demo_date           = $_POST['demo_date'];
    $attendance          = $_POST['attendance'];
    $feedback            = $_POST['feedback'];
    $conversation_status = $_POST['conversation_status'];

    // ✅ Prepared Statement (SQL Injection Safe)
    $stmt = $conn->prepare(
        "INSERT INTO demo_classes
        (inquiry_id, batch_id, faculty_id, demo_date, attendance, feedback, conversation_status)
        VALUES (?, ?, ?, ?, ?, ?, ?)"
    );

    $stmt->bind_param(
        "iiissss",
        $inquiry_id,
        $batch_id,
        $faculty_id,
        $demo_date,
        $attendance,
        $feedback,
        $conversation_status
    );

    if ($stmt->execute()) {
        echo "<script>alert('Demo Attendance Saved Successfully');</script>";
    } else {
        echo "<script>alert('Error Saving Attendance');</script>";
    }

    $stmt->close();
}
?>

<!-- ✅ CSS -->
<style>
body {
    background-color: #f5f6fa;
}
.container {
    max-width: 650px;
    background: #ffffff;
    padding: 25px 30px;
    border-radius: 10px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.08);
}
.container h3 {
    text-align: center;
    margin-bottom: 25px;
    font-weight: 600;
    color: #2c3e50;
}
form div {
    margin-bottom: 15px;
}
form label {
    display: block;
    margin-bottom: 6px;
    font-weight: 600;
}
form input,
form select,
form textarea {
    width: 100%;
    padding: 10px;
    border: 1px solid #dcdde1;
    border-radius: 6px;
}
form button {
    width: 100%;
    background: #007bff;
    color: #fff;
    border: none;
    padding: 12px;
    font-size: 15px;
    border-radius: 6px;
    cursor: pointer;
}
form button:hover {
    background: #0056b3;
}
</style>

<div class="container mt-4">
    <h3>Demo Class Attendance (Faculty Panel)</h3>

    <form method="post">

        <!-- ⚠️ Abhi demo ke liye static -->
        <!-- Future me SESSION se lena -->
        <input type="hidden" name="faculty_id" value="1">

        <div>
            <label>Inquiry ID</label>
            <input type="number" name="inquiry_id" required>
        </div>

        <div>
            <label>Batch</label>
            <select name="batch_id" required>
                <option value="">Select Batch</option>
                <option value="1">Batch A</option>
                <option value="2">Batch B</option>
            </select>
        </div>

        <div>
            <label>Demo Date</label>
            <input type="date" name="demo_date" required>
        </div>

        <div>
            <label>Attendance</label>
            <select name="attendance" required>
                <option value="Present">Present</option>
                <option value="Absent">Absent</option>
            </select>
        </div>

        <div>
            <label>Feedback</label>
            <textarea name="feedback" rows="3"></textarea>
        </div>

        <div>
            <label>Conversation Status</label>
            <select name="conversation_status">
                <option value="Pending">Pending</option>
                <option value="Positive">Positive</option>
                <option value="Negative">Negative</option>
            </select>
        </div>

        <button type="submit" name="save_demo">Save Demo Attendance</button>
    </form>
</div>

<?php include('../../layouts/footer.php'); ?>
