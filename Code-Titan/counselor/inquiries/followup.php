<?php
include('../../layouts/header.php');
include('../../layouts/sidebar_counselor.php');
include('../../config/connect.php');

/* ==============================
   1. Fixed counselor ID
   ============================== */
$counselor_id = 1;   // Must exist in users table

/* ==============================
   2. Get inquiry id from URL
   ============================== */
$selected_inquiry_id = $_GET['id'] ?? '';

/* ==============================
   3. Fetch inquiries
   ============================== */
$inqQuery = "
    SELECT id, student_name, mobile 
    FROM inquiries 
    ORDER BY created_at DESC
";
$inqResult = mysqli_query($conn, $inqQuery);

/* ==============================
   4. Form submit logic
   ============================== */
if (isset($_POST['save_followup'])) {

    $inquiry_id        = $_POST['inquiry_id'];
    $followup_date     = $_POST['followup_date'];
    $notes             = trim($_POST['notes']);
    $next_followup_date = $_POST['next_followup_date'];

    $insertQuery = "
        INSERT INTO inquiry_followups
        (inquiry_id, counselor_id, followup_date, notes, next_followup_date)
        VALUES
        ('$inquiry_id', '$counselor_id', '$followup_date', '$notes', '$next_followup_date')
    ";


        
        if (mysqli_query($conn, $insertQuery)) {
            echo "<script>
                alert('Follow-up saved successfully');
                window.location='list.php';
            </script>";
        } else {
            $error = mysqli_error($conn);
        }
    }


?>

<style>
/* ==============================
   General Styles
   ============================== */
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
    color: #12195bff;
    margin-bottom: 25px;
}

/* ==============================
   Card Styles
   ============================== */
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

/* ==============================
   Button Styles
   ============================== */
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

.btn-primary {
    background: linear-gradient(135deg, #111755ff, #181463ff);
    color: white;
}

.btn-primary:hover {
    background: linear-gradient(135deg, #141151ff, #4a5cff);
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

/* ==============================
   Messages
   ============================== */
.success-msg {
    background: #d4edda;
    color: #155724;
    padding: 10px 15px;
    border-radius: 8px;
    margin-bottom: 20px;
    text-align: center;
}

.error-msg {
    background: #f8d7da;
    color: #721c24;
    padding: 10px 15px;
    border-radius: 8px;
    margin-bottom: 20px;
    text-align: center;
}
</style>

<div class="main-content">

    <div class="card">

        <h1 class="page-title">Inquiry Follow-up</h1>

        <?php if (!empty($success)) { ?>
            <div class="success-msg"><?= $success; ?></div>
        <?php } ?>

        <?php if (!empty($error)) { ?>
            <div class="error-msg"><?= $error; ?></div>
        <?php } ?>

        <form method="post">

            <!-- Inquiry Dropdown -->
            <label>Select Inquiry</label>
            <select name="inquiry_id" required>
                <option value="">-- Select Inquiry --</option>
                <?php while ($row = mysqli_fetch_assoc($inqResult)) { ?>
                    <option value="<?= $row['id']; ?>" <?= ($row['id'] == $selected_inquiry_id) ? 'selected' : ''; ?>>
                        <?= $row['student_name']; ?> (<?= $row['mobile']; ?>)
                    </option>
                <?php } ?>
            </select>

            <!-- Follow-up Date -->
            <label>Follow-up Date</label>
            <input type="date" name="followup_date" value="<?= date('Y-m-d'); ?>" required>

            <!-- Notes -->
            <label>Notes</label>
            <textarea name="notes" rows="4" required></textarea>

            <!-- Next Follow-up -->
            <label>Next Follow-up Date</label>
            <input type="date" name="next_followup_date">

            <div style="text-align:center; margin-top:10px;">
                <a href="list.php"><button type="submit" name="save_followup" class="btn btn-primary">Save Follow-up</button></a>
                <a href="list.php" class="btn btn-secondary">Back</a>
            </div>

        </form>
    </div>

</div>

<?php include('../../layouts/footer.php'); ?>
