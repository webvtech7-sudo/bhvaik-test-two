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

/*
 * One-time admin tool: removes Word/web inline styling from Knowledge Articles saved before the
 * paste clean-up. Tools > Knowledge Center > "Clean Pasted Styling" (administrators only).
 *
 * - Preview is read-only and lists every article/field that would change.
 * - Apply stores the original values in post meta "_ab_style_cleanup_backup" (keyed by time),
 *   then saves the cleaned content through wp_update_post(), which also creates a revision.
 * - Only Knowledge Article content and its HTML meta fields are touched. Frontend CSS, templates,
 *   other post types and the Hub SEO settings are not changed.
 */

require_once __DIR__ . '/knowledge-style-cleaner.php';

/** Post meta keys that can hold pasted HTML on a Knowledge Article (post_content is handled separately). */
function ab_knowledge_style_cleanup_fields() {
    return array(
        'abk_direct_answer',
        'abk_why',
        'abk_note_direct',
        'abk_note_comparison',
        'abk_note_why',
        'abk_note_article_content',
        'abk_note_when',
        'abk_note_faqs',
        'abk_note_related',
        'abk_note_cta',
        'abk_faqs',
        'abk_when_rows',
        'abk_comparison_rows',
        'abk_related_links',
        'abk_cta_text',
    );
}

/**
 * Returns the changes that would be made to one article, keyed by 'post_content' or meta key.
 * Each change holds 'before' and 'after'. Read-only.
 */
function ab_knowledge_style_cleanup_plan( $post_id ) {
    $post = get_post( $post_id );
    if ( ! $post || 'knowledge' !== $post->post_type ) {
        return array();
    }

    $changes = array();
    $content = (string) $post->post_content;
    $cleaned_content = ab_knowledge_clean_styling_html( $content );
    if ( $cleaned_content !== $content ) {
        $changes['post_content'] = array( 'before' => $content, 'after' => $cleaned_content );
    }

    foreach ( ab_knowledge_style_cleanup_fields() as $key ) {
        if ( ! metadata_exists( 'post', $post_id, $key ) ) {
            continue;
        }
        $old = get_post_meta( $post_id, $key, true );
        $new = ab_knowledge_clean_styling_value( $old );
        if ( $new !== $old ) {
            $changes[ $key ] = array( 'before' => $old, 'after' => $new );
        }
    }

    return $changes;
}

/** Saves the planned changes for one article, keeping a backup of the original values. */
function ab_knowledge_style_cleanup_apply( $post_id, array $changes ) {
    if ( empty( $changes ) ) {
        return false;
    }

    $history = get_post_meta( $post_id, '_ab_style_cleanup_backup', true );
    if ( ! is_array( $history ) ) {
        $history = array();
    }
    $history[ gmdate( 'Y-m-d H:i:s' ) ] = array_map(
        function ( $change ) { return $change['before']; },
        $changes
    );
    update_post_meta( $post_id, '_ab_style_cleanup_backup', $history );

    if ( isset( $changes['post_content'] ) ) {
        $result = wp_update_post(
            array( 'ID' => $post_id, 'post_content' => wp_slash( $changes['post_content']['after'] ) ),
            true
        );
        if ( is_wp_error( $result ) ) {
            return false;
        }
    }

    foreach ( $changes as $key => $change ) {
        if ( 'post_content' === $key ) {
            continue;
        }
        update_post_meta( $post_id, $key, $change['after'] );
    }

    return true;
}

/** All Knowledge Article IDs that are not in the trash or auto-drafts. */
function ab_knowledge_style_cleanup_article_ids() {
    return get_posts(
        array(
            'post_type'   => 'knowledge',
            'post_status' => array( 'publish', 'draft', 'pending', 'private', 'future' ),
            'numberposts' => -1,
            'fields'      => 'ids',
            'orderby'     => 'ID',
            'order'       => 'ASC',
        )
    );
}

add_action( 'admin_menu', 'ab_knowledge_style_cleanup_menu' );
function ab_knowledge_style_cleanup_menu() {
    add_submenu_page(
        'edit.php?post_type=knowledge',
        'Clean Pasted Styling',
        'Clean Pasted Styling',
        'manage_options',
        'ab-knowledge-style-cleanup',
        'ab_knowledge_style_cleanup_page'
    );
}

function ab_knowledge_style_cleanup_page() {
    if ( ! current_user_can( 'manage_options' ) ) {
        wp_die( esc_html__( 'You do not have permission to use this tool.' ) );
    }

    $applied_count = null;
    if ( 'POST' === $_SERVER['REQUEST_METHOD'] && isset( $_POST['ab_style_cleanup_apply'] ) ) {
        check_admin_referer( 'ab_style_cleanup_apply', 'ab_style_cleanup_nonce' );
        $applied_count = 0;
        foreach ( ab_knowledge_style_cleanup_article_ids() as $post_id ) {
            if ( ab_knowledge_style_cleanup_apply( $post_id, ab_knowledge_style_cleanup_plan( $post_id ) ) ) {
                $applied_count++;
            }
        }
    }

    $pending = array();
    foreach ( ab_knowledge_style_cleanup_article_ids() as $post_id ) {
        $changes = ab_knowledge_style_cleanup_plan( $post_id );
        if ( $changes ) {
            $pending[ $post_id ] = array_keys( $changes );
        }
    }

    echo '<div class="wrap"><h1>Clean Pasted Styling</h1>';
    echo '<p>Removes font, colour, size, spacing and Word markup that was pasted into Knowledge Articles. Bold, italic, links, lists, headings and the block structure are kept. Original values are saved before each change.</p>';

    if ( null !== $applied_count ) {
        echo '<div class="notice notice-success"><p>' . esc_html( sprintf( 'Cleaned %d article(s).', $applied_count ) ) . '</p></div>';
    }

    if ( empty( $pending ) ) {
        echo '<p><strong>No article needs cleaning.</strong></p></div>';
        return;
    }

    echo '<p>' . esc_html( sprintf( '%d article(s) would change:', count( $pending ) ) ) . '</p>';
    echo '<table class="widefat striped"><thead><tr><th>Article</th><th>Status</th><th>Fields that would change</th></tr></thead><tbody>';
    foreach ( $pending as $post_id => $fields ) {
        $post = get_post( $post_id );
        echo '<tr><td><a href="' . esc_url( get_edit_post_link( $post_id ) ) . '">' . esc_html( get_the_title( $post_id ) ) . '</a></td>';
        echo '<td>' . esc_html( $post->post_status ) . '</td>';
        echo '<td>' . esc_html( implode( ', ', $fields ) ) . '</td></tr>';
    }
    echo '</tbody></table>';

    echo '<form method="post" style="margin-top:20px">';
    wp_nonce_field( 'ab_style_cleanup_apply', 'ab_style_cleanup_nonce' );
    echo '<p class="description">Recommended: take a database backup before applying.</p>';
    echo '<button type="submit" name="ab_style_cleanup_apply" value="1" class="button button-primary" onclick="return confirm(\'Clean the styling of these articles now?\');">Apply cleanup</button>';
    echo '</form></div>';
}
