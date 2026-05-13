<?php
include('../../config/database.php');
include('../../layouts/header.php');
include('../../layouts/sidebar_admin.php');
?>

<style>
.container {
    max-width: 700px;
    background: #fff;
    padding: 25px;
    border-radius: 8px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}
h3 {
    text-align: center;
    margin-bottom: 20px;
}
form div {
    margin-bottom: 15px;
}
label {
    font-weight: 600;
}
input, select, textarea {
    width: 100%;
    padding: 8px;
    border: 1px solid #ccc;
    border-radius: 5px;
}
button {
    width: 100%;
    background: #28a745;
    color: #fff;
    border: none;
    padding: 10px;
    font-size: 15px;
    border-radius: 5px;
    cursor: pointer;
}
button:hover {
    background: #218838;
}
</style>

<div class="container mt-4">
    <h3>Student Feedback Form</h3>

    <form method="post">
        <div>
            <label>Inquiry ID</label>
            <input type="number" name="inquiry_id" required>
        </div>

        <div>
            <label>Faculty</label>
            <select name="faculty_id" required>
                <option value="">Select Faculty</option>
                <option value="">maths</option>
                <option value="">laravel</option>
                <?php
                $faculty = mysqli_query($conn, "SELECT id, name FROM faculty");
                while ($row = mysqli_fetch_assoc($faculty)) {
                    echo "<option value='{$row['id']}'>{$row['name']}</option>";
                }
                ?>
            </select>
        </div>

        <div>
            <label>Rating</label>
            <select name="rating" required>
                <option value="">Select Rating</option>
                <option value="5">⭐⭐⭐⭐⭐ Excellent</option>
                <option value="4">⭐⭐⭐⭐ Very Good</option>
                <option value="3">⭐⭐⭐ Good</option>
                <option value="2">⭐⭐ Average</option>
                <option value="1">⭐ Poor</option>
            </select>
        </div>

        <div>
            <label>Feedback</label>
            <textarea name="feedback" rows="4" required></textarea>
        </div>

        <button type="submit" name="save_feedback">Submit Feedback</button>
    </form>
</div>

<?php
if (isset($_POST['save_feedback'])) {

    $inquiry_id = $_POST['inquiry_id'];
    $faculty_id = $_POST['faculty_id'];
    $rating     = $_POST['rating'];
    $feedback   = $_POST['feedback'];

    $sql = "INSERT INTO feedback (inquiry_id, faculty_id, rating, feedback)
            VALUES ('$inquiry_id', '$faculty_id', '$rating', '$feedback')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Feedback Submitted Successfully');</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<?php include('../../layouts/footer.php'); ?>
