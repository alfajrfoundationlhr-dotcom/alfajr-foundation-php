<!-- ==========================================================
     INSTITUTIONS SECTION
========================================================== -->

<section class="institutions-section" id="institutions">

    <div class="institutions-bg"></div>

    <div class="container">

        <!-- Section Header -->

        <div class="section-heading">

            <span class="section-subtitle">

                OUR INSTITUTIONS

            </span>

            <h2>

                Building the Future

                <span>Through Education</span>

            </h2>

            <div class="heading-divider"></div>

            <p>

                Al Fajr Foundation manages a growing network of educational
                institutions dedicated to Islamic values, academic excellence,
                and character development.

            </p>

        </div>

        <!-- Institutions Grid -->

        <div class="institutions-grid">

            <?php
            $institutions = getInstitutions();
            if (!empty($institutions)) :
                foreach ($institutions as $item) :
            ?>
                    <article class="institution-card">
                        <div class="institution-icon">
                            <i class="fa-solid <?php 
                                $cat = strtolower($item['category'] ?? '');
                                if (strpos($cat, 'school') !== false) {
                                    echo 'fa-school';
                                } elseif (strpos($cat, 'academy') !== false) {
                                    echo 'fa-book-open';
                                } elseif (strpos($cat, 'hifz') !== false || strpos($cat, 'institute') !== false) {
                                    echo 'fa-mosque';
                                } else {
                                    echo 'fa-graduation-cap';
                                }
                            ?>"></i>
                        </div>
                        <h3>
                            <?= htmlspecialchars($item['name'] ?? $item['title']); ?>
                        </h3>
                        <p>
                            <?= htmlspecialchars($item['short_description'] ?? ''); ?>
                        </p>
                        <a href="institution.php?id=<?= (int)$item['id']; ?>">
                            Learn More
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </article>
                <?php 
                endforeach;
            else :
                ?>
                <article class="empty-placeholder-card reveal">
                    <div class="placeholder-icon">
                        <i class="fa-solid fa-school"></i>
                    </div>
                    <h3>Institutions Coming Soon</h3>
                    <p>Educational institutions will appear here after being published from the Admin Panel.</p>
                </article>
            <?php endif; ?>

        </div>

    </div>

</section>