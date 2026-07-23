<?php
$contact_info = [
    [
        'label' => 'Office Address',
        'value' => 'AL-FAJR FOUNDATION, 123 Islamic Avenue, City Center, Lagos',
        'icon' => '⌂'
    ],
    [
        'label' => 'Phone',
        'value' => '+234 800 000 0000',
        'icon' => '☎'
    ],
    [
        'label' => 'WhatsApp',
        'value' => '+234 800 000 0000',
        'icon' => '✆'
    ],
    [
        'label' => 'Email',
        'value' => 'info@alfajrfoundation.org',
        'icon' => '✉'
    ],
    [
        'label' => 'Office Hours',
        'value' => 'Mon - Fri: 9:00 AM - 5:00 PM',
        'icon' => '⏰'
    ]
];

$social_links = [
    ['name' => 'Facebook', 'url' => '#', 'icon' => 'f'],
    ['name' => 'X', 'url' => '#', 'icon' => 'x'],
    ['name' => 'YouTube', 'url' => '#', 'icon' => '▶']
];
?>

<section id="contact" class="contact-section">
    <div class="container">
        <div class="contact-intro reveal">
            <span class="about-badge contact-badge">GET IN TOUCH</span>
            <h2>We'd Love to Hear From You</h2>
            <p>
                Contact AL-FAJR FOUNDATION for education, welfare projects, partnerships, donations, or general inquiries.
            </p>
        </div>

        <div class="contact-grid">
            <div class="contact-card contact-info reveal">
                <h3>Contact Information</h3>
                <div class="contact-list">
                    <?php foreach ($contact_info as $item): ?>
                        <div class="contact-item">
                            <div class="contact-icon" aria-hidden="true"><?php echo htmlspecialchars($item['icon']); ?></div>
                            <div>
                                <strong><?php echo htmlspecialchars($item['label']); ?></strong>
                                <p><?php echo htmlspecialchars($item['value']); ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="social-links">
                    <?php foreach ($social_links as $link): ?>
                        <a href="<?php echo htmlspecialchars($link['url']); ?>" aria-label="<?php echo htmlspecialchars($link['name']); ?>">
                            <?php echo htmlspecialchars($link['icon']); ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="contact-card contact-form reveal">
                <h3>Send a Message</h3>
                <form method="post" action="contact-submit.php">
                    <div class="form-row">
                        <label>
                            <span>Full Name</span>
                            <input type="text" name="name" placeholder="Your full name" />
                        </label>
                        <label>
                            <span>Email</span>
                            <input type="email" name="email" placeholder="your@email.com" />
                        </label>
                    </div>

                    <div class="form-row">
                        <label>
                            <span>Phone</span>
                            <input type="tel" name="phone" placeholder="Your phone number" />
                        </label>
                        <label>
                            <span>Subject</span>
                            <input type="text" name="subject" placeholder="How can we help?" />
                        </label>
                    </div>

                    <label>
                        <span>Message</span>
                        <textarea name="message" rows="5" placeholder="Write your message here..."></textarea>
                    </label>

                    <button type="submit" class="contact-submit">Send Message</button>
                </form>
            </div>
        </div>

        <div class="map-placeholder reveal">
            <div class="map-overlay"></div>
            <div class="map-content">
                <span class="contact-badge">MAP</span>
                <h3>Google Map Placeholder</h3>
                <p>Future dynamic embed for office location and directions.</p>
            </div>
        </div>
    </div>
</section>
