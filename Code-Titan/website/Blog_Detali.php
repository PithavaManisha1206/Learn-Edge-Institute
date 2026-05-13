<?php include('includes/header.php'); ?>

<?php
include('../config/connect.php'); // recommended common connection file

// Check blog id
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<h2 style='text-align:center'>Invalid Blog</h2>";
    include('includes/footer.php');
    exit;
}

$id = intval($_GET['id']);

$query = "SELECT * FROM blog WHERE bid = $id";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 0) {
    echo "<h2 style='text-align:center'>Blog Not Found</h2>";
    include('includes/footer.php');
    exit;
}

$row = mysqli_fetch_assoc($result);
?>

<style>
.blog-detail {
    width: 90%;
    max-width: 900px;
    margin: 60px auto;
    background: white;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.15);
}
.blog-detail img {
    width: 100%;
    max-height: 420px;
    object-fit: cover;
    border-radius: 8px;
    margin-bottom: 20px;
}
.blog-detail h1 {
    color: #0b2c5f;
    margin-bottom: 10px;
}
.blog-date {
    color: #777;
    font-size: 14px;
    margin-bottom: 20px;
}
.blog-detail p {
    font-size: 17px;
    line-height: 1.8;
    color: #444;
}
.back-btn {
    display: inline-block;
    margin-top: 25px;
    text-decoration: none;
    padding: 10px 20px;
    background: #0b2c5f;
    color: white;
    border-radius: 5px;
}
.back-btn:hover {
    background: #083060;
}
</style>

<section class="blog-detail">

    <?php if (!empty($row['image'])) { ?>
       abc  <img src="../uploads/blog-images/<?php echo $row['image']; ?>" alt="Blog Image">
    <?php } ?>

    <h1><?php echo htmlspecialchars($row['title']); ?></h1>
    <div class="blog-date">📅 <?php echo date("d M Y"); ?></div>

    <p><?php echo nl2br(htmlspecialchars($row['details'])); ?></p>

    <a href="createblog.php" class="back-btn">← Back to Blog</a>

</section>

<?php include('includes/footer.php'); ?>
