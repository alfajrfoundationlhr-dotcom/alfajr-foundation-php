<?php
$donations = getDonations();
?>

<section id="donation" class="donation-section">
    <div class="container">
        <div class="donation-intro reveal">
            <span class="about-badge donation-badge">SUPPORT OUR MISSION</span>
            <h2>Together We Can Build a Better Future</h2>
            <p>
                Your generous contribution helps us provide education, humanitarian relief, mosque development, scholarships, publications, and community welfare.
            </p>
        </div>

        <div class="donation-grid">
            <?php
            $icons = ['✦', '✧', '✶', '✺'];
            if (!empty($donations)) :
                $i = 0;
                foreach ($donations as $item) :
                    $icon = $icons[$i % count($icons)];
                    $i++;
            ?>
                    <article class="donation-card reveal">
                        <div class="donation-icon" aria-hidden="true"><?= htmlspecialchars($icon); ?></div>
                        <span class="donation-chip"><?= htmlspecialchars(!empty($item['bank_name']) ? $item['bank_name'] : 'Direct Transfer'); ?></span>
                        <h3><?= htmlspecialchars($item['title']); ?></h3>
                        <p><?= htmlspecialchars($item['short_description'] ?: ($item['description'] ?? '')); ?></p>

                        <div class="donation-progress">
                            <div style="font-size: 0.85rem; color: var(--text-muted); line-height: 1.6; margin-top: 10px;">
                                <?php if (!empty($item['account_title'])): ?>
                                    <strong>Account Title:</strong> <?= htmlspecialchars($item['account_title']); ?><br>
                                <?php endif; ?>
                                <?php if (!empty($item['account_number'])): ?>
                                    <strong>Account No:</strong> <?= htmlspecialchars($item['account_number']); ?><br>
                                <?php endif; ?>
                                <?php if (!empty($item['iban'])): ?>
                                    <strong>IBAN:</strong> <?= htmlspecialchars($item['iban']); ?>
                                <?php endif; ?>
                            </div>
                        </div>

                        <a href="#contact" class="donation-link">Donate Now</a>
                    </article>
                <?php
                endforeach;
            else :
                // Fallback to original mock cards
                $mock_items = [
                    [
                        'category' => 'General Donation',
                        'title' => 'General Donation',
                        'description' => 'Support the foundation’s everyday programs through flexible giving that sustains education, welfare and outreach.',
                        'raised' => '$84,000',
                        'goal' => '$120,000',
                        'progress' => 70,
                        'icon' => '✦'
                    ],
                    [
                        'category' => 'Mosque Construction',
                        'title' => 'Mosque Construction',
                        'description' => 'Help build and restore mosques that serve as centers of worship, learning and community connection.',
                        'raised' => '$61,500',
                        'goal' => '$90,000',
                        'progress' => 68,
                        'icon' => '✧'
                    ],
                    [
                        'category' => 'Student Sponsorship',
                        'title' => 'Student Sponsorship',
                        'description' => 'Sponsor a student’s educational journey and open the door to lasting academic and personal growth.',
                        'raised' => '$72,400',
                        'goal' => '$100,000',
                        'progress' => 72,
                        'icon' => '✶'
                    ],
                    [
                        'category' => 'Emergency Relief',
                        'title' => 'Emergency Relief',
                        'description' => 'Provide urgent support for food, shelter, medicine and emergency assistance during crises.',
                        'raised' => '$58,900',
                        'goal' => '$80,000',
                        'progress' => 74,
                        'icon' => '✺'
                    ]
                ];
                foreach ($mock_items as $item) :
                ?>
                    <article class="donation-card reveal">
                        <div class="donation-icon" aria-hidden="true"><?php echo htmlspecialchars($item['icon']); ?></div>
                        <span class="donation-chip"><?php echo htmlspecialchars($item['category']); ?></span>
                        <h3><?php echo htmlspecialchars($item['title']); ?></h3>
                        <p><?php echo htmlspecialchars($item['description']); ?></p>

                        <div class="donation-progress">
                            <div class="donation-bar">
                                <span style="width: <?php echo (int) $item['progress']; ?>%"></span>
                            </div>
                            <div class="donation-meta">
                                <span>Raised <?php echo htmlspecialchars($item['raised']); ?></span>
                                <span>Goal <?php echo htmlspecialchars($item['goal']); ?></span>
                            </div>
                        </div>

                        <a href="#contact" class="donation-link">Donate Now</a>
                    </article>
            <?php
                endforeach;
            endif;
            ?>
        </div>

        <div class="donation-banner reveal">
            <div>
                <span class="donation-banner-badge">Sadaqah Jariyah</span>
                <h3>Become a Sadaqah Jariyah Partner</h3>
                <p>
                    Support Al-Fajr Foundation in building educational institutions, Islamic media, and welfare projects that continue benefiting generations.
                </p>
            </div>
            <div class="donation-banner-actions">
                <a href="#donate" class="donation-link donation-link-banner">Donate Now</a>
                <a href="#contact" class="donation-link donation-link-outline">Contact Us</a>
            </div>
        </div>
    </div>
</section>
