<?php 
include('../../../layouts/header.php');
include('../../../layouts/sidebar_admin.php');
include('../../../config/connect.php');

// Insert code
if (isset($_POST['submit'])) {
    $status_name = $_POST['status_name'];

    if (!empty($status_name)) {
        $query = "INSERT INTO inquiry_status (status_name) VALUES ('$status_name')";
        if (mysqli_query($conn, $query)) {
            echo "<script>alert('Record added successfully');
                            window.location.href='list.php';
</script>";
        } else {
            echo "<script>alert('Error adding record');</script>";
        }
    } else {
        echo "<script>alert('Please enter status name');</script>";
    }
}
?>
<style>
    /* ===== Page Wrapper ===== */
.main-content {
    background: #f4f6f9;
    padding: 30px;
    border-radius: 10px;
    max-width: 700px;
}

/* ===== Page Title ===== */
.main-content h2 {
    font-size: 26px;
    font-weight: 600;
    color: #0a3d62;
    margin-bottom: 25px;
    border-left: 5px solid #0a3d62;
    padding-left: 12px;
}

/* ===== Form ===== */
form {
    background: #ffffff;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.08);
}

/* ===== Table ===== */
form table {
    width: 100%;
}

/* ===== Labels ===== */
form td:first-child {
    font-weight: 500;
    color: #555;
    width: 35%;
}

/* ===== Input Field ===== */
input[type="text"] {
    width: 100%;
    padding: 10px 12px;
    border-radius: 6px;
    border: 1px solid #ced4da;
    font-size: 14px;
    transition: 0.3s;
}

/* Input Focus */
input[type="text"]:focus {
    border-color: #0a3d62;
    box-shadow: 0 0 0 0.15rem rgba(10, 61, 98, 0.25);
    outline: none;
}

/* ===== Submit Button ===== */
input[type="submit"] {
    background: #0a3d62;
    color: #ffffff;
    border: none;
    padding: 10px 26px;
    border-radius: 6px;
    font-size: 15px;
    cursor: pointer;
    transition: 0.3s;
}

input[type="submit"]:hover {
    background: #334756;
}

/* ===== Responsive ===== */
@media (max-width: 768px) {
    .main-content {
        padding: 20px;
    }

    form td:first-child {
        width: 100%;
        display: block;
        margin-bottom: 6px;
    }
}

    </style>
<div class="main-content">
    <h2>Add Inquiry Status</h2>

    <form method="post">
        <table cellpadding="10">
            <tr>
                <td>Status Name:</td>
                <td>
                    <input type="text" name="status_name" required>
                </td>
            </tr>
            <tr>
                <td></td>
                <td>
                    <input type="submit" name="submit" value="Add Status">
                </td>
            </tr>
        </table>
    </form>
</div>

<?php require_once '../../../layouts/footer.php'; ?>
