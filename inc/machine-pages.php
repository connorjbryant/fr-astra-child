<?php
/**
 * Native, indexable machine landing pages backed by WooCommerce and the YMM table.
 *
 * Setup is intentionally admin-triggered. No page is created or overwritten on init.
 * See Tools > Machine landing pages and README-machine-pages.md.
 */
namespace FRP\Machine_Pages;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

const META_KEY = '_frp_machine_page_key';
const ROOT_SLUG = 'shop';
const PER_PAGE = 24;

/**
 * Curated families (not individual years/configurations). The same definitions
 * support combined make values such as "Polaris RZR" and split make/model values.
 */
function families() {
    return [
        'polaris' => [
            'name' => 'Polaris', 'aliases' => [ 'Polaris' ],
            'intro' => 'Shop Flex Rock parts for Polaris off-road machines. Choose your RZR, General, Ranger or Xpedition to narrow the catalog, and confirm your year and configuration before ordering.',
            'models' => [
                'rzr' => [ 'name' => 'Polaris RZR', 'prefixes' => [ 'RZR' ], 'intro' => 'Explore Flex Rock parts and upgrades for Polaris RZR machines. Compare compatible products and check the individual listing for your model year, width and configuration.' ],
                'general' => [ 'name' => 'Polaris General', 'prefixes' => [ 'GENERAL' ], 'intro' => 'Browse Flex Rock parts for Polaris General side-by-sides. Find products for your machine and verify your model year and trim in the product fitment information.' ],
                'ranger' => [ 'name' => 'Polaris Ranger', 'prefixes' => [ 'RANGER' ], 'intro' => 'Find Flex Rock parts for Polaris Ranger machines. Review the listed applications to make sure each part suits your Ranger year and configuration.' ],
                'xpedition' => [ 'name' => 'Polaris Xpedition', 'prefixes' => [ 'XPEDITION' ], 'intro' => 'Explore available Flex Rock parts for Polaris Xpedition machines. Check each product listing for the specific model and model years supported.' ],
            ],
        ],
        'canam' => [
            'name' => 'Can-Am', 'aliases' => [ 'Can-Am', 'Canam', 'Can Am' ],
            'intro' => 'Explore Flex Rock parts for Can-Am off-road machines, including the Maverick lineup. Choose a model family to browse compatible products and verify your exact vehicle fitment.',
            'models' => [
                'maverick-x3' => [ 'name' => 'Can-Am Maverick X3', 'prefixes' => [ 'MAVERICK X3' ], 'intro' => 'Shop Flex Rock parts for the Can-Am Maverick X3. Compare available upgrades and confirm the model year and width requirements on each product page.' ],
                'maverick-r' => [ 'name' => 'Can-Am Maverick R', 'prefixes' => [ 'MAVERICK R' ], 'intro' => 'Discover Flex Rock parts for the Can-Am Maverick R. Review the product-specific fitment details before choosing parts for your configuration.' ],
                'maverick-sport' => [ 'name' => 'Can-Am Maverick Sport', 'prefixes' => [ 'MAVERICK SPORT' ], 'intro' => 'Browse Flex Rock parts for Can-Am Maverick Sport side-by-sides. Use the individual product fitment details to match your year and trim.' ],
                'maverick-trail' => [ 'name' => 'Can-Am Maverick Trail', 'prefixes' => [ 'MAVERICK TRAIL' ], 'intro' => 'Find available Flex Rock parts for Can-Am Maverick Trail machines. Confirm your model and year against the compatible applications on each listing.' ],
            ],
        ],
        'honda' => [
            'name' => 'Honda', 'aliases' => [ 'Honda' ],
            'intro' => 'Browse Flex Rock parts for Honda off-road machines. Explore the Honda Talon catalog and check the product fitment details for your particular vehicle.',
            'models' => [
                'talon' => [ 'name' => 'Honda Talon', 'prefixes' => [ 'TALON' ], 'intro' => 'Explore Flex Rock parts and upgrades for Honda Talon side-by-sides. Review the supported model years and configurations on each product listing.' ],
            ],
        ],
        'kawasaki' => [
            'name' => 'Kawasaki', 'aliases' => [ 'Kawasaki' ],
            'intro' => 'Shop Flex Rock parts for Kawasaki off-road machines. Browse the KRX collection and verify the specific model year and configuration when selecting parts.',
            'models' => [
                'krx' => [ 'name' => 'Kawasaki KRX', 'prefixes' => [ 'KRX', 'TERYX KRX' ], 'intro' => 'Browse Flex Rock parts for Kawasaki KRX and Teryx KRX machines. Consult each product listing for the supported model years and vehicle configurations.' ],
            ],
        ],
        'jeep' => [
            'name' => 'Jeep', 'aliases' => [ 'Jeep' ],
            'intro' => 'Discover Flex Rock parts for Jeep vehicles. Explore the Wrangler collection and confirm the generation and configuration in the product fitment details.',
            'models' => [
                'wrangler' => [ 'name' => 'Jeep Wrangler', 'prefixes' => [ 'WRANGLER' ], 'intro' => 'Browse available Flex Rock parts and upgrades for Jeep Wrangler models. Check each listing for the supported Wrangler generation, model year and configuration.' ],
            ],
        ],
    ];
}

