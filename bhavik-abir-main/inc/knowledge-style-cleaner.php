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
 * Pure HTML cleaner for Knowledge Article content that was pasted from Word or web pages.
 * It has no WordPress dependencies so it can be tested on its own (tests/test_knowledge_style_cleaner.php).
 *
 * Removes only inline presentation carried by pasted content:
 *   - style declarations for font*, color, line-height, margin*, padding*, text-indent,
 *     letter-spacing, background*, and mso-* (Word);
 *   - Word classes (class="MsoNormal" …) and <o:p> markup;
 *   - <span>/<font> wrappers that have nothing left to do after that.
 * Bold and italic applied through styles become <strong> and <em>, so they are kept.
 * Links, lists, headings, text-align and the Gutenberg block comments are left as they are.
 */

/** Matches HTML comments (kept verbatim, including Gutenberg block delimiters) or tags. */
const AB_KNOWLEDGE_STYLE_TOKEN_PATTERN = '/<!--.*?-->|<\/?[a-zA-Z][^>]*>/s';

/** Declaration names removed from inline styles. Matched as prefixes, lower-case. */
const AB_KNOWLEDGE_STYLE_DROP_PREFIXES = array( 'font', 'color', 'line-height', 'margin', 'padding', 'text-indent', 'letter-spacing', 'background', 'mso-' );

function ab_knowledge_clean_styling_html( $html ) {
    if ( ! is_string( $html ) || '' === $html || ! preg_match( '/<[a-zA-Z\/!]/', $html ) ) {
        return $html;
    }

    $stack = array();
    $cleaned = preg_replace_callback(
        AB_KNOWLEDGE_STYLE_TOKEN_PATTERN,
        function ( $match ) use ( &$stack ) {
            return ab_knowledge_clean_token( $match[0], $stack );
        },
        $html
    );

    return is_string( $cleaned ) ? $cleaned : $html;
}

/** Recursively cleans string values inside arrays (repeater rows, serialized meta). */
function ab_knowledge_clean_styling_value( $value ) {
    if ( is_string( $value ) ) {
        return ab_knowledge_clean_styling_html( $value );
    }
    if ( is_array( $value ) ) {
        foreach ( $value as $key => $item ) {
            $value[ $key ] = ab_knowledge_clean_styling_value( $item );
        }
    }
    return $value;
}

/**
 * @param string $token A single comment or tag from the input.
 * @param array  $stack Closing markup for each open span/font, in order.
 */
function ab_knowledge_clean_token( $token, array &$stack ) {
    if ( 0 === strpos( $token, '<!--' ) ) {
        return $token;
    }

    // Word's empty Office paragraph/run markup.
    if ( preg_match( '/^<\/?o:p\b/i', $token ) ) {
        return '';
    }

    // Closing span/font: emit whatever was queued when it opened.
    if ( preg_match( '/^<\/\s*(span|font)\s*>$/i', $token ) ) {
        if ( empty( $stack ) ) {
            return $token;
        }
        return array_pop( $stack );
    }

    // Other closing tags carry no attributes to clean.
    if ( 0 === strpos( $token, '</' ) ) {
        return $token;
    }

    if ( ! preg_match( '/^<([a-zA-Z][a-zA-Z0-9]*)(\s[^>]*)?>$/s', $token, $parts ) ) {
        return $token;
    }
    $name = $parts[1];
    $attrs = isset( $parts[2] ) ? $parts[2] : '';
    $self_closing = (bool) preg_match( '/\/\s*$/', $attrs );
    if ( $self_closing ) {
        $attrs = preg_replace( '/\/\s*$/', '', $attrs );
    }

    $style = ab_knowledge_attr_value( $attrs, 'style' );
    $class = ab_knowledge_attr_value( $attrs, 'class' );
    $id = ab_knowledge_attr_value( $attrs, 'id' );

    if ( preg_match( '/^(span|font)$/i', $name ) ) {
        $bold = (bool) preg_match( '/font-weight\s*:\s*(bold|bolder|[6-9]00)/i', (string) $style );
        $italic = (bool) preg_match( '/font-style\s*:\s*italic/i', (string) $style );
        $remaining_style = ab_knowledge_filter_style( (string) $style );
        $kept_class = ab_knowledge_filter_class( (string) $class );

        $attributes = '';
        if ( '' !== $remaining_style ) {
            $attributes .= ' style="' . ab_knowledge_escape_attr( $remaining_style ) . '"';
        }
        if ( '' !== $kept_class ) {
            $attributes .= ' class="' . ab_knowledge_escape_attr( $kept_class ) . '"';
        }
        if ( null !== $id && '' !== trim( $id ) ) {
            $attributes .= ' id="' . ab_knowledge_escape_attr( trim( $id ) ) . '"';
        }

        $open = ( $bold ? '<strong>' : '' ) . ( $italic ? '<em>' : '' );
        $close = ( $italic ? '</em>' : '' ) . ( $bold ? '</strong>' : '' );
        if ( '' !== $attributes ) {
            $open = '<' . $name . $attributes . '>' . $open;
            $close .= '</' . $name . '>';
        }
        $stack[] = $close;
        return $open;
    }

    // Any other element: drop Word classes and inline presentation, keep everything else.
    // Replace style/class in place so the original attribute order is kept.
    if ( null !== $style ) {
        $attrs = ab_knowledge_replace_attr( $attrs, 'style', ab_knowledge_filter_style( (string) $style ) );
    }
    if ( null !== $class ) {
        $attrs = ab_knowledge_replace_attr( $attrs, 'class', ab_knowledge_filter_class( (string) $class ) );
    }

    return '<' . $name . rtrim( $attrs ) . ( $self_closing ? ' /' : '' ) . '>';
}

