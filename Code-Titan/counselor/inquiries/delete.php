<?php
session_start();
include('../../config/connect.php');

// Check if ID is provided
if (!isset($_GET['id'])) {
    header("Location: list.php");
    exit;
}

$id = intval($_GET['id']); // sanitize input

// Begin transaction to ensure data integrity
mysqli_begin_transaction($conn);

try {
    // 1️⃣ Delete related demo_classes records first
    $deleteDemo = "DELETE FROM demo_classes WHERE inquiry_id = $id";
    if (!mysqli_query($conn, $deleteDemo)) {
        throw new Exception("Error deleting demo_classes: " . mysqli_error($conn));
    }

    // 2️⃣ Delete related inquiry_followups records
    $deleteFollowups = "DELETE FROM inquiry_followups WHERE inquiry_id = $id";
    if (!mysqli_query($conn, $deleteFollowups)) {
        throw new Exception("Error deleting follow-ups: " . mysqli_error($conn));
    }

    // 3️⃣ Delete inquiry
    $deleteInquiry = "DELETE FROM inquiries WHERE id = $id";
    if (!mysqli_query($conn, $deleteInquiry)) {
        throw new Exception("Error deleting inquiry: " . mysqli_error($conn));
    }

    // Commit transaction
    mysqli_commit($conn);

    // Redirect after successful deletion
    header("Location: list.php?deleted=1");
    exit;

} catch (Exception $e) {
    // Rollback if any error occurs
    mysqli_rollback($conn);
    echo "<strong>Deletion failed:</strong> " . $e->getMessage();
}
?>
