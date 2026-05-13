<?php
include('../../config/connect.php');
include('../../layouts/header.php');
include('../../layouts/sidebar_counselor.php');

/* Fetch gender-wise student count */
$sql = "
SELECT 
    gender,
    COUNT(id) AS total
FROM student_profiles
GROUP BY gender
";
$result = mysqli_query($conn, $sql);
?>

<!-- Link CSS -->
<!-- <link rel="stylesheet" type="text/css" href="style.css"> -->

<div class="container-fluid">
    <h2>Gender-wise Admission Report</h2>

    <table class="data-table">
        <tr>
            <th>Gender</th>
            <th>Total Students</th>
        </tr>

        <?php while($row = mysqli_fetch_assoc($result)) { 
            $genderClass = strtolower($row['gender']) === 'male' ? 'gender-male' : 'gender-female';
        ?>
        <tr>
            <td class="<?= $genderClass ?>"><?= ucfirst($row['gender']) ?></td>
            <td><?= $row['total'] ?></td>
        </tr>
        <?php } ?>
    </table>
</div>

<?php include('../../layouts/footer.php'); ?>
