<?php
include('../../config/connect.php');
include('../../layouts/header.php');
include('../../layouts/sidebar_counselor.php');

/* Fetch course-wise student count */
$sql = "
SELECT 
    c.course_name,
    COUNT(sp.id) AS total_students
FROM student_profiles sp
JOIN courses c ON c.id = sp.course_id
GROUP BY sp.course_id
ORDER BY total_students DESC
";
$result = mysqli_query($conn, $sql);
?>

<!-- Link CSS -->
<!-- <link rel="stylesheet" type="text/css" href="style.css"> -->

<div class="container-fluid">
    <h2>Course-wise Admission Report</h2>

    <table class="data-table">
        <tr>
            <th>Course Name</th>
            <th>Total Students</th>
        </tr>

        <?php 
        $first = true; // to highlight the top course
        while($row = mysqli_fetch_assoc($result)) { 
            $rowClass = $first ? 'top-course' : '';
            $first = false;
        ?>
        <tr class="<?= $rowClass ?>">
            <td><?= $row['course_name'] ?></td>
            <td><?= $row['total_students'] ?></td>
        </tr>
        <?php } ?>
    </table>
</div>

<?php include('../../layouts/footer.php'); ?>
