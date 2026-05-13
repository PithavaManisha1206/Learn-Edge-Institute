<?php
include('../../config/connect.php');
include('../../layouts/header.php');
include('../../layouts/sidebar_counselor.php');

/* ---------- Fetch Batch Data ---------- */
$sql = "
SELECT 
    b.batch_name,
    b.capacity,
    COUNT(sp.id) AS filled
FROM batches b
LEFT JOIN student_profiles sp ON sp.batch_id = b.id
GROUP BY b.id
";

$result = mysqli_query($conn, $sql);
?>

<!-- LINK EXTERNAL CSS -->
<!-- <link rel="stylesheet" type="text/css" href="../../../assets/css/style.css"> -->

<div class="container-fluid">
    <h2>Batch Capacity Report</h2>

    <table class="data-table">
        <tr>
            <th>Batch</th>
            <th>Capacity</th>
            <th>Filled</th>
            <th>Remaining</th>
        </tr>

        <?php while($row = mysqli_fetch_assoc($result)) { 
            $remaining = $row['capacity'] - $row['filled'];
            $remainingClass = $remaining > 0 ? 'remaining-available' : 'remaining-full';
        ?>
        <tr>
            <td><?= $row['batch_name'] ?></td>
            <td><?= $row['capacity'] ?></td>
            <td><?= $row['filled'] ?></td>
            <td class="remaining <?= $remainingClass ?>"><?= $remaining ?></td>
        </tr>
        <?php } ?>
    </table>
</div>

<?php include('../../layouts/footer.php'); ?>
