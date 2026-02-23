<?php
// Main Customer Booking Page
require_once 'includes/config.php';
require_once 'includes/functions.php';

// Handle booking submission
$booking_result = null;
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'book') {
    $booking_data = array(
        'name'         => $_POST['name']         ?? '',
        'email'        => $_POST['email']        ?? '',
        'phone'        => $_POST['phone']        ?? '',
        'service_id'   => $_POST['service_id']   ?? '',
        'booking_date' => $_POST['booking_date'] ?? '',
        'booking_time' => $_POST['booking_time'] ?? ''
    );
    $booking_result = createBooking($booking_data);
}

$services = getAllServices();

// ── Category icon helper (same as admin/services.php) ──────────────────────
function getCategoryIcon($category) {
    $icons = [
        'hair'    => ['emoji' => '✂️',  'color' => '#e91e8c', 'bg' => '#fce4f3', 'label' => 'Hair'],
        'nails'   => ['emoji' => '💅',  'color' => '#9c27b0', 'bg' => '#f3e5f5', 'label' => 'Nails'],
        'facial'  => ['emoji' => '🧖',  'color' => '#ff9800', 'bg' => '#fff3e0', 'label' => 'Facial'],
        'massage' => ['emoji' => '💆',  'color' => '#4caf50', 'bg' => '#e8f5e9', 'label' => 'Massage'],
        'makeup'  => ['emoji' => '💄',  'color' => '#f44336', 'bg' => '#ffebee', 'label' => 'Makeup'],
        'waxing'  => ['emoji' => '🕯️', 'color' => '#ff5722', 'bg' => '#fbe9e7', 'label' => 'Waxing'],
        'spa'     => ['emoji' => '🛁',  'color' => '#00bcd4', 'bg' => '#e0f7fa', 'label' => 'Spa'],
    ];
    $key = strtolower(trim($category));
    return $icons[$key] ?? ['emoji' => '🌸', 'color' => '#607d8b', 'bg' => '#eceff1', 'label' => ucfirst($category) ?: 'General'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ABING'S E-BOOKING SALON</title>
    <link rel="icon" type="image/png" href="images/logo1.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --gold: #C9A84C;
            --gold-light: #e8cc80;
            --cream: #FAF7F2;
            --ink: #1A1612;
            --warm-gray: #6B6459;
            --blush: #E8D5C4;
            --dark-card: #231F1A;
            --border: rgba(201, 168, 76, 0.25);
        }

        html { scroll-behavior: smooth; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--cream);
            color: var(--ink);
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* ── HEADER ── */
        .site-header {
            position: relative;
            background: var(--ink);
            overflow: hidden;
            padding: 70px 20px 60px;
            text-align: center;
        }

        .site-header::before {
            content: '';
            position: absolute;
            inset: 0;
            background:
                radial-gradient(ellipse 60% 80% at 20% 50%, rgba(201,168,76,0.12) 0%, transparent 60%),
                radial-gradient(ellipse 50% 70% at 80% 40%, rgba(201,168,76,0.08) 0%, transparent 60%);
            pointer-events: none;
        }

        .site-header::after {
            content: '';
            position: absolute;
            left: 50%;
            bottom: 0;
            transform: translateX(-50%);
            width: 1px;
            height: 40px;
            background: linear-gradient(to bottom, var(--gold), transparent);
        }

        .header-eyebrow {
            font-size: 11px;
            letter-spacing: 0.4em;
            text-transform: uppercase;
            color: var(--gold);
            margin-bottom: 18px;
            opacity: 0;
            animation: fadeUp 0.8s ease forwards 0.1s;
        }

        .header-title {
            font-family: 'Playfair Display', serif;
            font-size: clamp(2.2rem, 6vw, 4rem);
            color: #fff;
            font-weight: 700;
            line-height: 1.1;
            opacity: 0;
            animation: fadeUp 0.8s ease forwards 0.25s;
        }

        .header-title span {
            display: block;
            font-style: italic;
            font-weight: 400;
            color: var(--gold-light);
            font-size: 0.65em;
            margin-top: 6px;
        }

        .header-ornament {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 16px;
            margin-top: 28px;
            opacity: 0;
            animation: fadeUp 0.8s ease forwards 0.4s;
        }

        .header-ornament::before,
        .header-ornament::after {
            content: '';
            height: 1px;
            width: 80px;
            background: linear-gradient(to right, transparent, var(--gold));
        }
        .header-ornament::after { background: linear-gradient(to left, transparent, var(--gold)); }

        .ornament-diamond {
            width: 8px; height: 8px;
            background: var(--gold);
            transform: rotate(45deg);
        }

        /* ── NAV ── */
        .site-nav {
            background: #fff;
            border-bottom: 1px solid rgba(0,0,0,0.06);
            padding: 0;
            display: flex;
            justify-content: center;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 2px 20px rgba(0,0,0,0.06);
        }

        .site-nav a {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 16px 32px;
            font-size: 13px;
            font-weight: 500;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: var(--warm-gray);
            text-decoration: none;
            border-bottom: 2px solid transparent;
            transition: all 0.3s;
        }

        .site-nav a:hover {
            color: var(--ink);
            border-bottom-color: var(--gold);
        }

        /* ── HERO STRIP ── */
        .hero-strip {
            background: var(--blush);
            padding: 48px 20px;
            text-align: center;
        }

        .hero-strip h2 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(1.5rem, 3vw, 2rem);
            font-weight: 400;
            font-style: italic;
            color: var(--ink);
            margin-bottom: 12px;
        }

        .hero-strip p {
            font-size: 15px;
            color: var(--warm-gray);
            max-width: 520px;
            margin: 0 auto;
            line-height: 1.7;
        }

        /* ── MAIN LAYOUT ── */
        .main-wrapper {
            max-width: 1240px;
            margin: 0 auto;
            padding: 60px 24px;
            display: grid;
            grid-template-columns: 1fr 1.1fr;
            gap: 32px;
            align-items: start;
        }

        /* ── PANEL ── */
        .panel {
            background: #fff;
            border-radius: 4px;
            border: 1px solid rgba(0,0,0,0.07);
            overflow: hidden;
        }

        .panel-header {
            background: var(--ink);
            padding: 22px 28px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .panel-header h2 {
            font-family: 'Playfair Display', serif;
            font-size: 1.1rem;
            font-weight: 400;
            color: #fff;
            letter-spacing: 0.02em;
        }

        .panel-header-dot {
            width: 6px; height: 6px;
            background: var(--gold);
            border-radius: 50%;
            flex-shrink: 0;
        }

        .panel-body { padding: 24px; }

        /* ── SERVICE CARDS ── */
        .service-list { display: flex; flex-direction: column; gap: 12px; }

        .service-item {
            padding: 0;
            border: 1px solid var(--border);
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.25s ease;
            display: flex;
            align-items: stretch;
            gap: 0;
            background: #fff;
            position: relative;
            overflow: hidden;
        }

        /* Gold left accent bar */
        .service-item::before {
            content: '';
            position: absolute;
            left: 0; top: 0; bottom: 0;
            width: 3px;
            background: var(--gold);
            transform: scaleY(0);
            transform-origin: bottom;
            transition: transform 0.25s ease;
            z-index: 1;
        }

        .service-item:hover,
        .service-item.selected {
            border-color: var(--gold);
            box-shadow: 0 4px 16px rgba(201,168,76,0.14);
        }

        .service-item:hover::before,
        .service-item.selected::before { transform: scaleY(1); }

        .service-item.selected { background: #FBF6E8; }

        /* ── Service Thumbnail ── */
        .service-thumb-wrap {
            width: 90px;
            min-width: 90px;
            position: relative;
            flex-shrink: 0;
            overflow: hidden;
        }

        .service-thumb-wrap img.svc-photo {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform 0.35s ease;
        }

        .service-item:hover .svc-photo { transform: scale(1.06); }

        /* Emoji fallback thumbnail */
        .service-thumb-emoji {
            width: 100%;
            height: 100%;
            min-height: 90px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
        }

        /* ── Service Info ── */
        .service-content {
            flex: 1;
            padding: 14px 16px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            gap: 6px;
        }

        .service-name {
            font-weight: 500;
            font-size: 15px;
            color: var(--ink);
        }

        .service-meta {
            font-size: 12px;
            color: var(--warm-gray);
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .service-cat-badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-size: 11px;
            padding: 2px 8px;
            border-radius: 10px;
            font-weight: 500;
        }

        /* ── Service Right: price + check ── */
        .service-right {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            justify-content: center;
            gap: 10px;
            padding: 14px 16px 14px 8px;
            flex-shrink: 0;
        }

        .service-price {
            font-family: 'Playfair Display', serif;
            font-size: 1.15rem;
            font-weight: 700;
            color: var(--gold);
            white-space: nowrap;
        }

        .service-check {
            width: 22px; height: 22px;
            border: 1.5px solid var(--border);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            transition: all 0.2s;
            flex-shrink: 0;
        }

        .service-item.selected .service-check {
            background: var(--gold);
            border-color: var(--gold);
        }

        .service-item.selected .service-check::after {
            content: '✓';
            color: #fff;
            font-size: 11px;
        }

        /* ── BOOKING FORM ── */
        .form-label {
            display: block;
            font-size: 11px;
            font-weight: 500;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: var(--warm-gray);
            margin-bottom: 8px;
        }

        .form-row { margin-bottom: 20px; }

        .form-input {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid rgba(0,0,0,0.12);
            border-radius: 3px;
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            color: var(--ink);
            background: #fff;
            transition: border-color 0.2s, box-shadow 0.2s;
            outline: none;
            appearance: none;
        }

        .form-input:focus {
            border-color: var(--gold);
            box-shadow: 0 0 0 3px rgba(201,168,76,0.12);
        }

        .form-input::placeholder { color: #bbb; }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }

        /* Time Slots */
        .slots-label {
            font-size: 11px;
            font-weight: 500;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: var(--warm-gray);
            margin-bottom: 12px;
            display: block;
        }

        .time-slots {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 8px;
        }

        .time-slot {
            padding: 10px 6px;
            text-align: center;
            border: 1px solid rgba(0,0,0,0.1);
            border-radius: 3px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 500;
            color: var(--warm-gray);
            transition: all 0.2s;
            background: #fff;
        }

        .time-slot:hover { border-color: var(--gold); color: var(--gold); }
        .time-slot.selected { background: var(--gold); border-color: var(--gold); color: #fff; }
        .time-slot.disabled { opacity: 0.35; cursor: not-allowed; background: #f5f5f5; }

        .slots-empty {
            font-size: 13px;
            color: var(--warm-gray);
            padding: 20px 0;
            text-align: center;
            font-style: italic;
        }

        /* Submit */
        .btn-book {
            width: 100%;
            padding: 16px;
            background: var(--ink);
            color: #fff;
            font-family: 'DM Sans', sans-serif;
            font-size: 13px;
            font-weight: 500;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            border: 1px solid var(--ink);
            border-radius: 3px;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 24px;
            position: relative;
            overflow: hidden;
        }

        .btn-book::before {
            content: '';
            position: absolute;
            inset: 0;
            background: var(--gold);
            transform: translateX(-100%);
            transition: transform 0.4s ease;
        }

        .btn-book:hover:not(:disabled)::before { transform: translateX(0); }
        .btn-book span { position: relative; z-index: 1; }
        .btn-book:disabled { opacity: 0.4; cursor: not-allowed; }
        .btn-book:disabled::before { display: none; }

        .btn-reset {
            width: 100%;
            padding: 12px;
            background: transparent;
            color: var(--warm-gray);
            font-family: 'DM Sans', sans-serif;
            font-size: 12px;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            border: 1px solid rgba(0,0,0,0.1);
            border-radius: 3px;
            cursor: pointer;
            margin-top: 10px;
            transition: all 0.2s;
        }

        .btn-reset:hover { border-color: var(--warm-gray); color: var(--ink); }

        /* Alerts */
        .alert {
            padding: 16px 20px;
            border-radius: 3px;
            margin-bottom: 24px;
            font-size: 14px;
            border-left: 3px solid;
        }

        .alert-success { background: #F0FAF4; border-color: #2E9B5C; color: #1C6B3A; }
        .alert-error   { background: #FFF0F0; border-color: #D94040; color: #9B2222; }

        /* Confirmation */
        .booking-confirmed {
            background: var(--ink);
            border: 1px solid var(--gold);
            border-radius: 4px;
            padding: 36px 28px;
            text-align: center;
            margin-top: 20px;
        }

        .booking-confirmed .conf-icon {
            width: 52px; height: 52px;
            background: var(--gold);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 20px;
            font-size: 22px;
        }

        .booking-confirmed h3 {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            color: #fff;
            font-weight: 400;
            margin-bottom: 10px;
        }

        .booking-confirmed p { color: rgba(255,255,255,0.65); font-size: 14px; line-height: 1.7; }

        .booking-confirmed .booking-id {
            display: inline-block;
            background: rgba(201,168,76,0.15);
            border: 1px solid var(--border);
            color: var(--gold-light);
            font-size: 13px;
            padding: 6px 16px;
            border-radius: 20px;
            margin: 14px 0;
            letter-spacing: 0.08em;
        }

        /* Divider */
        .form-divider {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 20px 0;
        }

        .form-divider::before,
        .form-divider::after { content: ''; flex: 1; height: 1px; background: rgba(0,0,0,0.08); }

        .form-divider span { font-size: 11px; color: var(--warm-gray); letter-spacing: 0.1em; text-transform: uppercase; }

        /* Footer */
        .site-footer {
            background: var(--ink);
            color: rgba(255,255,255,0.5);
            text-align: center;
            padding: 32px 20px;
            font-size: 13px;
            line-height: 1.9;
        }

        .site-footer strong { color: rgba(255,255,255,0.8); }

        .footer-ornament {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 16px;
            margin-bottom: 20px;
        }

        .footer-ornament::before,
        .footer-ornament::after { content: ''; width: 60px; height: 1px; }
        .footer-ornament::before { background: linear-gradient(to right, transparent, var(--gold)); }
        .footer-ornament::after  { background: linear-gradient(to left,  transparent, var(--gold)); }

        /* Animations */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(18px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* ── Image lightbox overlay ── */
        .img-lightbox {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.82);
            z-index: 9999;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .img-lightbox.open { display: flex; }

        .img-lightbox img {
            max-width: 90vw;
            max-height: 80vh;
            object-fit: contain;
            border-radius: 6px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.5);
        }

        .img-lightbox-close {
            position: absolute;
            top: 20px; right: 28px;
            color: #fff;
            font-size: 32px;
            cursor: pointer;
            line-height: 1;
            opacity: 0.7;
            transition: opacity 0.2s;
        }

        .img-lightbox-close:hover { opacity: 1; }

        .svc-photo-btn {
            position: absolute;
            bottom: 5px; right: 5px;
            background: rgba(0,0,0,0.45);
            color: #fff;
            border: none;
            border-radius: 4px;
            font-size: 11px;
            padding: 3px 7px;
            cursor: pointer;
            z-index: 2;
            transition: background 0.2s;
        }

        .svc-photo-btn:hover { background: rgba(201,168,76,0.85); }

        /* Responsive */
        @media (max-width: 800px) {
            .main-wrapper { grid-template-columns: 1fr; padding: 30px 16px; }
            .time-slots { grid-template-columns: repeat(3, 1fr); }
            .form-grid { grid-template-columns: 1fr; }
            .service-thumb-wrap { width: 76px; min-width: 76px; }
        }

        @media (max-width: 460px) {
            .time-slots { grid-template-columns: repeat(2, 1fr); }
            .site-nav a { padding: 14px 18px; font-size: 12px; }
            .service-thumb-wrap { width: 64px; min-width: 64px; }
        }
    </style>
</head>
<body>

<!-- HEADER -->
<header class="site-header">
    <a href="admin/login.php" style="text-decoration:none;">
        <div class="header-logo-wrap">
            <img src="images/logo2.png" alt="Abing's Salon Logo" class="header-logo">
        </div>
    </a>
    <div class="header-ornament">
        <div class="ornament-diamond"></div>
    </div>
</header>

<!-- NAV -->
<nav class="site-nav">
    <a href="#booking">✦ Book Now</a>
    <a href="#services">✦ Services</a>
</nav>

<!-- HERO STRIP -->
<div class="hero-strip">
    <h2>Where Beauty Meets Craft</h2>
    <p>Experience premium beauty services with our expert professionals. Reserve your appointment in seconds — effortless, elegant, yours.</p>
</div>

<!-- MAIN -->
<div class="main-wrapper">

    <!-- ══ SERVICES PANEL ══════════════════════════════════════════════════ -->
    <div class="panel" id="services">
        <div class="panel-header">
            <div class="panel-header-dot"></div>
            <h2>Our Services</h2>
        </div>
        <div class="panel-body">
            <div class="service-list" id="serviceList">

                <?php if (count($services) > 0): ?>
                    <?php foreach ($services as $service):
                        $icon      = getCategoryIcon($service['category'] ?? '');
                        $has_image = !empty($service['image']) && file_exists('uploads/services/' . $service['image']);
                        $img_url   = $has_image ? 'uploads/services/' . htmlspecialchars($service['image']) : null;
                    ?>
                    <div class="service-item"
                         data-service-id="<?php echo $service['service_id']; ?>"
                         data-duration="<?php echo $service['duration']; ?>">

                        <!-- ── Thumbnail ───────────────────────────── -->
                        <div class="service-thumb-wrap"
                             style="<?php echo $has_image ? '' : 'background:' . $icon['bg'] . ';'; ?>">

                            <?php if ($has_image): ?>
                                <img
                                    class="svc-photo"
                                    src="<?php echo $img_url; ?>"
                                    alt="<?php echo htmlspecialchars($service['name']); ?>"
                                    loading="lazy"
                                >
                                <!-- Zoom button -->
                                <button
                                    class="svc-photo-btn"
                                    onclick="openLightbox(event, '<?php echo $img_url; ?>', '<?php echo htmlspecialchars($service['name'], ENT_QUOTES); ?>')"
                                    title="View photo"
                                >🔍</button>
                            <?php else: ?>
                                <div class="service-thumb-emoji"><?php echo $icon['emoji']; ?></div>
                            <?php endif; ?>
                        </div>

                        <!-- ── Info ────────────────────────────────── -->
                        <div class="service-content">
                            <div class="service-name"><?php echo htmlspecialchars($service['name']); ?></div>
                            <div class="service-meta">
                                <span>⏱ <?php echo $service['duration']; ?> min</span>
                            </div>
                            <!-- Category badge -->
                            <div>
                                <span class="service-cat-badge"
                                      style="background:<?php echo $icon['bg']; ?>;color:<?php echo $icon['color']; ?>;">
                                    <?php echo $icon['emoji']; ?> <?php echo htmlspecialchars($icon['label']); ?>
                                </span>
                            </div>
                            <?php if (!empty($service['description'])): ?>
                            <div style="font-size:12px;color:var(--warm-gray);line-height:1.5;margin-top:2px;">
                                <?php echo htmlspecialchars(mb_strimwidth($service['description'], 0, 70, '…')); ?>
                            </div>
                            <?php endif; ?>
                        </div>

                        <!-- ── Price + check ───────────────────────── -->
                        <div class="service-right">
                            <div class="service-price">₱<?php echo number_format($service['price'], 2); ?></div>
                            <div class="service-check"></div>
                        </div>

                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="slots-empty">No services listed yet. Contact us for details.</p>
                <?php endif; ?>

            </div><!-- /service-list -->
        </div>
    </div>

    <!-- ══ BOOKING FORM PANEL ══════════════════════════════════════════════ -->
    <div class="panel" id="booking">
        <div class="panel-header">
            <div class="panel-header-dot"></div>
            <h2>Reserve Your Appointment</h2>
        </div>
        <div class="panel-body">

            <?php if ($booking_result): ?>
                <?php if ($booking_result['success']): ?>
                    <div class="alert alert-success">
                        <strong>✓ Booking Received!</strong><br>
                        <?php echo htmlspecialchars($booking_result['message']); ?>
                    </div>
                    <div class="booking-confirmed">
                        <div class="conf-icon">✓</div>
                        <h3>You're All Set</h3>
                        <div class="booking-id">Booking #<?php echo $booking_result['booking_id']; ?></div>
                        <p>A confirmation email is on its way.<br>We look forward to seeing you!</p>
                    </div>
                <?php else: ?>
                    <div class="alert alert-error">
                        <strong>Something went wrong.</strong><br>
                        <?php echo htmlspecialchars($booking_result['message']); ?>
                    </div>
                <?php endif; ?>
            <?php endif; ?>

            <form method="POST" action="" id="bookingForm">
                <input type="hidden" name="action" value="book">

                <div class="form-row">
                    <label class="form-label">Full Name</label>
                    <input class="form-input" type="text" name="name" id="name" required placeholder="e.g. Maria Santos">
                </div>

                <div class="form-grid">
                    <div class="form-row">
                        <label class="form-label">Email</label>
                        <input class="form-input" type="email" name="email" id="email" required placeholder="you@email.com">
                    </div>
                    <div class="form-row">
                        <label class="form-label">Phone</label>
                        <input class="form-input" type="tel" name="phone" id="phone" required placeholder="09XX-XXX-XXXX">
                    </div>
                </div>

                <div class="form-divider"><span>Choose Service & Time</span></div>

                <div class="form-row">
                    <label class="form-label">Service</label>
                    <select class="form-input" name="service_id" id="service_id" required onchange="handleServiceChange()">
                        <option value="">— Select a service —</option>
                        <?php foreach ($services as $service): ?>
                            <option value="<?php echo $service['service_id']; ?>">
                                <?php echo htmlspecialchars($service['name']); ?> — ₱<?php echo number_format($service['price'], 2); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-row">
                    <label class="form-label">Preferred Date</label>
                    <input class="form-input" type="date" name="booking_date" id="booking_date" required onchange="handleDateChange()">
                </div>

                <div class="form-row">
                    <span class="slots-label">Available Time Slots</span>
                    <input type="hidden" id="booking_time" name="booking_time" required>
                    <div class="time-slots" id="timeSlots">
                        <p class="slots-empty" style="grid-column:1/-1;">Select a service and date first.</p>
                    </div>
                </div>

                <button type="submit" class="btn-book" id="submitBtn" disabled>
                    <span>Confirm Appointment</span>
                </button>
                <button type="reset" class="btn-reset" onclick="resetForm()">Clear</button>
            </form>
        </div>
    </div>

</div><!-- /main-wrapper -->

<!-- ── Image Lightbox ─────────────────────────────────────────────────────── -->
<div class="img-lightbox" id="lightbox" onclick="closeLightbox(event)">
    <span class="img-lightbox-close" onclick="closeLightbox()">&times;</span>
    <img id="lightbox-img" src="" alt="">
</div>

<!-- FOOTER -->
<footer class="site-footer">
    <div class="footer-ornament">
        <div class="ornament-diamond" style="background:var(--gold);width:6px;height:6px;transform:rotate(45deg);"></div>
    </div>
    <strong>Abing's Online E-Booking Salon</strong><br>
    📍 Brgy. 1 Hinoba-an, Negros Occidental &nbsp;|&nbsp;
    📞 <?php echo SALON_PHONE; ?> &nbsp;|&nbsp;
    📧 <?php echo SALON_EMAIL; ?><br>
    <small style="margin-top:10px;display:block;">&copy; 2026 All rights reserved.</small>
</footer>

<script>
    let selectedServiceId = null;
    let selectedTime      = null;

    document.getElementById('booking_date').min = new Date().toISOString().split('T')[0];

    // ── Service card click ────────────────────────────────────────────────
    document.querySelectorAll('.service-item').forEach(item => {
        item.addEventListener('click', function (e) {
            // Don't trigger selection when zoom button is clicked
            if (e.target.classList.contains('svc-photo-btn')) return;

            document.querySelectorAll('.service-item').forEach(el => el.classList.remove('selected'));
            this.classList.add('selected');
            selectedServiceId = this.dataset.serviceId;
            document.getElementById('service_id').value = selectedServiceId;
            loadTimeSlots();
        });
    });

    function handleServiceChange() {
        selectedServiceId = document.getElementById('service_id').value;
        document.querySelectorAll('.service-item').forEach(el => {
            el.classList.remove('selected');
            if (el.dataset.serviceId === selectedServiceId) el.classList.add('selected');
        });
        loadTimeSlots();
    }

    function handleDateChange() { loadTimeSlots(); }

    function loadTimeSlots() {
        const serviceId    = selectedServiceId || document.getElementById('service_id').value;
        const date         = document.getElementById('booking_date').value;
        const timeSlotsDiv = document.getElementById('timeSlots');
        const submitBtn    = document.getElementById('submitBtn');

        if (!serviceId || !date) {
            timeSlotsDiv.innerHTML = '<p class="slots-empty" style="grid-column:1/-1;">Select a service and date first.</p>';
            submitBtn.disabled = true;
            return;
        }

        timeSlotsDiv.innerHTML = '<p class="slots-empty" style="grid-column:1/-1;">Loading available times…</p>';

        fetch('api/get-slots.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ service_id: serviceId, date: date })
        })
        .then(r => r.json())
        .then(data => {
            if (data.slots && data.slots.length > 0) {
                timeSlotsDiv.innerHTML = data.slots.map(slot =>
                    `<div class="time-slot" onclick="selectTime('${slot}')">${slot}</div>`
                ).join('');
            } else {
                timeSlotsDiv.innerHTML = '<p class="slots-empty" style="grid-column:1/-1;">No slots available for this date.</p>';
                submitBtn.disabled = true;
            }
        })
        .catch(() => {
            timeSlotsDiv.innerHTML = '<p class="slots-empty" style="grid-column:1/-1;">Error loading slots. Please try again.</p>';
        });
    }

    function selectTime(time) {
        selectedTime = time;
        document.getElementById('booking_time').value = time;
        document.querySelectorAll('.time-slot').forEach(slot => {
            slot.classList.remove('selected');
            if (slot.textContent === time) slot.classList.add('selected');
        });
        toggleSubmitBtn();
    }

    ['name', 'email', 'phone'].forEach(id => {
        document.getElementById(id).addEventListener('input', toggleSubmitBtn);
    });

    function toggleSubmitBtn() {
        const name  = document.getElementById('name').value.trim();
        const email = document.getElementById('email').value.trim();
        const phone = document.getElementById('phone').value.trim();
        const date  = document.getElementById('booking_date').value;
        document.getElementById('submitBtn').disabled =
            !(name && email && phone && selectedServiceId && date && selectedTime);
    }

    function resetForm() {
        selectedServiceId = null;
        selectedTime      = null;
        document.querySelectorAll('.service-item').forEach(el => el.classList.remove('selected'));
        document.getElementById('timeSlots').innerHTML =
            '<p class="slots-empty" style="grid-column:1/-1;">Select a service and date first.</p>';
        document.getElementById('submitBtn').disabled = true;
    }

    // ── Lightbox ──────────────────────────────────────────────────────────
    function openLightbox(e, src, alt) {
        e.stopPropagation();   // don't also select the service card
        document.getElementById('lightbox-img').src = src;
        document.getElementById('lightbox-img').alt = alt;
        document.getElementById('lightbox').classList.add('open');
        document.body.style.overflow = 'hidden';
    }

    function closeLightbox(e) {
        // Close if clicking the backdrop or the × button (not the image itself)
        if (e && e.target === document.getElementById('lightbox-img')) return;
        document.getElementById('lightbox').classList.remove('open');
        document.body.style.overflow = '';
    }

    // Escape key closes lightbox
    document.addEventListener('keydown', e => {
        if (e.key === 'Escape') closeLightbox();
    });
</script>
</body>
</html>