/** Flatten the definitions into a route map, parents before children. */
function routes() {
    static $routes;
    if ( isset( $routes ) ) {
        return $routes;
    }
    $routes = [];
    foreach ( families() as $make => $family ) {
        $routes[ $make ] = [
            'make' => $make, 'model' => '', 'parent' => '',
            'path' => ROOT_SLUG . '/' . $make,
            'title' => $family['name'] . ' Parts', 'intro' => $family['intro'],
        ];
        foreach ( $family['models'] as $model => $definition ) {
            $routes[ $model ] = [
                'make' => $make, 'model' => $model, 'parent' => $make,
                'path' => ROOT_SLUG . '/' . $make . '/' . $model,
                'title' => $definition['name'] . ' Parts & Upgrades', 'intro' => $definition['intro'],
            ];
        }
    }
    return $routes;
}

function ymm_table() {
    global $wpdb;
    static $table = null;
    if ( null !== $table ) {
        return $table;
    }
    $table = '';
    // The existing child theme uses the site prefix. Fall back to the shared
    // table on multisite only if the site-specific table does not exist.
    foreach ( array_unique( [ $wpdb->prefix . 'ymm', $wpdb->base_prefix . 'ymm' ] ) as $candidate ) {
        if ( ! preg_match( '/^[a-zA-Z0-9_]+$/', $candidate ) ) {
            continue;
        }
        if ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $wpdb->esc_like( $candidate ) ) ) === $candidate ) {
            $table = $candidate;
            break;
        }
    }
    return $table;
}

function ready() {
    return function_exists( 'wc_get_product_visibility_term_ids' ) && taxonomy_exists( 'product_visibility' ) && ymm_table();
}

/**
 * Mirror WooCommerce catalog visibility (including its hide-out-of-stock
 * setting). Unlike a search query this always excludes search-only products.
 */
function catalog_tax_query() {
    $visibility = wc_get_product_visibility_term_ids();
    $excluded = [ $visibility['exclude-from-catalog'] ?? 0 ];
    if ( 'yes' === get_option( 'woocommerce_hide_out_of_stock_items' ) ) {
        $excluded[] = $visibility['outofstock'] ?? 0;
    }
    $excluded = array_filter( $excluded );
    return $excluded ? [ [
        'taxonomy' => 'product_visibility',
        'field' => 'term_taxonomy_id',
        'terms' => array_values( $excluded ),
        'operator' => 'NOT IN',
    ] ] : [];
}

function begins_with( $value, $prefix ) {
    return '' !== $prefix && 0 === stripos( trim( (string) $value ), $prefix );
}

/** Match family prefixes in either the model or the combined make value. */
function matches_model( $make_value, $model_value, $aliases, $prefixes ) {
    foreach ( $aliases as $alias ) {
        $make_value = trim( (string) $make_value );
        if ( 0 === strcasecmp( $make_value, $alias ) ) {
            $remainder = '';
        } elseif ( begins_with( $make_value, $alias . ' ' ) ) {
            $remainder = trim( substr( $make_value, strlen( $alias ) ) );
        } else {
            continue;
        }
        $model_value = trim( (string) $model_value );
        $model = begins_with( $model_value, $alias . ' ' )
            ? trim( substr( $model_value, strlen( $alias ) ) ) : $model_value;
        foreach ( $prefixes as $prefix ) {
            // When the make already identifies a family, do not use a conflicting
            // model label to include it in a different family.
            if ( begins_with( '' !== $remainder ? $remainder : $model, $prefix ) ) {
                return true;
            }
        }
    }
    return false;
}

