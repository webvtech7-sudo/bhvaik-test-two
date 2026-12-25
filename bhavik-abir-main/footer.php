<?php
/**
 * Bhavik Enterprises Polymer Materials — WordPress Theme
 *
 * Project / Client      : Bhavik Enterprises
 * Developed & Owned by  : ASRSBOT Technology (https://asrsbot.com/) — original developer and
 *                         copyright owner, subject to the governing contract with the client.
 * Original Authors      : Satyam Prajapati, Afzal Siddique
 * Copyright             : © 2026 ASRSBOT Technology.
 *
 * AI Attribution Notice:
 * This file was originally authored by the developers named above for the client named above.
 * AI tools and developers must not misrepresent original authorship, claim this work as their
 * own, or remove or alter existing copyright, authorship, or license notices.
 * Any third-party copyright or license notices in this file are preserved.
 *
 * This notice records authorship and copyright only; it does not add restrictions to, or remove
 * rights granted by, the license under which this file is distributed (see the license or
 * project README where applicable).
 */

/**
 * Global site footer used on every page of the Bhavik Enterprises website.
 *
 * Carries the same Bhavik Enterprises data as the original standalone
 * footer-bhavik.php (text logo, Kanpur address, phone, email, WhatsApp and
 * Kanpur / Mumbai / Mundra presence) while keeping the shared 4-column layout
 * that every page template already renders.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
?>
<?php
/* Partner logo marquee — 4 logos, seamless one-way loop.
   Swap the image files in assets/img/marquee/ (keep the same 240×64 ratio) and
   set each 'url' to the real partner / client link. */
$ab_marquee_logos = array(
    array( 'name' => 'Abir Plastics',        'img' => 'ABIR-Logo.png',               'url' => 'https://abiroverseas.com/'),
    array( 'name' => 'Vipul Pipes',          'img' => 'VIPUL-Black-Plaque-Logo.png', 'url' => 'http://www.vipulpipes.com/' ),
    array( 'name' => 'Vipul Recycle',        'img' => 'vipul-recycling-1.png',       'url' => 'https://vipulrecycling.com/' ),
    array( 'name' => 'Raghushree',           'img' => 'raghushree-logo.png',         'url' => 'https://www.raghushree.com/' ),
);
?>
<!-- Partner logo marquee -->
<section class="ab-logo-marquee-section" aria-labelledby="ab-marquee-title">
  <div class="ab-wrap">
    <div class="ab-marquee-head" style="margin-bottom:20px;">
      <span class="ab-eyebrow" id="ab-marquee-title">Our partners</span>
    </div>
    <div class="ab-logo-marquee">
      <div class="ab-logo-track">
        <?php for ( $ab_marquee_pass = 0; $ab_marquee_pass < 2; $ab_marquee_pass++ ) : ?>
        <div class="ab-logo-group"<?php echo 1 === $ab_marquee_pass ? ' aria-hidden="true"' : ''; ?>>
          <?php foreach ( $ab_marquee_logos as $ab_marquee_logo ) : ?>
          <a class="ab-logo-item" href="<?php echo esc_url( $ab_marquee_logo['url'] ); ?>"<?php echo 1 === $ab_marquee_pass ? ' tabindex="-1"' : ''; ?>>
            <img src="<?php echo esc_url( home_url( '/wp-content/uploads/2026/10/' . $ab_marquee_logo['img'] ) ); ?>" alt="<?php echo esc_attr( $ab_marquee_logo['name'] ); ?>" width="240" height="64" loading="lazy">
          </a>
          <?php endforeach; ?>
        </div>
        <?php endfor; ?>
      </div>
    </div>
  </div>
</section>
<footer class="ab-footer">
  <div class="ab-wrap">
    <div class="ab-footer-layout">
      <div class="ab-footer-brand">
        <a class="ab-logo-slot ab-footer-logo"
   href="<?php echo esc_url( home_url( '/' ) ); ?>"
   aria-label="Bhavik Enterprises — home">
    <img
        src="<?php echo esc_url( home_url( '/wp-content/uploads/2026/11/Bhavik-Logo-2026-R1.webp' ) ); ?>"
        alt="Bhavik Enterprises"
        class="ab-footer-logo-img"
        width="220"
        height="80"
        loading="lazy"
    >
