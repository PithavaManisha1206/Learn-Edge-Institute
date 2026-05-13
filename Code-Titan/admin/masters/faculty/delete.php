<?php
include('../../../config/connect.php');

if (isset($_GET['id'])) {

    $faculty_id = $_GET['id'];

    // Step 1: Get related user_id
    $getUser = "SELECT user_id FROM faculty_profiles WHERE id = '$faculty_id'";
    $result = mysqli_query($conn, $getUser);

    if (mysqli_num_rows($result) == 1) {

        $row = mysqli_fetch_assoc($result);
        $user_id = $row['user_id'];

        // Step 2: Delete faculty profile
        $deleteFaculty = "DELETE FROM faculty_profiles WHERE id = '$faculty_id'";

        if (mysqli_query($conn, $deleteFaculty)) {

            // Step 3: Delete user
            $deleteUser = "DELETE FROM users WHERE id = '$user_id'";
            mysqli_query($conn, $deleteUser);

            echo "<script>
                    alert('Faculty profile deleted successfully');
                    window.location='list.php';
                  </script>";
        } else {
            echo "<script>alert('Failed to delete faculty profile');</script>";
        }

    } else {
        echo "<script>alert('Invalid faculty ID');</script>";
    }

} else {
    echo "<script>alert('No ID received');</script>";
}

