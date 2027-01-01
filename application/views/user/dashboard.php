<div class="container-fluid bgcustom text-white text-center size p-5">
    <h1 class="welcome">
        <span class="welcome-top">Welcome to</span><br>
        Capitol University <br>Official Giftshop
    </h1>
    <p class="fs-4 mt-3"> Your one-stop destination for textbooks, uniforms, and official university merchandise </p>
    <div class="d-flex gap-4 mt-5 justify-content-center">
        <a href="<?php echo site_url('shop/browse'); ?>" class="btn btn-danger btn-lg px-5">Shop now</a>
        <a href="<?php echo site_url('user/reservations'); ?>"class="btn btn-logins btn-lg px-5 sizelogin">My Reservation</a>
    </div>
</div>

<div class="shopcateg" style="padding-top: 60px; padding-bottom: 60px;">
    <div class="text-center mb-5">
        <p class="welcome category-title" style="color: #800000;">Total Person Development</p>
        <hr class="w-50 mx-auto border-danger opacity-50">
        <p class="fs-5">Browse our extensive collection of university essentials</p>
    </div>

    <!-- Carousel -->
    <div id="demo" class="carousel slide" data-bs-ride="carousel">

        <!-- Indicators/dots -->
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#demo" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#demo" data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#demo" data-bs-slide-to="2"></button>
            <button type="button" data-bs-target="#demo" data-bs-slide-to="3"></button>
        </div>

        <!-- The slideshow/carousel -->
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="<?php echo base_url('uploads/products/carousel1.jpg'); ?>" alt="Slide 1" class="d-block w-100">
            </div>
            <div class="carousel-item">
                <img src="<?php echo base_url('uploads/products/carousel2.jpg'); ?>" alt="Slide 2" class="d-block w-100">
            </div>
            <div class="carousel-item">
                <img src="<?php echo base_url('uploads/products/carousel3.jpg'); ?>" alt="Slide 3" class="d-block w-100">
            </div>
            <div class="carousel-item">
                <img src="<?php echo base_url('uploads/products/carousel4.jpg'); ?>" alt="Slide 4" class="d-block w-100">
            </div>
        </div>

        <button class="carousel-control-prev" type="button" data-bs-target="#demo" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#demo" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>

    <section class="shopcateg announcements-section pb-5">
    <hr class="border-danger opacity-50 mb-4">
    <p class="text-center fw-semibold mb-4" style="color: var(--maroon);">What's new &amp; Announcements</p>

    <div class="row g-4 align-items-stretch">
        <!-- Left: Featured Announcement -->
        <div class="col-lg-5">
            <h2 class="fw-bold mb-3" style="color: var(--maroon);">Featured Announcement</h2>

            <div class="featured-card position-relative overflow-hidden shadow-sm">
                <img src="<?php echo base_url('uploads/products/featured-uniform.jpg'); ?>"
                     alt="Type A Uniform Restocked"
                     class="w-100 h-100 object-fit-cover">

                <span class="badge-gold position-absolute top-0 start-0 m-3">NEW</span>

                <div class="featured-overlay position-absolute bottom-0 start-0 end-0 p-4 text-white">
                    <h3 class="fw-bold fs-4 mb-2">Type A Uniform Restocked!</h3>
                    <p class="small mb-0 opacity-90">
                        Lorem ipsum dolor sit amet consectetur adipiscing elit consequat id harum amet consectetur cillum dolor quo id sit fuga sunt exercitation.
                    </p>
                </div>
            </div>
        </div>

        <!-- Right: Latest Updates -->
        <div class="col-lg-7">
            <h2 class="fw-bold mb-3" style="color: var(--maroon);">Latest Updates</h2>

            <div class="d-flex flex-column gap-3">
                <!-- Update 1 -->
                <div class="update-card d-flex bg-white shadow-sm">
                    <div class="update-date update-date-maroon d-flex flex-column justify-content-center align-items-center text-white">
                        <span class="update-day">04</span>
                        <span class="update-month">December</span>
                    </div>
                    <div class="p-3 d-flex flex-column justify-content-center">
                        <span class="badge-gold align-self-start mb-2">Restock</span>
                        <p class="small mb-0 text-dark">
                            Lorem ipsum dolor sit amet consectetur adipiscing elit consequat id
                        </p>
                    </div>
                </div>

                <!-- Update 2 -->
                <div class="update-card d-flex bg-white shadow-sm">
                    <div class="update-date update-date-gold d-flex flex-column justify-content-center align-items-center text-white">
                        <span class="update-day">12</span>
                        <span class="update-month">December</span>
                    </div>
                    <div class="p-3 d-flex flex-column justify-content-center">
                        <span class="badge-maroon align-self-start mb-2">New Arrival</span>
                        <p class="small mb-0 text-dark">
                            Lorem ipsum dolor sit amet consectetur adipiscing elit consequat id
                        </p>
                    </div>
                </div>

                <!-- Update 3 -->
                <div class="update-card d-flex bg-white shadow-sm">
                    <div class="update-date update-date-maroon d-flex flex-column justify-content-center align-items-center text-white">
                        <span class="update-day">15</span>
                        <span class="update-month">December</span>
                    </div>
                    <div class="p-3 d-flex flex-column justify-content-center">
                        <span class="badge-gold align-self-start mb-2">Restock</span>
                        <p class="small mb-0 text-dark">
                            Lorem ipsum dolor sit amet consectetur adipiscing elit consequat id
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Announcements & Latest Updates -->
<section class="shopcateg announcements-section mb-5">
    <hr class="border-danger opacity-50 mb-4">
    <h1 class="text-center fs-5 fw-bold mb-4" style="color: var(--maroon);">What's new &amp; Announcements</h1>

    <div class="row g-4 align-items-stretch">
        <!-- Left: Featured Announcement -->
        <div class="col-lg-5">
            <h2 class="ann-heading mb-3">Featured Announcement</h2>

            <?php if ( ! empty($featured)): ?>
                <div class="featured-card position-relative overflow-hidden shadow-sm">
                    <img src="<?php echo base_url($featured['image_url'] ?: 'uploads/products/featured-uniform.jpg'); ?>"
                         alt="<?php echo html_escape($featured['title']); ?>"
                         class="w-100 h-100 object-fit-cover">

                    <span class="badge-<?php echo $featured['badge_color'] === 'maroon' ? 'maroon' : 'gold'; ?> position-absolute top-0 start-0 m-3">
                        <?php echo html_escape($featured['badge_text']); ?>
                    </span>

                    <div class="featured-overlay position-absolute bottom-0 start-0 end-0 p-4 text-white">
                        <h3 class="featured-title mb-2"><?php echo html_escape($featured['title']); ?></h3>
                        <p class="small mb-0 opacity-90">
                            <?php echo html_escape($featured['description']); ?>
                        </p>
                    </div>
                </div>
            <?php else: ?>
                <div class="featured-card d-flex align-items-center justify-content-center bg-light text-muted">
                    No featured announcement yet.
                </div>
            <?php endif; ?>
        </div>

        <!-- Right: Latest Updates -->
        <div class="col-lg-7">
            <h2 class="ann-heading mb-3">Latest Updates</h2>

            <div class="d-flex flex-column gap-3">
                <?php if (empty($updates)): ?>
                    <p class="text-muted">No updates yet.</p>
                <?php endif; ?>

                <?php foreach ($updates as $item): ?>
                    <div class="update-card d-flex bg-white">
                        <div class="update-date <?php echo $item['badge_color'] === 'gold' ? 'update-date-gold' : 'update-date-maroon'; ?> d-flex flex-column justify-content-center align-items-center text-white">
                            <span class="update-day"><?php echo date('d', strtotime($item['event_date'])); ?></span>
                            <span class="update-month"><?php echo date('F', strtotime($item['event_date'])); ?></span>
                        </div>
                        <div class="p-3 d-flex flex-column justify-content-center">
                            <span class="badge-<?php echo $item['badge_color'] === 'maroon' ? 'maroon' : 'gold'; ?> align-self-start mb-2">
                                <?php echo html_escape($item['badge_text']); ?>
                            </span>
                            <p class="small mb-0 text-dark">
                                <?php echo html_escape($item['description']); ?>
                            </p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
</div>