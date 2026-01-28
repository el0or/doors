<?php
if ( ! defined('ABSPATH') ) { exit; }

add_shortcode( 'catalog_pagination', function ( $atts , $content = null ) {
    $atts = shortcode_atts(
        [
            'total'   => 1,
            'current' => 1,
        ],
        $atts,
        'catalog_pagination'
    );

    $total   = (int) $atts['total'];
    $current = (int) $atts['current'];

    if ( $total < 2 ) {
        return '';
    }

    $base_url = get_permalink();
    $base_url = preg_replace( '~/page/[0-9]+/?$~', '', $base_url );
    $base_url = trailingslashit( $base_url );

    $prev_disabled = ($current <= 1);
    $next_disabled = ($current >= $total);

    $output = '<div class="catalog-pagination">';

    if ( $prev_disabled ) {
        $output .= '<span class="catalog-pagination__nav catalog-pagination__nav--disabled">Предыдущая</span>';
    } else {
        $prev_url = ($current - 1 === 1) ? $base_url : trailingslashit( $base_url . 'page/' . ($current - 1) );
        $output .= '<a class="catalog-pagination__nav" href="'. esc_url($prev_url) .'">Предыдущая</a>';
    }

    $output .= '<div class="catalog-pagination__pages">';

    for ( $i = 1; $i <= $total; $i++ ) {
        $classes = [ 'catalog-pagination__page' ];
        if ( $i === $current ) {
            $classes[] = 'is-active';
        }

        $url = ( $i === 1 ) ? $base_url : trailingslashit( $base_url . 'page/' . $i );

        $output .= '<a class="' . esc_attr( implode( ' ', $classes ) ) . '" href="' . esc_url( $url ) . '">';
        $output .= esc_html( $i );
        $output .= '</a>';
    }

    $output .= '</div>';

    if ( $next_disabled ) {
        $output .= '<span class="catalog-pagination__nav catalog-pagination__nav--disabled">Следующая</span>';
    } else {
        $next_url = trailingslashit( $base_url . 'page/' . ($current + 1) );
        $output .= '<a class="catalog-pagination__nav" href="'. esc_url($next_url) .'">Следующая</a>';
    }

    $output .= '</div>';

    return $output;
} );

if ( ! function_exists( 'catalog_get_current_page' ) ) {
    function catalog_get_current_page() {
        $paged = get_query_var( 'paged' );
        if ( $paged ) return (int) $paged;

        $page = get_query_var( 'page' );
        if ( $page ) return (int) $page;

        return 1;
    }
};

