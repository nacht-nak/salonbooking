<?php
// Main Customer Booking Page
require_once 'includes/config.php';
require_once 'includes/functions.php';

// Handle booking submission
$booking_result = null;
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'book') {
    $booking_data = array(
        'name' => $_POST['name'] ?? '',
        'email' => $_POST['email'] ?? '',
        'phone' => $_POST['phone'] ?? '',
        'service_id' => $_POST['service_id'] ?? '',
        'booking_date' => $_POST['booking_date'] ?? '',
        'booking_time' => $_POST['booking_time'] ?? '',
        'notes' => $_POST['notes'] ?? '',
        'reference_image' => $_FILES['reference_image'] ?? null
    );
    $booking_result = createBooking($booking_data);
}

$services = getAllServices();
$products = getAllProducts();

// Handle status check
$search_result = null;
$search_attempted = false;
if (isset($_GET['booking_id']) && $_GET['booking_id'] !== '') {
    $search_attempted = true;
    $search_id = sanitizeInput($_GET['booking_id']);
    $search_result = getBookingById($search_id);
}

// ── Category icon helper (same as admin/services.php) ──────────────────────
function getCategoryIcon($category)
{
    $icons = [
        'hair' => ['emoji' => '✂️', 'color' => '#e91e8c', 'bg' => '#fce4f3', 'label' => 'Hair'],
        'nails' => ['emoji' => '💅', 'color' => '#9c27b0', 'bg' => '#f3e5f5', 'label' => 'Nails'],
        'facial' => ['emoji' => '🧖', 'color' => '#ff9800', 'bg' => '#fff3e0', 'label' => 'Facial'],
        'massage' => ['emoji' => '💆', 'color' => '#4caf50', 'bg' => '#e8f5e9', 'label' => 'Massage'],
        'makeup' => ['emoji' => '💄', 'color' => '#f44336', 'bg' => '#ffebee', 'label' => 'Makeup'],
        'waxing' => ['emoji' => '🕯️', 'color' => '#ff5722', 'bg' => '#fbe9e7', 'label' => 'Waxing'],
        'spa' => ['emoji' => '🛁', 'color' => '#00bcd4', 'bg' => '#e0f7fa', 'label' => 'Spa'],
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
    <title>Abing's Salon - Premium Hair & Beauty</title>
    <link rel="icon" type="image/png" href="images/logo1.png">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&family=Raleway:wght@600;800&display=swap"
        rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet + Fruitables Custom -->
    <link href="css/fruitables.css" rel="stylesheet">
    <style>
        /* Lightbox Styles */
        .img-lightbox {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.9);
            z-index: 9999;
            display: none;
            align-items: center;
            justify-content: center;
            cursor: zoom-out;
        }

        .img-lightbox.open {
            display: flex;
        }

        .img-lightbox img {
            max-width: 90%;
            max-height: 90%;
            box-shadow: 0 0 30px rgba(0, 0, 0, 0.5);
            border: 3px solid #fff;
            cursor: default;
        }

        .img-lightbox-close {
            position: absolute;
            top: 20px;
            right: 30px;
            color: #fff;
            font-size: 40px;
            cursor: pointer;
            z-index: 10000;
        }

        .cursor-pointer {
            cursor: pointer;
        }

        /* Fix for Hero Section and Tabs */
        .hero-header {
            min-height: 400px;
            display: flex;
            align-items: center;
        }

        .carousel-item img {
            max-height: 400px;
            object-fit: cover;
        }

        .service-item {
            cursor: pointer;
            transition: 0.3s;
        }

        .service-item:hover {
            transform: translateY(-5px);
        }

        .service-img {
            height: 250px !important;
            overflow: hidden !important;
            border-top-left-radius: .25rem;
            border-top-right-radius: .25rem;
        }

        .service-img img {
            height: 100% !important;
            width: 100% !important;
            object-fit: cover !important;
            transition: 0.5s;
        }

        .service-item:hover .service-img img {
            transform: scale(1.1);
        }

        .product-img {
            width: 150px !important;
            height: 150px !important;
            object-fit: cover !important;
            border-radius: 50% !important;
        }
        .time-slot.disabled {
            background-color: #f8f9fa !important;
            color: #ccc !important;
            cursor: not-allowed !important;
            border-color: #e9ecef !important;
            border-style: dashed !important;
        }
    </style>
</head>

<body>

    <!-- Topbar Start -->
    <div class="container-fluid topbar bg-primary d-none d-lg-block">
        <div class="d-flex justify-content-between">
            <div class="top-info ps-2">
                <small class="me-3"><i class="fas fa-map-marker-alt me-2 text-secondary"></i> <a href="#"
                        class="text-white"><?php echo SALON_ADDRESS; ?></a></small>
                <small class="me-3"><i class="fas fa-envelope me-2 text-secondary"></i><a
                        href="mailto:<?php echo SALON_EMAIL; ?>"
                        class="text-white"><?php echo SALON_EMAIL; ?></a></small>
            </div>
            <div class="top-link pe-2">
                <a href="#" class="text-white"><small class="text-white mx-2">Privacy Policy</small>/</a>
                <a href="#" class="text-white"><small class="text-white mx-2">Terms of Use</small>/</a>
                <a href="#" class="text-white"><small class="text-white ms-2">Sales and Refunds</small></a>
            </div>
        </div>
    </div>
    <!-- Topbar End -->

    <!-- Navbar start -->
    <div class="container-fluid fixed-top">
        <div class="container px-0">
            <nav class="navbar navbar-light bg-white navbar-expand-xl">
                <a href="index.php" class="navbar-brand">
                    <h1 class="display-6">Abing's Salon</h1>
                </a>
                <button class="navbar-toggler py-2 px-3" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarCollapse">
                    <span class="fa fa-bars text-primary"></span>
                </button>
                <div class="collapse navbar-collapse bg-white" id="navbarCollapse">
                    <div class="navbar-nav mx-auto">
                        <a href="index.php" class="nav-item nav-link active">Home</a>
                        <a href="#services" class="nav-item nav-link">Services</a>
                        <a href="#products" class="nav-item nav-link">Products</a>
                        <div class="nav-item dropdown">
                            <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Registration</a>
                            <div class="dropdown-menu m-0 bg-secondary rounded-0">
                                <a href="#booking" class="dropdown-item">Appointment</a>
                                <a href="#products" class="dropdown-item">Products</a>
                                <a href="#" class="dropdown-item">Our Team</a>
                            </div>
                        </div>
                    </div>
                </div>
            </nav>
        </div>
    </div>
    <!-- Navbar End -->

    <!-- Hero Start -->
    <div class="container-fluid py-5 mb-5 hero-header">
        <div class="container py-5">
            <div class="row g-7 align-items-center">
                <div class="col-md-12 col-lg-7">
                    <h4 class="mb-3 text-secondary">Premium Hair & Beauty</h4>
                    <h1 class="mb-5 display-3 text-primary"><?php echo SALON_NAME_TOP; ?>
                        <?php echo SALON_NAME_BOTTOM; ?></h1>

                    <div class="position-relative mx-auto">
                        <input id="serviceSearch"
                            class="form-control border-2 border-secondary w-100 py-3 px-4 rounded-pill" type="text"
                            placeholder="Search for services (e.g. Hair Cut, Style)...">
                        <button type="button"
                            class="btn btn-primary border-2 border-secondary py-3 px-4 position-absolute rounded-pill text-white h-100"
                            style="top: 0; right: 0;">Search Now</button>
                    </div>
                </div>
                <div class="col-md-12 col-lg-5">
                    <div id="carouselId" class="carousel slide position-relative" data-bs-ride="carousel">
                        <div class="carousel-inner" role="listbox">
                            <div class="carousel-item active rounded">
                                <img src="<?php echo HERO_SLIDE_1; ?>"
                                    class="img-fluid w-100 h-100 bg-secondary rounded" alt="First slide">
                                <a href="#" class="btn px-4 py-2 text-white rounded">Elite Styling</a>
                            </div>
                            <div class="carousel-item rounded">
                                <img src="<?php echo HERO_SLIDE_2; ?>" class="img-fluid w-100 h-100 rounded"
                                    alt="Second slide">
                                <a href="#" class="btn px-4 py-2 text-white rounded">Advanced Care</a>
                            </div>
                            <?php if (defined('HERO_SLIDE_3') && !empty(HERO_SLIDE_3)): ?>
                                <div class="carousel-item rounded">
                                    <img src="<?php echo HERO_SLIDE_3; ?>" class="img-fluid w-100 h-100 rounded"
                                        alt="Third slide">
                                    <a href="#" class="btn px-4 py-2 text-white rounded">Premium Beauty</a>
                                </div>
                            <?php endif; ?>
                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#carouselId"
                            data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Previous</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#carouselId"
                            data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Next</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Hero End -->

    <!-- Hero End -->

    <div class="container-fluid salon-services py-5" id="services">
        <div class="container py-5">
            <div class="tab-class text-center">
                <div class="row g-4">
                    <div class="col-lg-4 text-start">
                        <h1>Our Services</h1>
                    </div>
                    <div class="col-lg-8 text-end">
                        <ul class="nav nav-pills d-inline-flex text-center mb-5">
                            <li class="nav-item">
                                <a class="d-flex m-2 py-2 bg-light rounded-pill active" data-bs-toggle="pill"
                                    href="#tab-all">
                                    <span class="text-dark" style="width: 130px;">All Services</span>
                                </a>
                            </li>
                            <?php
                            $categories = array_unique(array_column($services, 'category'));
                            foreach ($categories as $cat):
                                $icon = getCategoryIcon($cat);
                                ?>
                                <li class="nav-item">
                                    <a class="d-flex py-2 m-2 bg-light rounded-pill" data-bs-toggle="pill"
                                        href="#tab-<?php echo strtolower($cat); ?>">
                                        <span class="text-dark"
                                            style="width: 130px;"><?php echo htmlspecialchars($icon['label']); ?></span>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>

                <div class="tab-content">
                    <div id="tab-all" class="tab-pane fade show p-0 active">
                        <div class="row g-4">
                            <div class="col-lg-12">
                                <div class="row g-4">
                                    <?php foreach ($services as $service):
                                        $has_image = !empty($service['image']) && file_exists('uploads/services/' . $service['image']);
                                        $img_url = $has_image ? 'uploads/services/' . htmlspecialchars($service['image']) : 'images/logo1.png';
                                        $icon = getCategoryIcon($service['category'] ?? '');
                                        ?>
                                        <div class="col-md-6 col-lg-4 col-xl-3">
                                            <div class="rounded position-relative service-item"
                                                data-service-id="<?php echo $service['service_id']; ?>"
                                                onclick="selectService(this)">
                                                <div class="service-img">
                                                    <img src="<?php echo $img_url; ?>" class="img-fluid w-100 rounded-top"
                                                        alt="">
                                                    <div class="text-white bg-secondary px-3 py-1 rounded position-absolute service-category"
                                                        style="top: 10px; left: 10px;">
                                                        <?php echo htmlspecialchars($icon['label']); ?>
                                                    </div>
                                                </div>
                                                <div class="p-4 border border-secondary border-top-0 rounded-bottom">
                                                    <h4><?php echo htmlspecialchars($service['name']); ?></h4>
                                                    <p><?php echo htmlspecialchars(mb_strimwidth($service['description'] ?? '', 0, 60, '...')); ?>
                                                    </p>
                                                    <div class="d-flex justify-content-between flex-lg-wrap">
                                                        <p class="text-dark fs-5 fw-bold mb-0">
                                                            ₱<?php echo number_format($service['price'], 2); ?></p>
                                                        <a href="#booking"
                                                            class="btn border border-secondary rounded-pill px-3 text-primary"
                                                            onclick="event.stopPropagation(); selectService(this.closest('.service-item')); return false;"><i
                                                                class="fa fa-plus me-2 text-primary"></i> Register Now</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <?php foreach ($categories as $cat): ?>
                        <div id="tab-<?php echo strtolower($cat); ?>" class="tab-pane fade show p-0">
                            <div class="row g-4">
                                <div class="col-lg-12">
                                    <div class="row g-4">
                                        <?php foreach ($services as $service):
                                            if (strtolower($service['category'] ?? '') !== strtolower($cat))
                                                continue;
                                            $has_image = !empty($service['image']) && file_exists('uploads/services/' . $service['image']);
                                            $img_url = $has_image ? 'uploads/services/' . htmlspecialchars($service['image']) : 'images/logo1.png';
                                            $icon = getCategoryIcon($service['category'] ?? '');
                                            ?>
                                            <div class="col-md-6 col-lg-4 col-xl-3">
                                                <div class="rounded position-relative service-item"
                                                    data-service-id="<?php echo $service['service_id']; ?>"
                                                    onclick="selectService(this)">
                                                    <div class="service-img">
                                                        <img src="<?php echo $img_url; ?>" class="img-fluid w-100 rounded-top"
                                                            alt="">
                                                        <div class="text-white bg-secondary px-3 py-1 rounded position-absolute service-category"
                                                            style="top: 10px; left: 10px;">
                                                            <?php echo htmlspecialchars($icon['label']); ?>
                                                        </div>
                                                    </div>
                                                    <div class="p-4 border border-secondary border-top-0 rounded-bottom">
                                                        <h4><?php echo htmlspecialchars($service['name']); ?></h4>
                                                        <p><?php echo htmlspecialchars(mb_strimwidth($service['description'] ?? '', 0, 60, '...')); ?>
                                                        </p>
                                                        <div class="d-flex justify-content-between flex-lg-wrap">
                                                            <p class="text-dark fs-5 fw-bold mb-0">
                                                                ₱<?php echo number_format($service['price'], 2); ?></p>
                                                            <a href="#booking"
                                                                class="btn border border-secondary rounded-pill px-3 text-primary"
                                                                onclick="event.stopPropagation(); selectService(this.closest('.service-item')); return false;"><i
                                                                    class="fa fa-plus me-2 text-primary"></i> Register Now</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Products Start -->
    <div class="container-fluid py-5" id="products">
        <div class="container py-5">
            <div class="text-center mx-auto mb-5" style="max-width: 700px;">
                <h1 class="display-4">Bestseller Products</h1>
                <p>Shop our exclusive salon products for your home care routine.</p>
            </div>
            <div class="row g-4">
                <?php foreach ($products as $product):
                    $prod_img_path = 'uploads/products/' . $product['image'];
                    $has_prod_img = !empty($product['image']) && file_exists(__DIR__ . '/' . $prod_img_path);
                    $img_url = $has_prod_img ? htmlspecialchars($prod_img_path) : 'images/logo1.png';
                    ?>
                    <div class="col-lg-6 col-xl-4">
                        <div class="p-4 rounded bg-light">
                            <div class="row align-items-center">
                                <div class="col-6">
                                    <img src="<?php echo $img_url; ?>" class="img-fluid product-img mx-auto d-block" alt="">
                                </div>
                                <div class="col-6">
                                    <a href="#" class="h5"><?php echo htmlspecialchars($product['name']); ?></a>
                                    <div class="d-flex my-3">
                                        <i class="fas fa-star text-primary"></i>
                                        <i class="fas fa-star text-primary"></i>
                                        <i class="fas fa-star text-primary"></i>
                                        <i class="fas fa-star text-primary"></i>
                                        <i class="fas fa-star"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <!-- Products End -->

    <!-- Booking Start -->
    <div class="container-fluid py-5" id="booking">
        <div class="container py-5">
            <div class="row g-5 align-items-center">
                <div class="col-lg-6">
                    <h1 class="display-4 mb-4">Appointment Registration</h1>
                    <p class="mb-4">Select your desired service, choose a date that works for you, and pick an available
                        time slot. Our elite stylists are ready to provide you with a premium beauty experience once
                        your registration is complete.</p>
                    <div class="row g-4">
                        <div class="col-12">
                            <div class="d-flex p-4 rounded bg-light border-start border-primary border-5">
                                <i class="fa fa-gem fa-2x text-primary me-4"></i>
                                <div>
                                    <h4>Premium Care</h4>
                                    <p class="mb-0">Only the highest quality products for your hair and skin.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="d-flex p-4 rounded bg-light border-start border-primary border-5">
                                <i class="fa fa-user-tie fa-2x text-primary me-4"></i>
                                <div>
                                    <h4>Expert Stylists</h4>
                                    <p class="mb-0">Our team consists of certified professionals with years of
                                        experience.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="bg-light p-5 rounded shadow-sm">
                        <?php if (isset($booking_result['success']) && $booking_result['success']): ?>
                            <div class="alert alert-success border-0 shadow-sm mb-4">
                                <i class="fa fa-check-circle me-2"></i> Registration successful! Your reference ID:
                                <strong><?php echo $booking_result['booking_id']; ?></strong>
                                <?php if (!empty($booking_result['has_image'])): ?>
                                    <div class="mt-2 small" style="opacity: 0.9;">
                                        <i class="fas fa-paperclip me-1"></i> Your design attachment has been accepted and will be reviewed by our stylist.
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php elseif (isset($booking_result['success']) && !$booking_result['success']): ?>
                            <div class="alert alert-danger border-0 shadow-sm mb-4">
                                <i class="fa fa-exclamation-circle me-2"></i>
                                <?php echo $booking_result['message'] ?? 'Error processing registration'; ?>
                            </div>
                        <?php endif; ?>

                        <form action="index.php#booking" method="POST" enctype="multipart/form-data">
                            <input type="hidden" name="action" value="book">
                            <div class="row g-3">
                                <div class="col-12 col-sm-6">
                                    <input type="text" name="name" class="form-control border-0 py-3"
                                        placeholder="Your Name" required
                                        value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>">
                                </div>
                                <div class="col-12 col-sm-6">
                                    <input type="email" name="email" class="form-control border-0 py-3"
                                        placeholder="Your Email" required
                                        value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                                </div>
                                <div class="col-12">
                                    <input type="tel" name="phone" class="form-control border-0 py-3"
                                        placeholder="Your Phone" required
                                        value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">
                                </div>
                                <div class="col-12">
                                    <select name="service_id" id="form_service_id" class="form-select border-0 py-3"
                                        required onchange="handleServiceChange()">
                                        <option value="">Select Service</option>
                                        <?php foreach ($services as $svc): ?>
                                            <option value="<?php echo $svc['service_id']; ?>" <?php echo (($_POST['service_id'] ?? '') == $svc['service_id']) ? 'selected' : ''; ?>>
                                                <?php echo htmlspecialchars($svc['name']); ?> -
                                                ₱<?php echo number_format($svc['price'], 2); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <input type="date" name="booking_date" id="booking_date"
                                        class="form-control border-0 py-3" required min="<?php echo date('Y-m-d'); ?>"
                                        onchange="handleDateChange()"
                                        value="<?php echo htmlspecialchars($_POST['booking_date'] ?? ''); ?>">
                                </div>
                                <div class="col-12">
                                    <label class="form-label text-muted small ps-2">Reference Photo (Optional)</label>
                                    <input type="file" name="reference_image" class="form-control border-0 py-3" accept="image/*">
                                </div>
                                <div class="col-12">
                                    <textarea name="notes" class="form-control border-0 py-3" rows="3" placeholder="Additional Notes or Special Requests (Optional)"><?php echo htmlspecialchars($_POST['notes'] ?? ''); ?></textarea>
                                </div>
                                <div class="col-12">
                                    <div id="timeSlots" class="row g-2">
                                        <div class="col-12 text-center text-muted py-2 border rounded border-dashed">
                                            Please select a service and date to see available times
                                        </div>
                                    </div>
                                    <input type="hidden" name="booking_time" id="booking_time" required
                                        value="<?php echo htmlspecialchars($_POST['booking_time'] ?? ''); ?>">
                                </div>
                                <div class="col-12">
                                    <button class="btn btn-primary w-100 py-3 text-white fw-bold" type="submit">Complete
                                        Registration</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Booking End -->

    <!-- ── Image Lightbox ─────────────────────────────────────────────────────── -->
    <div class="img-lightbox" id="lightbox" onclick="closeLightbox(event)">
        <span class="img-lightbox-close" onclick="closeLightbox()">&times;</span>
        <img id="lightbox-img" src="" alt="">
    </div>

    <!-- Footer Start -->
    <div class="container-fluid bg-dark text-white-50 footer pt-5 mt-5">
        <div class="container py-5">
            <div class="pb-4 mb-4" style="border-bottom: 1px solid rgba(226, 175, 24, 0.5) ;">
                <div class="row g-4">
                    <div class="col-lg-3">
                        <div class="mb-0">
                            <h1 class="text-primary mb-0">Abing's Salon</h1>
                            <p class="text-secondary mb-0">Hair & Beauty</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row g-5">
                <div class="col-lg-3 col-md-6">
                    <div class="footer-item">
                        <h4 class="text-light mb-3">Why People Like us!</h4>
                        <p class="mb-4">typesetting, remaining essentially unchanged. It was popularised in the 1960s
                            with the lertset sheetscontaining Lorem Ipsum passages.</p>
                        <span class="btn border-secondary py-2 px-4 rounded-pill text-primary">Read More</span>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="d-flex flex-column text-start footer-item">
                        <h4 class="text-light mb-3">Shop Info</h4>
                        <span class="btn-link text-white-50">About Us</span>
                        <span class="btn-link text-white-50">Contact Us</span>
                        <span class="btn-link text-white-50">Privacy Policy</span>
                        <span class="btn-link text-white-50">Terms & Condition</span>
                        <span class="btn-link text-white-50">Return Policy</span>
                        <span class="btn-link text-white-50">FAQs & Help</span>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="d-flex flex-column text-start footer-item">
                        <h4 class="text-light mb-3">Account</h4>
                        <span class="btn-link text-white-50">My Account</span>
                        <span class="btn-link text-white-50">Shop details</span>
                        <span class="btn-link text-white-50">Shopping Cart</span>
                        <span class="btn-link text-white-50">Wishlist</span>
                        <span class="btn-link text-white-50">Order History</span>
                        <span class="btn-link text-white-50">International Orders</span>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="footer-item">
                        <h4 class="text-light mb-3">Contact</h4>
                        <p>Address: <?php echo SALON_ADDRESS; ?></p>
                        <p>Email: <?php echo SALON_EMAIL; ?></p>
                        <p>Phone: <?php echo SALON_PHONE; ?></p>
                        <p>Payment Accepted</p>
                        <img src="images/payment.png" class="img-fluid" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Footer End -->

    <!-- Copyright Start -->
    <div class="container-fluid copyright bg-dark py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                    <span class="text-light"><i class="fas fa-copyright text-light me-2"></i><?php echo SALON_NAME; ?>,
                        All right reserved.</span>
                </div>
                <div class="col-md-6 my-auto text-center text-md-end text-white">
                    Designed By: BSIT 4 years
                </div>
            </div>
        </div>
    </div>
    <!-- Copyright End -->

    <!-- Back to Top -->
    <a href="#" class="btn btn-primary border-3 border-primary rounded-circle back-to-top"><i
            class="fa fa-arrow-up"></i></a>

    <!-- JavaScript Libraries -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/wow/1.1.2/wow.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-easing/1.4.1/jquery.easing.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/waypoints/4.0.1/jquery.waypoints.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>

    <!-- Template Javascript -->
    <script>
        let selectedServiceId = "<?php echo $_POST['service_id'] ?? ''; ?>";
        let selectedTime = null;

        function selectService(element) {
            document.querySelectorAll('.service-item').forEach(el => el.classList.remove('border-primary', 'shadow'));
            element.classList.add('border-primary', 'shadow');
            selectedServiceId = element.dataset.serviceId;

            const serviceSelect = document.getElementById('form_service_id');
            if (serviceSelect) {
                serviceSelect.value = selectedServiceId;
            }

            // Scroll to booking section
            const bookingSection = document.getElementById('booking');
            if (bookingSection) {
                bookingSection.scrollIntoView({ behavior: 'smooth' });
            }

            loadTimeSlots();
        }

        function handleServiceChange() {
            selectedServiceId = document.getElementById('form_service_id').value;
            loadTimeSlots();
        }

        function handleDateChange() { loadTimeSlots(); }

        function loadTimeSlots() {
            const serviceId = selectedServiceId || document.getElementById('form_service_id').value;
            const date = document.getElementById('booking_date').value;
            const timeSlotsDiv = document.getElementById('timeSlots');

            if (!serviceId || !date) return;

            timeSlotsDiv.innerHTML = '<div class="col-12 text-center text-muted py-3"><i class="fas fa-spinner fa-spin me-2"></i>Loading available times…</div>';

            fetch('api/get-slots.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ service_id: serviceId, date: date })
            })
                .then(r => r.json())
                .then(data => {
                    if (data.slots && data.slots.length > 0) {
                        timeSlotsDiv.innerHTML = data.slots.map(slot => {
                            const disabledClass = slot.available ? '' : 'disabled';
                            const onClick = slot.available ? `onclick="selectTime(this, '${slot.time}')"` : '';
                            return `<div class="col-4 col-sm-3 mb-2">
                                <div class="time-slot border rounded p-2 text-center cursor-pointer small fw-bold ${disabledClass}" ${onClick}>${slot.time}</div>
                             </div>`;
                        }).join('');
                    } else {
                        timeSlotsDiv.innerHTML = '<div class="col-12 text-center text-danger py-2">No slots available for this date.</div>';
                    }
                })
                .catch(err => {
                    console.error('Error loading slots:', err);
                    timeSlotsDiv.innerHTML = '<div class="col-12 text-center text-danger py-2">Error loading slots. Please try again.</div>';
                });
        }

        function selectTime(element, time) {
            if (element.classList.contains('disabled')) return;
            selectedTime = time;
            document.getElementById('booking_time').value = time;
            document.querySelectorAll('.time-slot').forEach(slot => slot.classList.remove('bg-primary', 'text-white', 'border-primary'));
            element.classList.add('bg-primary', 'text-white', 'border-primary');
        }

        window.onload = function () {
            if (selectedServiceId || document.getElementById('form_service_id').value) {
                loadTimeSlots();
            }
        };

        // Live Service Search Logic
        document.getElementById('serviceSearch').addEventListener('input', function () {
            const query = this.value.toLowerCase().trim();
            const serviceItems = document.querySelectorAll('.service-item');
            let hasResults = false;

            serviceItems.forEach(item => {
                const name = item.querySelector('h4').textContent.toLowerCase();
                const desc = item.querySelector('p').textContent.toLowerCase();
                const parentCol = item.closest('.col-md-6');

                if (name.includes(query) || desc.includes(query)) {
                    parentCol.style.display = 'block';
                    hasResults = true;
                } else {
                    parentCol.style.display = 'none';
                }
            });

            // Optional: Show "no results" message if no services match
            // You could add a hidden div in each tab-pane for this
            const activeTabPane = document.querySelector('.tab-pane.active .row.g-4');
            let noResultsMsg = activeTabPane.querySelector('.no-services-found');

            if (!hasResults) {
                if (!noResultsMsg) {
                    noResultsMsg = document.createElement('div');
                    noResultsMsg.className = 'col-12 text-center py-5 no-services-found';
                    noResultsMsg.innerHTML = '<i class="fas fa-search fa-3x mb-3 text-muted"></i><h3>No services match your search.</h3><p class="text-muted">Try a different keyword or browse by category.</p>';
                    activeTabPane.appendChild(noResultsMsg);
                }
                noResultsMsg.style.display = 'block';
            } else if (noResultsMsg) {
                noResultsMsg.style.display = 'none';
            }

            // Scroll to services section if user starts searching
            if (query.length > 0) {
                document.getElementById('services').scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    </script>
</body>

</html>