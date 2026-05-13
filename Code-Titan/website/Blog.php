<?php include('includes/header.php'); ?>

<?php


include('../config/connect.php'); // recommended common connection file

$query = "SELECT * FROM blog ORDER BY bid DESC";
$result = mysqli_query($conn, $query);
?>

<style>
/* ================= BLOG BANNER ================= */
.blog-banner {
    background: url('images/blog_banner.png') center center / cover no-repeat;
    height: 260px;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
}
.blog-banner::after {
    content: "";
    position: absolute;
    inset: 0;
    background: rgba(0,0,0,0.45);
}
.blog-banner-content {
    position: relative;
    text-align: center;
    color: #fff;
}
.blog-banner-content h1 {
    font-size: 42px;
    font-weight: 700;
    margin-bottom: 8px;
}
.blog-banner-content p {
    font-size: 16px;
}

/* ================= BLOG SECTION ================= */
.blog-section {
    width: 90%;
    max-width: 1200px;
    margin: 60px auto;
}
.blog-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 25px;
}
.blog-card {
    background: #fff;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 6px 15px rgba(0,0,0,0.12);
    transition: transform 0.3s ease;
}
.blog-card:hover {
    transform: translateY(-6px);
}
.blog-card img {
    width: 100%;
    height: 200px;
    object-fit: cover;
}
.blog-content {
    padding: 18px;
}
.blog-content h3 {
    font-size: 22px;
    color: #0b2c5f;
    margin-bottom: 6px;
}
.blog-date {
    font-size: 14px;
    color: #777;
    margin-bottom: 10px;
}
.blog-content p {
    font-size: 15px;
    color: #555;
    line-height: 1.6;
}
.read-more {
    display: inline-block;
    margin-top: 12px;
    padding: 8px 18px;
    background: #2e2a62;
    color: #fff;
    border-radius: 20px;
    text-decoration: none;
    font-size: 14px;
}
.read-more:hover {
    background: #1d1a45;
}

/* ================= RESPONSIVE ================= */
@media(max-width:768px){
    .blog-banner { height: 200px; }
    .blog-banner-content h1 { font-size: 30px; }
}
</style>

<!-- ================= BLOG BANNER ================= -->
<div class="blog-banner">
    <div class="blog-banner-content">
        <h1>Blog</h1>
        <p>Home / Blog</p>
    </div>
</div>

<!-- ================= BLOG LIST ================= -->
<section class="blog-section">
    <div class="blog-grid">

        <?php
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
        ?>
        <div class="blog-card">
    <img src="../uploads/blog-images/<?php echo htmlspecialchars($row['image']); ?>" alt="Blog Image">

    <div class="blog-content">
        <h3><?php echo $row['title']; ?></h3>

        <div class="blog-date">
            📅 <?php echo date("d M Y"); ?>
        </div>

        <p>
            <?php echo substr(strip_tags($row['details']), 0, 120); ?>...
        </p>

        <a href="Blog_Detali.php?id=<?php echo $row['bid']; ?>" class="read-more">
            Read More
        </a>
    </div>
</div>

        <?php
            }
        } else {
            echo "<p>No blog posts found.</p>";
        }
        ?>

    </div>
</section>

<?php include('includes/footer.php'); ?>
