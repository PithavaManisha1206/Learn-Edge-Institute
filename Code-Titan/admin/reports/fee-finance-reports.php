<?php
include('../../layouts/header.php');
include('../../layouts/sidebar_admin.php');
include('../../config/connect.php');

/* FEE STRUCTURE REPORT */
$fee_structures = mysqli_query($conn, "
    SELECT c.course_name, fs.total_amount
    FROM fee_structures fs
    JOIN courses c ON c.id = fs.course_id
");

/* FEE INSTALLMENT REPORT */
$installments = mysqli_query($conn, "
    SELECT u.name AS student, fi.amount, fi.due_date, fi.status
    FROM fee_installments fi
    JOIN student_profiles sp ON sp.id = fi.student_id
    JOIN users u ON u.id = sp.user_id
    ORDER BY fi.due_date
");

/* FEE PAYMENT REPORT */
$payments = mysqli_query($conn, "
    SELECT u.name AS student, fp.paid_amount, fp.mode, fp.receipt_no
    FROM fee_payments fp
    JOIN fee_installments fi ON fi.id = fp.installment_id
    JOIN student_profiles sp ON sp.id = fi.student_id
    JOIN users u ON u.id = sp.user_id
    ORDER BY fp.id DESC
");

/* MONTHLY COLLECTION */
$monthly = mysqli_query($conn, "
    SELECT DATE_FORMAT(fi.due_date,'%M %Y') AS month,
           SUM(fp.paid_amount) AS total_collection
    FROM fee_payments fp
    JOIN fee_installments fi ON fi.id = fp.installment_id
    GROUP BY month
    ORDER BY fi.due_date DESC
");
?>

<div class="main-content" style="padding:20px;">
    <h1 class="mb-4">Fee & Finance Reports</h1>

    <!-- ===== FEE STRUCTURE REPORT ===== -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            Course Fee Structure
        </div>
        <div class="card-body">
            <table class="table table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>Course</th>
                        <th>Total Fee Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($fee_structures)) { ?>
                        <tr>
                            <td><?= $row['course_name']; ?></td>
                            <td>₹ <?= number_format($row['total_amount']); ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- ===== INSTALLMENT REPORT ===== -->
    <div class="card mb-4">
        <div class="card-header bg-warning">
            Fee Installments
        </div>
        <div class="card-body">
            <table class="table table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>Student</th>
                        <th>Amount</th>
                        <th>Due Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($installments)) { ?>
                        <tr>
                            <td><?= $row['student']; ?></td>
                            <td>₹ <?= number_format($row['amount']); ?></td>
                            <td><?= date('d M Y', strtotime($row['due_date'])); ?></td>
                            <td>
                                <?= $row['status'] == 'paid'
                                    ? '<span class="badge bg-success">Paid</span>'
                                    : '<span class="badge bg-danger">Pending</span>'; ?>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- ===== PAYMENT REPORT ===== -->
    <div class="card mb-4">
        <div class="card-header bg-success text-white">
            Fee Payment Report
        </div>
        <div class="card-body">
            <table class="table table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>Student</th>
                        <th>Paid Amount</th>
                        <th>Payment Mode</th>
                        <th>Receipt No</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($payments)) { ?>
                        <tr>
                            <td><?= $row['student']; ?></td>
                            <td>₹ <?= number_format($row['paid_amount']); ?></td>
                            <td><?= strtoupper($row['mode']); ?></td>
                            <td><?= $row['receipt_no']; ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- ===== MONTHLY COLLECTION REPORT ===== -->
    <div class="card">
        <div class="card-header bg-dark text-white">
            Monthly Fee Collection
        </div>
        <div class="card-body">
            <table class="table table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>Month</th>
                        <th>Total Collection</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($monthly)) { ?>
                        <tr>
                            <td><?= $row['month']; ?></td>
                            <td>₹ <?= number_format($row['total_collection']); ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<?php require_once '../../layouts/footer.php'; ?>