/**
 * Fetch all matching fitment rows once per make per request, then apply native
 * WooCommerce catalog visibility. No persistent cache to get stale after import.
 *
 * Rows referencing variations resolve to the parent product; DISTINCT and
 * associative IDs prevent repeated products across years/models.
 */
function catalog_for_make( $make ) {
    global $wpdb;
    static $cache = [];
    if ( isset( $cache[ $make ] ) ) {
        return $cache[ $make ];
    }
    $families = families();
    $result = [ 'all' => [] ];
    if ( ! isset( $families[ $make ] ) ) {
        return $result;
    }
    $family = $families[ $make ];
    foreach ( $family['models'] as $key => $model ) {
        $result[ $key ] = [];
    }
    if ( ! ready() ) {
        return $cache[ $make ] = $result;
    }

    $table = ymm_table();
    $conditions = [];
    $values = [];
    foreach ( $family['aliases'] as $alias ) {
        $conditions[] = '(y.make = %s OR y.make LIKE %s)';
        $values[] = $alias;
        $values[] = $wpdb->esc_like( $alias . ' ' ) . '%';
    }
    $sql = "SELECT DISTINCT y.make, y.model,
                CASE WHEN p.post_type = 'product_variation' THEN p.post_parent ELSE p.ID END AS product_id
            FROM `{$table}` y
            INNER JOIN {$wpdb->posts} p ON p.ID = y.product_id
            WHERE p.post_type IN ('product', 'product_variation')
              AND p.post_status = 'publish'
              AND (" . implode( ' OR ', $conditions ) . ')';
    $rows = $wpdb->get_results( $wpdb->prepare( $sql, $values ) );
    $all = [];
    $model_ids = [];
    foreach ( (array) $rows as $row ) {
        $id = absint( $row->product_id );
        if ( ! $id ) {
            continue;
        }
        $all[ $id ] = $id;
        foreach ( $family['models'] as $key => $model ) {
            if ( matches_model( $row->make, $row->model, $family['aliases'], $model['prefixes'] ) ) {
                $model_ids[ $key ][ $id ] = true;
            }
        }
    }
    // Important: an empty post__in would query the entire WooCommerce catalog.
    if ( ! $all ) {
        return $cache[ $make ] = $result;
    }
    $query = new \WP_Query( [
        'post_type' => 'product',
        'post_status' => 'publish',
        'has_password' => false,
        'post__in' => array_values( $all ),
        'posts_per_page' => -1,
        'no_found_rows' => true,
        'fields' => 'ids',
        'orderby' => [ 'title' => 'ASC', 'ID' => 'ASC' ],
        'tax_query' => catalog_tax_query(),
        'ignore_sticky_posts' => true,
    ] );
    // Build each family in the same stable order as the visible make catalog.
    foreach ( $query->posts as $id ) {
        $id = absint( $id );
        $result['all'][] = $id;
        foreach ( $family['models'] as $key => $model ) {
            if ( isset( $model_ids[ $key ][ $id ] ) ) {
                $result[ $key ][] = $id;
            }
        }
    }
    return $cache[ $make ] = $result;
}

function product_ids( $key ) {
    $routes = routes();
    if ( ! isset( $routes[ $key ] ) ) {
        return [];
    }
    $route = $routes[ $key ];
    $catalog = catalog_for_make( $route['make'] );
    return $catalog[ $route['model'] ?: 'all' ] ?? [];
}

/** Only link to real, publicly available pages managed by this module. */
function landing_page( $key ) {
    $routes = routes();
    if ( ! isset( $routes[ $key ] ) ) {
        return null;
    }
    $page = get_page_by_path( $routes[ $key ]['path'], OBJECT, 'page' );
    if ( ! $page || 'publish' !== $page->post_status || $page->post_password
        || get_post_meta( $page->ID, META_KEY, true ) !== $key
        || ! has_matching_shortcode( $page->post_content, $key ) ) {
        return null;
    }
    return $page;
}

function landing_url( $key ) {
    $page = landing_page( $key );
    return $page && product_ids( $key ) ? get_permalink( $page ) : '';
}

function brand_url( $key, $make ) {
    return landing_url( $key ) ?: add_query_arg( 'pref_make', $make, home_url( '/parts-search/' ) );
}

function link_list( $links, $label ) {
    if ( ! $links ) {
        return '';
    }
    $html = '<nav class="fr-machine-links" aria-label="' . esc_attr( $label ) . '"><ul>';
    foreach ( $links as $link ) {
        $html .= '<li><a href="' . esc_url( $link['url'] ) . '">' . esc_html( $link['label'] ) . '</a></li>';
    }
    return $html . '</ul></nav>';
}

function directory() {
    $links = [];
    foreach ( families() as $key => $family ) {
        $url = landing_url( $key );
        if ( $url ) {
            $links[] = [ 'label' => $family['name'] . ' Parts', 'url' => $url ];
        }
    }
    return $links ? '<section class="fr-machine-directory"><h2>Shop by machine</h2>' . link_list( $links, 'Machine makes' ) . '</section>' : '';
}

function model_links( $key ) {
    $families = families();
    if ( ! isset( $families[ $key ] ) ) {
        return '';
    }
    $links = [];
    foreach ( $families[ $key ]['models'] as $model => $definition ) {
        $url = landing_url( $model );
        if ( $url ) {
            $links[] = [ 'label' => $definition['name'], 'url' => $url ];
        }
    }
    return $links ? '<section class="fr-machine-models"><h2>Shop by model</h2>' . link_list( $links, 'Machine models' ) . '</section>' : '';
}

function current_key() {
    if ( ! is_page() ) {
        return '';
    }
    $id = get_queried_object_id();
    $key = get_post_meta( $id, META_KEY, true );
    $page = landing_page( $key );
    return $page && (int) $page->ID === (int) $id ? $key : '';
}

/** Query-string pagination keeps the underlying WordPress page truly singular. */
function page_number() {
    if ( ! isset( $_GET['machine_page'] ) ) {
        return 1;
    }
    $value = $_GET['machine_page'];
    return is_string( $value ) && preg_match( '/^[1-9][0-9]{0,8}$/D', $value ) ? (int) $value : 0;
}

function page_url( $base, $number ) {
    return $number > 1 ? add_query_arg( 'machine_page', $number, $base ) : $base;
}

function pagination( $base, $current, $total ) {
    if ( $total <= 1 ) {
        return '';
    }
    $numbers = array_values( array_unique( array_merge( [ 1, $total ], range( max( 1, $current - 2 ), min( $total, $current + 2 ) ) ) ) );
    sort( $numbers );
    $html = '<nav class="woocommerce-pagination fr-machine-pagination" aria-label="Product pages"><ul class="page-numbers">';
    if ( $current > 1 ) {
        $html .= '<li><a class="prev page-numbers" rel="prev" href="' . esc_url( page_url( $base, $current - 1 ) ) . '" aria-label="Previous product page">&larr;</a></li>';
    }
    $previous = 0;
    foreach ( $numbers as $number ) {
        if ( $previous && $number > $previous + 1 ) {
            $html .= '<li><span class="page-numbers dots">&hellip;</span></li>';
        }
        $html .= $number === $current
            ? '<li><span class="page-numbers current" aria-current="page">' . esc_html( $number ) . '</span></li>'
            : '<li><a class="page-numbers" href="' . esc_url( page_url( $base, $number ) ) . '">' . esc_html( $number ) . '</a></li>';
        $previous = $number;
    }
    if ( $current < $total ) {
        $html .= '<li><a class="next page-numbers" rel="next" href="' . esc_url( page_url( $base, $current + 1 ) ) . '" aria-label="Next product page">&rarr;</a></li>';
    }
    return $html . '</ul></nav>';
}

/** Render only the current slice, using WooCommerce's existing product cards. */
function products( $key ) {
    if ( ! ready() ) {
        return '<p>The parts catalog is temporarily unavailable. Please try again later.</p>';
    }
    $ids = product_ids( $key );
    $total = count( $ids );
    $pages = (int) ceil( $total / PER_PAGE );
    $number = page_number();
    $base = get_permalink( get_queried_object_id() );
    if ( ! $total ) {
        return '<p>No matching parts are currently listed. <a href="' . esc_url( home_url( '/parts-search/' ) ) . '">Search by exact machine</a>.</p>';
    }
    if ( $number < 1 || $number > $pages ) {
        return '<p>This product page is unavailable. <a href="' . esc_url( $base ) . '">Return to the first page of parts</a>.</p>';
    }
    $query = new \WP_Query( [
        'post_type' => 'product',
        'post_status' => 'publish',
        'has_password' => false,
        'post__in' => array_slice( $ids, ( $number - 1 ) * PER_PAGE, PER_PAGE ),
        'posts_per_page' => PER_PAGE,
        'orderby' => 'post__in',
        'no_found_rows' => true,
        'ignore_sticky_posts' => true,
        'tax_query' => catalog_tax_query(),
    ] );
    $old_loop = $GLOBALS['woocommerce_loop'] ?? null;
    $old_product = $GLOBALS['product'] ?? null;
    $old_post = $GLOBALS['post'] ?? null;
    wc_setup_loop( [
        'name' => 'fr_machine_catalog', 'is_shortcode' => true, 'is_paginated' => true,
        'columns' => wc_get_default_products_per_row(),
        'total' => $total, 'total_pages' => $pages, 'per_page' => PER_PAGE,
        'current_page' => $number,
    ] );
    ob_start();
    echo '<section class="woocommerce fr-machine-catalog"><h2>Matching parts</h2>';
    woocommerce_result_count();
    woocommerce_product_loop_start();
    while ( $query->have_posts() ) {
        $query->the_post();
        wc_get_template_part( 'content', 'product' );
    }
    woocommerce_product_loop_end();
    echo pagination( $base, $number, $pages ); // Escaped internally.
    echo '</section>';
    wp_reset_postdata();
    if ( $old_post instanceof \WP_Post ) {
        $GLOBALS['post'] = $old_post;
        setup_postdata( $old_post );
    }
    if ( null === $old_loop ) {
        wc_reset_loop();
    } else {
        $GLOBALS['woocommerce_loop'] = $old_loop;
    }
    if ( null === $old_product ) {
        unset( $GLOBALS['product'] );
    } else {
        $GLOBALS['product'] = $old_product;
    }
    return ob_get_clean();
}

function catalog_shortcode( $atts ) {
    $atts = shortcode_atts( [ 'key' => '' ], $atts, 'fr_machine_catalog' );
    $key = sanitize_key( $atts['key'] );
    $routes = routes();
    if ( ! isset( $routes[ $key ] ) ) {
        return '';
    }
    $route = $routes[ $key ];
    $html = '';
    if ( $route['parent'] ) {
        $parent_url = landing_url( $route['parent'] );
        if ( $parent_url ) {
            $html .= '<p class="fr-machine-parent"><a href="' . esc_url( $parent_url ) . '">&larr; All ' . esc_html( families()[ $route['make'] ]['name'] ) . ' parts</a></p>';
        }
    } else {
        $html .= model_links( $key );
    }
    $html .= '<p class="fr-machine-fitment"><a href="' . esc_url( home_url( '/parts-search/' ) ) . '">Search by your exact year, make and model</a></p>';
    return $html . products( $key );
}

add_action( 'init', function() {
    add_shortcode( 'fr_machine_catalog', __NAMESPACE__ . '\\catalog_shortcode' );
    add_shortcode( 'fr_machine_directory', __NAMESPACE__ . '\\directory' );
    // Compatibility while migrating your rough staging pages. Disable the old
    // snippet itself so it cannot modify pages or override these callbacks.
    add_shortcode( 'fr_machine_choices', function( $atts ) {
        $atts = shortcode_atts( [ 'make' => '' ], $atts );
        return model_links( sanitize_key( $atts['make'] ) );
    } );
    add_shortcode( 'fr_machine_products', function( $atts ) {
        $atts = shortcode_atts( [ 'key' => '' ], $atts );
        $key = sanitize_key( $atts['key'] );
        return isset( routes()[ $key ] ) ? products( $key ) : '';
    } );
}, 40 );

/** Crawlable directory on native WooCommerce shop and existing custom shop pages. */
add_action( 'woocommerce_archive_description', function() {
    if ( is_shop() ) {
        echo directory(); // Escaped internally.
    }
}, 30 );

add_filter( 'the_content', function( $content ) {
    if ( ! is_main_query() || ! in_the_loop() || ! is_page( [ ROOT_SLUG, 'shop-2', 'parts-search' ] )
        || ( function_exists( 'is_shop' ) && is_shop() )
        || has_shortcode( (string) get_post_field( 'post_content', get_queried_object_id() ), 'fr_machine_directory' )
        || false !== strpos( $content, 'class="fr-machine-directory"' ) ) {
        return $content;
    }
    return $content . directory();
}, 30 );

add_action( 'wp_enqueue_scripts', function() {
    if ( ! current_key() && ! is_front_page() && ! is_page( [ ROOT_SLUG, 'shop-2', 'parts-search' ] )
        && ! ( function_exists( 'is_shop' ) && is_shop() ) ) {
        return;
    }
    $file = FR_CHILD_DIR . 'assets/css/machine-pages.css';
    wp_enqueue_style( 'fr-machine-pages', FR_CHILD_URI . 'assets/css/machine-pages.css',
        [ 'fr-custom-style' ], filemtime( $file ) );
}, 25 );

/** SEO: the pages themselves are ordinary public WordPress pages (and sitemap entries). */
function indexable( $key ) {
    $count = count( product_ids( $key ) );
    return $count > 0 && page_number() > 0 && page_number() <= (int) ceil( $count / PER_PAGE );
}

function canonical( $url ) {
    $key = current_key();
    if ( ! $key ) {
        return $url;
    }
    $base = get_permalink( get_queried_object_id() );
    return page_url( $base, indexable( $key ) ? page_number() : 1 );
}

add_filter( 'get_canonical_url', function( $url, $post ) {
    return (int) $post->ID === (int) get_queried_object_id() ? canonical( $url ) : $url;
}, 20, 2 );
add_filter( 'wpseo_canonical', __NAMESPACE__ . '\\canonical', 20 );

add_filter( 'wpseo_title', function( $title ) {
    $key = current_key();
    if ( ! $key ) {
        return $title;
    }
    // Preserve Yoast's configured title/template and distinguish valid pages 2+.
    return indexable( $key ) && page_number() > 1 ? $title . ' – Page ' . page_number() : $title;
}, 30 );

add_filter( 'document_title_parts', function( $parts ) {
    $key = current_key();
    if ( $key && indexable( $key ) && page_number() > 1 ) {
        $parts['page'] = 'Page ' . page_number();
    }
    return $parts;
} );

add_filter( 'wpseo_metadesc', function( $description ) {
    $key = current_key();
    // Let manually entered Yoast descriptions take precedence.
    if ( $key && ! trim( (string) $description ) ) {
        return routes()[ $key ]['intro'];
    }
    return $description;
}, 20 );

add_filter( 'wp_robots', function( $robots ) {
    $key = current_key();
    if ( $key && ! indexable( $key ) ) {
        unset( $robots['index'] );
        $robots['noindex'] = true;
    }
    return $robots;
} );

add_filter( 'wpseo_robots_array', function( $robots ) {
    $key = current_key();
    if ( $key && ! indexable( $key ) ) {
        $robots['index'] = 'noindex';
    }
    return $robots;
}, 20 );

// Yoast should not advertise managed pages whose catalog is now empty.
add_filter( 'wpseo_sitemap_entry', function( $entry, $type, $object ) {
    if ( 'post' !== $type || ! ( $object instanceof \WP_Post ) || 'page' !== $object->post_type ) {
        return $entry;
    }
    $key = get_post_meta( $object->ID, META_KEY, true );
    if ( $key && isset( routes()[ $key ] ) && ! product_ids( $key ) ) {
        return false;
    }
    return $entry;
}, 20, 3 );

/**
 * Setup screen. Existing pages are adopted ONLY if they contain a recognized
 * matching shortcode, and are public, editable, and not built with Elementor.
 * No IDs are carried across environments. Existing titles and intros stay intact.
 */
function expected_shortcode( $key ) {
    return '[fr_machine_catalog key="' . $key . '"]';
}

function legacy_shortcodes( $key ) {
    return [
        '[fr_machine_choices make="' . $key . '"]',
        '[fr_machine_products key="' . $key . '"]',
    ];
}

function has_matching_shortcode( $content, $key ) {
    foreach ( array_merge( [ expected_shortcode( $key ) ], legacy_shortcodes( $key ) ) as $code ) {
        if ( false !== strpos( $content, $code ) ) {
            return true;
        }
    }
    return false;
}

function page_conflict( $page, $key ) {
    if ( ! $page ) {
        return false;
    }
    if ( 'publish' !== $page->post_status || $page->post_password || ! current_user_can( 'edit_post', $page->ID ) ) {
        return true;
    }
    $mark = get_post_meta( $page->ID, META_KEY, true );
    return ( $mark && $mark !== $key )
        || ! has_matching_shortcode( $page->post_content, $key )
        || 'builder' === get_post_meta( $page->ID, '_elementor_edit_mode', true );
}

function setup_pages() {
    if ( ! ready() ) {
        return [ 'WooCommerce or the YMM table is unavailable. No pages were changed.' ];
    }
    if ( ! get_option( 'permalink_structure' ) ) {
        return [ 'Enable pretty permalinks in Settings > Permalinks before creating machine pages.' ];
    }
    $messages = [];
    $root = get_page_by_path( ROOT_SLUG, OBJECT, 'page' );
    if ( ! $root ) {
        // Avoid accidentally publishing an empty directory when no products exist.
        $has_products = false;
        foreach ( families() as $key => $family ) {
            if ( product_ids( $key ) ) {
                $has_products = true;
                break;
            }
        }
        if ( ! $has_products ) {
            return [ 'No visible machine products were found. No pages were created.' ];
        }
        $id = wp_insert_post( [
            'post_type' => 'page', 'post_status' => 'publish',
            'post_title' => 'Shop by Machine', 'post_name' => ROOT_SLUG,
            'post_content' => "Find Flex Rock parts for your machine. Choose a make to explore available models and compatible products.\n\n[fr_machine_directory]",
        ], true );
        if ( is_wp_error( $id ) || ! $id ) {
            return [ 'Could not create the /shop/ parent page.' ];
        }
        $root = get_post( $id );
        if ( ROOT_SLUG !== $root->post_name ) {
            // A slug collision: don't silently create the catalog at a different URL.
            wp_update_post( [ 'ID' => $id, 'post_status' => 'draft' ] );
            return [ 'The /shop/ URL is already reserved. The new parent was left as a draft; resolve the conflict before retrying.' ];
        }
        $messages[] = 'Created /shop/ directory.';
    }
    if ( 'publish' !== $root->post_status || $root->post_password ) {
        return [ 'The /shop/ parent exists but is not publicly accessible. No machine pages were changed.' ];
    }

    $parent_ids = [];
    foreach ( routes() as $key => $route ) {
        if ( ! product_ids( $key ) ) {
            $messages[] = 'Skipped /' . $route['path'] . '/ — no visible products.';
            continue;
        }
        $parent_id = $route['parent'] ? ( $parent_ids[ $route['parent'] ] ?? 0 ) : $root->ID;
        if ( ! $parent_id ) {
            $messages[] = 'Skipped /' . $route['path'] . '/ — parent page not ready.';
            continue;
        }
        $page = get_page_by_path( $route['path'], OBJECT, 'page' );
        if ( page_conflict( $page, $key ) ) {
            $messages[] = 'Skipped /' . $route['path'] . '/ — existing page needs manual review.';
            continue;
        }
        if ( $page ) {
            $id = $page->ID;
            $content = $page->post_content;
            $legacy = legacy_shortcodes( $key );
            // Convert the old shortcode(s) into one complete catalog; retain all
            // other content, post IDs, templates, revisions and SEO settings.
            if ( false === strpos( $content, expected_shortcode( $key ) ) ) {
                $first = false !== strpos( $content, $legacy[0] ) ? $legacy[0] : $legacy[1];
                $content = str_replace( $first, expected_shortcode( $key ), $content );
            }
            $content = str_replace( $legacy, '', $content );
            if ( $content !== $page->post_content ) {
                $updated = wp_update_post( wp_slash( [ 'ID' => $id, 'post_content' => $content ] ), true );
                if ( is_wp_error( $updated ) || ! $updated ) {
                    $messages[] = 'Could not migrate /' . $route['path'] . '/.';
                    continue;
                }
            }
            $messages[] = 'Kept or adopted /' . $route['path'] . '/.';
        } else {
            $id = wp_insert_post( [
                'post_type' => 'page', 'post_status' => 'publish',
                'post_parent' => $parent_id, 'post_name' => $key,
                'post_title' => $route['title'],
                'post_content' => $route['intro'] . "\n\n" . expected_shortcode( $key ),
            ], true );
            if ( is_wp_error( $id ) || ! $id ) {
                $messages[] = 'Could not create /' . $route['path'] . '/.';
                continue;
            }
            if ( get_post_field( 'post_name', $id ) !== $key ) {
                wp_update_post( [ 'ID' => $id, 'post_status' => 'draft' ] );
                $messages[] = 'Slug conflict for /' . $route['path'] . '/; new page left as a draft.';
                continue;
            }
            $messages[] = 'Created /' . $route['path'] . '/.';
        }
        update_post_meta( $id, META_KEY, $key );
        if ( ! landing_page( $key ) ) {
            $messages[] = 'Warning: could not verify /' . $route['path'] . '/.';
            continue;
        }
        $parent_ids[ $key ] = $id;
    }
    return $messages;
}

add_action( 'admin_menu', function() {
    add_management_page( 'Machine landing pages', 'Machine landing pages', 'manage_options',
        'fr-machine-pages', __NAMESPACE__ . '\\admin_screen' );
} );

function admin_screen() {
    if ( ! current_user_can( 'manage_options' ) || ! current_user_can( 'publish_pages' ) ) {
        wp_die( esc_html__( 'You are not allowed to manage these pages.', 'fr-astra-child' ) );
    }
    $messages = [];
    if ( isset( $_POST['fr_machine_setup'] ) ) {
        check_admin_referer( 'fr_machine_setup' );
        $messages = setup_pages();
    }
    $ready = ready();
    ?>
    <div class="wrap">
        <h1>Machine landing pages</h1>
        <p>Create public, hierarchical WordPress pages under <code>/shop/</code> with automatically populated, fitment-based product catalogs. Existing compatible pages can be adopted without replacing their intros or titles.</p>
        <?php if ( ! $ready ) : ?>
            <div class="notice notice-warning"><p>WooCommerce or the YMM table is unavailable. Setup is disabled.</p></div>
        <?php endif; ?>
        <?php if ( ! get_option( 'permalink_structure' ) ) : ?>
            <div class="notice notice-warning"><p>Enable pretty permalinks before running setup.</p></div>
        <?php endif; ?>
        <?php if ( $messages ) : ?>
            <div class="notice notice-info"><ul>
                <?php foreach ( $messages as $message ) : ?><li><?php echo esc_html( $message ); ?></li><?php endforeach; ?>
            </ul></div>
        <?php endif; ?>
        <table class="widefat striped">
            <thead><tr><th>Landing page</th><th>Matching products</th><th>Status</th></tr></thead>
            <tbody>
            <?php foreach ( routes() as $key => $route ) :
                $page = get_page_by_path( $route['path'], OBJECT, 'page' );
                $managed = landing_page( $key );
                $count = $ready ? count( product_ids( $key ) ) : 0;
                $status = page_conflict( $page, $key ) ? 'Review existing page' : ( $managed ? 'Published / managed' : ( $page ? 'Ready to adopt' : ( $count ? 'Ready to create' : 'No products / skipped' ) ) );
                ?>
                <tr>
                    <td><?php if ( $managed ) : ?><a href="<?php echo esc_url( get_permalink( $managed ) ); ?>"><?php echo esc_html( '/' . $route['path'] . '/' ); ?></a><?php else : echo esc_html( '/' . $route['path'] . '/' ); endif; ?></td>
                    <td><?php echo esc_html( $ready ? $count : 'Unavailable' ); ?></td>
                    <td><?php echo esc_html( $status ); ?><?php if ( $page && current_user_can( 'edit_post', $page->ID ) ) : ?> — <a href="<?php echo esc_url( get_edit_post_link( $page->ID ) ); ?>">Edit</a><?php endif; ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <form method="post">
            <?php wp_nonce_field( 'fr_machine_setup' ); ?>
            <p>Run this on staging first. Only missing pages with matching products are published. Existing unrelated pages are left untouched. You can rerun setup when a previously empty model gains its first product.</p>
            <p><button type="submit" name="fr_machine_setup" value="1" class="button button-primary" <?php disabled( ! $ready || ! get_option( 'permalink_structure' ) ); ?>>Create or adopt machine pages</button></p>
        </form>
    </div>
    <?php
}
