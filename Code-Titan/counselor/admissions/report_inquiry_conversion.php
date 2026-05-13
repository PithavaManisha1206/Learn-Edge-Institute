<?php
include('../../config/connect.php');
include('../../layouts/header.php');
include('../../layouts/sidebar_counselor.php');

/* ---------- Fetch Data ---------- */
/* Total Inquiries */
$totalInq = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM inquiries")
)['total'];

/* Total Admissions */
$totalAdm = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM student_profiles")
)['total'];

/* Calculate Conversion % */
$conversion = ($totalInq > 0) ? round(($totalAdm / $totalInq) * 100, 2) : 0;
?>

<!-- Link CSS -->
<!-- <link rel="stylesheet" type="text/css" href="style.css"> -->

<div class="container-fluid">
    <h2>Inquiry Conversion Report</h2>

    <table class="data-table">
        <tr>
            <th>Total Inquiries</th>
            <th>Total Admissions</th>
            <th>Conversion %</th>
        </tr>
        <tr>
            <td><?= $totalInq ?></td>
            <td><?= $totalAdm ?></td>
            <td class="conversion"><?= $conversion ?>%</td>
        </tr>
    </table>
</div>

<?php include('../../layouts/footer.php'); ?>
