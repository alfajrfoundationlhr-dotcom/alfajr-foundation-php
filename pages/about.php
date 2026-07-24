<?php
$aboutInstCount = count(getInstitutions());
$aboutProjCount = count(getProjects());
$aboutEstYear = !empty($foundationRegistrationDate) ? date('Y', strtotime($foundationRegistrationDate)) : '2026';
?>
<section class="hero-section">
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
                <a href="#mission" class="btn btn-primary">Explore Our Mission</a>
                <a href="#donate" class="btn btn-secondary">Donate Now</a>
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
    <div class="hero-scroll"><span></span>Scroll</div>
</section>

<section id="about" class="about-section">
    <div class="about-divider" aria-hidden="true"></div>
    <div class="container about-grid">
        <div class="about-visual reveal">
            <div class="about-illustration" aria-hidden="true">
                <div class="illustration-grid"></div>
                <div class="gold-orb"></div>
                <div class="gold-ring ring-one"></div>
                <div class="gold-ring ring-two"></div>
                <div class="gold-ring ring-three"></div>
                <div class="islamic-arch"></div>
                <div class="line line-a"></div>
                <div class="line line-b"></div>
                <div class="line line-c"></div>
                <div class="glass-card glass-card-top">Faith</div>
                <div class="glass-card glass-card-middle">Knowledge</div>
                <div class="glass-card glass-card-bottom">Service</div>
                <div class="glass-card glass-card-side">Compassion</div>
                <div class="dot dot-one"></div>
                <div class="dot dot-two"></div>
                <div class="dot dot-three"></div>
                <div class="dot dot-four"></div>
            </div>
        </div>

        <div class="about-content reveal">
            <p class="about-badge">ABOUT US</p>
            <h2>Serving Humanity with Faith, Knowledge &amp; Compassion</h2>
            <p class="about-intro">
                AL-FAJR FOUNDATION works in education, welfare, Islamic media, and community development to uplift families and strengthen communities with dignity and purpose.
            </p>
            <p class="about-intro about-intro-last">
                Guided by Islamic values and a long-term vision for social impact, we build programs that inspire hope, expand opportunity, and deliver practical support where it is needed most.
            </p>

            <div class="about-cards">
                <article class="about-card reveal">
                    <div class="card-icon">✦</div>
                    <div>
                        <h3>Mission</h3>
                        <p>To serve humanity through compassion, education, and sustainable community support.</p>
                    </div>
                </article>
                <article class="about-card reveal">
                    <div class="card-icon">✧</div>
                    <div>
                        <h3>Vision</h3>
                        <p>To create a more informed, compassionate, and empowered society rooted in faith and service.</p>
                    </div>
                </article>
                <article class="about-card reveal">
                    <div class="card-icon">✶</div>
                    <div>
                        <h3>Core Values</h3>
                        <p>Integrity, dignity, service, unity, and excellence govern every initiative we support.</p>
                    </div>
                </article>
            </div>

            <div class="about-stats">
                <div class="stat-card reveal">
                    <strong data-count="<?= htmlspecialchars((string)$aboutEstYear) ?>">0</strong>
                    <span>Established</span>
                </div>
                <div class="stat-card reveal">
                    <strong data-count="<?= $aboutInstCount ?>">0</strong>
                    <span>Institutions</span>
                </div>
                <div class="stat-card reveal">
                    <strong data-count="<?= $aboutProjCount ?>">0</strong>
                    <span>Projects</span>
                </div>
                <div class="stat-card reveal">
                    <strong data-count="1000">0</strong>
                    <span>Beneficiaries</span>
                </div>
            </div>
        </div>
    </div>
</section>
