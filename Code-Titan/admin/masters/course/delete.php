<?php
include('../../../config/connect.php');

if (isset($_GET['id'])) {

    $id = $_GET['id'];

    // Delete query
    $sql = "DELETE FROM courses WHERE id = '$id'";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        echo "<script>
                alert('Course deleted successfully');
                window.location.href='list.php';
              </script>";
    } else {
        echo "<script>
                alert('Delete failed');
                window.location.href='list.php';
              </script>";
    }

} else {
    header("Location: list.php");
}
?>
