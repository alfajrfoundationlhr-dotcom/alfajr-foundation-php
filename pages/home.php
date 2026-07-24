<!-- ==========================================================
     HOME HERO
     AL FAJR FOUNDATION
=========================================================== -->

<section class="home-hero" id="home" aria-labelledby="hero-title">
<div class="hero-light one"></div>

<div class="hero-light two"></div>

<div class="hero-light three"></div>
    <!-- Decorative Background -->
    <div class="hero-background"></div>
    <div class="hero-overlay"></div>

    <div class="hero-container">

        <div class="hero-grid">

            <!-- ==================================================
                 LEFT COLUMN
            =================================================== -->

            <div class="hero-content">

                <!-- Foundation Badge -->

                <div class="hero-badge">

                    <div class="hero-logo">

                        <img
                            src="<?php echo htmlspecialchars($siteLogo); ?>"
                            alt="<?php echo htmlspecialchars($foundationName); ?> Logo"
                            class="hero-logo-image">

                    </div>

                    <div class="hero-brand">

                        <span class="hero-brand-line"></span>

                        <span class="hero-brand-name">

                            <?php echo htmlspecialchars($foundationName); ?>

                        </span>

                    </div>

                </div>

                <!-- Arabic Hadith -->

                <blockquote class="hero-hadith" lang="ar">

                    خَيْرُ النَّاسِ أَنْفَعُهُمْ لِلنَّاسِ

                </blockquote>

                <!-- Urdu -->

                <p class="hero-urdu" lang="ur">

                    بہترین انسان وہ ہے جو لوگوں کے لیے سب سے زیادہ نفع بخش ہو۔

                </p>

                <!-- Heading -->

                <h1 id="hero-title">

                    Building
                    <span>Faith</span>,

                    <span>Education</span>

                    & Hope.

                </h1>

                <!-- Description -->

                <p class="hero-description">

                    Al Fajr Foundation is committed to nurturing Islamic
                    values, empowering education, supporting communities,
                    and creating sustainable welfare initiatives that
                    transform lives for generations.

                </p>

                <!-- Buttons -->

                <div class="hero-actions">

                    <a href="#contact" class="btn-primary">

                        Support Our Mission

                    </a>

                    <a href="#projects" class="btn-secondary">

                        Explore Projects

                    </a>

                    <a href="#media" class="btn-outline">

                        Watch Our Journey

                    </a>

                </div>
                                <!-- ==========================================
                     FOUNDATION STATISTICS
                =========================================== -->

                <div class="hero-stats">

                    <div class="stat-card">

                        <span class="stat-number">

                            <?= count(getInstitutions()) ?>+

                        </span>

                        <span class="stat-label">

                            Institutions

                        </span>

                    </div>

                    <div class="stat-card">

                        <span class="stat-number">

                            10,000+

                        </span>

                        <span class="stat-label">

                            Students

                        </span>

                    </div>

                    <div class="stat-card">

                        <span class="stat-number">

                            <?= count(getProjects()) ?>+

                        </span>

                        <span class="stat-label">

                            Welfare Projects

                        </span>

                    </div>

                </div>

            </div>

            <!-- ==========================================
                 RIGHT COLUMN
            =========================================== -->

            <div class="hero-visual">

                <div class="hero-image-card">

                    <img
                        src="assets/images/hero/hero-classroom.webp"
                        alt="Students studying at Al Fajr Foundation"
                        class="hero-image-asset">

                    <!-- Floating Card 1 -->

                    <div class="floating-card card-top">

                        <span class="card-icon">

                            📚

                        </span>

                        <div>

                            <strong>

                                Quality Education

                            </strong>

                            <small>

                                Building Future Leaders

                            </small>

                        </div>

                    </div>

                    <!-- Floating Card 2 -->

                    <div class="floating-card card-bottom">

                        <span class="card-icon">

                            🤲

                        </span>

                        <div>

                            <strong>

                                Community Welfare

                            </strong>

                            <small>

                                Serving Humanity

                            </small>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        <!-- ==========================================
             SCROLL INDICATOR
        =========================================== -->

        <a href="#about" class="scroll-indicator" aria-label="Scroll Down">

            <span class="scroll-text">

                Scroll Down

            </span>

            <span class="scroll-arrow">

                ↓

            </span>

        </a>

    </div>

</section>