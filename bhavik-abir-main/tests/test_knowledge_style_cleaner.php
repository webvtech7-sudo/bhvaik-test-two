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
 * Knowledge Article style cleaner checks (plain PHP, no WordPress needed).
 * php tests/test_knowledge_style_cleaner.php
 */
require __DIR__ . '/../inc/knowledge-style-cleaner.php';

$failures = 0;
$checks = 0;
function ab_expect( $label, $actual, $expected ) {
    global $failures, $checks;
    $checks++;
    if ( $actual !== $expected ) {
        $failures++;
        echo "FAIL: {$label}\n  expected: {$expected}\n  actual:   {$actual}\n";
    }
}

$clean = 'ab_knowledge_clean_styling_html';

// 1. Word paragraph with inline styles, Word classes and Office markup.
ab_expect(
    'word paragraph',
    $clean( '<p class=MsoNormal style=\'margin:0in;font-family:Calibri;font-size:13pt;color:#333\'><span style=\'font-family:Calibri\'>Plain text</span><o:p></o:p></p>' ),
    '<p>Plain text</p>'
);

// 2. Bold / italic applied through styles become real emphasis; other spans disappear.
ab_expect(
    'span bold via style',
    $clean( '<p>This is <span style="font-family:Calibri;font-weight:700">bold</span> text.</p>' ),
    '<p>This is <strong>bold</strong> text.</p>'
);
ab_expect(
    'nested span bold and italic',
    $clean( '<p><span style="font-weight:bold"><span style="font-style:italic">x</span> y</span></p>' ),
    '<p><strong><em>x</em> y</strong></p>'
);

// 3. Existing semantic markup is untouched.
ab_expect(
    'strong, em, list untouched',
    $clean( '<ul><li><strong>Key</strong> and <em>note</em></li></ul>' ),
    '<ul><li><strong>Key</strong> and <em>note</em></li></ul>'
);

// 4. Gutenberg block delimiters are byte-identical; only inline styles inside them change.
$block = '<!-- wp:paragraph {"align":"center"} --><p class="has-text-align-center" style="font-size:20px;text-align:center">Centred</p><!-- /wp:paragraph -->';
ab_expect(
    'gutenberg block',
    $clean( $block ),
    '<!-- wp:paragraph {"align":"center"} --><p class="has-text-align-center" style="text-align: center">Centred</p><!-- /wp:paragraph -->'
);
ab_expect(
    'gutenberg comment kept verbatim',
    preg_match_all( '/<!--.*?-->/s', $clean( $block ), $m ) ? implode( '', $m[0] ) : '',
    '<!-- wp:paragraph {"align":"center"} --><!-- /wp:paragraph -->'
);

// 5. Links keep href, drop colour.
ab_expect(
    'link keeps href',
    $clean( '<p><a href="https://example.com/x" style="color:blue;text-decoration:underline">Link</a></p>' ),
    '<p><a href="https://example.com/x" style="text-decoration: underline">Link</a></p>'
);

// 6. Non-presentational style declarations survive.
ab_expect(
    'text-align kept',
    $clean( '<p style="text-align:justify;line-height:1.5">Body</p>' ),
    '<p style="text-align: justify">Body</p>'
);

// 7. Word language/misc spans with no purpose are removed.
ab_expect(
    'lang span unwrapped',
    $clean( '<p><span lang=EN-US>Hello</span></p>' ),
    '<p>Hello</p>'
);

// 8. Span with id is kept (anchor target), style removed.
ab_expect(
    'span with id kept',
    $clean( '<p><span id="term" style="font-size:12pt">Term</span></p>' ),
    '<p><span id="term">Term</span></p>'
);

// 9. Plain text and empty input pass through.
ab_expect( 'plain text unchanged', $clean( 'Just words & 5 < 6' ), 'Just words & 5 < 6' );
ab_expect( 'empty string unchanged', $clean( '' ), '' );

// 10. Stray closing span is left alone rather than corrupting markup.
ab_expect( 'stray close span', $clean( '<p>a</span>b</p>' ), '<p>a</span>b</p>' );

// 11. Arrays (repeater rows, serialized meta) are cleaned recursively.
$rows = ab_knowledge_clean_styling_value( array(
    array( 'question' => 'Q1', 'answer' => '<p style="font-family:Arial">A1</p>' ),
    array( 'question' => 'Q2 <b>x</b>', 'answer' => 'No markup' ),
) );
ab_expect( 'array row answer', $rows[0]['answer'], '<p>A1</p>' );
ab_expect( 'array row question untouched', $rows[1]['question'], 'Q2 <b>x</b>' );
ab_expect( 'array plain answer untouched', $rows[1]['answer'], 'No markup' );

// 12. Idempotent: a second pass changes nothing.
$samples = array(
    '<p class=MsoNormal style=\'font-family:Calibri\'>Word <span style="font-weight:700">bold</span><o:p></o:p></p>',
    $block,
    '<p><span style="font-weight:bold"><span style="font-style:italic">x</span> y</span></p>',
    '<p><a href="https://example.com/x" style="color:blue">Link</a></p>',
);
foreach ( $samples as $index => $sample ) {
    $once = $clean( $sample );
    ab_expect( "idempotent sample {$index}", $clean( $once ), $once );
}

if ( $failures > 0 ) {
    echo "{$failures} of {$checks} checks failed\n";
    exit( 1 );
}
echo "knowledge style cleaner: all {$checks} checks passed\n";
