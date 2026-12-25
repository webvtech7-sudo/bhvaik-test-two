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
 * Template Name: Bhavik Enterprises
 * Template Post Type: page
 *
 * Legacy alias of the site home page (/bhavik-enterprises/).
 *
 * The whole website is now the Bhavik Enterprises website, so this template no
 * longer renders a standalone page with its own header/footer. It renders the
 * exact same Bhavik Enterprises layout as the home page through the shared
 * header.php and footer.php — one header, one footer, no duplicated chrome.
 *
 * The canonical content lives in page-template/template-home.php.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

require get_theme_file_path( '/page-template/template-home.php' );
