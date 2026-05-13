<?php
include('../../config/connect.php'); // recommended common connection file

$id = $_GET['id'];


$delete = "DELETE FROM blog WHERE bid='$id'";
mysqli_query($conn, $delete);

header("Location: blog-list.php");
exit;
