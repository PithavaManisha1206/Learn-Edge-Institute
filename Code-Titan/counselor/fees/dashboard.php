<?php
require_once $_SERVER['DOCUMENT_ROOT'].'/Code-Titan/config/connect.php';

/* ================= DASHBOARD DATA ================= */

// TOTAL FEES
$totalFees = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT IFNULL(SUM(total_amount),0) AS total FROM fee_structures")
)['total'];

// TOTAL PAID
$totalPaid = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT IFNULL(SUM(paid_amount),0) AS total FROM fee_payments")
)['total'];

// TOTAL INSTALLMENTS
$totalInstallments = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT IFNULL(SUM(amount),0) AS total FROM fee_installments")
)['total'];

// TOTAL DUE
$totalDue = $totalInstallments - $totalPaid;

// PENDING INSTALLMENTS
$pending = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT COUNT(*) AS total FROM fee_installments WHERE status='pending'")
)['total'];

// OVERDUE INSTALLMENTS
$overdue = mysqli_fetch_assoc(
    mysqli_query($conn,"
        SELECT COUNT(*) AS total 
        FROM fee_installments 
        WHERE status='pending' AND due_date < CURDATE()
    ")
)['total'];

/* ================= LAYOUT ================= */

include($_SERVER['DOCUMENT_ROOT'].'/Code-Titan/layouts/header.php');
include($_SERVER['DOCUMENT_ROOT'].'/Code-Titan/layouts/sidebar_counselor.php');
?>

<div class="content-wrapper">
    <h2>Fees Module Dashboard</h2>

    <div class="dashboard-row">

        <!-- INSTALLMENTS LIST -->
        <button class="dash-btn blue"
            onclick="location.href='/Code-Titan/counselor/fees/installments/list_installments.php'">
            <span>Total fees</span>
        </button>

        <!-- GENERATE INSTALLMENTS -->
        <button class="dash-btn purple"
            onclick="location.href='/Code-Titan/counselor/fees/installments/generate_installmentsAll.php'">
            <span>Generate Installments</span>
   
        </button>

        <!-- COLLECT PAYMENTS -->
        <button class="dash-btn green"
            onclick="location.href='/Code-Titan/counselor/fees/payments/fee_installments.php'">
            <span>Collect Payments</span>
       </button>

        <!-- PAYMENT HISTORY -->
        <button class="dash-btn teal"
            onclick="location.href='/Code-Titan/counselor/fees/payments/payment_history.php'">
            <span>Payment History</span>
       </button>

        <!-- TOTAL DUE -->
        <button class="dash-btn orange"
            onclick="location.href='/Code-Titan/counselor/fees/reports/fee_due_report.php'">
            <span>Total Due</span>
      </button>

        <!-- FEES COLLECTION REPORT -->
        <button class="dash-btn indigo"
            onclick="location.href='/Code-Titan/counselor/fees/reports/fee_collection_report.php'">
            <span>Fees Collection</span>
       </button>

        <!-- STUDENT FEES REPORT -->
        <button class="dash-btn dark"
            onclick="location.href='/Code-Titan/counselor/fees/reports/student_fee_report.php'">
            <span>Student Fees Report</span>
       </button>

        <!-- OVERDUE -->
        <button class="dash-btn red"
            onclick="location.href='/Code-Titan/counselor/fees/installments/list_installments.php?overdue=1'">
            <span>Overdue Installments</span>
      </button>

    </div>
</div>

<style>
.dashboard-row{
    display:flex;
    flex-wrap:wrap;
    gap:20px;
}

/* BUTTON CARD */
.dash-btn{
    width:240px;
    height:115px;
    border:none;
    border-radius:14px;
    color:#fff;
    cursor:pointer;
    box-shadow:0 6px 14px rgba(0,0,0,0.15);
    transition:0.25s;
    text-align:left;
    padding:18px;
}

.dash-btn span{
    font-size:15px;
    display:block;
    opacity:0.9;
}

.dash-btn strong{
    font-size:22px;
    display:block;
    margin-top:12px;
}

/* Hover */
.dash-btn:hover{
    transform:translateY(-6px);
    box-shadow:0 10px 22px rgba(0,0,0,0.25);
}

.dash-btn:active{
    transform:scale(0.96);
}

/* COLORS */
.blue{background:#007bff;}
.green{background:#28a745;}
.orange{background:#fd7e14;}
.purple{background:#6f42c1;}
.red{background:#dc3545;}
.teal{background:#20c997;}
.indigo{background:#6610f2;}
.dark{background:#343a40;}
</style>

<?php
include($_SERVER['DOCUMENT_ROOT'].'/Code-Titan/layouts/footer.php');
$conn->close();
?>
