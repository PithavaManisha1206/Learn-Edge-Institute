    <!-- ===== VISITOR FOOTER ===== -->
    <footer class="visitor-footer">
        <div class="footer-container">

            <div class="footer-left">
                <h3>CODE <span>TITAN</span></h3>
                <p>
                    CODE TITAN Coaching Institute provides quality education,
                    expert faculty, and result-oriented training for competitive
                    and academic courses.
                </p>
            </div>

            <div class="footer-center">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="/index.php">Home</a></li>
                    <li><a href="/about.php">About Us</a></li>
                    <li><a href="/courses.php">Courses</a></li>
                    <li><a href="/contact.php">Contact</a></li>
                    <li><a href="/demo-request.php">Demo Class</a></li>
                </ul>
            </div>

            <div class="footer-right">
                <h4>Contact Info</h4>
                <p>
                    📍 Your City, India<br>
                    📞 +91 99999 99999<br>
                    ✉ info@codetitan.com
                </p>
            </div>

        </div>

        <div class="footer-bottom">
            © <?= date('Y'); ?> <strong>CODE TITAN</strong>. All Rights Reserved.
        </div>
    </footer>

    <!-- ===== VISITOR FOOTER CSS ===== -->
    <style>
        .visitor-footer {
            background: #0f172a;
            color: #cbd5e1;
            margin-top: 40px;
            font-family: "Segoe UI", Tahoma, Arial, sans-serif;
        }

        .footer-container {
            max-width: 1200px;
            margin: auto;
            padding: 40px 20px;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
        }

        .footer-left h3 {
            font-size: 22px;
            color: #ffffff;
        }

        .footer-left h3 span {
            color: #38bdf8;
        }

        .footer-left p {
            font-size: 14px;
            line-height: 1.6;
            margin-top: 10px;
        }

        .footer-center h4,
        .footer-right h4 {
            color: #ffffff;
            margin-bottom: 10px;
        }

        .footer-center ul {
            list-style: none;
            padding: 0;
        }

        .footer-center ul li {
            margin-bottom: 8px;
        }

        .footer-center ul li a {
            color: #cbd5e1;
            text-decoration: none;
            font-size: 14px;
        }

        .footer-center ul li a:hover {
            color: #38bdf8;
        }

        .footer-right p {
            font-size: 14px;
            line-height: 1.6;
        }

        .footer-bottom {
            background: #020617;
            text-align: center;
            padding: 12px;
            font-size: 13px;
            color: #9ca3af;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .footer-container {
                grid-template-columns: 1fr;
                text-align: center;
            }
        }
    </style>

</body>
</html>
