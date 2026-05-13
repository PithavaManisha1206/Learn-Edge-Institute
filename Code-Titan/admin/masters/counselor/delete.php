<?php
include('../../../config/connect.php');

if (isset($_GET['id'])) {

    $counselor_id = $_GET['id'];

    // Step 1: Get user_id from counselor_profiles
    $getUser = "SELECT user_id FROM counselor_profiles WHERE id = '$counselor_id'";
    $result = mysqli_query($conn, $getUser);

    if (mysqli_num_rows($result) == 1) {

        $row = mysqli_fetch_assoc($result);
        $user_id = $row['user_id'];

        // Step 2: Delete counselor profile
        $deleteCounselor = "DELETE FROM counselor_profiles WHERE id = '$counselor_id'";

        if (mysqli_query($conn, $deleteCounselor)) {

            // Step 3: Delete user
            $deleteUser = "DELETE FROM users WHERE id = '$user_id'";
            mysqli_query($conn, $deleteUser);

            echo "<script>
                    alert('Counselor profile deleted successfully');
                    window.location='list.php';
                  </script>";
        } else {
            echo "<script>alert('Failed to delete counselor profile');</script>";
        }

    } else {
        echo "<script>alert('Invalid counselor ID');</script>";
    }
} else {
    echo "<script>alert('No ID received');</script>";
}
