<?php
include('../../layouts/header.php');
include('../../layouts/sidebar_admin.php');
include('../../config/connect.php');

if (!isset($_GET['id'])) {
    header("Location: list.php");
    exit;
}

$id = intval($_GET['id']);

// Fetch inquiry
$query = "SELECT * FROM inquiries WHERE id = $id";
$result = mysqli_query($conn, $query);
$inquiry = mysqli_fetch_assoc($result);

if (!$inquiry) {
    echo "Inquiry not found";
    exit;
}

// Dropdown data
$courses = mysqli_query($conn, "SELECT id, course_name FROM courses");
$statuses = mysqli_query($conn, "SELECT id, status_name FROM inquiry_status");
$counselors = mysqli_query($conn, "SELECT id, employee_code FROM counselor_profiles");
?>

<style>
    .main-content {
        display: flex;
        justify-content: center;
        padding: 40px 20px;
    }

    .card {
        background: #f3f6ff;
        padding: 30px 40px;
        border-radius: 12px;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.05);
        width: 100%;
        max-width: 500px;
    }

    .card h1 {
        text-align: center;
        color: #182170ff;
        margin-bottom: 25px;
    }

    .card label {
        display: block;
        margin-bottom: 6px;
        font-weight: 500;
        color: #333;
    }

    .card input[type="text"],
    .card input[type="email"],
    .card select {
        width: 100%;
        padding: 10px 12px;
        margin-bottom: 20px;
        border-radius: 8px;
        border: 1px solid #ccc;
        font-size: 14px;
        box-sizing: border-box;
    }

    .card input[type="text"]:focus,
    .card input[type="email"]:focus,
    .card select:focus {
        outline: none;
        border-color: #4a5cff;
        box-shadow: 0 0 5px rgba(74, 92, 255, 0.3);
    }

    .btn {
        padding: 10px 20px;
        border-radius: 8px;
        border: none;
        cursor: pointer;
        font-weight: 500;
        margin-right: 10px;
        transition: 0.3s;
    }

    .btn-success {
        background: #10185aff;
        color: white;
    }

    .btn-success:hover {
        background: #081066ff;
    }

    .btn-secondary {
        background: #777;
        color: white;
    }

    .btn-secondary:hover {
        background: #555;
    }

    .form-buttons {
        display: flex;
        justify-content: center;
        margin-top: 10px;
    }
</style>

<div class="main-content">
    <div class="card">
        <h1>Edit Inquiry</h1>
        <form method="post" action="edit_code.php">

            <input type="hidden" name="id" value="<?= $inquiry['id']; ?>">

            <label>Student Name</label>
            <input type="text" name="student_name" value="<?= htmlspecialchars($inquiry['student_name']); ?>" required>

            <label>Mobile</label>
            <input type="text" name="mobile" value="<?= htmlspecialchars($inquiry['mobile']); ?>" required>

            <label>Email</label>
            <input type="email" name="email" value="<?= htmlspecialchars($inquiry['email']); ?>">

            <label>Course</label>
            <select name="course_id" required>
                <?php while ($c = mysqli_fetch_assoc($courses)) { ?>
                    <option value="<?= $c['id']; ?>" <?= $c['id'] == $inquiry['course_id'] ? 'selected' : ''; ?>>
                        <?= $c['course_name']; ?>
                    </option>
                <?php } ?>
            </select>

            <label>Source</label>
            <input type="text" name="source" value="<?= htmlspecialchars($inquiry['source']); ?>">

            <label>Status</label>
            <select name="status_id">
                <?php while ($s = mysqli_fetch_assoc($statuses)) { ?>
                    <option value="<?= $s['id']; ?>" <?= $s['id'] == $inquiry['status_id'] ? 'selected' : ''; ?>>
                        <?= $s['status_name']; ?>
                    </option>
                <?php } ?>
            </select>

            <label>Assigned Counselor</label>
            <select name="assigned_counselor">
                <option value="">-- Not Assigned --</option>
                <?php while ($co = mysqli_fetch_assoc($counselors)) { ?>
                    <option value="<?= $co['id']; ?>" <?= $co['id'] == $inquiry['assigned_counselor'] ? 'selected' : ''; ?>>
                        <?= htmlspecialchars($co['employee_code']); ?>
                    </option>
                <?php } ?>
            </select>


            <div class="form-buttons">
                <button type="submit" class="btn btn-success">Update</button>
                <a href="list.php" class="btn btn-secondary">Back</a>
            </div>

        </form>
    </div>
</div>

<?php require_once '../../layouts/footer.php'; ?>