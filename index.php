<?php
session_start();

// Ganesh Chaturthi Vargani Campaign Data
$campaigns = [
    [
        'id' => 1,
        'title' => 'Mandal Decoration (Saaj-Sajja)',
        'description' => 'Help us create a stunning and eco-friendly pandal decoration for our Sarvajanik Ganpati. Your vargani supports artisans and traditional decorators.',
        'goal' => 200000,
        'raised' => 142500,
        'image' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcT5JPH6PXyqGWBEsgNm1_Y4wO0jMxKSVAnI1g&s',
        'icon' => 'decoration',
        'category' => 'Decoration'
    ],
    [
        'id' => 2,
        'title' => 'Prasad & Bhog Distribution',
        'description' => 'Sponsor prasad and mahabhog for thousands of devotees during the 10-day Ganeshotsav celebration. Spread blessings through seva.',
        'goal' => 150000,
        'raised' => 98700,
        'image' => 'https://static.toiimg.com/thumb/imgsize-23456,msid-123634094,width-600,resizemode-4/2-1107.jpg',
        'icon' => 'prasad',
        'category' => 'Prasad'
    ],
    [
        'id' => 3,
        'title' => 'Cultural Programs & Events',
        'description' => 'Support cultural programs including bhajan sandhya, dance performances, and competitions for youth during the Ganeshotsav celebrations.',
        'goal' => 100000,
        'raised' => 67800,
        'image' => 'https://images.unsplash.com/photo-1514525253161-7a46d19cd819?w=600&h=400&fit=crop',
        'icon' => 'cultural',
        'category' => 'Cultural'
    ]
];

// Calculate totals
$totalRaised = array_sum(array_column($campaigns, 'raised'));
$totalDonors = 1847;

