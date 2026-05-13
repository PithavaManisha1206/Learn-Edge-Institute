<?php
// ==========================
// 1. Database connection
// ==========================
include('../../config/connect.php');

// ==========================
// 2. Get counselor ID      
// ==========================
$id = $_GET['id'] ?? '';

if (!$id) {
    die("<p style='color:red'>Invalid Counselor ID</p>");
}

// ==========================
// 3. Update form submit (MUST BE BEFORE HTML)
// ==========================
if (isset($_POST['update'])) {

    $employee_code    = $_POST['employee_code'];
    $joining_date     = $_POST['joining_date'];
    $experience_years = $_POST['experience_years'];
    $qualification    = $_POST['qualification'];
    $remarks          = $_POST['remarks'];

    $updateQuery = "
        UPDATE counselor_profiles SET
            employee_code = '$employee_code',
            joining_date = '$joining_date',
            experience_years = '$experience_years',
            qualification = '$qualification',
            remarks = '$remarks'
        WHERE id = '$id'
    ";

  if (mysqli_query($conn, $updateQuery)) {
        header("Location: view.php");
        exit;
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}

// ==========================
// 4. Fetch existing data
// ==========================
$fetchQuery = "SELECT * FROM counselor_profiles WHERE id = '$id'";
$result = mysqli_query($conn, $fetchQuery);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    die("<p style='color:red'>Record not found</p>");
}

// ==========================
// 5. Include layout files (AFTER LOGIC)
// ==========================
include('../../layouts/header.php');
include('../../layouts/sidebar_admin.php');
?>

<style>
/* ==========================
   General Page Styles
========================== */
body {
    background: #f4f6f8;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

.main-content {
    padding: 40px 20px;
    display: flex;
    justify-content: center;
}

.page-title {
    text-align: center;
    font-size: 28px;
    color: #0e165bff;
    margin-bottom: 25px;
}

/* ==========================
   Card Styles
========================== */
.card {
    background: #ffffff;
    padding: 30px 35px;
    border-radius: 12px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.08);
    width: 100%;
    max-width: 600px;
}

.card label {
    display: block;
    margin-bottom: 6px;
    font-weight: 600;
    color: #444;
}

.card input,
.card select,
.card textarea {
    width: 100%;
    padding: 10px 12px;
    margin-bottom: 18px;
    border-radius: 8px;
    border: 1px solid #ccc;
    font-size: 14px;
    box-sizing: border-box;
}

.card input:focus,
.card select:focus,
.card textarea:focus {
    outline: none;
    border-color: #4a5cff;
    box-shadow: 0 0 5px rgba(74,92,255,0.3);
}

/* ==========================
   Button Styles
========================== */
.btn {
    padding: 12px 20px;
    border-radius: 8px;
    border: none;
    cursor: pointer;
    font-weight: 500;
    margin-right: 10px;
    transition: 0.3s;
    text-decoration: none;
    display: inline-block;
    text-align: center;
}

.btn-success {
    background: linear-gradient(135deg, #1f2562ff, #6c63ff);
    color: white;
}

.btn-success:hover {
    background: linear-gradient(135deg, #1c1954ff, #4a5cff);
    transform: translateY(-2px);
}

.btn-secondary {
    background: #777;
    color: white;
}

.btn-secondary:hover {
    background: #555;
    transform: translateY(-2px);
}

/* ==========================
   Error Message
========================== */
p {
    text-align: center;
    font-weight: bold;
    margin-bottom: 20px;
}
</style>

<div class="main-content">
    <div class="card">
        <h1 class="page-title">Update Counselor Profile</h1>

        <?php if (!empty($error)) { ?>
            <p style="color:red"><?= $error; ?></p>
        <?php } ?>

        <form method="post">

            <label>Employee Code</label>
            <input type="text" name="employee_code"
                   value="<?= htmlspecialchars($data['employee_code']); ?>" required>

            <label>Joining Date</label>
            <input type="date" name="joining_date"
                   value="<?= $data['joining_date']; ?>" required>

            <label>Experience (Years)</label>
            <input type="number" name="experience_years"
                   value="<?= $data['experience_years']; ?>" required>

            <label>Qualification</label>
            <input type="text" name="qualification"
                   value="<?= htmlspecialchars($data['qualification']); ?>">

            <label>Remarks</label>
            <textarea name="remarks" rows="3"><?= htmlspecialchars($data['remarks']); ?></textarea>

            <div style="text-align:center; margin-top:10px;">
                <button type="submit" name="update" class="btn btn-success">Update Profile</button>
                <a href="view.php" class="btn btn-secondary">Back</a>
            </div>
        </form>
    </div>
</div>

<?php include('../../layouts/footer.php'); ?>
