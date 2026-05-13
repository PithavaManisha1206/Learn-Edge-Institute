<?php
include('../../config/connect.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id = intval($_POST['id']);
    $student_name = mysqli_real_escape_string($conn, $_POST['student_name']);
    $mobile = mysqli_real_escape_string($conn, $_POST['mobile']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $course_id = intval($_POST['course_id']);
    $source = mysqli_real_escape_string($conn, $_POST['source']);
    $status_id = intval($_POST['status_id']);

    $assigned_counselor = !empty($_POST['assigned_counselor'])
        ? intval($_POST['assigned_counselor'])
        : NULL;

    $query = "
    UPDATE inquiries SET
        student_name = '$student_name',
        mobile = '$mobile',
        email = '$email',
        course_id = $course_id,
        source = '$source',
        status_id = $status_id,
        assigned_counselor = " . ($assigned_counselor === NULL ? "NULL" : $assigned_counselor) . "
    WHERE id = $id
    ";

    if (mysqli_query($conn, $query)) {
        header("Location: list.php?updated=1");
        exit;
    } else {
        echo "Update Error: " . mysqli_error($conn);
    }
} else {
    header("Location: list.php");
    exit;
}
