

<!-- ===================================================
 CONTACT SECTION
=================================================== -->

<section class="contact-section" id="contact">

    <div class="contact-light one"></div>

    <div class="contact-light two"></div>

    <div class="container">

        <!-- ===========================
             SECTION HEADING
        ============================ -->

        <div class="section-heading">

            <span class="section-subtitle">

                CONTACT US

            </span>

            <h2>

                Let's Build

                <span>Hope Together</span>

            </h2>

            <div class="heading-divider"></div>

            <p>

                We'd love to hear from you.
                Reach us for donations,
                partnerships,
                volunteering,
                or any questions.

            </p>

        </div>

        <!-- ===========================
             CONTACT GRID
        ============================ -->

        <div class="contact-grid">

            <!-- LEFT -->

            <div class="contact-info">

                <div class="contact-card">

                    <div class="contact-icon">

                        <i class="fa-solid fa-location-dot"></i>

                    </div>

                    <div>

                        <h3>

                            Address

                        </h3>

                        <p>

                            <?php

                            echo htmlspecialchars(
                                $foundationAddress
                                ?: 'Address Coming Soon'
                            );

                            ?>

                        </p>

                    </div>

                </div>

                <div class="contact-card">

                    <div class="contact-icon">

                        <i class="fa-solid fa-phone"></i>

                    </div>

                    <div>

                        <h3>

                            Phone

                        </h3>

                        <p>

                            <?php

                            echo htmlspecialchars(
                                $foundationPhone
                                ?: '+92 XXX XXXXXXX'
                            );

                            ?>

                        </p>

                    </div>

                </div>

                <div class="contact-card">

                    <div class="contact-icon">

                        <i class="fa-solid fa-envelope"></i>

                    </div>

                    <div>

                        <h3>

                            Email

                        </h3>

                        <p>

                            <?php

                            echo htmlspecialchars(
                                $foundationEmail
                                ?: 'info@example.com'
                            );

                            ?>

                        </p>

                    </div>

                </div>
                                <!-- ===========================
                     SOCIAL LINKS
                ============================ -->

                <div class="contact-social">

                    <?php if (!empty($facebook)) : ?>
                        <a href="<?php echo htmlspecialchars($facebook); ?>" target="_blank">
                            <i class="fa-brands fa-facebook-f"></i>
                        </a>
                    <?php endif; ?>

                    <?php if (!empty($instagram)) : ?>
                        <a href="<?php echo htmlspecialchars($instagram); ?>" target="_blank">
                            <i class="fa-brands fa-instagram"></i>
                        </a>
                    <?php endif; ?>

                    <?php if (!empty($youtube)) : ?>
                        <a href="<?php echo htmlspecialchars($youtube); ?>" target="_blank">
                            <i class="fa-brands fa-youtube"></i>
                        </a>
                    <?php endif; ?>

                    <?php if (!empty($twitter)) : ?>
                        <a href="<?php echo htmlspecialchars($twitter); ?>" target="_blank">
                            <i class="fa-brands fa-x-twitter"></i>
                        </a>
                    <?php endif; ?>

                </div>

            </div>

            <!-- RIGHT -->

            <div class="contact-form-wrapper">

                <form
                    class="contact-form"
                    action="contact-submit.php"
                    method="post">

                    <div class="form-group">

                        <label>

                            Full Name

                        </label>

                        <input
                            type="text"
                            name="name"
                            required>

                    </div>

                    <div class="form-group">

                        <label>

                            Email Address

                        </label>

                        <input
                            type="email"
                            name="email"
                            required>

                    </div>

                    <div class="form-group">

                        <label>

                            Subject

                        </label>

                        <input
                            type="text"
                            name="subject"
                            required>

                    </div>

                    <div class="form-group">

                        <label>

                            Message

                        </label>

                        <textarea
                            name="message"
                            rows="6"
                            required></textarea>

                    </div>

                    <div class="contact-buttons">

                        <button
                            type="submit"
                            class="btn-primary">

                            Send Message

                        </button>

                        <?php if (!empty($foundationWhatsapp)) : ?>
                            <a
                                class="btn-secondary"
                                target="_blank"
                                href="https://wa.me/<?php echo preg_replace('/[^0-9]/','',$foundationWhatsapp); ?>">

                                WhatsApp

                            </a>
                        <?php elseif (!empty($foundationPhone)) : ?>
                            <a
                                class="btn-secondary"
                                target="_blank"
                                href="https://wa.me/<?php echo preg_replace('/[^0-9]/','',$foundationPhone); ?>">

                                WhatsApp

                            </a>
                        <?php endif; ?>

                    </div>

                </form>

            </div>

        </div>

        <!-- ===========================
             GOOGLE MAP
        ============================ -->

        <div class="contact-map">

            <?php

            if(!empty($googleMapUrl)){

                echo $googleMapUrl;

            }else{

                ?>

                <div class="map-placeholder">

                    Google Map will appear here after
                    adding the Embed Code from the
                    Admin Panel.

                </div>

                <?php

            }

            ?>

        </div>

    </div>

</section>
