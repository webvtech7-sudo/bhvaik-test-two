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
 * Template Name: EVA — Prime / Virgin
 * Template Post Type: page
 * Standalone static supply-type page; related links navigate to real WordPress pages.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
?>
<main id="main-content" class="ab-material-grade-page">
    <nav class="ab-material-switch" aria-label="EVA material and supply types">
        <div class="ab-wrap ab-material-switch-inner">
            <span class="ab-material-switch-label">EVA supply options</span>
            <div class="ab-material-switch-links">
                <a href="<?php echo esc_url( home_url( '/products/eva/' ) ); ?>">All EVA</a>
                <a href="<?php echo esc_url( home_url( '/products/eva/eva-prime/' ) ); ?>" aria-current="page">Prime / Virgin</a>
                <a href="<?php echo esc_url( home_url( '/products/eva/eva-offgrade/' ) ); ?>">Off-grade</a>
                <a href="<?php echo esc_url( home_url( '/products/eva/eva-recycled/' ) ); ?>">Recycled</a>
                <a href="<?php echo esc_url( home_url( '/products/eva/eva-scrap-regrind/' ) ); ?>">Scrap / Regrind</a>
            </div>
        </div>
    </nav>
    <section class="ab-prod-hero" aria-labelledby="material-title">
        <div class="ab-wrap ab-prod-hero-grid">
            <div class="ab-prod-copy  is-visible">
                <span class="ab-eyebrow">Ethylene Vinyl Acetate · Fresh resin</span>
                <h1 id="material-title">Prime / Virgin EVA Resin</h1>
                <p>Fresh EVA resin selected by manufacturer grade, datasheet and documented properties. Prime is not the same as near-virgin or recycled material.</p>
                <p>Specify vinyl acetate content and melt flow before selecting a grade. Footwear, adhesive and encapsulation formulations have different purity and performance requirements.</p>
                <div class="ab-prod-actions"><a class="ab-btn" href="#primary-enquiry">Request an EVA quote <svg class="ab-icon" aria-hidden="true"><use href="#ab-icon-arrow" /></svg></a><a class="ab-btn ab-btn--outline" href="<?php echo esc_url( home_url( '/products/eva/' ) ); ?>">All EVA supply types</a><?php echo do_shortcode('[custom_share_button]'); ?></div>
            </div>
                <div class="ab-product-gallery ab-reveal ab-reveal-delay-1" data-hdpe-gallery role="region"
                    aria-roledescription="carousel" aria-label="EVA product image gallery">
                    <div class="ab-prod-art">
                        <div class="ab-gallery-stage">
                            <div class="ab-gallery-slide is-active" id="hdpe-gallery-slide-1" role="group"
                                aria-roledescription="slide" aria-label="1 of 4: EVA polymer pellets"
                                aria-hidden="false"><img src="<?php echo esc_url( home_url( '/wp-content/uploads/2026/11/EVA_01_Prime_Virgin.png' ) ); ?>" alt="" width="1536"
                                    height="1024" decoding="async" loading="eager" fetchpriority="high"></div>
                            <div class="ab-gallery-slide" id="hdpe-gallery-slide-2" role="group"
                                aria-roledescription="slide" aria-label="2 of 4: virgin and recycled polymer material"
                                aria-hidden="true"><img src="<?php echo esc_url( home_url( '/wp-content/uploads/2026/11/EVA_02_Off_Grade.png' ) ); ?>" alt="" width="1536"
                                    height="1024" decoding="async" loading="eager"></div>
                            <div class="ab-gallery-slide ab-gallery-slide--pellets-detail" id="hdpe-gallery-slide-3"
                                role="group" aria-roledescription="slide"
                                aria-label="3 of 4: close detail of EVA polymer pellets" aria-hidden="true"><img
                                    src="<?php echo esc_url( home_url( '/wp-content/uploads/2026/11/EVA_03_Recycled.png' ) ); ?>" alt="" width="1536" height="1024"
                                    decoding="async" loading="eager"></div>
                            <div class="ab-gallery-slide ab-gallery-slide--recycled-detail" id="hdpe-gallery-slide-4"
                                role="group" aria-roledescription="slide"
                                aria-label="4 of 4: close detail of recycled polymer material" aria-hidden="true"><img
                                    src="<?php echo esc_url( home_url( '/wp-content/uploads/2026/11/EVA_04_Scrap_Regrind.png' ) ); ?>" alt="" width="1536" height="1024"
                                    decoding="async" loading="eager"></div>
                        </div><button class="ab-gallery-arrow ab-gallery-arrow--prev" type="button"
                            aria-label="Previous product image"><svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="m15 18-6-6 6-6" />
                            </svg></button><button class="ab-gallery-arrow ab-gallery-arrow--next" type="button"
                            aria-label="Next product image"><svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="m9 18 6-6-6-6" />
                            </svg></button>
                    </div>
                    <div class="ab-gallery-thumbs" role="group" aria-label="Choose a product image"><button
                            class="ab-gallery-thumb is-active" type="button"
                            aria-label="Show image 1 of 4: EVA polymer pellets" aria-controls="hdpe-gallery-slide-1"
                            aria-pressed="true"><img src="<?php echo esc_url( home_url( '/wp-content/uploads/2026/11/EVA_01_Prime_Virgin.png' ) ); ?>" alt="" width="1536"
                                height="1024" loading="eager" decoding="async"></button><button class="ab-gallery-thumb"
                            type="button" aria-label="Show image 2 of 4: virgin and recycled polymer material"
                            aria-controls="hdpe-gallery-slide-2" aria-pressed="false"><img
                                src="<?php echo esc_url( home_url( '/wp-content/uploads/2026/11/EVA_02_Off_Grade.png' ) ); ?>" alt="" width="1536" height="1024"
                                loading="eager" decoding="async"></button><button
                            class="ab-gallery-thumb ab-gallery-thumb--crop" type="button"
                            aria-label="Show image 3 of 4: close detail of EVA polymer pellets"
                            aria-controls="hdpe-gallery-slide-3" aria-pressed="false"><img
                                src="<?php echo esc_url( home_url( '/wp-content/uploads/2026/11/EVA_03_Recycled.png' ) ); ?>" alt="" width="1536" height="1024" loading="eager"
                                decoding="async"></button><button class="ab-gallery-thumb ab-gallery-thumb--crop"
                            type="button" aria-label="Show image 4 of 4: close detail of recycled polymer material"
                            aria-controls="hdpe-gallery-slide-4" aria-pressed="false"><img
                                src="<?php echo esc_url( home_url( '/wp-content/uploads/2026/11/EVA_04_Scrap_Regrind.png' ) ); ?>" alt="" width="1536" height="1024"
                                loading="eager" decoding="async"></button></div>
                </div>
        </div>
    </section>
    <nav class="ab-prod-sticky-wrap" aria-label="Prime / Virgin EVA page sections"><div class="ab-prod-sticky" id="product-section-nav"><span class="ab-prod-sticky-label">On this page</span><a href="#overview">Overview</a><a href="#selection-guide">Selection checks</a><a href="#applications">Application fit</a><a href="#primary-enquiry">Enquiry</a><a href="#faqs">FAQs</a><a href="#supply-types">Other supply types</a></div></nav>
    <section class="ab-section" id="overview" aria-labelledby="overview-title">
        <div class="ab-wrap ab-grade-intro"><div><span class="ab-eyebrow">Understand the material</span><h2 id="overview-title">Choosing prime / virgin EVA</h2><p>EVA is a flexible copolymer whose vinyl acetate content and melt flow influence softness, processing and formulation behaviour.</p><p>Fresh EVA resin selected by manufacturer grade, datasheet and documented properties. Prime is not the same as near-virgin or recycled material. The supply classification and polymer formulation are different decisions: review both before placing an order.</p></div><aside class="ab-grade-brief" aria-labelledby="brief-title"><span class="ab-supply-route-kicker">Your specification brief</span><h3 id="brief-title">What to include</h3><p>Specify vinyl acetate content, melt flow and test conditions, hardness, flexibility and crosslinking state.</p><p>Add the required form, colour, quantity, delivery location and any documentation or sample needs.</p></aside></div>
    </section>
    <section class="ab-section ab-section--white" id="selection-guide" aria-labelledby="selection-title">
        <div class="ab-wrap"><div class="ab-section-head"><span class="ab-eyebrow">Specification-led supply</span><h2 id="selection-title">Before selecting this EVA supply route</h2><p>Use these checks to make the enquiry specific to your process. General material guidance is not guaranteed batch data.</p></div><div class="ab-supply-route-grid ab-supply-route-grid--three">
            <article class="ab-supply-route-card"><span class="ab-supply-route-kicker">01 · Identify</span><h3>Manufacturer grade &amp; traceability</h3><p>Ask for the producer grade name, current technical datasheet and lot identification. Where applicable, request the relevant certificate or declaration for the specific application.</p></article>
            <article class="ab-supply-route-card"><span class="ab-supply-route-kicker">02 · Evaluate</span><h3>Process &amp; application fit</h3><p>Specify vinyl acetate content and melt flow before selecting a grade. Footwear, adhesive and encapsulation formulations have different purity and performance requirements.</p></article>
            <article class="ab-supply-route-card"><span class="ab-supply-route-kicker">03 · Confirm</span><h3>Acceptance before supply</h3><p>Agree the specification, quantity, pack size, destination and any sample or trial requirements. A resin being prime does not establish approval for every end use.</p></article>
        </div></div>
    </section>
    <section class="ab-section" id="applications" aria-labelledby="applications-title">
        <div class="ab-wrap"><div class="ab-section-head"><span class="ab-eyebrow">Match the end use</span><h2 id="applications-title">Application fit for prime / virgin EVA</h2><p>The EVA family is evaluated for flexible compounds, footwear formulations and selected film or adhesive systems. Those examples do not establish that every prime / virgin lot is suitable for those uses.</p><p>Specify vinyl acetate content and melt flow before selecting a grade. Footwear, adhesive and encapsulation formulations have different purity and performance requirements.</p><p>For food-contact, medical, electrical, pressure-rated or other regulated uses, request evidence for the exact grade, source and intended application. Confirm processing conditions and finished-product performance before approval.</p></div><a class="ab-link" href="<?php echo esc_url( home_url( '/products/eva/' ) ); ?>">Read the full EVA material overview <svg class="ab-icon" aria-hidden="true"><use href="#ab-icon-arrow" /></svg></a></div>
    </section>
        <section class="ab-primary-enquiry" id="primary-enquiry" aria-labelledby="primary-enquiry-title">
            <div class="ab-wrap ab-primary-layout">
                <div class="ab-primary-copy "><span class="ab-eyebrow">EVA enquiry</span>
                    <h2 id="primary-enquiry-title">Request prime / virgin EVA pricing</h2>
                    <p>Provide the available technical and commercial details so the product team can review your
                        requirement
                        efficiently. Share the application, processing method, grade or specification, required form,
                        quantity, pack
                        size, destination, and required documents.</p>
                    <div class="ab-primary-prompt"><span>Grade / specification</span><span>Application &amp;
                            process</span><span>Form &amp; quantity</span><span>Pack size &amp;
                            destination</span><span>Datasheet
                            &amp; documents</span></div>
                </div>
                <?php echo do_shortcode( '[asrs_form id="contact-product-enquiry" show_title="false" class="ab-theme-product-form"]' ); ?>
            </div>
        </section>
    <section class="ab-section" id="faqs" aria-labelledby="faqs-title">
        <div class="ab-wrap"><div class="ab-section-head"><span class="ab-eyebrow">Common questions</span><h2 id="faqs-title">Prime / Virgin EVA: useful answers</h2></div>
            <details class="ab-enquiry-details"><summary>Is prime EVA the same as near-virgin material?</summary><p>No. Prime / virgin describes fresh resin supplied to its declared grade specification. Near-virgin is not a substitute for a clear source and classification statement. Confirm the exact material identity before purchase.</p></details>
            <details class="ab-enquiry-details"><summary>Which details matter most for this EVA enquiry?</summary><p>Include vinyl acetate content, melt flow and test conditions, hardness, flexibility and crosslinking state. Specify vinyl acetate content and melt flow before selecting a grade. Footwear, adhesive and encapsulation formulations have different purity and performance requirements. Also include quantity, delivery location and the intended process.</p></details>
            <details class="ab-enquiry-details"><summary>How can I compare the other supply types?</summary><p>Use the supply navigation above or the related pages below to compare prime, off-grade, recycled and scrap / regrind EVA. Each page describes a different supply route; exact availability and suitability still need confirmation.</p></details>
        </div>
    </section>
    <section class="ab-section ab-section--white ab-supply-routes" id="supply-types" aria-labelledby="supply-types-title">
        <div class="ab-wrap">
            <div class="ab-section-head"><span class="ab-eyebrow">Same polymer. Different supply routes.</span><h2 id="supply-types-title">Compare other EVA supply types</h2><p>Choose a supply type to read its own material guide, selection checks and enquiry details. These links open separate pages.</p></div>
            <div class="ab-supply-route-grid ab-supply-route-grid--three">
                <article class="ab-supply-route-card">
                    <span class="ab-supply-route-kicker">Lot-specific supply</span>
                    <h3>Off-grade EVA</h3>
                    <p>EVA supplied outside its original prime specification or as a declared off-grade lot. Review the actual deviation and batch results before deciding suitability.</p>
                    <a class="ab-link" href="<?php echo esc_url( home_url( '/products/eva/eva-offgrade/' ) ); ?>">Explore off-grade EVA <svg class="ab-icon" aria-hidden="true"><use href="#ab-icon-arrow" /></svg></a>
                </article>
                <article class="ab-supply-route-card">
                    <span class="ab-supply-route-kicker">Recovered &amp; reprocessed</span>
                    <h3>Recycled EVA</h3>
                    <p>Recovered EVA reprocessed for further use. Source, segregation and lot consistency matter as much as the polymer name.</p>
                    <a class="ab-link" href="<?php echo esc_url( home_url( '/products/eva/eva-recycled/' ) ); ?>">Explore recycled EVA <svg class="ab-icon" aria-hidden="true"><use href="#ab-icon-arrow" /></svg></a>
                </article>
                <article class="ab-supply-route-card">
                    <span class="ab-supply-route-kicker">Sorted recovery feedstock</span>
                    <h3>Scrap / Regrind EVA</h3>
                    <p>Sorted EVA scrap or mechanically reduced regrind for an agreed recovery or conversion process. Feedstock is not automatically equivalent to ready-to-use resin.</p>
                    <a class="ab-link" href="<?php echo esc_url( home_url( '/products/eva/eva-scrap-regrind/' ) ); ?>">Explore scrap / regrind EVA <svg class="ab-icon" aria-hidden="true"><use href="#ab-icon-arrow" /></svg></a>
                </article>
            </div>
            <a class="ab-link" href="<?php echo esc_url( home_url( '/products/eva/' ) ); ?>">Back to all EVA materials <svg class="ab-icon" aria-hidden="true"><use href="#ab-icon-arrow" /></svg></a>
        </div>
    </section>
</main>
<?php get_footer(); ?>
