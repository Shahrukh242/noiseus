<?php require_once '../includes/header.php'; ?>

<section class="portfolio-hero" style="min-height: 80vh; display: flex; align-items: center; justify-content: center; flex-direction:column;">
    <div class="ph-bg"></div>
    <div class="ph-content" style="text-align: center; position:relative; z-index:2;">
        <span class="sph-tag" style="background: rgba(37, 211, 102, 0.1); color: #25d366; border-color: #25d366; margin: 0 auto; display: inline-flex;"><i class="fa-solid fa-check"></i> MESSAGE SENT</span>
        <h1 style="font-size: 4.5rem; font-weight: 900; color: #fff; margin: 1.5rem 0;">Thank <span class="text-gradient">You!</span></h1>
        <p style="font-size: 1.25rem; color: #94a3b8; max-width: 600px; margin: 0 auto 3rem; line-height: 1.6;">Your message has been successfully received. A member of our digital strategy team will review your inquiry and get back to you shortly.</p>
        <a href="<?php echo $base_url; ?>index.php" style="background: linear-gradient(135deg, var(--accent-cyan), var(--accent-purple)); padding: 1.2rem 3rem; color:#fff; border-radius:50px; font-weight:700; text-decoration:none; display:inline-flex; align-items:center; gap:0.5rem; box-shadow: 0 10px 30px rgba(219,39,119,0.3); transition: transform 0.3s;">Return to Home <i class="fa-solid fa-arrow-right"></i></a>
    </div>
</section>

<?php require_once '../includes/footer.php'; ?>
