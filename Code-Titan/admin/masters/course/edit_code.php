<?php
include('../../../config/connect.php');

$id          = $_POST['id'];
$course_name = $_POST['course_name'];
$description = $_POST['description'];
$status      = $_POST['status'];

$query = "UPDATE courses SET
            course_name = '$course_name',
            description = '$description',
            status = '$status'
          WHERE id = '$id'";

if (mysqli_query($conn, $query)) {
    header("Location: list.php");
    exit;
} else {
    echo "Update Failed: " . mysqli_error($conn);
}
