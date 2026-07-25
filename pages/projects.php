<?php
$projects = getProjects();
?>

<!-- ==========================================================
     PROJECTS SECTION
========================================================== -->

<section class="projects-section" id="projects">

    <div class="projects-light one"></div>

    <div class="projects-light two"></div>

    <div class="container">

        <!-- ==========================
             SECTION HEADER
        =========================== -->

        <div class="section-heading">

            <span class="section-subtitle">

                OUR PROJECTS

            </span>

            <h2>

                Creating

                <span>Lasting Impact</span>

            </h2>

            <div class="heading-divider"></div>

            <p>

                Every project reflects our commitment to education,
                humanitarian relief,
                sustainable development,
                and serving humanity with sincerity.

            </p>

        </div>

        <!-- ==========================
             PROJECT GRID
        =========================== -->

        <div class="projects-grid">

<?php if(!empty($projects)): ?>

<?php foreach($projects as $project): ?>

<article class="project-card">

    <div class="project-shine"></div>

    <div class="project-image">

        <?php if(!empty($project['image'])): ?>

        <img
            src="<?php echo imageUrl('projects', $project['image']); ?>"
            alt="<?php echo htmlspecialchars($project['title']); ?>">

        <?php else: ?>

        <img
            src="assets/images/projects/default-project.webp"
            alt="Project">

        <?php endif; ?>

        <div class="project-overlay"></div>

        <div class="project-category">

            <?php echo htmlspecialchars($project['title']); ?>

        </div>

    </div>

    <div class="project-content">

        <h3>

            <?php echo htmlspecialchars($project['title']); ?>

        </h3>

        <p>

            <?php echo nl2br(htmlspecialchars($project['short_description'])); ?>

        </p>
                <!-- ==========================
             PROGRESS BAR
        =========================== -->

        <?php

        $progress = 100;

        ?>

        <div class="project-progress">

            <div class="progress-top">

                <span>

                    Progress

                </span>

                <strong>

                    <?php echo $progress; ?>%

                </strong>

            </div>

            <div class="progress-track">

                <div
                    class="progress-fill"
                    style="width:<?php echo $progress; ?>%;">

                </div>

            </div>

        </div>

        <!-- ==========================
             STATUS
        =========================== -->

        <div class="project-meta">

            <span class="project-status">

                <?php echo ucfirst(htmlspecialchars($project['status'])); ?>

            </span>

        </div>

        <!-- ==========================
             BUTTON
        =========================== -->

        <div class="project-footer">

            <a
                href="project.php?id=<?php echo $project['id']; ?>"
                class="project-link">

                Learn More

                <i class="fa-solid fa-arrow-right"></i>

            </a>

        </div>

    </div>

</article>

<?php endforeach; ?>

<?php else: ?>

<!-- ==========================
     EMPTY STATE
=========================== -->

<article class="empty-placeholder-card reveal">

    <div class="placeholder-icon">

        <i class="fa-solid fa-hand-holding-heart"></i>

    </div>

    <h3>

        Projects Coming Soon

    </h3>

    <p>

        New welfare, education and humanitarian
        projects will appear here after being
        published from the Admin Panel.

    </p>

</article>

<?php endif; ?>
        </div>

        <!-- ==========================================
             PROJECTS CTA
        =========================================== -->

        <div class="projects-cta">

            <div class="projects-cta-content">

                <span class="projects-cta-subtitle">

                    MAKE A DIFFERENCE

                </span>

                <h3>

                    Together We Can Change More Lives

                </h3>

                <p>

                    Every contribution supports education,
                    humanitarian relief,
                    healthcare,
                    clean water,
                    and sustainable community development.

                </p>

            </div>

            <div class="projects-cta-actions">

                <a href="#donate" class="btn-primary">

                    Support Our Mission

                </a>

                <a href="projects-list.php" class="btn-secondary">

                    View All Projects

                </a>

            </div>

        </div>

    </div>

</section>
