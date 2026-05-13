<?php
include('../../../config/connect.php');

if (isset($_POST['submit'])) {

    $id         = $_POST['id'];
    $batch_name = $_POST['batch_name'];
    $course_id  = $_POST['course_id'];
    $start_time = $_POST['start_time'];
    $end_time   = $_POST['end_time'];
    $capacity   = $_POST['capacity'];
    $status     = $_POST['status']; // active / inactive

    $sql = "UPDATE batches SET
                batch_name = '$batch_name',
                course_id  = '$course_id',
                start_time = '$start_time',
                end_time   = '$end_time',
                capacity   = '$capacity',
                status     = '$status'
            WHERE id = '$id'";

    if (mysqli_query($conn, $sql)) {
        echo "<script>
                alert('Batch updated successfully');
                window.location='list.php';
              </script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