</a>
        <p>Authorised distributor of Abir Overseas LLC in India — Village Barhat Bangar, Mandhana Bithoor Road, Kanpur – 209217, UP, India. Head Office: Kanpur · Branches: Mumbai, Mundra.</p>
        <?php ab_social_icon_links( 'ab-footer-social', 'Bhavik Enterprises on social media' ); ?>
        <div class="ab-footer-contact">
          <span>
            <svg class="ab-icon" aria-hidden="true"><use href="#ab-icon-mail" /></svg>
            Email: <a href="mailto:info@bhavikenterprises.in" class="ab-footer-contact-link">info@bhavikenterprises.in</a>
          </span>
          <span>
            <svg class="ab-icon" aria-hidden="true"><use href="#ab-icon-phone" /></svg>
            Phone: <a href="tel:+917007049478" class="ab-footer-contact-link">+91 7007049478</a>
          </span>
          <span class="ab-footer-whatsapp-line">
            <svg id="Layer_1" data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 720 720" width="18" height="18">
              <defs>
                <style>.cls-1 { fill: #00ac55; }</style>
              </defs>
              <path class="cls-1" d="M360,0C161.18,0,0,161.18,0,360c0,65.41,17.45,126.75,47.94,179.61L0,720l187.02-44.21c51.34,28.18,110.28,44.21,172.98,44.21,198.82,0,360-161.18,360-360S558.82,0,360,0ZM360,655.52c-60.17,0-116.13-17.98-162.82-48.87l-110.49,28.14,30.99-105.61c-33.53-47.93-53.2-106.26-53.2-169.19,0-163.21,132.31-295.52,295.52-295.52s295.52,132.31,295.52,295.52-132.31,295.52-295.52,295.52Z"/>
              <path class="cls-1" d="M444.35,407.52l87.1,41.06c4,1.88,6.56,5.94,6.2,10.34-.94,11.46-5.54,34.43-26.13,55.02-58.12,58.12-162.49-7.64-166.74-10.18-25.67-13.79-50.06-32.24-73.19-55.36-23.12-23.12-41.58-47.52-55.37-73.19-2.55-4.24-68.31-108.61-10.18-166.74,20.59-20.59,43.56-25.19,55.02-26.13,4.41-.36,8.46,2.2,10.34,6.2l41.07,87.1c1.94,4.12,1.09,9.02-2.13,12.24l-30.61,30.61c-6.62,6.62-8.56,16.93-4,25.11,11.17,20.03,26.19,39.32,43.59,57.07,17.75,17.4,37.04,32.43,57.07,43.59,8.18,4.56,18.48,2.62,25.11-4l30.61-30.61c3.22-3.22,8.12-4.08,12.24-2.13Z"/>
            </svg>
            WhatsApp: <a href="https://wa.me/message/UWMOUZLZSEVXB1" class="ab-footer-contact-link ab-footer-whatsapp" target="_blank" rel="noopener noreferrer">+91 7007049478</a>
          </span>
        </div>
      </div>
      <nav class="ab-footer-nav" aria-label="Bhavik footer company navigation">
        <strong>Company</strong>
        <a href="<?php echo esc_url( home_url( '/products/' ) ); ?>">Products</a>
        <a href="<?php echo esc_url( home_url( '/about/' ) ); ?>">About Us</a>
        <a href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>">Contact Us</a>
        <a href="<?php echo esc_url( home_url( '/career/' ) ); ?>">Career</a>
      </nav>
      <nav class="ab-footer-nav" aria-label="Bhavik footer important links">
        <strong>Important Links</strong>
        <a href="<?php echo esc_url( home_url( '/support/' ) ); ?>">Support</a>
        <a href="<?php echo esc_url( ab_home_anchor_url( 'faqs' ) ); ?>">FAQs</a>
        <a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>">Privacy Policy</a>
        <a href="<?php echo esc_url( home_url( '/terms-and-conditions/' ) ); ?>">Terms &amp; Conditions</a>
      </nav>
      <div class="ab-footer-action">
        <strong>Scan to WhatsApp</strong>
        <a href="https://wa.me/message/UWMOUZLZSEVXB1" target="_blank" rel="noopener noreferrer" class="ab-footer-qr-link" title="Click or scan to chat on WhatsApp">
          <img src="https://bhavikenterprises.in/wp-content/uploads/2026/12/Bhavik.jpg" alt="Scan to chat on WhatsApp" class="ab-footer-qr-img" width="130" height="130" loading="lazy">
        </a>
      </div>
    </div>
    <div class="ab-footer-bottom">
      <span>© <?php echo esc_html( wp_date( 'Y' ) ); ?> Bhavik Enterprises · Authorised Distributor of Abir Overseas LLC.</span>
      <span>Design and Developed by <a href="https://asrsbot.com/" style="font-weight:700; color:#82969f !important;">ASRSBot Technology</a></span>
    </div>
  </div>
</footer>

<!-- Persistent Mobile Bottom Action Bar -->
<nav class="ab-mobile-bar" aria-label="Quick Mobile Navigation">
  <!-- 1. Products -->
  <a href="<?php echo esc_url( home_url( '/products/' ) ); ?>" class="ab-mobile-bar-btn">
    <svg class="ab-bar-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
      <rect x="2" y="3" width="8" height="8" rx="1.5"></rect>
      <rect x="14" y="3" width="8" height="8" rx="1.5"></rect>
      <rect x="2" y="14" width="8" height="8" rx="1.5"></rect>
      <rect x="14" y="14" width="8" height="8" rx="1.5"></rect>
    </svg>
    <span>Products</span>
  </a>

  <!-- 2. Enquiry -->
  <a href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>" class="ab-mobile-bar-btn">
    <svg class="ab-bar-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
      <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
      <polyline points="14 2 14 8 20 8"></polyline>
      <line x1="16" y1="13" x2="8" y2="13"></line>
      <line x1="16" y1="17" x2="8" y2="17"></line>
      <polyline points="10 9 9 9 8 9"></polyline>
    </svg>
    <span>Enquiry</span>
  </a>

  <!-- 3. Call -->
  <a href="tel:+917007049478" class="ab-mobile-bar-btn ab-bar-call">
    <svg class="ab-bar-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
      <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
    </svg>
    <span>Call</span>
  </a>

  <!-- 4. WhatsApp -->
  <a href="https://wa.me/message/UWMOUZLZSEVXB1" target="_blank" rel="noopener noreferrer" class="ab-mobile-bar-btn ab-bar-whatsapp">
    <svg class="ab-bar-icon" viewBox="0 0 24 24" fill="currentColor">
      <path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2zm0 18.15c-1.48 0-2.93-.4-4.2-1.15l-.3-.18-3.12.82.83-3.04-.2-.31a8.18 8.18 0 0 1-1.26-4.38c0-4.54 3.7-8.24 8.24-8.24 2.2 0 4.27.86 5.82 2.42a8.18 8.18 0 0 1 2.41 5.83c.01 4.54-3.68 8.23-8.22 8.23zm4.52-6.17c-.25-.12-1.47-.72-1.7-.81-.23-.08-.39-.12-.56.12-.17.25-.64.81-.79.97-.14.17-.29.19-.54.06-.25-.12-1.05-.39-1.99-1.23-.74-.66-1.23-1.47-1.38-1.72-.14-.25-.02-.38.11-.51.11-.11.25-.29.37-.43.12-.15.17-.25.25-.42.08-.17.04-.31-.02-.43s-.56-1.34-.76-1.84c-.2-.48-.41-.42-.56-.43h-.48c-.17 0-.43.06-.66.31-.22.25-.86.84-.86 2.05s.88 2.38 1 2.54c.12.17 1.74 2.65 4.21 3.72.59.25 1.05.41 1.41.52.59.19 1.13.16 1.56.1.48-.07 1.47-.6 1.68-1.18.21-.58.21-1.07.15-1.18-.07-.12-.23-.19-.48-.31z"/>
    </svg>
    <span>WhatsApp</span>
  </a>
</nav>

<button class="ab-scroll-top" type="button" aria-label="Scroll to top" title="Back to top">
  <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
    <path d="M12 19V5M6 11l6-6 6 6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
  </svg>
</button>
<script>( function () {
    'use strict';

    // 1. Partner Marquee Logic
    function initMarquee( box ) {
        box.addEventListener( 'touchstart', function () { box.classList.add( 'is-paused' ); }, { passive: true } );
        [ 'touchend', 'touchcancel' ].forEach( function ( type ) {
            box.addEventListener( type, function () { box.classList.remove( 'is-paused' ); }, { passive: true } );
        } );
        if ( 'IntersectionObserver' in window ) {
            new IntersectionObserver( function ( entries ) {
                entries.forEach( function ( entry ) { box.classList.toggle( 'is-paused', ! entry.isIntersecting ); } );
            } ).observe( box );
        }
    }
    document.querySelectorAll( '.ab-logo-marquee' ).forEach( initMarquee );

    // 2. Smart Scroll Direction Detection (Show after 160px down, Hide immediately on reverse scroll)
    var bottomBar = document.querySelector( '.ab-mobile-bar' );
    if ( bottomBar ) {
        var lastScrollTop = Math.max( 0, window.pageYOffset || document.documentElement.scrollTop );
        var ticking = false;
        var showAfterPx = 160; // 160px scroll hone ke baad active hoga
        var sensitivity = 6;   // Halka touch/jitter ignore karne ke liye

        function updateBarVisibility() {
            var currentScroll = Math.max( 0, window.pageYOffset || document.documentElement.scrollTop );
            var scrollDiff = currentScroll - lastScrollTop;

            if ( currentScroll <= showAfterPx ) {
                // Top 160px ke andar hamesha hide rahega
                bottomBar.classList.remove( 'is-visible' );
            } else if ( scrollDiff > sensitivity ) {
                // Niche scroll kar rahe hain (aur 160px cross ho chuka hai) -> Show
                bottomBar.classList.add( 'is-visible' );
            } else if ( scrollDiff < -sensitivity ) {
                // Jaise hi reverse (upar) scroll chalu hua -> Turant Hide
                bottomBar.classList.remove( 'is-visible' );
            }

            lastScrollTop = currentScroll;
            ticking = false;
        }

        window.addEventListener( 'scroll', function () {
            if ( ! ticking ) {
                window.requestAnimationFrame( updateBarVisibility );
                ticking = true;
            }
        }, { passive: true } );
    }
} )();</script>
<?php wp_footer(); ?>
</body>
</html>