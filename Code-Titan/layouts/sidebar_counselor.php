<?php
 //Counselor only access
//if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'counselor') {
  //  header('Location: /no-access.php');
  //  exit;
//}

    // define('BASE_URL', '/code-titan');


?>
<!-- ===== COUNSELOR SIDEBAR ===== -->
<div class="sidebar">

    <h3>Main</h3>
    <ul>
        <li><a href="<?= BASE_URL ?>/counselor/dashboard.php">Dashboard</a></li>
    </ul>

    <h3>CRM</h3>
    <ul>
        <li><a href="<?= BASE_URL ?>/counselor/inquiries/new.php">New Inquiry</a></li>
        <li><a href="<?= BASE_URL ?>/counselor/inquiries/list.php">Inquiry List</a></li>
        <li><a href="<?= BASE_URL ?>/counselor/inquiries/followup.php">Follow-Ups</a></li>
        <li><a href="<?= BASE_URL ?>/counselor/admissions/admission-dashboard.php">Admissions</a></li>
    </ul>

    

    <h3>Profile</h3>
    <ul>
        <li><a href="<?= BASE_URL ?>/counselor/profile/view.php">My Profile</a></li>
        <!-- <li><a href="<?= BASE_URL ?>/counselor/profile/update.php">Update Profile</a></li> -->
    </ul>

</div>

<!-- ===== SIDEBAR CSS ===== -->
