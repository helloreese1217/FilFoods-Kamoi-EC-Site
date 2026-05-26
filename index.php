<?php 
require_once 'includes/db.php'; 
require 'includes/header.php'; 

$stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC LIMIT 10");
$carousel_products = $stmt->fetchAll();
?>

<main>
    <div class="site-container">
        
        <?php include 'includes/sidebar.php'; ?>

        <div class="main-content">
            
            <section class="hero-section fade-in-up">
                <div class="hero-content">
                    <span class="hero-tag" data-lang="hero_tag">
                        DIRECT FROM PHILIPPINES
                    </span>
                    <h1><span data-lang="hero_title_1">Authentic Taste</span> <br><span class="text-gradient" data-lang="hero_title_2">Modern Delivery</span></h1>
                    <p class="hero-text" data-lang="hero_desc">
                        Your favorite snacks, ingredients, and frozen goods, delivered to your doorstep in Japan.
                    </p>
                    <a href="products.php" class="hero-shop-btn" data-lang="shop_now">Shop Now</a>
                </div>
                <div class="hero-visual">
                    <img src="assets/images/logo.png" alt="Hero" fetchpriority="high">
                </div>
            </section>

            <section class="carousel-section fade-in-up" id="autoCarousel">
                
                <div class="section-header-flex">
                    <h2 class="section-title" data-lang="latest_arrivals">
                        Latest Arrivals
                    </h2>
                    
                    <div class="carousel-nav">
                        <button id="prev" class="slider-arrow">❮</button>
                        <span id="page"></span>
                        <button id="next" class="slider-arrow">❯</button>
                    </div>
                </div>

                <div class="carousel-window">
                    <div class="carousel-track" id="track">
                        
                        <?php if ($carousel_products): ?>
                            <?php foreach ($carousel_products as $p): ?>
                                <article class="carousel-card">
                                    <a href="product-details.php?id=<?php echo $p['id']; ?>" class="card_img">
                                        <img src="assets/images/<?php echo htmlspecialchars($p['image']); ?>" 
                                             alt="<?php echo htmlspecialchars($p['name']); ?>"
                                             loading="lazy"
                                             decoding="async"
                                             width="260" height="180">
                                    </a>
                                    <div class="card_cont">
                                        <span class="card-tag text-gold" data-lang="new_arrival">NEW ARRIVAL</span>
                                        <h3>
                                            <a href="product-details.php?id=<?php echo $p['id']; ?>" class="dynamic-text" 
                                               data-en="<?php echo htmlspecialchars($p['name']); ?>" 
                                               data-jp="<?php echo !empty($p['name_jp']) ? htmlspecialchars($p['name_jp']) : htmlspecialchars($p['name']); ?>">
                                                <?php echo htmlspecialchars($p['name']); ?>
                                            </a>
                                        </h3>
                                        <p class="product-price">¥<?php echo number_format($p['price']); ?></p>
                                    </div>
                                </article>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p class="carousel-empty-msg">No products found in database.</p>
                        <?php endif; ?>

                    </div>
                </div>
            </section>

            <section class="category-section fade-in-up">
                <h2 class="section-title" data-lang="shop_by_cat">
                    Shop by Category
                </h2>
                <div class="category-grid">
                    <a href="products.php?cat=rice and noodles" class="glass-panel cat-item">
                        <img src="assets/images/rice.png" class="cat-icon" alt="Rice">
                        <h4 class="cat-title" data-lang="cat_rice">Rice & Noodles</h4>
                    </a>
                    <a href="products.php?cat=sauce and mixes" class="glass-panel cat-item">
                        <img src="assets/images/sauce.png" class="cat-icon" alt="Sauces">
                        <h4 class="cat-title" data-lang="cat_sauce">Sauces & Mixes</h4>
                    </a>
                    <a href="products.php?cat=canned goods" class="glass-panel cat-item">
                        <img src="assets/images/can.png" class="cat-icon" alt="Canned">
                        <h4 class="cat-title" data-lang="cat_canned">Canned Goods</h4>
                    </a>
                    <a href="products.php?cat=snacks and chips" class="glass-panel cat-item">
                        <img src="assets/images/snack.png" class="cat-icon" alt="Snacks">
                        <h4 class="cat-title" data-lang="cat_snacks">Snacks & Chips</h4>
                    </a>
                    <a href="products.php?cat=drinks" class="glass-panel cat-item">
                        <img src="assets/images/drink.png" class="cat-icon" alt="Drinks">
                        <h4 class="cat-title" data-lang="cat_drinks">Drinks</h4>
                    </a>
                    <a href="products.php?cat=frozen foods" class="glass-panel cat-item">
                        <img src="assets/images/frozen.png" class="cat-icon" alt="Frozen">
                        <h4 class="cat-title" data-lang="cat_frozen">Frozen Foods</h4>
                    </a>
                </div>
            </section>

            <section class="info-section fade-in-up">
                <div class="glass-panel info-box fade-in-up">
                    <h3 class="info-heading" data-lang="why_shop">Why Shop with FilFoods?</h3>
                    <div class="info-grid-features">
                        <div class="info-feature">
                            <img src="assets/images/rocket.png" class="info-icon" alt="Fast Shipping">
                            <h4 data-lang="fast_shipping">Fast Shipping</h4>
                            <p data-lang="fast_shipping_desc">We deliver nationwide via Kuroneko Yamato & Sagawa Express.</p>
                        </div>
                        <div class="info-feature">
                            <img src="assets/images/ph.png" class="info-icon" alt="Authentic">
                            <h4 data-lang="auth_flavors">Authentic Flavors</h4>
                            <p data-lang="auth_flavors_desc">Directly imported from the Philippines to your table.</p>
                        </div>
                        <div class="info-feature">
                            <img src="assets/images/ice.png" class="info-icon" alt="Frozen">
                            <h4 data-lang="fresh_frozen">Fresh & Frozen</h4>
                            <p data-lang="fresh_frozen_desc">We use Cool Ta-Q-Bin to ensure your frozen goods arrive cold.</p>
                        </div>
                    </div>
                </div>
            </section>

        </div> 
    </div> 
