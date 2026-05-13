<?php
include('../../config/connect.php');
include('../../layouts/header.php');
include('../../layouts/sidebar_counselor.php');

/* Fetch monthly admissions */
$sql = "
SELECT 
    DATE_FORMAT(admission_date,'%Y-%m') AS month,
    COUNT(id) AS total
FROM student_profiles
GROUP BY month
ORDER BY month DESC
";

$result = mysqli_query($conn, $sql);
?>

<!-- Link CSS -->
<!-- <link rel="stylesheet" type="text/css" href="style.css"> -->

<div class="container-fluid">
    <h2>Monthly Admission Report</h2>

    <table class="data-table">
        <tr>
            <th>Month</th>
            <th>Total Admissions</th>
        </tr>

        <?php 
        $first = true; // highlight latest month
        while($row = mysqli_fetch_assoc($result)) { 
            $rowClass = $first ? 'latest' : '';
            $first = false;
        ?>
        <tr class="<?= $rowClass ?>">
            <td><?= $row['month'] ?></td>
            <td><?= $row['total'] ?></td>
        </tr>
        <?php } ?>
    </table>
</div>

<?php include('../../layouts/footer.php'); ?>
