<?php
include('../../layouts/header.php');
include('../../layouts/sidebar_counselor.php');
include('../../config/connect.php');

// SQL for the report
$query = "
SELECT 
    i.id AS inquiry_id,
    i.student_name,
    i.mobile,
    i.email,
    c.course_name,
    i.source,
    s.status_name,
    cp.employee_code AS counselor_code,
    i.created_at,
    COUNT(f.id) AS total_followups,
    MAX(f.followup_date) AS last_followup_date,
    MAX(f.next_followup_date) AS next_followup_date
FROM inquiries i
LEFT JOIN courses c ON i.course_id = c.id
LEFT JOIN inquiry_status s ON i.status_id = s.id
LEFT JOIN counselor_profiles cp ON i.assigned_counselor = cp.user_id
LEFT JOIN inquiry_followups f ON i.id = f.inquiry_id
GROUP BY i.id
ORDER BY i.created_at DESC
";

$result = mysqli_query($conn, $query);
?>

<style>
.main-content {
    padding: 20px;
}

.page-title {
    font-size: 20px;
    margin-bottom: 20px;
    color: #0b156dff;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.report-card {
    background: #f3f6ff;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.05);
    margin-bottom: 20px;
}

.report-card h2 {
    margin: 0;
    font-size: 22px;
    color: #333;
}

.table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
    background: #fff;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 8px 20px rgba(0,0,0,0.05);
}

.table thead {
    background: #4a5cff;
    color: #0e0c0cff;
}

.table thead th {
    padding: 12px;
    text-align: left;
    font-weight: 600;
}

.table tbody td {
    padding: 12px;
    border-bottom: 1px solid #eee;
}

.table tbody tr:hover {
    background: #f0f4ff;
    transition: 0.3s;
}

.btn-back {
    background: #4a5cff;
    color: white;
    padding: 8px 18px;
    border-radius: 6px;
    text-decoration: none;
    font-weight: 500;
    transition: 0.3s;
}

.btn-back:hover {
    background: #3543d1;
}

@media (max-width: 1024px) {
    .table thead {
        display: none;
    }
    .table tbody td {
        display: block;
        width: 100%;
    }
    .table tbody tr {
        margin-bottom: 15px;
        display: block;
        border-bottom: 2px solid #eee;
    }
}
</style>

<div class="main-content">

    <div class="page-title">
        <span>📈 Inquiry Report</span>
        <a href="../dashboard.php" class="btn-back">← Back</a>
    </div>

    <div class="report-card">
        <h2>Total Inquiries: <?= mysqli_num_rows($result) ?></h2>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>Student Name</th>
                <th>Mobile</th>
                <th>Email</th>
                <th>Course</th>
                <th>Source</th>
                <th>Status</th>
                <th>Counselor</th>
                <th>Created At</th>
                <th>Total Follow-ups</th>
                <th>Last Follow-up</th>
                <th>Next Follow-up</th>
            </tr>
        </thead>
        <tbody>
            <?php if($result && mysqli_num_rows($result) > 0): ?>
                <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['student_name']) ?></td>
                        <td><?= htmlspecialchars($row['mobile']) ?></td>
                        <td><?= htmlspecialchars($row['email']) ?></td>
                        <td><?= htmlspecialchars($row['course_name']) ?></td>
                        <td><?= htmlspecialchars($row['source']) ?></td>
                        <td><?= htmlspecialchars($row['status_name']) ?></td>
                        <td><?= htmlspecialchars($row['counselor_code'] ?? 'Not Assigned') ?></td>
                        <td><?= date('d-m-Y', strtotime($row['created_at'])) ?></td>
                        <td><?= $row['total_followups'] ?></td>
                        <td><?= $row['last_followup_date'] ? date('d-m-Y', strtotime($row['last_followup_date'])) : '-' ?></td>
                        <td><?= $row['next_followup_date'] ? date('d-m-Y', strtotime($row['next_followup_date'])) : '-' ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="11" style="text-align:center; padding:20px;">No inquiries found</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include '../../layouts/footer.php'; ?>