/** Returns the value of one attribute, or null when absent. */
function ab_knowledge_attr_value( $attrs, $attr ) {
    $pattern = '/(?:^|\s)' . preg_quote( $attr, '/' ) . '\s*=\s*(?:"([^"]*)"|\'([^\']*)\'|([^\s"\'>]+))/i';
    if ( preg_match( $pattern, $attrs, $m ) ) {
        foreach ( array( 1, 2, 3 ) as $i ) {
            if ( isset( $m[ $i ] ) && '' !== $m[ $i ] ) {
                return $m[ $i ];
            }
        }
        return '';
    }
    return null;
}

/**
 * Replaces an attribute's value in place (any original quoting), or removes it when $value is ''.
 */
function ab_knowledge_replace_attr( $attrs, $attr, $value ) {
    $pattern = '/(\s)' . preg_quote( $attr, '/' ) . '\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s"\'>]+)/i';
    if ( '' === $value ) {
        $result = preg_replace( $pattern, '', $attrs, 1 );
    } else {
        $replacement = ' ' . $attr . '="' . ab_knowledge_escape_attr( $value ) . '"';
        $result = preg_replace_callback( $pattern, function () use ( $replacement ) { return $replacement; }, $attrs, 1 );
    }
    return is_string( $result ) ? $result : $attrs;
}

/**
 * Keeps declarations that are not presentation of pasted text (e.g. text-align, text-decoration).
 * Returns '' when nothing is left.
 */
function ab_knowledge_filter_style( $style ) {
    $kept = array();
    foreach ( explode( ';', $style ) as $declaration ) {
        if ( false === strpos( $declaration, ':' ) ) {
            continue;
        }
        list( $property, $value ) = array_map( 'trim', explode( ':', $declaration, 2 ) );
        $property = strtolower( $property );
        if ( '' === $property || '' === $value ) {
            continue;
        }
        $drop = false;
        foreach ( AB_KNOWLEDGE_STYLE_DROP_PREFIXES as $prefix ) {
            if ( 0 === strpos( $property, $prefix ) ) {
                $drop = true;
                break;
            }
        }
        if ( ! $drop ) {
            $kept[] = $property . ': ' . $value;
        }
    }
    return implode( '; ', $kept );
}

/** Drops Word's Mso* classes; returns the remaining class list. */
function ab_knowledge_filter_class( $class ) {
    $kept = array();
    foreach ( preg_split( '/\s+/', trim( $class ) ) as $name ) {
        if ( '' !== $name && ! preg_match( '/^Mso/i', $name ) ) {
            $kept[] = $name;
        }
    }
    return implode( ' ', $kept );
}

function ab_knowledge_escape_attr( $value ) {
    return str_replace( array( '&', '"', '<', '>' ), array( '&amp;', '&quot;', '&lt;', '&gt;' ), $value );
}
