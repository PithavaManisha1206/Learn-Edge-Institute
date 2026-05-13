<?php include('includes/header.php'); ?>

<!-- Hero Slider -->
<section class="hero-slider">
    <div class="slide fade">
        <img src="images/img1.png" alt="Slide 1">
        <div class="text">
            <h1>Welcome to Our Institute</h1>
            <p>Providing high-quality education and training for a successful future.</p>
        </div>
    </div>

    <div class="slide fade">
        <img src="images/img2.png" alt="Slide 2">
        <div class="text">
            <h1>Expert Faculty & Courses</h1>
            <p>Learn from experienced teachers and industry experts.</p>
        </div>
    </div>

    <div class="slide fade">
        <img src="images/img3.png" alt="Slide 3">
        <div class="text">
            <h1>Join Today</h1>
            <p>Start your journey with us and excel in your career.</p>
        </div>
    </div>
</section>

<!-- About Section -->
<section class="about-section">
    <h2>About Our Institute</h2>
    <p>
        Our institute offers a wide range of courses, experienced faculty,
        and excellent infrastructure to help students excel in academics
        and career. We focus on holistic learning and practical training.
    </p>
</section>

<!-- Courses Section -->
<section class="courses-section">
    <h2>Our Courses</h2>
    <div class="courses-container">
        <div class="course-card">
            <h3>BCA (Bachelor of Computer Applications)</h3>
            <p>Learn programming, web development, database management,
               and software development skills to kickstart your IT career.</p>
        </div>
        <div class="course-card">
            <h3>Science Courses</h3>
            <p>Physics, Chemistry, and Biology courses for students aiming
               for higher education and research opportunities.</p>
        </div>
        <div class="course-card">
            <h3>Commerce Courses</h3>
            <p>Prepare for accounting, finance, and business management
               careers with our specialized courses.</p>
        </div>
    </div>
</section>

<!-- News & Events Section -->
<section class="news-section">
    <h2>Latest News & Events</h2>
    <div class="news-container">
        <div class="news-card">
            <h4>Admission Open for 2026</h4>
            <p>Admissions for the new academic session 2026 are now open.
               Apply online or visit our campus for more details.</p>
        </div>
        <div class="news-card">
            <h4>Workshop on Web Development</h4>
            <p>Join our free workshop on modern web development techniques,
               including HTML, CSS, JavaScript, and PHP.</p>
        </div>
    </div>
</section>

<!-- Call To Action -->
<section class="cta-section">
    <h2>Enroll Now and Start Your Journey</h2>
    <p>Join our institute today and gain the skills needed to succeed in your career.</p>
    <a href="admission.php" class="apply-btn">Apply Now</a>
</section>

<?php include('includes/footer.php'); ?>

<!-- Page Styles -->
<style>
.hero-slider {
    position: relative;
    width: 100%;
    height: 80vh;
    overflow: hidden;
}
.hero-slider .slide {
    position: absolute;
    width: 100%;
    height: 100%;
    display: none;
}
.hero-slider img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.hero-slider .text {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    color: white;
    text-align: center;
    background: rgba(0,0,0,0.5);
    padding: 20px;
    border-radius: 8px;
}
.hero-slider h1 { font-size: 3.2rem; }
.hero-slider p { font-size: 1.4rem; }

.about-section,
.news-section {
    padding: 60px 20px;
    max-width: 1000px;
    margin: auto;
    text-align: center;
}

.about-section h2,
.courses-section h2,
.news-section h2 {
    color: #4CAF50;
    margin-bottom: 30px;
}

.courses-section {
    background: #f9f9f9;
    padding: 60px 20px;
    text-align: center;
}

.courses-container,
.news-container {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 20px;
}

.course-card,
.news-card {
    background: white;
    padding: 20px;
    width: 300px;
    border-radius: 8px;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
}

.cta-section {
    background: #4CAF50;
    color: white;
    text-align: center;
    padding: 60px 20px;
}

.apply-btn {
    background: white;
    color: #4CAF50;
    padding: 15px 30px;
    text-decoration: none;
    font-weight: bold;
    border-radius: 5px;
    display: inline-block;
    margin-top: 20px;
}

@media (max-width: 768px) {
    .hero-slider h1 { font-size: 2.2rem; }
    .hero-slider p { font-size: 1.1rem; }
}
</style>

<!-- Slider Script -->
<script>
let slideIndex = 0;
showSlides();

function showSlides() {
    let slides = document.getElementsByClassName("slide");
    for (let i = 0; i < slides.length; i++) {
        slides[i].style.display = "none";
    }
    slideIndex++;
    if (slideIndex > slides.length) { slideIndex = 1; }
    slides[slideIndex - 1].style.display = "block";
    setTimeout(showSlides, 4000);
}
</script>
