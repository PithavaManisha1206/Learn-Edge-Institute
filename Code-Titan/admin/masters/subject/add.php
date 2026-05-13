<?php
include('../../../layouts/header.php');
include('../../../layouts/sidebar_admin.php');
include('../../../config/connect.php');

if (isset($_POST['submit'])) {

    $subject_name = mysqli_real_escape_string($conn, $_POST['subject_name']);
    $course_id    = $_POST['course_id'];
    $status       = $_POST['status'];

    if ($subject_name != '' && $course_id != '') {

        $query = "INSERT INTO subjects (subject_name, course_id, status)
                  VALUES ('$subject_name', '$course_id', '$status')";

        if (mysqli_query($conn, $query)) {
            echo "<script>
                    alert('Subject added successfully');
                    window.location.href='list.php';
                  </script>";
        } else {
            echo "<script>alert('Error adding subject');</script>";
        }

    } else {
        echo "<script>alert('All fields are required');</script>";
    }
}
?>
<style>
/* Page background */
.main-content {
    background: #f4f6f9;
    padding: 30px;
    font-family: 'Segoe UI', sans-serif;
}

/* Form card */
.form-card {
    max-width: 600px;
    margin: auto;
    background: #fff;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 6px 15px rgba(0,0,0,0.08);
}

/* Title */
.form-card h2 {
    text-align: center;
    margin-bottom: 25px;
    color: #333;
    font-weight: 600;
}

/* Table form */
.form-table {
    width: 100%;
    border-collapse: collapse;
}

.form-table td {
    padding: 10px;
}

/* Labels */
.form-table strong {
    color: #555;
    font-size: 14px;
}

/* Inputs */
.form-control {
    width: 100%;
    padding: 10px 12px;
    border-radius: 6px;
    border: 1px solid #ccc;
    font-size: 14px;
}

.form-control:focus {
    border-color: #0d6efd;
    outline: none;
    box-shadow: 0 0 0 2px rgba(13,110,253,0.15);
}

/* Buttons */
.btn {
    padding: 8px 16px;
    font-size: 14px;
    border-radius: 6px;
    text-decoration: none;
    border: none;
    color: #fff;
}

.btn-success {
    background: #0a3d62;
}

.btn-success:hover {
    background: #0a3d62;
}

.btn-secondary {
    background: #6c757d;
}

.btn-secondary:hover {
    background: #565e64;
}

/* Button alignment */
.form-actions {
    display: flex;
    gap: 10px;
}
</style>

<div class="main-content">
    <h2>Add Subject</h2>
<br>
    <form method="post">
        <table cellpadding="10">
            <tr>
                <td><strong>Subject Name</strong></td>
                <td>
                    <input type="text" name="subject_name" required>
                </td>
            </tr>

            <tr>
                <td><strong>Course</strong></td>
                <td>
                    <select name="course_id" required>
                        <option value="">-- Select Course --</option>
                        <?php
                        $course_query = "SELECT id, course_name FROM courses WHERE status = 1";
                        $course_result = mysqli_query($conn, $course_query);

                        while ($course = mysqli_fetch_assoc($course_result)) {
                            echo "<option value='{$course['id']}'>{$course['course_name']}</option>";
                        }
                        ?>
                    </select>
                </td>
            </tr>

            <tr>
                <td><strong>Status</strong></td>
                <td>
                    <select name="status">
                        <option value="1">Active</option>
                        <option value="0">Inactive</option>
                    </select>
                </td>
            </tr>

            <tr>
                <td></td>
                <td>
                    <button type="submit" name="submit" class="btn btn-success">
                        Save Subject
                    </button>
                    <a href="list.php" class="btn btn-secondary">
                        Back
                    </a>
                </td>
            </tr>
        </table>
    </form>
</div>

<?php require_once '../../../layouts/footer.php'; ?>
