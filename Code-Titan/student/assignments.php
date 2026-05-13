<?php
include('../layouts/header.php');
include('../layouts/sidebar_student.php');
include('../config/connect.php');

$query = "
    SELECT 
        sm.id,
        sm.title,
        sm.file_path,
        sm.uploaded_at,
        u.name AS faculty_name,
        b.batch_name
    FROM study_materials sm
    INNER JOIN users u ON sm.faculty_id = u.id
    INNER JOIN batches b ON sm.batch_id = b.id
    ORDER BY sm.uploaded_at DESC
";
$result = mysqli_query($conn, $query);

?>

<!-- PAGE CONTENT -->
<div class="main-content">
    <div class="container">

        <h2 class="page-title">Assignments / Study Materials</h2>

        <table class="assignments-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Faculty</th>
                    <th>Batch</th>
                    <th>Title</th>
                    <th>File</th>
                    <th>Uploaded</th>
                </tr>
            </thead>
            <tbody>
    <?php if ($result && mysqli_num_rows($result) > 0) : ?>
        <?php while ($row = mysqli_fetch_assoc($result)) : ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= htmlspecialchars($row['faculty_name']) ?></td>
                <td><?= htmlspecialchars($row['batch_name']) ?></td>
                <td><?= htmlspecialchars($row['title']) ?></td>
                <td>
    <a href="../<?= htmlspecialchars($row['file_path']) ?>"
       class="btn-download"
       target="_blank">
        Download
    </a>
</td>
                <td><?= $row['uploaded_at'] ?></td>
            </tr>
        <?php endwhile; ?>
    <?php else : ?>
        <tr>
            <td colspan="6" class="no-data">No assignments found</td>
        </tr>
    <?php endif; ?>
</tbody>

        </table>

    </div>
</div>

<!-- PAGE CSS -->

<?php include('../layouts/footer.php'); ?>
