<?php
include('../../layouts/header.php');
include('../../layouts/sidebar_admin.php');
include('../../config/connect.php');

/* STUDY MATERIAL REPORT */
$materials = mysqli_query($conn, "
    SELECT sm.title,
           sm.file_path,
           sm.uploaded_at,
           u.name AS faculty,
           b.batch_name
    FROM study_materials sm
    JOIN faculty_profiles fp ON fp.id = sm.faculty_id
    JOIN users u ON u.id = fp.user_id
    JOIN batches b ON b.id = sm.batch_id
    ORDER BY sm.uploaded_at DESC
");
?>

<div class="main-content" style="padding:20px;">
    <h1 class="mb-4">Study Material Reports</h1>

    <!-- ===== STUDY MATERIAL REPORT ===== -->
    <div class="card">
        <div class="card-header bg-primary text-white">
            Study Material Upload Report
        </div>
        <div class="card-body">
            <table class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Title</th>
                        <th>Faculty</th>
                        <th>Batch</th>
                        <th>Upload Date</th>
                        <th>File</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($materials)) { ?>
                        <tr>
                            <td><?= htmlspecialchars($row['title']); ?></td>
                            <td><?= $row['faculty']; ?></td>
                            <td><?= $row['batch_name']; ?></td>
                            <td><?= date('d M Y', strtotime($row['uploaded_at'])); ?></td>
                            <td>
                                <a href="<?= $row['file_path']; ?>" 
                                   class="btn btn-sm btn-success" 
                                   target="_blank">
                                    View / Download
                                </a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<?php require_once '../../layouts/footer.php'; ?>
