<?php
include('../../../config/connect.php');

if (isset($_POST['update'])) {

    $faculty_id = $_POST['faculty_id'];
    $user_id    = $_POST['user_id'];

    // users table fields
    $name   = $_POST['name'];
    $email  = $_POST['email'];
    $mobile = $_POST['mobile'];
    $gender = $_POST['gender'];
    $status = $_POST['status'];

    // faculty_profiles table fields
    $employee_code    = $_POST['employee_code'];
    $joining_date     = $_POST['joining_date'];
    $qualification    = $_POST['qualification'];
    $experience_years = $_POST['experience_years'];
    $specialization   = $_POST['specialization'];

    $updateUser = "
        UPDATE users SET
            name='$name',
            email='$email',
            mobile='$mobile',
            gender='$gender',
            status='$status'
        WHERE id='$user_id'
    ";

    $updateFaculty = "
        UPDATE faculty_profiles SET
            employee_code='$employee_code',
            joining_date='$joining_date',
            qualification='$qualification',
            experience_years='$experience_years',
            specialization='$specialization'
        WHERE id='$faculty_id'
    ";

    if (mysqli_query($conn, $updateUser) && mysqli_query($conn, $updateFaculty)) {
        echo "<script>
                alert('Faculty updated successfully');
                window.location='list.php';
              </script>";
    } else {
        echo "<script>alert('Update failed');</script>";
    }
}
