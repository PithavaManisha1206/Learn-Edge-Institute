<?php include('includes/Header.php'); ?>

<!-- Hero Section -->

<section class="hero-slider">
    <div class="slides fade">
        <img src="images/courses-hero.jpg" alt="">
    <div class="slides fade">
        <img src="images/img5.jpg" alt="Skill Development" height="600" width="1330 ">
    </div>
</section>

 

<!-- Courses Section -->
<section style="padding: 60px 20px; background-color: #f9f9f9; max-width: 1200px; margin:auto;">
    <h2 style="color:#4CAF50; text-align:center; margin-bottom:40px;">Courses We Offer</h2>

    <div style="display:flex; flex-wrap:wrap; justify-content:center; gap:20px;">

        <!-- BCA -->
        <div class="course-card">
            
            <h3>BCA (Bachelor of Computer Applications)</h3>
            <p>Learn programming, web development, database management, and IT skills.</p>
            
        </div>

        <!-- Science -->
        <div class="course-card">
            
            <h3>Science Courses</h3>
            <p>Physics, Chemistry, and Biology courses for higher education.</p>
        </div>

        <!-- Commerce -->
        <div class="course-card">
           
            <h3>Commerce Courses</h3>
            <p>Accounting, finance, business management, and entrepreneurship.</p>
           
        </div>

        

</section>





<!-- CSS -->
<style>
.course-card {
    background:white;
    border-radius:8px;
    box-shadow:0 4px 6px rgba(0,0,0,0.1);
    padding:20px;
    width:300px;
    text-align:center;
    transition: 0.3s;
}

.course-card img {
    width:100%;
    height:400px;
    object-fit:cover;
    border-radius:5px;
    margin-bottom:15px;
}

.course-card:hover {
    transform: translateY(-5px);
    box-shadow:0 8px 12px rgba(0,0,0,0.15);
}

.course-card a {
    display:inline-block;
    margin-top:10px;
    padding:10px 20px;
    background:#4CAF50;
    color:white;
    border-radius:5px;
    text-decoration:none;
}
</style>
<?php include('includes/Footer.php'); ?>