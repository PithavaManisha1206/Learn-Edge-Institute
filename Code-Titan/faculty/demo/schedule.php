<?php
include('../../config/database.php');
include('../../layouts/header.php');
include('../../layouts/sidebar_admin.php');
?>

<style>
.container {
    max-width: 900px;
    background: #fff;
    padding: 25px;
    border-radius: 8px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    margin: 20px auto;
}

h3 { text-align:center; margin-bottom:20px; color:#111827; }

table {
    width:100%;
    margin-top:20px;
    border-collapse: collapse;
}

table th, table td {
    border:1px solid #ddd;
    padding:10px;
    text-align:center;
}

table th {
    background:#f4f4f4;
}

.btn {
    display: inline-block;
    padding: 6px 12px;
    border-radius:5px;
    text-decoration:none;
    color:#fff;
    font-weight:600;
    cursor:pointer;
}

.btn-view { background:#2563eb; }
.btn-view:hover { background:#1e40af; }

.btn-edit { background:#10b981; }
.btn-edit:hover { background:#047857; }

.btn-delete { background:#ef4444; }
.btn-delete:hover { background:#b91c1c; }

</style>

<div class="container">
    <h3>Demo Classes</h3>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Student Name</th>
                <th>Batch</th>
                <th>Faculty</th>
                <th>Demo Date</th>
                <th>Attendance</th>
                <th>Feedback</th>
                <th>Conversion Status</th>
                <!-- <th>Action</th> -->
            </tr>
        </thead>
        <tbody>
            <?php
            // Fetch demo_classes data with student, batch, faculty info
            $query = "
                SELECT d.*, i.student_name, b.batch_name, f.name AS faculty_name
                FROM demo_classes d
                LEFT JOIN inquiries i ON d.inquiry_id = i.id
                LEFT JOIN batches b ON d.batch_id = b.id
                LEFT JOIN users f ON d.faculty_id = f.id
                ORDER BY d.demo_date DESC
            ";
            $result = mysqli_query($conn, $query);
            $i = 1;

            if($result && mysqli_num_rows($result) > 0){
                while($row = mysqli_fetch_assoc($result)){
                    echo "<tr>
                            <td>{$i}</td>
                            <td>".htmlspecialchars($row['student_name'])."</td>
                            <td>".htmlspecialchars($row['batch_name'])."</td>
                            <td>".htmlspecialchars($row['faculty_name'])."</td>
                            <td>".date('d M Y', strtotime($row['demo_date']))."</td>
                            <td>".htmlspecialchars($row['attendance'])."</td>
                            <td>".htmlspecialchars($row['feedback'])."</td>
                            <td>".htmlspecialchars($row['conversion_status'])."</td>
                            
                          </tr>";
                    $i++;
                }
            } else {
                echo "<tr><td colspan='9'>No demo classes found.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<?php include('../../layouts/footer.php'); ?>
