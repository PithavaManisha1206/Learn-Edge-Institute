    </div> <!-- /.main-wrapper -->

    <!-- ===== FOOTER ===== -->
    <footer class="main-footer">
        <div class="footer-left">
            © <?= date('Y'); ?> <strong>CODE TITAN</strong> Coaching Management System
        </div>

        <div class="footer-right">
            Designed & Developed by <strong>CODE TITAN</strong>
        </div>
    </footer>

    <!-- ===== INTERNAL FOOTER CSS ===== -->
    <style>
        .main-footer {
            background: #ffffff;
            border-top: 1px solid #e5e7eb;
            padding: 12px 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 13px;
            color: #6b7280;
        }

        .main-footer strong {
            color: #1f2937;
        }

        /* Sticky footer */
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .main-wrapper {
            flex: 1;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .main-footer {
                flex-direction: column;
                text-align: center;
                gap: 5px;
            }
        }
    </style>

</body>
</html>
