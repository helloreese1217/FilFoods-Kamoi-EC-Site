<?php require 'includes/header.php' ;?>
<main>
    <div class="site-container"> <?php include 'includes/sidebar.php'; ?>
        <div class="main-content page-wrapper" style="gap: 20px;">
            
            <section class="section-header" style="margin-bottom: 0;">
                <h1><span data-lang="visit_our">Visit Our</span> <span class="text-gradient" data-lang="store">Store</span></h1>
                <p class="text-muted" data-lang="map_desc">Come verify our quality in person! We are located just a few minutes from the station.</p>
            </section>

            <div class="content-card" style="padding-top: 20px;">
                <div class="map-frame mb-large">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3247.072297121659!2d139.56494197632617!3d35.51322797264188!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x601858e65796013d%3A0x6b40283733181820!2sKamoi%20Station!5e0!3m2!1sen!2sjp!4v1700000000000!5m2!1sen!2sjp" 
                        width="100%" 
                        height="450" 
                        class="map-iframe" 
                        allowfullscreen="" 
                        loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
                
                <div class="split-layout">
                    <div class="flex-row-center" style="display: flex; align-items: center; gap: 15px;">
                        <span class="icon-large" style="margin-bottom: 0;"></span>
                        <div>
                            <strong data-lang="address">Address</strong>
                            <p class="text-muted" data-lang="store_address" style="white-space: pre-line;">101 Takahashi Tempo 4-1-12
Kamoi, Midori-ku, Yokohama</p>
                        </div>
                    </div>
                    <div class="flex-row-center" style="display: flex; align-items: center; gap: 15px;">
                        <span class="icon-large" style="margin-bottom: 0;"></span>
                        <div>
                            <strong data-lang="opening_hours">Opening Hours</strong>
                            <p class="text-muted"><span data-lang="hours_text">Mon - Sat: 9:00 AM - 7:00 PM</span><br><span class="text-highlight-red" data-lang="closed_sun">Sun: Closed</span></p>
                        </div>
                    </div>
                </div>
            </div>
            
        </div> 
    </div> 
</main>
<?php require 'includes/footer.php'; ?>