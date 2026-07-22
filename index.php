<?php require __DIR__ . '/ajax.php' ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-0LY0HY7L01"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());

      gtag('config', 'G-0LY0HY7L01');
    </script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Classic Wrist Boutique - Curating vintage chronographs, hand-stitched leather watch straps, and luxury watch winders.">
    <title>Classic Wrist Boutique | Luxury Vintage Watches & Horology</title>
    
    <!-- CSS Stylesheet -->
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- Header Navigation -->
    <header>
        <nav class="navbar">
            <a href="index.php" class="logo">Classic<span>Wrist</span></a>
            <ul class="nav-links">
                <li><a href="index.php" class="active">Home</a></li>
                <li><a href="collections.html">Collections</a></li>
                <li><a href="blog/index.html">Blogs</a></li>
                <li><a href="privacy-policy.html">Privacy Policy</a></li>
                <li><a href="terms.html">Terms & Conditions</a></li>
            </ul>
            <button class="menu-btn" aria-label="Toggle Navigation">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </nav>
    </header>

    <!-- Main Content -->
    <main>
        
        <!-- Hero Section -->
        <section class="hero">
            <div class="hero-content reveal-item">
                <span class="hero-badge">Fine Horology</span>
                <h1>Vintage Soul. Mechanical Heart. Classic Wrist.</h1>
                <p class="hero-desc">Discover the heritage of mechanical watchmaking. Our curated boutique brings you certified vintage chronographs, handcrafted leather bands, and custom watch winders designed for true collectors.</p>
                <div class="hero-btns">
                    <a href="collections.html" class="btn btn-primary">View Boutique</a>
                    <a href="blog/index.html" class="btn btn-secondary">Read Journal</a>
                </div>
            </div>
            <div class="hero-image-wrapper reveal-item">
                <div class="hero-image-container">
                    <img src="img/hero.jpg" alt="Luxury mechanical automatic watch movement close up" loading="lazy">
                </div>
            </div>
        </section>

        <!-- Pillars Section -->
        <section id="pillars">
            <div class="section-title reveal-item">
                <h2>THE CHRONO CODES</h2>
                <p>Curated pocket watchmaking components designed to honor mechanical heritage.</p>
            </div>
            
            <div class="features-grid">
                <!-- Chronograph -->
                <div class="luxury-card reveal-item">
                    <div class="feature-img-wrapper">
                        <span class="feature-badge">Vintage</span>
                        <img src="img/chronograph.jpg" alt="Vintage mechanical chronograph watch" loading="lazy">
                    </div>
                    <div class="feature-content">
                        <h3>Chronographs</h3>
                        <p class="luxury-desc">Fully inspected manual and automatic mechanical chronographs. Certified movements, restored dials, and genuine retro styling.</p>
                    </div>
                </div>

                <!-- Leather Straps -->
                <div class="luxury-card reveal-item">
                    <div class="feature-img-wrapper">
                        <span class="feature-badge">Artisan</span>
                        <img src="img/leatherstraps.jpg" alt="Handcrafted leather watch bands collection" loading="lazy">
                    </div>
                    <div class="feature-content">
                        <h3>Leather Straps</h3>
                        <p class="luxury-desc">Hand-stitched watch bands crafted from full-grain Italian vegetable-tanned leather. Fits all traditional lug widths.</p>
                    </div>
                </div>

                <!-- Watch Winder -->
                <div class="luxury-card reveal-item">
                    <div class="feature-img-wrapper">
                        <span class="feature-badge">Automatic</span>
                        <img src="img/watchwinder.jpg" alt="Automatic watch rotating inside winder box" loading="lazy">
                    </div>
                    <div class="feature-content">
                        <h3>Watch Winders</h3>
                        <p class="luxury-desc">Maintain watch accuracy with our silent winder boxes. Beautiful wooden casing, multiple TPD settings, and quiet gear systems.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Comparison Table Section -->
        <section class="comparison-section">
            <div class="section-title reveal-item">
                <h2>THE SPECIFICATION AUDIT</h2>
                <p>Compare classic watchmaking restoration details against commercial setups.</p>
            </div>
            
            <div class="luxury-card reveal-item" style="padding: 2.5rem; overflow-x: auto; border-radius: 16px;">
                <table style="width: 100%; border-collapse: collapse; text-align: left; min-width: 600px;">
                    <thead>
                        <tr style="border-bottom: 2px solid var(--color-border); font-weight: 500;">
                            <th style="padding: 1rem; font-family: var(--font-heading); font-size: 1.2rem; text-transform: uppercase;">Aesthetic Detail</th>
                            <th style="padding: 1rem; color: var(--color-accent); font-family: var(--font-heading); font-size: 1.2rem; text-transform: uppercase;">Wrist Boutique Standard</th>
                            <th style="padding: 1rem; color: var(--color-fg-muted); font-family: var(--font-heading); font-size: 1.2rem; text-transform: uppercase;">Standard Commercial Shops</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr style="border-bottom: 1px solid var(--color-border);">
                            <td style="padding: 1rem; font-weight: 500;">Movement Inspection</td>
                            <td style="padding: 1rem; color: var(--color-accent);">Full 21-point mechanical calibration & oil timing</td>
                            <td style="padding: 1rem; color: var(--color-fg-muted);">Basic external cleaning, no gear calibration</td>
                        </tr>
                        <tr style="border-bottom: 1px solid var(--color-border);">
                            <td style="padding: 1rem; font-weight: 500;">Leather Quality</td>
                            <td style="padding: 1rem; color: var(--color-accent);">Full-grain vegetable-tanned Italian leather straps</td>
                            <td style="padding: 1rem; color: var(--color-fg-muted);">Genuine bonded split leather with synthetic coatings</td>
                        </tr>
                        <tr style="border-bottom: 1px solid var(--color-border);">
                            <td style="padding: 1rem; font-weight: 500;">Restoration Sourcing</td>
                            <td style="padding: 1rem; color: var(--color-accent);">Original historical parts and vintage crystals</td>
                            <td style="padding: 1rem; color: var(--color-fg-muted);">Generic modern replacements, plastic crystals</td>
                        </tr>
                        <tr style="border-bottom: 1px solid var(--color-border);">
                            <td style="padding: 1rem; font-weight: 500;">Accuracies Monitoring</td>
                            <td style="padding: 1rem; color: var(--color-accent);">Timegrapher testing for +/- 4 sec daily limit</td>
                            <td style="padding: 1rem; color: var(--color-fg-muted);">No post-restoration frequency calibration check</td>
                        </tr>
                        <tr>
                            <td style="padding: 1rem; font-weight: 500;">Boutique Warranty</td>
                            <td style="padding: 1rem; color: var(--color-accent);">2-year warranty on movements, 30-day trial returns</td>
                            <td style="padding: 1rem; color: var(--color-fg-muted);">1-year limited warranty (No return options)</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            
            <div style="text-align: center; margin-top: 4rem;" class="reveal-item">
                <a href="collections.html" class="btn btn-primary">Explore Catalog</a>
            </div>
        </section>

        <!-- Newsletter Section -->
        <section class="newsletter-section reveal-item">
            <div class="luxury-card newsletter-box">
                <h2>THE REGISTRY</h2>
                <p>Join our subscriber list. Receive early notifications on limited watch acquisitions, custom strap batch releases, and horology restoration events.</p>
                <form class="newsletter-form" onsubmit="event.preventDefault(); alert('Welcome to the Classic Wrist Registry!');">
                    <input type="email" class="newsletter-input" placeholder="Enter your email address" required aria-label="Email address">
                    <button type="submit" class="btn btn-primary">Subscribe</button>
                </form>
            </div>
        </section>

        <!-- Recent Blogs Section -->
        <section class="recent-blogs">
            <div class="section-title reveal-item">
                <h2>FROM THE STUDIO JOURNAL</h2>
                <p>Insights on watchmaking history, mechanical movements, and leather care.</p>
            </div>
            
            <div class="blog-grid">
                <!-- Blog 1 -->
                <div class="luxury-card blog-card reveal-item">
                    <span class="blog-tag">Horology</span>
                    <h3>The Legacy of Mechanical Timepieces</h3>
                    <p class="blog-excerpt">Explore the heritage of gears: how vintage pocket watches transitioned into wristwatches.</p>
                    <a href="blog/vintage-heritage.html" class="blog-link">Read Article &rarr;</a>
                </div>

                <!-- Blog 2 -->
                <div class="luxury-card blog-card reveal-item">
                    <span class="blog-tag">Mechanics</span>
                    <h3>The Engineering of Automatic Watch Movements</h3>
                    <p class="blog-excerpt">Understand gears and gravity: explaining rotors, mainsprings, and escapement wheels.</p>
                    <a href="blog/automatic-movements.html" class="blog-link">Read Article &rarr;</a>
                </div>

                <!-- Blog 3 -->
                <div class="luxury-card blog-card reveal-item">
                    <span class="blog-tag">Leather Care</span>
                    <h3>Choosing and Conditioning Your Leather Watch Band</h3>
                    <p class="blog-excerpt">Strap details: matching skin oils, tanning varieties, and maintaining fine leather straps.</p>
                    <a href="blog/leather-strap-craft.html" class="blog-link">Read Article &rarr;</a>
                </div>
            </div>
            
            <div style="text-align: center; margin-top: 4.5rem;" class="reveal-item">
                <a href="blog/index.html" class="btn btn-secondary">View All Journal Articles</a>
            </div>
        </section>

    </main>

    <!-- Footer -->
    <footer>
        <div class="footer-container">
            <div class="footer-col" style="flex: 1.5;">
                <a href="index.php" class="logo" style="margin-bottom: 2rem; display: inline-block;">Classic<span>Wrist</span></a>
                <p>Classic Wrist Boutique celebrates horological history, mechanical watchmaking mastery, and artisan leather straps. We build for watch collectors and vintage restorers.</p>
            </div>
            <div class="footer-col">
                <h4>Menu</h4>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="collections.html">Collections</a></li>
                    <li><a href="blog/index.html">Blogs / Journal</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Compliance</h4>
                <ul>
                    <li><a href="privacy-policy.html">Privacy Policy</a></li>
                    <li><a href="terms.html">Terms & Conditions</a></li>
                    <li><a href="disclaimer.html">Disclaimer</a></li>
                    <li><a href="cookies.html">Cookies Policy</a></li>
                </ul>
            </div>
            <div class="footer-col" style="flex: 1.2;">
                <h4>Atelier Details</h4>
                <p><strong>Address:</strong><br>181 Mercer Street, New York, NY 10012, United States</p>
                <p><strong>Phone:</strong><br>+1-888-777-5845</p>
                <p><strong>Email:</strong><br>concierge@classicwristboutique.com</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2026 Classic Wrist Boutique. All rights reserved.</p>
            <div class="footer-bottom-links">
                <a href="privacy-policy.html">Privacy Policy</a>
                <a href="terms.html">Terms</a>
                <a href="cookies.html">Cookies</a>
            </div>
        </div>
    </footer>

    <!-- Cookie Consent Popup Banner -->
    <div class="cookie-banner" id="cookieConsentBanner">
        <h4 class="cookie-title">We Value Your Privacy</h4>
        <p class="cookie-text">We use cookies to analyze web traffic metrics, verify checkout security, and deliver personalized watch recommendations. By clicking "Accept All", you agree to our policies.</p>
        <div class="cookie-btns">
            <button class="btn btn-primary" id="acceptCookiesBtn">Accept All</button>
            <button class="btn btn-secondary" id="rejectCookiesBtn">Reject</button>
        </div>
    </div>

    <!-- JS Scripts -->
    <script src="script.js"></script>
</body>
</html>
