<?php
session_start();
include('../../config/connect.php');
include('../../layouts/header.php');
include('../../layouts/sidebar_faculty.php');

if (!isset($_SESSION['faculty_id'])) {
    header("Location: ../../faculty_login.php");
    exit();
}

$faculty_id = $_SESSION['faculty_id'];
?>

<style>
.container {
    max-width: 600px;
    background: #fff;
    padding: 25px;
    border-radius: 8px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    margin: 20px auto;
}
h3 { text-align:center; margin-bottom:20px; }
form div { margin-bottom:15px; }
label { font-weight:600; }
input, select { width:100%; padding:8px; border-radius:5px; border:1px solid #ccc; }
button { width:100%; background:#007bff; color:#fff; border:none; padding:10px; border-radius:5px; cursor:pointer; }
button:hover { background:#0056b3; }
</style>

<div class="container mt-4">
    <h3>Upload Material</h3>

    <form method="post" enctype="multipart/form-data">
        <div>
            <label>Material Name</label>
            <input type="text" name="title" placeholder="Enter Material Name" required>
        </div>

        <div>
            <label>Batch</label>
            <select name="batch_id" required>
                <option value="">Select Batch</option>
                <?php
                $batches = mysqli_query($conn, "SELECT id, batch_name FROM batches ORDER BY batch_name ASC");
                while($batch = mysqli_fetch_assoc($batches)){
                    echo "<option value='".htmlspecialchars($batch['id'])."'>".htmlspecialchars($batch['batch_name'])."</option>";
                }
                ?>
            </select>
        </div>

        <div>
            <label>Upload File</label>
            <input type="file" name="file" required>
        </div>

        <button type="submit" name="upload_material">Upload Material</button>
    </form>
</div>

<?php
if (isset($_POST['upload_material'])) {

    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $batch_id = mysqli_real_escape_string($conn, $_POST['batch_id']);
    $uploaded_at = date('Y-m-d H:i:s');

    if (isset($_FILES['file']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {
        $file_tmp = $_FILES['file']['tmp_name'];
        $file_name = basename($_FILES['file']['name']);
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        $allowed = ['pdf', 'doc', 'docx', 'ppt', 'pptx', 'xls', 'xlsx', 'txt'];

        if (!in_array($file_ext, $allowed)) {
            echo "<div style='color:red;'>Error: File type not allowed. Please upload documents only.</div>";
        } else {

            $upload_dir = "../../uploads/notes/";  // Directory
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }

            $new_file_name = uniqid('material_') . '.' . $file_ext;
            $target_file = $upload_dir . $new_file_name;

            if (move_uploaded_file($file_tmp, $target_file)) {

                $relative_file_path = "uploads/notes/" . $new_file_name;

                $sql = "INSERT INTO study_materials (faculty_id, batch_id, title, file_path, uploaded_at)
                        VALUES ('$faculty_id', '$batch_id', '$title', '$relative_file_path', '$uploaded_at')";

                if (mysqli_query($conn, $sql)) {
                    echo "<script>alert('Material Uploaded Successfully');window.location='list.php';</script>";
                } else {
                    echo "<div style='color:red;'>Database Error: " . mysqli_error($conn) . "</div>";
                }
            } else {
                echo "<div style='color:red;'>Failed to move uploaded file. Check permissions.</div>";
            }
        }
    } else {
        echo "<div style='color:red;'>File upload error. Please try again.</div>";
    }
}
?>

<?php include('../../layouts/footer.php'); ?>
