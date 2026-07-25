<?php
$aboutInstCount = count(getInstitutions());
$aboutProjCount = count(getProjects());
$aboutEstYear = !empty($foundationRegistrationDate) ? date('Y', strtotime($foundationRegistrationDate)) : '2026';
?>
<section class="about-hero-intro">
    <div class="hero-overlay"></div>
    <div class="container hero-grid">
        <div class="hero-content">
            <p class="hero-kicker">Compassion in Action</p>
            <h1><?= htmlspecialchars($foundationName) ?></h1>
            <p class="hero-subtitle">Serving Humanity Through<br>Education • Welfare • Media</p>
            <p class="hero-description">
                Building a brighter future through Islamic values, education, community development and humanitarian services.
            </p>
            <div class="hero-actions">
                <a href="#about" class="btn btn-primary">Explore Our Mission</a>
                <a href="#contact" class="btn btn-secondary">Donate Now</a>
            </div>
        </div>

        <div class="hero-visual" aria-hidden="true">
            <div class="orbital-ring ring-one"></div>
            <div class="orbital-ring ring-two"></div>
            <div class="orbital-ring ring-three"></div>
            <div class="shape shape-one"></div>
            <div class="shape shape-two"></div>
            <div class="shape shape-three"></div>
            <div class="glow-core"></div>
            <span class="particle particle-one"></span>
            <span class="particle particle-two"></span>
            <span class="particle particle-three"></span>
            <span class="particle particle-four"></span>
        </div>
    </div>
</section>

<section id="about" class="about-section">
    <div class="about-bg-overlay" aria-hidden="true"></div>
    <div class="about-glow-core" aria-hidden="true"></div>
    <div class="container">
        <!-- Main Intro Grid (Two Column Layout) -->
        <div class="about-intro-grid">
            <!-- Left Side: Content -->
            <div class="about-content reveal">
                <span class="about-badge">ABOUT US</span>
                <div class="about-gold-divider"></div>
                <h2 class="about-heading">Serving Humanity with<br><span>Faith, Knowledge &amp; Compassion</span></h2>
                <div class="about-paragraphs">
                    <p class="about-intro">
                        AL-FAJR FOUNDATION works in education, welfare, Islamic media, and community development to uplift families and strengthen communities with dignity and purpose.
                    </p>
                    <p class="about-intro-last">
                        Guided by Islamic values and a long-term vision for social impact, we build programs that inspire hope, expand opportunity, and deliver practical support where it is needed most.
                    </p>
                </div>
            </div>
            
            <!-- Right Side: Real Image Container -->
            <div class="about-visual reveal">
                <div class="about-image-container">
                    <img src="assets/images/hero/hero-classroom.webp" alt="Students studying inside an Al Fajr Foundation classroom" class="about-image">
                </div>
            </div>
        </div>

        <!-- 4 Premium feature cards in a grid -->
        <div class="about-cards-grid reveal">
            <article class="about-card-premium">
                <div class="card-icon-wrapper">
                    <i class="fa-solid fa-hand-holding-heart" aria-hidden="true"></i>
                </div>
                <div class="card-body">
                    <h3>Mission</h3>
                    <p>To serve humanity through compassion, education, and sustainable community support.</p>
                </div>
            </article>
            
            <article class="about-card-premium">
                <div class="card-icon-wrapper">
                    <i class="fa-solid fa-eye" aria-hidden="true"></i>
                </div>
                <div class="card-body">
                    <h3>Vision</h3>
                    <p>To create a more informed, compassionate, and empowered society rooted in faith and service.</p>
                </div>
            </article>
            
            <article class="about-card-premium">
                <div class="card-icon-wrapper">
                    <i class="fa-solid fa-hands-holding" aria-hidden="true"></i>
                </div>
                <div class="card-body">
                    <h3>Core Values</h3>
                    <p>Integrity, service, unity, dignity, and excellence govern every initiative we support.</p>
                </div>
            </article>
            
            <article class="about-card-premium">
                <div class="card-icon-wrapper">
                    <i class="fa-solid fa-handshake-angle" aria-hidden="true"></i>
                </div>
                <div class="card-body">
                    <h3>Our Promise</h3>
                    <p>Transparency, integrity, community focus, and achieving long-term sustainable impact.</p>
                </div>
            </article>
        </div>

        <!-- Premium Statistics strip -->
        <div class="about-stats-container reveal">
            <div class="about-stats">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fa-solid fa-calendar-days" aria-hidden="true"></i>
                    </div>
                    <strong data-count="<?= htmlspecialchars((string)$aboutEstYear) ?>">0</strong>
                    <span>Established</span>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fa-solid fa-school" aria-hidden="true"></i>
                    </div>
                    <strong data-count="<?= $aboutInstCount ?>">0</strong>
                    <span>Institutions</span>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fa-solid fa-hands-holding-child" aria-hidden="true"></i>
                    </div>
                    <strong data-count="<?= $aboutProjCount ?>">0</strong>
                    <span>Projects</span>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fa-solid fa-users" aria-hidden="true"></i>
                    </div>
                    <strong data-count="1000">0</strong>
                    <span>Beneficiaries</span>
                </div>
            </div>
        </div>
    </div>
</section>
