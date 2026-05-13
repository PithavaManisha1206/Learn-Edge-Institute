<?php include('includes/header.php'); ?>

<!-- Hero Section -->
<section class="hero-slider">
    <div class="slides fade">
        <img src="images/courses-hero.jpg" alt="">
    <div class="slides fade">
        <img src="images/img6.jpg" alt="Skill Development" height="650" width="1280">
    </div>
</section>

<!-- Contact Info Section -->
<section style="padding: 60px 20px; max-width: 1000px; margin:auto; text-align:center;">
    <h2 style="color:#4CAF50; margin-bottom:40px;">Get in Touch</h2>
    <div style="display:flex; flex-wrap:wrap; justify-content:center; gap:30px;">
        <div style="flex:1; min-width:250px; text-align:center;">
            <h3>Address</h3>
            <p>123 Institute Street, City, State, 123456</p>
        </div>
        <div style="flex:1; min-width:250px; text-align:center;">
            <h3>Email</h3>
            <p>info@institutename.com</p>
        </div>
        <div style="flex:1; min-width:250px; text-align:center;">
            <h3>Phone</h3>
            <p>+91 1234567890</p>
        </div>
    </div>
</section>

<!-- Contact Form Section -->
<section style="padding: 60px 20px; max-width: 800px; margin:auto; background-color:#f9f9f9; border-radius:8px;">
    <h2 style="color:#4CAF50; text-align:center; margin-bottom:30px;">Send Us a Message</h2>
    <form action="contact_submit.php" method="POST" style="display:flex; flex-direction:column; gap:15px;">
        <input type="text" name="name" placeholder="Full Name" required style="padding:10px; border-radius:5px; border:1px solid #ccc;">
        <input type="email" name="email" placeholder="Email" required style="padding:10px; border-radius:5px; border:1px solid #ccc;">
        <input type="text" name="subject" placeholder="Subject" required style="padding:10px; border-radius:5px; border:1px solid #ccc;">
        <textarea name="message" placeholder="Message" rows="5" required style="padding:10px; border-radius:5px; border:1px solid #ccc;"></textarea>
        <button type="submit" style="padding:15px; border:none; border-radius:5px; background:#4CAF50; color:white; font-weight:bold; cursor:pointer;">Send Message</button>
    </form>
</section>

<!-- Google Map Embed (Optional) -->
<section style="padding: 60px 20px; max-width:1000px; margin:auto;">
    <h2 style="color:#4CAF50; text-align:center; margin-bottom:30px;">Our Location</h2>
    <div style="width:100%; height:400px;">
        <iframe 
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3651.9063552125936!2d90.3919!3d23.8103!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3755c7b0e342e5c7%3A0xeabedf0f9932e1!2sDhaka!5e0!3m2!1sen!2sbd!4v1600000000000!5m2!1sen!2sbd" 
            width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
    </div>
</section>

<?php include('includes/footer.php'); ?>
