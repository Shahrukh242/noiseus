<?php require_once 'includes/header.php'; ?>

<!-- Fullscreen Hero Image Section -->
<section class="hero-fullscreen">
    <div class="hero-bg">
        <div class="bg-animated-gradient"></div>
        <div class="bg-marquee-container">
            <h1 class="bg-marquee">NOISEUS NOISEUS NOISEUS NOISEUS NOISEUS NOISEUS</h1>
        </div>
        <div class="bg-overlay"></div>
    </div>

    <div class="hero-content-wrapper">
        <!-- Left Side: Main Text -->
        <div class="hero-main-txt">
            <h1 class="giant-txt">Bringing<br>Noise<br>to your Brand</h1>
        </div>
        
        <!-- Right Side: Echo Graphic -->
        <div class="hero-echo-container">
            <!-- Center Text (Static) -->
            <div class="echo-center">
                <h3>100+</h3>
                <span>Websites Delivered</span>
            </div>

            <!-- Pulsing & Rotating System -->
            <div class="echo-system-scale">
                <div class="echo-system-rotate">
                    <!-- Ripple Rings -->
                    <div class="echo-ring ring-1"></div>
                    <div class="echo-ring ring-2"></div>
                    <div class="echo-ring ring-3"></div>

                    <!-- Orbiting Nodes with Counter-Rotating Content -->
                    <div class="orbit-node node-1">
                        <div class="node-content"><img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?q=80&w=150&auto=format&fit=crop" alt="User"></div>
                    </div>
                    <div class="orbit-node icon-node node-2">
                        <div class="node-content"><i class="fa-solid fa-users"></i></div>
                    </div>
                    <div class="orbit-node node-3">
                        <div class="node-content"><img src="https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?q=80&w=150&auto=format&fit=crop" alt="User"></div>
                    </div>
                    <div class="orbit-node icon-node node-4">
                        <div class="node-content"><i class="fa-solid fa-message"></i></div>
                    </div>
                    <div class="orbit-node node-5">
                        <div class="node-content"><img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?q=80&w=150&auto=format&fit=crop" alt="User"></div>
                    </div>
                    <div class="orbit-node node-6">
                        <div class="node-content"><img src="https://images.unsplash.com/photo-1517841905240-472988babdf9?q=80&w=150&auto=format&fit=crop" alt="User"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>


</section>

<!-- About Us Section -->
<section class="about-section" id="about">
    <div class="about-container">

        <!-- Left: Visual Side -->
        <div class="about-visual">
            <!-- Tag + Heading above the image -->
            <span class="about-tag"><i class="fa-solid fa-bolt"></i> Who We Are</span>
            <h2 class="about-title">Your Digital<br><span class="about-highlight">Growth Engine</span></h2>
            <div class="about-img-wrap">
                <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?q=80&w=900&auto=format&fit=crop" alt="Noiseus Team" class="about-main-img">
                <div class="about-badge-card">
                    <span class="badge-num">3+</span>
                    <span class="badge-label">Years of Excellence</span>
                </div>
                <div class="about-stat-pill">
                    <i class="fa-solid fa-circle-check"></i>
                    <span>200+ Brands Grown</span>
                </div>
            </div>
        </div>

        <!-- Right: Content Side -->
        <div class="about-content">
            <p class="about-lead">We're not just another digital agency. We're a team of strategists, creatives, and tech innovators obsessed with one thing: <strong>making your brand impossible to ignore.</strong></p>
            <p class="about-body">Founded with the mission to cut through the noise of the internet, Noiseus brings together data-driven marketing, AI-powered content, and bold creative thinking to help businesses of all sizes scale faster, convert better, and build lasting brand equity.</p>

            <div class="about-pillars">
                <div class="pillar-item">
                    <div class="pillar-icon"><i class="fa-solid fa-lightbulb"></i></div>
                    <div>
                        <h4>Strategy First</h4>
                        <p>Every campaign starts with deep research and a clear plan tailored to your market.</p>
                    </div>
                </div>
                <div class="pillar-item">
                    <div class="pillar-icon"><i class="fa-solid fa-chart-line"></i></div>
                    <div>
                        <h4>Results Driven</h4>
                        <p>We measure everything — ROI, reach, engagement — and optimize relentlessly.</p>
                    </div>
                </div>
                <div class="pillar-item">
                    <div class="pillar-icon"><i class="fa-solid fa-handshake"></i></div>
                    <div>
                        <h4>Transparent Partnership</h4>
                        <p>You get full visibility into your campaigns with real-time reporting and honest communication.</p>
                    </div>
                </div>
            </div>

            <a href="<?php echo $base_url; ?>pages/contact.php" class="about-cta">
                Let's Build Together <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>
    </div>
