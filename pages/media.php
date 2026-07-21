<?php
$media_items = [
    [
        'category' => 'Events',
        'title' => 'Community Events',
        'description' => 'Capturing meaningful gatherings, outreach programs and inspiring moments from the field.',
        'image_url' => '',
        'image_class' => 'media-events'
    ],
    [
        'category' => 'Seminars',
        'title' => 'Knowledge Seminars',
        'description' => 'Showcasing educational seminars focused on Islamic values, leadership and community growth.',
        'image_url' => '',
        'image_class' => 'media-seminars'
    ],
    [
        'category' => 'Publications',
        'title' => 'Publications & Books',
        'description' => 'A glimpse into curated publications designed to inform, inspire and guide readers.',
        'image_url' => '',
        'image_class' => 'media-publications'
    ],
    [
        'category' => 'Islamic Lectures',
        'title' => 'Islamic Lectures',
        'description' => 'Highlighting impactful lectures that bring spiritual insight and practical guidance.',
        'image_url' => '',
        'image_class' => 'media-lectures'
    ],
    [
        'category' => 'Student Activities',
        'title' => 'Student Activities',
        'description' => 'Celebrating youth engagement, learning sessions and developmental experiences.',
        'image_url' => '',
        'image_class' => 'media-students'
    ],
    [
        'category' => 'Community Service',
        'title' => 'Community Service',
        'description' => 'Stories of service, compassion and care delivered directly to those in need.',
        'image_url' => '',
        'image_class' => 'media-service'
    ],
    [
        'category' => 'Digital Media',
        'title' => 'Digital Media',
        'description' => 'Modern storytelling through digital content, campaigns and multimedia outreach.',
        'image_url' => '',
        'image_class' => 'media-digital'
    ],
    [
        'category' => 'Photo Gallery',
        'title' => 'Photo Gallery',
        'description' => 'A curated collection of portraits, moments and milestones from our work.',
        'image_url' => '',
        'image_class' => 'media-gallery'
    ]
];
?>

<section id="media" class="media-section">
    <div class="container">
        <div class="media-intro reveal">
            <span class="about-badge media-badge">OUR MEDIA</span>
            <h2>Sharing Knowledge Through Modern Media</h2>
            <p>
                Explore our educational activities, Islamic events, publications, seminars, community services, and media productions.
            </p>
        </div>

        <div class="media-grid">
            <?php foreach ($media_items as $item): ?>
                <article class="media-card reveal">
                    <?php if (!empty($item['image_url'])): ?>
                        <img class="media-image" src="<?php echo htmlspecialchars($item['image_url']); ?>" alt="<?php echo htmlspecialchars($item['title']); ?>" />
                    <?php else: ?>
                        <div class="media-image media-placeholder <?php echo htmlspecialchars($item['image_class']); ?>" role="img" aria-label="<?php echo htmlspecialchars($item['title']); ?>">
                            <div class="media-glow"></div>
                        </div>
                    <?php endif; ?>

                    <div class="media-content">
                        <span class="media-chip"><?php echo htmlspecialchars($item['category']); ?></span>
                        <h3><?php echo htmlspecialchars($item['title']); ?></h3>
                        <p><?php echo htmlspecialchars($item['description']); ?></p>
                        <a href="#contact" class="media-link">View Gallery</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
