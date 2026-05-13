<?php
// 1️⃣ Database Connection
include('../../config/database.php');

// 2️⃣ Layouts
include('../../layouts/header.php');
include('../../layouts/sidebar_admin.php');

// 3️⃣ Form Submit Logic
if (isset($_POST['save_conversion'])) {

    $inquiry_id       = $_POST['inquiry_id'];
    $faculty_id       = $_POST['faculty_id'];
    $conversion_status = $_POST['conversion_status'];
    $remarks          = $_POST['remarks'];

    // ✅ Prepared Statement
    $stmt = $conn->prepare(
        "INSERT INTO conversions
        (inquiry_id, faculty_id, conversion_status, remarks)
        VALUES (?, ?, ?, ?)"
    );

    $stmt->bind_param(
        "iiss",
        $inquiry_id,
        $faculty_id,
        $conversion_status,
        $remarks
    );

    if ($stmt->execute()) {
        echo "<script>alert('Conversion Status Saved Successfully');</script>";
    } else {
        echo "<script>alert('Error Saving Conversion');</script>";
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
    max-width: 600px;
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
form textarea {
    resize: vertical;
}
form button {
    width: 100%;
    background: #28a745;
    color: #fff;
    border: none;
    padding: 12px;
    font-size: 15px;
    border-radius: 6px;
    cursor: pointer;
    font-weight: 600;
}
form button:hover {
    background: #1e7e34;
}
</style>

<div class="container mt-4">
    <h3>Inquiry Conversion Status</h3>

    <form method="post">

        <!-- ⚠️ Demo ke liye static -->
        <input type="hidden" name="faculty_id" value="1">

        <div>
            <label>Inquiry ID</label>
            <input type="number" name="inquiry_id" required>
        </div>

        <div>
            <label>Conversion Status</label>
            <select name="conversion_status" required>
                <option value="">Select Status</option>
                <option value="Interested">Interested</option>
                <option value="Converted">Converted</option>
                <option value="Not Interested">Not Interested</option>
                <option value="Follow Up">Follow Up</option>
            </select>
        </div>

        <div>
            <label>Remarks</label>
            <textarea name="remarks" rows="3"></textarea>
        </div>

        <button type="submit" name="save_conversion">
            Save Conversion
        </button>
    </form>
</div>

<?php include('../../layouts/footer.php'); ?>
