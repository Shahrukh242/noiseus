    <footer class="footer-new">
        <div class="fn-container">
            <div class="fn-grid">
                <!-- Column 1: Brand -->
                <div class="fn-col fn-brand-col">
                    <div class="fn-logo">
                        <h2>NOISEUS<span class="dot">.</span></h2>
                    </div>
                    <p class="fn-desc">Digital marketing made simple — helping brands stand out, scale up, and succeed.</p>
                </div>
                
                <!-- Column 2: Services -->
                <div class="fn-col">
                    <h3 class="fn-heading">Services</h3>
                    <ul class="fn-links">
                        <li><a href="<?php echo $base_url; ?>pages/services.php">Search Engine Optimization</a></li>
                        <li><a href="<?php echo $base_url; ?>pages/services.php">Social Media Management</a></li>
                        <li><a href="<?php echo $base_url; ?>pages/services.php">Performance Marketing</a></li>
                        <li><a href="<?php echo $base_url; ?>pages/services.php">Website Development</a></li>
                        <li><a href="<?php echo $base_url; ?>pages/services.php">Graphic Designing</a></li>
                    </ul>
                </div>

                <!-- Column 3: Company -->
                <div class="fn-col">
                    <h3 class="fn-heading">Company</h3>
                    <ul class="fn-links">
                        <li><a href="<?php echo $base_url; ?>pages/blog.php">Blogs</a></li>
                        <li><a href="#">Careers</a></li>
                        <li><a href="<?php echo $base_url; ?>pages/privacy.php">Privacy Policy</a></li>
                        <li><a href="<?php echo $base_url; ?>pages/faqs.php">FAQs</a></li>
                    </ul>
                </div>

                <!-- Column 4: Address/Contact -->
                <div class="fn-col fn-contact-col">
                    <div class="fn-contact-top">
                        <div class="fn-contact-item">
                            <i class="fa-brands fa-whatsapp"></i>
                            <div>
                                <a href="tel:+923330666167">+92 333<br>0666167</a>
                            </div>
                        </div>
                        <div class="fn-contact-item">
                            <i class="fa-regular fa-envelope"></i>
                            <div>
                                <a href="mailto:info@kdmagency.com">info@kdmagency.com</a>
                            </div>
                        </div>
                    </div>
                    <h3 class="fn-heading mt-2">Address</h3>
                    <p class="fn-address">
                        Suite No. 4001, 4th Floor, Parveen Building, D-7,<br>
                        Shaheed-e-Millat Road, Bangalore Town, Block A,<br>
                        Karachi 75350, Sindh, Pakistan.
                    </p>
                    <div class="fn-socials">
                        <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
                        <a href="#"><i class="fa-brands fa-instagram"></i></a>
                        <a href="#"><i class="fa-brands fa-linkedin-in"></i></a>
                        <a href="#"><i class="fa-brands fa-x-twitter"></i></a>
                    </div>
                </div>
            </div>
            
            <div class="fn-bottom">
                <p>&copy; <?php echo date("Y"); ?> Noiseus Digital Agency. All rights reserved.</p>
            </div>
        </div>
        
        <!-- Floating Buttons -->
        <a href="https://wa.me/923330666167" class="float-wa" target="_blank"><i class="fa-brands fa-whatsapp"></i></a>
        <button class="float-top" id="backToTop"><i class="fa-solid fa-arrow-up"></i></button>
    </footer>

    <!-- Custom JS -->
    <script src="<?php echo $base_url; ?>assets/js/script.js"></script>
    <script>
        const btt = document.getElementById('backToTop');
        window.addEventListener('scroll', () => {
            if(window.scrollY > 300) btt.style.display = 'flex';
            else btt.style.display = 'none';
        });
        btt.addEventListener('click', () => {
            window.scrollTo({top: 0, behavior: 'smooth'});
        });
    </script>
</body>
</html>