</main>

<script>
    'use strict';
    const track = document.getElementById('track');
    const cards = document.querySelectorAll('.carousel-card');
    const totalCards = cards.length;
    let current = 0;
    let itemWidth = 0;
    let maxIndex = 0;
    

    let autoScrollInterval;
    const autoScrollDelay = 3000;

    // Drag / Swipe Logic
    let isDown = false;
    let startX;
    let walk = 0;
    let wasDragged = false;

    track.style.cursor = 'grab';
    track.style.userSelect = 'none';

    function updateDimensions() {
        if(totalCards === 0) return;
        
        const cardStyle = window.getComputedStyle(cards[0]);
        const cardW = cards[0].offsetWidth; 
        const trackStyle = window.getComputedStyle(track);
        const gap = parseFloat(trackStyle.getPropertyValue('gap')) || 20;
        itemWidth = cardW + gap;
        const containerWidth = document.querySelector('.carousel-window').offsetWidth;
        const visibleCards = Math.floor(containerWidth / itemWidth);
        
        maxIndex = Math.max(0, totalCards - visibleCards);
        
        if (current > maxIndex) current = maxIndex;
        moveTrack();
        updatePage();
    }

    function changeSlide(num) {
        if(totalCards === 0) return;

        if(current + num >= 0 && current + num <= maxIndex) {
            current += num;
        } else if (current + num > maxIndex) {
            current = 0; 
        } else if (current + num < 0) {
            current = maxIndex; 
        }
        moveTrack();
        updatePage();
    }

    function moveTrack() {
        const container = document.querySelector('.carousel-window');
        const containerWidth = container.offsetWidth;
        const trackWidth = track.scrollWidth;
        const style = window.getComputedStyle(container);
        const padding = (parseFloat(style.paddingLeft) || 0) + (parseFloat(style.paddingRight) || 0);
        const maxTranslate = Math.max(0, trackWidth - (containerWidth - padding));
        let translateX = current * itemWidth;

        if (translateX > maxTranslate) {
            translateX = maxTranslate;
        }
        track.style.transform = `translateX(-${translateX}px)`;
    }

    function updatePage() {
        document.getElementById('page').textContent = `${current + 1}`; 
    }

    function snapToSlide() {
        const threshold = 50;
        if (walk < -threshold) {
            changeSlide(1);
        } else if (walk > threshold) {
            changeSlide(-1);
        } else {
            moveTrack();
        }
        walk = 0;
    }

   
    function startAutoScroll() {
        stopAutoScroll(); 
        autoScrollInterval = setInterval(() => {
            changeSlide(1); 
        }, autoScrollDelay);
    }

    function stopAutoScroll() {
        clearInterval(autoScrollInterval);
    }

    // Mouse Events
    track.addEventListener('mousedown', (e) => {
        isDown = true;
        wasDragged = false;
        track.style.cursor = 'grabbing';
        startX = e.pageX;
        stopAutoScroll();
    });

    track.addEventListener('mouseleave', () => {
        if (!isDown) return;
        isDown = false;
        track.style.cursor = 'grab';
        snapToSlide();
        startAutoScroll();
    });

    track.addEventListener('mouseup', () => {
        if (!isDown) return;
        isDown = false;
        track.style.cursor = 'grab';
        snapToSlide();
        startAutoScroll();
    });

    track.addEventListener('mousemove', (e) => {
        if (!isDown) return;
        e.preventDefault();
        const x = e.pageX;
        walk = (x - startX);
        if (Math.abs(walk) > 5) wasDragged = true;
        const currentTranslate = -(current * itemWidth) + walk;
        track.style.transform = `translateX(${currentTranslate}px)`;
    });

    // Touch Events
    track.addEventListener('touchstart', (e) => {
        isDown = true;
        wasDragged = false;
        startX = e.touches[0].pageX;
        stopAutoScroll();
    }, {passive: true});

    track.addEventListener('touchend', () => {
        isDown = false;
        snapToSlide();
        startAutoScroll();
    });

    track.addEventListener('touchmove', (e) => {
        if (!isDown) return;
        const x = e.touches[0].pageX;
        walk = (x - startX);
        if (Math.abs(walk) > 5) wasDragged = true;
        const currentTranslate = -(current * itemWidth) + walk;
        track.style.transform = `translateX(${currentTranslate}px)`;
    }, {passive: false});

    // Prevent links from firing if dragged
    const links = track.querySelectorAll('a');
    links.forEach(link => {
        link.addEventListener('click', (e) => {
            if (wasDragged) {
                e.preventDefault();
                e.stopPropagation();
            }
        });
        const img = link.querySelector('img');
        if(img) img.addEventListener('dragstart', (e) => e.preventDefault());
    });
   
    document.getElementById('prev').onclick = () => {
        changeSlide(-1);
        startAutoScroll(); 
    };
    document.getElementById('next').onclick = () => {
        changeSlide(1);
        startAutoScroll();
    };

    
    const carouselSection = document.getElementById('autoCarousel');
    carouselSection.addEventListener('mouseenter', stopAutoScroll);
    carouselSection.addEventListener('mouseleave', startAutoScroll);


    updateDimensions();
    startAutoScroll();
    window.addEventListener('resize', updateDimensions);
</script>

<?php require 'includes/footer.php'; ?>