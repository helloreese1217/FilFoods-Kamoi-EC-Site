<?php require_once 'includes/header.php'; ?>
<main class="site-container">
    <?php include 'includes/sidebar.php'; ?>
    
    <div class="main-content page-wrapper" style="gap: 30px;">
        
        <div class="section-header fade-in-up" style="margin-bottom: 0;">
            <h1 class="text-highlight-blue mb-small" data-lang="get_in_touch">Get in Touch</h1>
            <p class="text-muted" data-lang="contact_desc">Have a question about your order, product availability, or just want to say hello? Send us a message!</p>
        </div>

        <div class="split-layout">
            
            <div class="content-card fade-in-up">
                <form action="#" method="POST">
                    <div class="form-group">
                        <label class="form-label" data-lang="fullname_label">Full Name</label>
                        <input type="text" placeholder="e.g. Juan Dela Cruz" class="form-input" data-lang="contact_name_placeholder">
                    </div>
                    <div class="form-group">
                        <label class="form-label" data-lang="email_label">Email Address</label>
                        <input type="email" placeholder="e.g. juan@email.com" class="form-input" data-lang="email_placeholder">
                    </div>
                    <div class="form-group">
                        <label class="form-label" data-lang="message_label">Message</label>
                        <textarea placeholder="How can we help you today?" class="form-input form-textarea" data-lang="message_placeholder"></textarea>
                    </div>
                    <button type="button" class="hero-shop-btn btn-full" data-lang="send_message">Send Message</button>
                </form>
            </div>

            <div class="content-card content-card-blue fade-in-up">
                <h3 class="mb-large contact-info-block" data-lang="contact_info">Contact Info</h3>
                
                <div class="contact-info-block">
                    <span class="contact-label" data-lang="visit_us">VISIT US</span>
                    <span class="contact-value" data-lang="store_address" style="white-space: pre-line;">101 Takahashi Tempo 4-1-12
Kamoi, Midori-ku, Yokohama</span>
                </div>

                <div class="contact-info-block">
                    <span class="contact-label" data-lang="email_us">EMAIL US</span>
                    <span class="contact-value">support@filfoods.jp</span>
                </div>

                <div class="contact-info-block">
                    <span class="contact-label" data-lang="call_us">CALL US</span>
                    <span class="contact-value">080-1234-5678</span>
                </div>
            </div>

        </div>
    </div>
</main>
<?php require_once 'includes/footer.php'; ?>