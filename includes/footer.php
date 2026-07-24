<?php
require_once __DIR__ . '/settings.php';
?>

<footer class="footer">

    <div class="footer-light one"></div>
    <div class="footer-light two"></div>

    <div class="container">

        <div class="footer-grid">

            <!-- =========================
                 FOUNDATION
            ========================== -->

            <div class="footer-column">

                <div class="footer-logo">

                    <img
                        src="<?= htmlspecialchars($siteLogo); ?>"
                        alt="<?= htmlspecialchars($foundationName); ?>">

                    <div>

                        <h3><?= htmlspecialchars($foundationName); ?></h3>

                        <p><?= htmlspecialchars($foundationTagline); ?></p>

                    </div>

                </div>

                <p class="footer-about">

                    <?= htmlspecialchars($siteDescription); ?>

                </p>

            </div>

            <!-- =========================
                 QUICK LINKS
            ========================== -->

            <div class="footer-column">

                <h4>Quick Links</h4>

                <ul>

                    <li><a href="index.php#home">Home</a></li>

                    <li><a href="index.php#about">About</a></li>

                    <li><a href="index.php#institutions">Institutions</a></li>

                    <li><a href="index.php#projects">Projects</a></li>

                    <li><a href="index.php#media">Media</a></li>

                    <li><a href="news.php">News</a></li>

                    <li><a href="index.php#contact">Contact</a></li>

                </ul>

            </div>

            <!-- =========================
                 CONTACT
            ========================== -->

            <div class="footer-column">

                <h4>Contact</h4>

                <ul class="footer-contact">

                    <li>

                        <i class="fa-solid fa-location-dot"></i>

                        <span><?= htmlspecialchars($foundationAddress); ?></span>

                    </li>

                    <li>

                        <i class="fa-solid fa-phone"></i>

                        <a href="tel:<?= htmlspecialchars($foundationPhone); ?>">

                            <?= htmlspecialchars($foundationPhone); ?>

                        </a>

                    </li>

                    <li>

                        <i class="fa-solid fa-envelope"></i>

                        <a href="mailto:<?= htmlspecialchars($foundationEmail); ?>">

                            <?= htmlspecialchars($foundationEmail); ?>

                        </a>

                    </li>

                </ul>

            </div>

            <!-- =========================
                 SOCIAL
            ========================== -->

            <div class="footer-column">

                <h4>Follow Us</h4>

                <div class="footer-social">

                    <?php if (!empty($facebook)) : ?>
                        <a href="<?= htmlspecialchars($facebook); ?>" target="_blank">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                    <?php endif; ?>

                    <?php if (!empty($instagram)) : ?>
                        <a href="<?= htmlspecialchars($instagram); ?>" target="_blank">
                            <i class="fab fa-instagram"></i>
                        </a>
                    <?php endif; ?>

                    <?php if (!empty($youtube)) : ?>
                        <a href="<?= htmlspecialchars($youtube); ?>" target="_blank">
                            <i class="fab fa-youtube"></i>
                        </a>
                    <?php endif; ?>

                    <?php if (!empty($twitter)) : ?>
                        <a href="<?= htmlspecialchars($twitter); ?>" target="_blank">
                            <i class="fab fa-x-twitter"></i>
                        </a>
                    <?php endif; ?>

                </div>

                <a href="index.php#contact" class="footer-donate">

                    Donate Now

                </a>

            </div>

        </div>

        <!-- =========================
             COPYRIGHT
        ========================== -->

        <div class="footer-bottom">

            <p>

                © <?= date('Y'); ?>

                <?= htmlspecialchars($foundationName); ?>

                All Rights Reserved.

            </p>

            <p>

                Designed & Developed by

                <?= htmlspecialchars($foundationName); ?>

            </p>

        </div>

    </div>

</footer>

<button class="scroll-top" id="scrollTop">

    <i class="fa-solid fa-arrow-up"></i>

</button>

</body>
</html>