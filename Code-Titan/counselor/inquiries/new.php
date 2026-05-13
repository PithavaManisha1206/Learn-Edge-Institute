    <?php
    include('../../config/connect.php');
    include('../../layouts/header.php');
    include('../../layouts/sidebar_counselor.php');

    // Fetch courses
    $courseQuery = "SELECT id, course_name FROM courses";
    $courseResult = mysqli_query($conn, $courseQuery);

    // Fetch counselors
    $counselorQuery = "SELECT id, employee_code FROM counselor_profiles";
    $counselorResult = mysqli_query($conn, $counselorQuery);

    $error = '';

    if (isset($_POST['save'])) {
        $student_name = trim($_POST['student_name']);
        $mobile       = trim($_POST['mobile']);
        $email        = trim($_POST['email']);
        $course_id    = intval($_POST['course_id']);
        $source       = $_POST['source'];

        $status_id = 1; // New Inquiry

        // ✅ Properly get assigned counselor
        if(isset($_POST['assigned_counselor']) && $_POST['assigned_counselor'] != ''){
            $assigned_counselor = intval($_POST['assigned_counselor']);
        } else {
            $assigned_counselor = NULL; // or 0 if your DB does not allow NULL
        }

        // Insert inquiry
        $insertQuery = "
            INSERT INTO inquiries 
            (student_name, mobile, email, course_id, source, status_id, assigned_counselor, created_at)
            VALUES ('$student_name', '$mobile', '$email', '$course_id', '$source', $status_id, $assigned_counselor, NOW())
        ";

        if (mysqli_query($conn, $insertQuery)) {
            echo "<script>
                alert('Inquiry added successfully');
                window.location='list.php';
            </script>";
        } else {
            $error = mysqli_error($conn);
        }
    }
    ?>

    

    <div class="main-content">

        <div class="page-title">
            <span>➕ New Inquiry</span>
        </div>

        <div class="form-card">

            <?php if (!empty($error)) { ?>
                <div class="error-message"><?= $error ?></div>
            <?php } ?>

            <form method="post">

                <label>Student Name</label>
                <input type="text" name="student_name" required placeholder="Enter student's name">

                <label>Mobile</label>
                <input type="text" name="mobile" required placeholder="Enter mobile number">

                <label>Email</label>
                <input type="email" name="email" placeholder="Enter email address">

                <label>Course</label>
                <select name="course_id" required>
                    <option value="">-- Select Course --</option>
                    <?php while ($row = mysqli_fetch_assoc($courseResult)) { ?>
                        <option value="<?= $row['id']; ?>">
                            <?= htmlspecialchars($row['course_name']); ?>
                        </option>
                    <?php } ?>
                </select>

                <label>Source</label>
                <select name="source" required>
                    <option value="">-- Select Source --</option>
                    <option value="Website">Website</option>
                    <option value="Walk-in">Walk-in</option>
                    <option value="Call">Call</option>
                    <option value="Social Media">Social Media</option>
                </select>

                <label>Assign Counselor</label>
                <select name="assigned_counselor" required>
                    <option value="">-- Select Counselor --</option>
                    <?php 
                    mysqli_data_seek($counselorResult, 0); // reset pointer
                    while ($counselor = mysqli_fetch_assoc($counselorResult)) { ?>
                        <option value="<?= $counselor['id']; ?>">
                            <?= htmlspecialchars($counselor['employee_code']); ?>
                        </option>
                    <?php } ?>
                </select>

                <div style="display: flex; gap: 15px; justify-content: flex-end;">
                    <button type="submit" name="save" class="btn btn-success">
                        Save Inquiry
                    </button>

                    <a href="list.php" class="btn btn-secondary">Back</a>
                </div>

            </form>
        </div>

    </div>

    <?php require_once '../../layouts/footer.php'; ?>
