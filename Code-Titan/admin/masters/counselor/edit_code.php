<?php
include('../../../config/connect.php');

if (isset($_POST['update'])) {

    $counselor_id = $_POST['counselor_id'];
    $user_id      = $_POST['user_id'];

    // users table
    $name   = $_POST['name'];
    $email  = $_POST['email'];
    $mobile = $_POST['mobile'];
    $gender = $_POST['gender'];
    $status = $_POST['status'];

    // counselor_profiles table
    $employee_code    = $_POST['employee_code'];
    $joining_date     = $_POST['joining_date'];
    $experience_years = $_POST['experience_years'];
    $qualification    = $_POST['qualification'];
    $remarks          = $_POST['remarks'];

    $userQuery = "
        UPDATE users SET
            name='$name',
            email='$email',
            mobile='$mobile',
            gender='$gender',
            status='$status'
        WHERE id='$user_id'
    ";

    $counselorQuery = "
        UPDATE counselor_profiles SET
            employee_code='$employee_code',
            joining_date='$joining_date',
            experience_years='$experience_years',
            qualification='$qualification',
            remarks='$remarks'
        WHERE id='$counselor_id'
    ";

    if (mysqli_query($conn, $userQuery) && mysqli_query($conn, $counselorQuery)) {
        echo "<script>
                alert('Counselor updated successfully');
                window.location='list.php';
              </script>";
    } else {
        echo "<script>alert('Update failed');</script>";
    }
}
