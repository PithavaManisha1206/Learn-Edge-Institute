<?php
include('../../../config/connect.php');

if (isset($_POST['submit'])) {

    $id           = $_POST['id'];
    $subject_name = $_POST['subject_name'];
    $course_id    = $_POST['course_id'];
    $status       = $_POST['status']; // active / inactive

    $sql = "UPDATE subjects SET
                subject_name = '$subject_name',
                course_id    = '$course_id',
                status       = '$status'
            WHERE id = '$id'";

    if (mysqli_query($conn, $sql)) {
        echo "<script>
                alert('Subject updated successfully');
                window.location='list.php';
              </script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