add_shortcode( 'screen_catalog', function ( $atts, $content = null ) {
    $atts = shortcode_atts(
        [
            'per_page' => 9,
        ],
        $atts,
        'screen_catalog'
    );

    $per_page = max(1, (int) $atts['per_page']);

    $html = do_shortcode( $content );
    $html = preg_replace( '/\s*<br\s*\/?>\s*/i', '', $html );
    $html = trim( $html );

    if ( $html === '' ) return '';

    libxml_use_internal_errors(true);

    $dom = new DOMDocument('1.0', 'UTF-8');
    $dom->loadHTML('<?xml encoding="UTF-8"><div id="root">'.$html.'</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);

    $xpath = new DOMXPath($dom);

    $cards_container = $xpath->query('//*[@class and contains(concat(" ", normalize-space(@class), " "), " cards ")]')->item(0);

    if ( ! $cards_container ) {
        return $html;
    }

    $card_nodes = [];
    foreach ( iterator_to_array($cards_container->childNodes) as $child ) {
        if ( $child->nodeType !== XML_ELEMENT_NODE ) continue;
        $class = $child->attributes && $child->attributes->getNamedItem('class')
            ? ' ' . $child->attributes->getNamedItem('class')->nodeValue . ' '
            : '';
        if ( strpos($class, ' card ') !== false ) {
            $card_nodes[] = $child;
        }
    }

    if ( count($card_nodes) === 0 ) {
        return $html;
    }

    $cards_html = [];
    foreach ( $card_nodes as $node ) {
        $cards_html[] = $dom->saveHTML($node);
    }

    $total_cards  = count($cards_html);
    $current_page = function_exists('catalog_get_current_page') ? catalog_get_current_page() : 1;
    $total_pages  = (int) ceil( $total_cards / $per_page );

    if ( $current_page < 1 ) $current_page = 1;
    if ( $current_page > $total_pages ) $current_page = $total_pages;

    $offset      = ( $current_page - 1 ) * $per_page;
    $page_cards  = array_slice( $cards_html, $offset, $per_page );
    $page_markup = implode('', $page_cards);

    while ( $cards_container->firstChild ) {
        $cards_container->removeChild($cards_container->firstChild);
    }

    $tmp = new DOMDocument('1.0', 'UTF-8');
    $tmp->loadHTML('<?xml encoding="UTF-8"><div id="tmp">'.$page_markup.'</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
    $tmp_root = $tmp->getElementById('tmp');

    if ( $tmp_root ) {
        foreach ( iterator_to_array($tmp_root->childNodes) as $child ) {
            $imported = $dom->importNode($child, true);
            $cards_container->appendChild($imported);
        }
    }

    $pagination_html = '';
    if ( $total_pages > 1 ) {
        $pagination_html = do_shortcode(
            sprintf(
                '[catalog_pagination total="%d" current="%d"]',
                $total_pages,
                $current_page
            )
        );

        $frag = $dom->createDocumentFragment();
        $frag->appendXML($pagination_html);

        if ( $cards_container->parentNode ) {
            if ( $cards_container->nextSibling ) {
                $cards_container->parentNode->insertBefore($frag, $cards_container->nextSibling);
            } else {
                $cards_container->parentNode->appendChild($frag);
            }
        }
    }

    $out = '';
    $root = $dom->getElementById('root');
    if ( $root ) {
        foreach ( $root->childNodes as $child ) {
            $out .= $dom->saveHTML($child);
        }
    } else {
        $out = $html;
    }

    return $out;
} );

add_shortcode( 'blog_pagination', function ( $atts , $content = null ) {
    $atts = shortcode_atts(
        [
            'total'   => 1,
            'current' => 1,
        ],
        $atts,
        'blog_pagination'
    );

    $total   = (int) $atts['total'];
    $current = (int) $atts['current'];

    if ( $total < 2 ) {
        return '';
    }

    $base_url = get_permalink();
    $base_url = preg_replace( '~/page/[0-9]+/?$~', '', $base_url );
    $base_url = trailingslashit( $base_url );

    $prev_disabled = ( $current <= 1 );
    $next_disabled = ( $current >= $total );

    $output = '<div class="blog-pagination">';

    if ( $prev_disabled ) {
        $output .= '<span class="blog-pagination__nav blog-pagination__nav--disabled">Предыдущая</span>';
    } else {
        $prev_url = ( $current - 1 === 1 ) ? $base_url : trailingslashit( $base_url . 'page/' . ( $current - 1 ) );
        $output .= '<a class="blog-pagination__nav" href="' . esc_url( $prev_url ) . '">Предыдущая</a>';
    }

    $output .= '<div class="blog-pagination__pages">';

    for ( $i = 1; $i <= $total; $i++ ) {
        $classes = [ 'blog-pagination__page' ];
        if ( $i === $current ) {
            $classes[] = 'is-active';
        }

        $url = ( $i === 1 ) ? $base_url : trailingslashit( $base_url . 'page/' . $i );

        $output .= '<a class="' . esc_attr( implode( ' ', $classes ) ) . '" href="' . esc_url( $url ) . '">';
        $output .= esc_html( $i );
        $output .= '</a>';
    }

    $output .= '</div>';

    if ( $next_disabled ) {
        $output .= '<span class="blog-pagination__nav blog-pagination__nav--disabled">Следующая</span>';
    } else {
        $next_url = trailingslashit( $base_url . 'page/' . ( $current + 1 ) );
        $output .= '<a class="blog-pagination__nav" href="' . esc_url( $next_url ) . '">Следующая</a>';
    }

    $output .= '</div>';

    return $output;
} );

if ( ! function_exists( 'blog_get_current_page' ) ) {
    function blog_get_current_page() {
        $paged = get_query_var( 'paged' );
        if ( $paged ) return (int) $paged;

        $page = get_query_var( 'page' );
        if ( $page ) return (int) $page;

        return 1;
    }
}

add_shortcode( 'screen_blog', function ( $atts, $content = null ) {
    $atts = shortcode_atts(
        [
            'per_page' => 9,
        ],
        $atts,
        'screen_blog'
    );

    $per_page = max( 1, (int) $atts['per_page'] );

    $html = do_shortcode( $content );
    $html = preg_replace( '/\s*<br\s*\/?>\s*/i', '', $html );
    $html = trim( $html );

    if ( $html === '' ) return '';

    libxml_use_internal_errors( true );

    $dom = new DOMDocument( '1.0', 'UTF-8' );
    $dom->loadHTML(
        '<?xml encoding="UTF-8"><div id="root">' . $html . '</div>',
        LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
    );

    $xpath = new DOMXPath( $dom );

    $cards_container = $xpath
        ->query( '//*[@class and contains(concat(" ", normalize-space(@class), " "), " articles-card-blog-container ")]' )
        ->item( 0 );

    if ( ! $cards_container ) {
        return $html;
    }

    $card_nodes = [];
    foreach ( iterator_to_array( $cards_container->childNodes ) as $child ) {
        if ( $child->nodeType !== XML_ELEMENT_NODE ) continue;

        $class = ( $child->attributes && $child->attributes->getNamedItem( 'class' ) )
            ? ' ' . $child->attributes->getNamedItem( 'class' )->nodeValue . ' '
            : '';

        if ( strpos( $class, ' articles-card ' ) !== false ) {
            $card_nodes[] = $child;
        }
    }

    if ( count( $card_nodes ) === 0 ) {
        return $html;
    }

    $cards_html = [];
    foreach ( $card_nodes as $node ) {
        $cards_html[] = $dom->saveHTML( $node );
    }

    $total_cards  = count( $cards_html );
    $current_page = function_exists( 'blog_get_current_page' ) ? blog_get_current_page() : 1;
    $total_pages  = (int) ceil( $total_cards / $per_page );

    if ( $current_page < 1 ) $current_page = 1;
    if ( $current_page > $total_pages ) $current_page = $total_pages;

    $offset      = ( $current_page - 1 ) * $per_page;
    $page_cards  = array_slice( $cards_html, $offset, $per_page );
    $page_markup = implode( '', $page_cards );

    while ( $cards_container->firstChild ) {
        $cards_container->removeChild( $cards_container->firstChild );
    }

    $tmp = new DOMDocument( '1.0', 'UTF-8' );
    $tmp->loadHTML(
        '<?xml encoding="UTF-8"><div id="tmp">' . $page_markup . '</div>',
        LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
    );

    $tmp_root = $tmp->getElementById( 'tmp' );

    if ( $tmp_root ) {
        foreach ( iterator_to_array( $tmp_root->childNodes ) as $child ) {
            $imported = $dom->importNode( $child, true );
            $cards_container->appendChild( $imported );
        }
    }

    if ( $total_pages > 1 ) {
        $pagination_html = do_shortcode(
            sprintf(
                '[blog_pagination total="%d" current="%d"]',
                $total_pages,
                $current_page
            )
        );

        $frag = $dom->createDocumentFragment();
        $frag->appendXML( $pagination_html );

        if ( $cards_container->parentNode ) {
            if ( $cards_container->nextSibling ) {
                $cards_container->parentNode->insertBefore( $frag, $cards_container->nextSibling );
            } else {
                $cards_container->parentNode->appendChild( $frag );
            }
        }
    }

    $out  = '';
    $root = $dom->getElementById( 'root' );
    if ( $root ) {
        foreach ( $root->childNodes as $child ) {
            $out .= $dom->saveHTML( $child );
        }
    } else {
        $out = $html;
    }

    return $out;
} );