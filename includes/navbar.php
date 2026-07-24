<?php
require_once __DIR__ . '/settings.php';
?>

<header class="site-header" id="siteHeader">

    <div class="container">

        <div class="header-inner">

            <!-- ==========================
                 LOGO
            =========================== -->

            <a href="index.php" class="brand">

                <div class="brand-mark">

                    <img
                        src="<?= htmlspecialchars($siteLogo); ?>"
                        alt="<?= htmlspecialchars($foundationName); ?> Logo">

                </div>

                <div class="brand-text">

                    <strong>

                        <?= htmlspecialchars($foundationName); ?>

                    </strong>

                    <small>

                        <?= htmlspecialchars($foundationTagline); ?>

                    </small>

                </div>

            </a>

            <!-- ==========================
                 MENU & DONATE BUTTON
            =========================== -->

            <nav class="site-nav">

                <ul class="nav-links">

                    <li>

                        <a href="index.php#home">

                            Home

                        </a>

                    </li>

                    <li>

                        <a href="index.php#about">

                            About

                        </a>

                    </li>

                    <li>

                        <a href="index.php#institutions">

                            Institutions

                        </a>

                    </li>

                    <li>

                        <a href="index.php#projects">

                            Projects

                        </a>

                    </li>

                    <li>

                        <a href="index.php#media">

                            Media

                        </a>

                    </li>

                    <li>

                        <a href="index.php#contact">

                            Contact

                        </a>

                    </li>

                </ul>

                <a
                    href="index.php#contact"
                    class="nav-donate">

                    Donate Now

                </a>

            </nav>

            <!-- ==========================
                 MOBILE TOGGLE
            =========================== -->

            <button
                class="menu-toggle"
                id="navbarToggle"
                aria-label="Toggle Navigation">

                <span></span>

                <span></span>

                <span></span>

            </button>

        </div>

    </div>

</header>