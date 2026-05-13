<?php
include('../../config/connect.php');
include('../../layouts/header.php');
include('../../layouts/sidebar_counselor.php');

/* Fetch Courses */
$courseResult = mysqli_query($conn, "SELECT id, course_name FROM courses WHERE status='active'");
/* Fetch Batches */
$batchResult = mysqli_query($conn, "SELECT id, batch_name FROM batches WHERE status='active'");
?>

<!-- LINK EXTERNAL CSS -->
<link rel="stylesheet" type="text/css" href="../../../assets/css/style.css">

<div class="container-fluid">

    <h2>Student Admission Form</h2>

    <form action="admission_store.php" method="POST" enctype="multipart/form-data">

        <!-- Student Info -->
        <section>
            <h3>Student Info</h3>
            <input type="text" name="name" placeholder="Student Name" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="text" name="mobile" placeholder="Mobile" required>

            <select name="gender" required>
                <option value="">Select Gender</option>
                <option>Male</option>
                <option>Female</option>
            </select>

            <input type="date" name="dob" required>

            <textarea name="address" placeholder="Address"></textarea>
            <input type="text" name="city" placeholder="City">
            <input type="text" name="state" placeholder="State">
            <input type="text" name="pincode" placeholder="Pincode">
        </section>

        <!-- Course & Batch -->
        <section>
            <h3>Course & Batch</h3>
            <select name="course_id" required>
                <option value="">Select Course</option>
                <?php while($c = mysqli_fetch_assoc($courseResult)) { ?>
                    <option value="<?= $c['id'] ?>"><?= $c['course_name'] ?></option>
                <?php } ?>
            </select>

            <select name="batch_id" required>
                <option value="">Select Batch</option>
                <?php while($b = mysqli_fetch_assoc($batchResult)) { ?>
                    <option value="<?= $b['id'] ?>"><?= $b['batch_name'] ?></option>
                <?php } ?>
            </select>

            <input type="date" name="admission_date" required>
        </section>

        <!-- Parent Details -->
        <section>
            <h3>Parent Details</h3>
            <input type="text" name="parent_name" placeholder="Parent Name">
            <input type="text" name="parent_relation" placeholder="Relation">
            <input type="text" name="parent_mobile" placeholder="Parent Mobile">
            <input type="email" name="parent_email" placeholder="Parent Email">
            <input type="text" name="parent_occupation" placeholder="Occupation">
            <input type="text" name="emergency_contact" placeholder="Emergency Contact">
            <textarea name="remarks" placeholder="Remarks"></textarea>
        </section>

        <!-- Student Documents -->
        <section>
            <h3>Student Documents</h3>
            <select name="document_type">
                <option value="Aadhar">Aadhar</option>
                <option value="Marksheet">Marksheet</option>
                <option value="Photo">Photo</option>
            </select>

            <input type="file" name="document_file" required>
        </section>

        <button type="submit" name="submit_admission">Submit Admission</button>

    </form>
</div>

<?php include('../../layouts/footer.php'); ?>