</section>

<!-- Services Section dynamically from DB -->
<section class="services-section">
    <div class="services-container">
        <div class="section-head">
            <h2 id="services">Our Expertise</h2>
            <p style="color: var(--text-secondary); max-width: 600px; margin: 0 auto; font-size: 1.1rem;">Comprehensive digital solutions engineered to scale your business and dominate your industry.</p>
        </div>
        
        <div class="services-grid">
            <?php
            // Pull the real services data from the database
            $query = "SELECT * FROM services ORDER BY id ASC LIMIT 6";
            $result = mysqli_query($conn, $query);
            
            // Map icons based on slug for dynamic UI
            $icons = [
                'social-media-management' => 'fa-hashtag',
                'performance-marketing' => 'fa-chart-line',
                'ai-video-creation' => 'fa-video',
                'website-design-development' => 'fa-code',
                'seo-aeo-geo' => 'fa-magnifying-glass',
                'content-creation' => 'fa-pen-nib'
            ];

            // Map backgrounds for a rich, dynamic hover effect
            $bg_images = [
                'social-media-management' => 'https://images.unsplash.com/photo-1611162616305-c69b3037483e?q=80&w=800&auto=format&fit=crop',
                'performance-marketing' => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?q=80&w=800&auto=format&fit=crop',
                'ai-video-creation' => 'https://images.unsplash.com/photo-1579546929518-9e396f3cc809?q=80&w=800&auto=format&fit=crop',
                'website-design-development' => 'https://images.unsplash.com/photo-1498050108023-c5249f4df085?q=80&w=800&auto=format&fit=crop',
                'seo-aeo-geo' => 'https://images.unsplash.com/photo-1504868584819-f8e8b4b6d7e3?q=80&w=800&auto=format&fit=crop',
                'content-creation' => 'https://images.unsplash.com/photo-1542435503-956c469947f6?q=80&w=800&auto=format&fit=crop'
            ];

            if ($result && mysqli_num_rows($result) > 0) {
                while($row = mysqli_fetch_assoc($result)) {
                    $slug = $row['slug'];
                    $icon_class = isset($icons[$slug]) ? $icons[$slug] : 'fa-bolt';
                    $bg_img = isset($bg_images[$slug]) ? $bg_images[$slug] : 'https://images.unsplash.com/photo-1550745165-9bc0b252726f?q=80&w=800&auto=format&fit=crop';
                    ?>
                    <div class="service-card">
                        <img src="<?php echo $bg_img; ?>" alt="Background" class="srv-bg-img">
                        <div class="srv-overlay"></div>
                        <div class="srv-content">
                            <div class="service-icon">
                                <i class="fa-solid <?php echo $icon_class; ?>"></i>
                            </div>
                            <h3><?php echo htmlspecialchars($row['service_name']); ?></h3>
                            <p><?php echo htmlspecialchars($row['short_description']); ?></p>
                            <a href="<?php echo $base_url; ?>pages/services.php?slug=<?php echo urlencode($slug); ?>" class="service-link">
                                Explore <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                    <?php
                }
            } else {
                echo "<p style='color: white;'>No services found in database.</p>";
            }
            ?>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
