<footer class="site-footer">
    <div class="container footer-grid">
        <div class="footer-brand">
            <p class="footer-logo">FRESH Consultant</p>
            <h3>PT FRESH GALANG MANDIRI</h3>
            <p>No. 41/B1, Perum Nitikan Jaya Residence Jl. Nitikan Baru, Sorosutan,
               Kec. Umbulharjo, Kota Yogyakarta, Daerah Istimewa Yogyakarta 55162</p>
        </div>
        <div class="footer-nav">
            <h4>Navigasi</h4>
            <?php
            wp_nav_menu( array(
                'theme_location' => 'footer',
                'container'      => false,
                'menu_class'     => 'footer-links',
                'fallback_cb'    => false,
            ) );
            ?>
        </div>
        <div class="footer-contact">
            <h4>Butuh bantuan?</h4>
            <p>📞 (0274) 422-1986</p>
            <p>✉️ fresh_consultant@yahoo.com</p>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="container footer-bottom-inner">
            <p>Copyright <?php echo esc_html( date( 'Y' ) ); ?>. PT FRESH GALANG MANDIRI</p>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
