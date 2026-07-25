<?php
$gallery = getMedia();
?>

<!-- =========================================
 MEDIA SECTION
========================================== -->

<section class="media-section" id="media">

    <div class="media-light one"></div>

    <div class="media-light two"></div>

    <div class="container">

        <div class="section-heading">

            <span class="section-subtitle">

                OUR GALLERY

            </span>

            <h2>

                Moments

                <span>That Inspire</span>

            </h2>

            <div class="heading-divider"></div>

            <p>

                Every picture reflects a story of hope,
                compassion,
                education,
                and community service.

            </p>

        </div>

        <div class="gallery-grid">

<?php if(!empty($gallery)): ?>

<?php foreach($gallery as $item): ?>

<article class="gallery-card">

    <div class="gallery-image">

        <img
            src="<?php echo imageUrl('media', $item['image']); ?>"
            alt="<?php echo htmlspecialchars($item['title']); ?>">

        <div class="gallery-overlay"></div>

        <div class="gallery-category">

            <?php echo htmlspecialchars($item['media_type'] ?? 'media'); ?>

        </div>

    </div>

    <div class="gallery-content">

        <h3>

            <?php echo htmlspecialchars($item['title'] ?? ''); ?>

        </h3>
                <div class="gallery-footer">

            <a
                href="<?php echo imageUrl('media', $item['image']); ?>"
                class="gallery-view"
                data-gallery>

                View Image

                <i class="fa-solid fa-up-right-and-down-left-from-center"></i>

            </a>

        </div>

    </div>

</article>

<?php endforeach; ?>

<?php else: ?>

<!-- =========================================
 EMPTY STATE
========================================== -->

<article class="empty-placeholder-card reveal">

    <div class="placeholder-icon">

        <i class="fa-solid fa-camera-retro"></i>

    </div>

    <h3>

        Gallery Coming Soon

    </h3>

    <p>

        Photos and videos published from the
        Admin Panel will automatically appear here.

    </p>

</article>

<?php endif; ?>

        </div>

        <!-- =========================================
             CTA
        ========================================== -->

        <div class="gallery-cta">

            <div class="gallery-cta-content">

                <span>

                    OUR JOURNEY

                </span>

                <h3>

                    Every Picture Tells A Story

                </h3>

                <p>

                    Explore memorable moments from
                    educational,
                    humanitarian,
                    welfare,
                    and community development activities
                    carried out by Al Fajr Foundation.

                </p>

            </div>

            <div class="gallery-cta-buttons">

                <a
                    href="index.php#media"
                    class="btn-primary">

                    View Complete Gallery

                </a>

                <a
                    href="#contact"
                    class="btn-secondary">

                    Become Part of Our Journey

                </a>

            </div>

        </div>

    </div>

</section>