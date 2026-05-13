<?php 
include('../../../layouts/header.php');
include('../../../layouts/sidebar_admin.php');
include('../../../config/connect.php');
?>
<style>
    /* ===== Page Wrapper ===== */
.main-content {
    background: #f4f6f9;
    padding: 25px;
    border-radius: 10px;
}

/* ===== Page Title ===== */
.main-content h1 {
    font-size: 28px;
    font-weight: 600;
    color: #0a3d62;
    margin-bottom: 20px;
    border-left: 5px solid #0a3d62;
    padding-left: 12px;
}

/* ===== Table ===== */
table {
    width: 60%;
    background: #ffffff;
    border-collapse: collapse;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 6px 18px rgba(0,0,0,0.08);
}

/* ===== Table Header ===== */
table th {
    background: #0a3d62;
    color: #ffffff;
    padding: 12px;
    font-weight: 600;
    text-align: center;
}

/* ===== Table Cells ===== */
table td {
    padding: 10px;
    text-align: center;
    border-bottom: 1px solid #dee2e6;
}

/* ===== Hover Effect ===== */
table tr:hover {
    background-color: #f1f5f9;
}

/* ===== No Data Row ===== */
table td[colspan] {
    color: #dc3545;
    font-weight: 500;
}

/* ===== Responsive ===== */
@media (max-width: 768px) {
    table {
        width: 100%;
    }
}

    </style>
<div class="main-content" style="padding:30px;">

    <h1>Inquiry Status List</h1>

    <!-- Add Button -->
   
<br>
    <table border="1" width="50%" cellpadding="10" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Status Name</th>
        </tr>

        <?php
        $query = "SELECT * FROM inquiry_status";
        $result = mysqli_query($conn, $query);

        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['status_name']; ?></td>
                </tr>
                <?php
            }
        } else {
            echo "<tr><td colspan='2'>No records found</td></tr>";
        }
        ?>
    </table>
</div>

<?php require_once '../../../layouts/footer.php'; ?>