// Store campaigns in session for other pages
$_SESSION['campaigns'] = $campaigns;
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description"
        content="Ganesh Chaturthi Vargani Collection — Support your local Sarvajanik Ganesh Mandal. Contribute for decoration, prasad, cultural programs and more.">
    <title>🙏 Ganpati Bappa Morya — Ganesh Chaturthi Vargani Collection</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700;800&family=Inter:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <?php include 'includes/header.php'; ?>

    <!-- Hero Section -->
    <section class="hero" id="hero">
        <div class="hero__container">
            <div class="hero__content">
                <span class="hero__badge">
                    <span class="hero__badge-dot"></span>
                    गणपति बाप्पा मोरया!
                </span>
                <h1 class="hero__title">
                    Celebrate <span class="text-highlight">Ganesh Chaturthi</span> With Devotion
                </h1>
                <p class="hero__description">
                    Join our Sarvajanik Ganesh Mandal in making this Ganeshotsav truly grand and blessed.
                    Your vargani (contribution) helps bring the community together — from beautiful pandal decorations
                    to prasad distribution and cultural celebrations. मंगलमूर्ती मोरया!
                </p>
                <div class="hero__actions">
                    <a href="donate.php" class="btn btn--primary btn--lg" id="hero-donate-btn">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path
                                d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z">
                            </path>
                        </svg>
                        Contribute Vargani
                    </a>
                    <a href="#campaigns" class="btn btn--outline btn--lg" id="hero-explore-btn">
                        View Campaigns
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                            <polyline points="12 5 19 12 12 19"></polyline>
                        </svg>
                    </a>
                </div>
                <div class="hero__stats">
                    <div class="hero__stat">
                        <span class="hero__stat-number"
                            data-count="<?php echo $totalRaised; ?>">₹<?php echo number_format($totalRaised); ?></span>
                        <span class="hero__stat-label">Vargani Collected</span>
                    </div>
                    <div class="hero__stat-divider"></div>
                    <div class="hero__stat">
                        <span class="hero__stat-number"><?php echo number_format($totalDonors); ?>+</span>
                        <span class="hero__stat-label">Devotees</span>
                    </div>
                    <div class="hero__stat-divider"></div>
                    <div class="hero__stat">
                        <span class="hero__stat-number">10</span>
                        <span class="hero__stat-label">Days of Celebration</span>
                    </div>
                </div>
            </div>
            <div class="hero__visual">
                <div class="hero__image-wrapper">
                    <div class="hero__circle hero__circle--main">
                        <img src="https://i.pinimg.com/736x/ef/2a/a1/ef2aa1f2bff966189ec21a18901c29b8.jpg"
                            alt="Ganesh Chaturthi Celebration" class="hero__image" loading="eager">
                    </div>
                    <div class="hero__circle hero__circle--secondary">
                        <img src="https://i.pinimg.com/736x/e7/a3/2e/e7a32ef9c027345f1f55f3cc281ba2ab.jpg"
                            alt="Ganpati Idol" class="hero__image" loading="eager">
                    </div>
                    <div class="hero__shape hero__shape--1"></div>
                    <div class="hero__shape hero__shape--2"></div>
                    <div class="hero__shape hero__shape--3"></div>
                    <div class="hero__floating-badge" id="hero-badge">
                        <div class="hero__floating-badge-icon">
                            <span style="font-size: 24px;">🙏</span>
                        </div>
                        <div class="hero__floating-badge-content">
                            <span class="hero__floating-badge-amount">₹<?php echo number_format($totalRaised); ?></span>
                            <span class="hero__floating-badge-label">Vargani Collected</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="hero__scroll-indicator">
            <span>Scroll to explore</span>
            <div class="hero__scroll-arrow">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="6 9 12 15 18 9"></polyline>
                </svg>
            </div>
        </div>
    </section>

    <!-- Impact Counter Section -->
    <section class="impact" id="impact">
        <div class="container">
            <div class="impact__grid">
                <div class="impact__item" data-aos="fade-up">
                    <div class="impact__icon">
                        <span style="font-size: 28px;">🎪</span>
                    </div>
                    <span class="impact__number" data-target="25">0</span>
                    <span class="impact__label">Mandals Supported</span>
                </div>
                <div class="impact__item" data-aos="fade-up" data-aos-delay="100">
                    <div class="impact__icon">
                        <span style="font-size: 28px;">🙏</span>
                    </div>
                    <span class="impact__number" data-target="<?php echo $totalDonors; ?>">0</span>
                    <span class="impact__label">Devotees Contributing</span>
                </div>
                <div class="impact__item" data-aos="fade-up" data-aos-delay="200">
                    <div class="impact__icon">
                        <span style="font-size: 28px;">🍲</span>
                    </div>
                    <span class="impact__number" data-target="50000">0</span>
                    <span class="impact__label">Prasad Plates Served</span>
                </div>
                <div class="impact__item" data-aos="fade-up" data-aos-delay="300">
                    <div class="impact__icon">
                        <span style="font-size: 28px;">🎭</span>
                    </div>
                    <span class="impact__number" data-target="40">0</span>
                    <span class="impact__label">Cultural Programs</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Campaigns / Causes Section -->
    <section class="campaigns" id="campaigns">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">Seva Opportunities</span>
                <h2 class="section-title">Vargani <span class="text-highlight">Campaigns</span></h2>
                <p class="section-subtitle">Choose how you'd like to contribute to this year's Ganeshotsav. Every rupee
                    helps make this celebration memorable for the entire community.</p>
            </div>
            <div class="campaigns__grid">
                <?php foreach ($campaigns as $index => $campaign):
                    $percentage = round(($campaign['raised'] / $campaign['goal']) * 100);
                    ?>
                    <div class="campaign-card" data-aos="fade-up" data-aos-delay="<?php echo $index * 150; ?>"
                        id="campaign-card-<?php echo $campaign['id']; ?>">
                        <div class="campaign-card__image-wrapper">
                            <img src="<?php echo $campaign['image']; ?>"
                                alt="<?php echo htmlspecialchars($campaign['title']); ?>" class="campaign-card__image"
                                loading="lazy">
                            <span class="campaign-card__category"><?php echo $campaign['category']; ?></span>
                        </div>
                        <div class="campaign-card__content">
                            <div class="campaign-card__icon">
                                <?php if ($campaign['icon'] === 'decoration'): ?>
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <polygon
                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                        </polygon>
                                    </svg>
                                <?php elseif ($campaign['icon'] === 'prasad'): ?>
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path
                                            d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z">
                                        </path>
                                    </svg>
                                <?php else: ?>
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M9 18V5l12-2v13"></path>
                                        <circle cx="6" cy="18" r="3"></circle>
                                        <circle cx="18" cy="16" r="3"></circle>
                                    </svg>
                                <?php endif; ?>
                            </div>
                            <h3 class="campaign-card__title"><?php echo htmlspecialchars($campaign['title']); ?></h3>
                            <p class="campaign-card__description"><?php echo htmlspecialchars($campaign['description']); ?>
                            </p>
                            <div class="campaign-card__progress">
                                <div class="campaign-card__progress-bar">
                                    <div class="campaign-card__progress-fill" style="width: 0%"
                                        data-width="<?php echo $percentage; ?>"></div>
                                </div>
                                <div class="campaign-card__progress-info">
                                    <span class="campaign-card__raised">₹<?php echo number_format($campaign['raised']); ?>
                                        raised</span>
                                    <span class="campaign-card__goal">Goal:
                                        ₹<?php echo number_format($campaign['goal']); ?></span>
                                </div>
                            </div>
                            <a href="donate.php?campaign=<?php echo $campaign['id']; ?>" class="btn btn--primary btn--block"
                                id="donate-btn-<?php echo $campaign['id']; ?>">
                                Contribute Now
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <line x1="5" y1="12" x2="19" y2="12"></line>
                                    <polyline points="12 5 19 12 12 19"></polyline>
                                </svg>
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="about" id="about">
        <div class="container">
            <div class="about__grid">
                <div class="about__content" data-aos="fade-right">
                    <span class="section-tag">About Our Mandal</span>
                    <h2 class="section-title">Celebrating <span class="text-highlight">Ganeshotsav</span> Since 1995
                    </h2>
                    <p class="about__text">
                        Our Sarvajanik Ganesh Mandal has been at the heart of the community's Ganesh Chaturthi
                        celebrations for nearly three decades. What started as a small neighborhood gathering has grown
                        into one of the most beloved festivals in our area, bringing together thousands of devotees each
                        year.
                    </p>
                    <p class="about__text">
                        We believe in celebrating with responsibility — using eco-friendly materials for our pandal,
                        organizing community meals, and supporting local artisans. Your vargani helps us continue
                        this tradition while staying true to our values of devotion, community, and sustainability.
                    </p>
                    <div class="about__features">
                        <div class="about__feature">
                            <div class="about__feature-icon">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>
                            </div>
                            <span>Eco-Friendly Celebrations</span>
                        </div>
                        <div class="about__feature">
                            <div class="about__feature-icon">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>
                            </div>
                            <span>Transparent Vargani Usage</span>
                        </div>
                        <div class="about__feature">
                            <div class="about__feature-icon">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>
                            </div>
                            <span>Community-Driven Events</span>
                        </div>
                        <div class="about__feature">
                            <div class="about__feature-icon">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>
                            </div>
                            <span>Supporting Local Artisans</span>
                        </div>
                    </div>
                    <a href="#campaigns" class="btn btn--primary" id="about-learn-more-btn">
                        See How We Use Your Vargani
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                            <polyline points="12 5 19 12 12 19"></polyline>
                        </svg>
                    </a>
                </div>
                <div class="about__images" data-aos="fade-left">
                    <div class="about__image-grid">
                        <div class="about__image-item about__image-item--large">
                            <img src="https://images.unsplash.com/photo-1567348910552-5753975eb710?w=500&h=600&fit=crop"
                                alt="Ganesh Chaturthi Pandal Decoration" loading="lazy">
                        </div>
                        <div class="about__image-item about__image-item--small-top">
                            <img src="https://images.unsplash.com/photo-1604519098654-41c05cf52c82?w=300&h=280&fit=crop"
                                alt="Ganpati Idol Worship" loading="lazy">
                        </div>
                        <div class="about__image-item about__image-item--small-bottom">
                            <img src="https://images.unsplash.com/photo-1630334434362-5882e68ad35c?w=300&h=280&fit=crop"
                                alt="Community Celebration" loading="lazy">
                        </div>
                    </div>
                    <div class="about__experience-badge">
                        <span class="about__experience-number">29+</span>
                        <span class="about__experience-text">Years of<br>Devotion</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="testimonials" id="testimonials">
        <div class="container">
            <div class="section-header section-header--center">
                <span class="section-tag">Devotee Voices</span>
                <h2 class="section-title">What Our <span class="text-highlight">Community</span> Says</h2>
                <p class="section-subtitle">Hear from devotees and community members who have been part of our
                    Ganeshotsav celebrations.</p>
            </div>
            <div class="testimonials__slider">
                <div class="testimonial-card" data-aos="fade-up">
                    <div class="testimonial-card__quote">
                        <svg width="40" height="40" viewBox="0 0 24 24" fill="currentColor" opacity="0.15">
                            <path
                                d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z" />
                        </svg>
                    </div>
                    <p class="testimonial-card__text">
                        "Our family has been contributing vargani to this mandal for 15 years. The way they organize
                        Ganeshotsav — with eco-friendly decorations and community bhog — is truly inspiring.
                        Ganpati Bappa Morya! 🙏"
                    </p>
                    <div class="testimonial-card__author">
                        <img src="https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?w=100&h=100&fit=crop&crop=faces"
                            alt="Rajesh P." class="testimonial-card__avatar">
                        <div>
                            <span class="testimonial-card__name">Rajesh Patil</span>
                            <span class="testimonial-card__role">Devotee since 2009, Pune</span>
                        </div>
                    </div>
                </div>
                <div class="testimonial-card" data-aos="fade-up" data-aos-delay="150">
                    <div class="testimonial-card__quote">
                        <svg width="40" height="40" viewBox="0 0 24 24" fill="currentColor" opacity="0.15">
                            <path
                                d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z" />
                        </svg>
                    </div>
                    <p class="testimonial-card__text">
                        "I love how this mandal makes vargani collection easy and transparent. The online platform
                        lets me contribute from anywhere, and I can see exactly how the funds are being used.
                        Amazing seva work!"
                    </p>
                    <div class="testimonial-card__author">
                        <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=100&h=100&fit=crop&crop=faces"
                            alt="Sneha D." class="testimonial-card__avatar">
                        <div>
                            <span class="testimonial-card__name">Sneha Deshmukh</span>
                            <span class="testimonial-card__role">Community Volunteer, Mumbai</span>
                        </div>
                    </div>
                </div>
                <div class="testimonial-card" data-aos="fade-up" data-aos-delay="300">
                    <div class="testimonial-card__quote">
                        <svg width="40" height="40" viewBox="0 0 24 24" fill="currentColor" opacity="0.15">
                            <path
                                d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z" />
                        </svg>
                    </div>
                    <p class="testimonial-card__text">
                        "The cultural programs organized during Ganeshotsav are the highlight for our children.
                        From dhol-tasha pathak to drawing competitions — there's something for everyone.
                        Truly a community celebration! 🥁"
                    </p>
                    <div class="testimonial-card__author">
                        <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=100&h=100&fit=crop&crop=faces"
                            alt="Amit K." class="testimonial-card__avatar">
                        <div>
                            <span class="testimonial-card__name">Amit Kulkarni</span>
                            <span class="testimonial-card__role">Parent & Patron, Nagpur</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta" id="cta">
        <div class="container">
            <div class="cta__wrapper">
                <div class="cta__content">
                    <h2 class="cta__title">🙏 गणपति बाप्पा <span class="text-highlight-white">मोरया!</span></h2>
                    <p class="cta__text">
                        Be part of this grand celebration. Your vargani, no matter the amount,
                        helps bring Bappa's blessings to the entire community. Contribute today and
                        be a part of something beautiful.
                    </p>
                    <div class="cta__actions">
                        <a href="donate.php" class="btn btn--white btn--lg" id="cta-donate-btn">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path
                                    d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z">
                                </path>
                            </svg>
                            Contribute Vargani Now
                        </a>
                        <a href="#campaigns" class="btn btn--ghost btn--lg" id="cta-campaigns-btn">View All
                            Campaigns</a>
                    </div>
                </div>
                <div class="cta__decoration">
                    <div class="cta__circle cta__circle--1"></div>
                    <div class="cta__circle cta__circle--2"></div>
                    <div class="cta__circle cta__circle--3"></div>
                </div>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>

    <script src="assets/js/main.js"></script>
</body>

</html>