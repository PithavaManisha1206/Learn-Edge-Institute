<?php
include('../../../config/connect.php');

if (isset($_GET['id'])) {

    $id = $_GET['id'];

    // Delete query for courses table
    $sql = "DELETE FROM batches WHERE id = '$id'";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        echo "<script>
                alert('Batch deleted successfully');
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
