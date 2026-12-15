<?php
/**
 * WooCommerce checkout progress.
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function frp_render_checkout_progress() {
    if ( is_cart() ) {
        $current_step = 0;
    } elseif ( is_order_received_page() ) {
        $current_step = 2;
    } elseif ( is_checkout() ) {
        $current_step = 1;
    } else {
        return;
    }

    $steps = [
        [ 'label' => __( 'Cart', 'fr-astra-child' ), 'url' => wc_get_cart_url() ],
        [ 'label' => __( 'Checkout', 'fr-astra-child' ), 'url' => wc_get_checkout_url() ],
        [ 'label' => __( 'Order received', 'fr-astra-child' ), 'url' => '' ],
    ];

    echo '<nav class="fr-checkout-progress" aria-label="' . esc_attr__( 'Checkout progress', 'fr-astra-child' ) . '"><ol class="fr-checkout-progress__list">';

    foreach ( $steps as $index => $step ) {
        $state = $index < $current_step ? 'completed' : ( $index === $current_step ? 'current' : 'upcoming' );
        $classes = 'fr-checkout-progress__step fr-checkout-progress__step--' . $state;
        $label = esc_html( $step['label'] );
        echo '<li class="' . esc_attr( $classes ) . '"';
        if ( $index === $current_step ) {
            echo ' aria-current="step"';
        }
        echo '><span class="fr-checkout-progress__number" aria-hidden="true">' . esc_html( (string) ( $index + 1 ) ) . '</span>';
        if ( $state === 'completed' && $step['url'] ) {
            echo '<a class="fr-checkout-progress__label" href="' . esc_url( $step['url'] ) . '">' . $label . '</a>';
        } else {
            echo '<span class="fr-checkout-progress__label">' . $label . '</span>';
        }
        echo '</li>';
    }
    echo '</ol></nav>';
}

add_action( 'woocommerce_before_cart', 'frp_render_checkout_progress', 5 );
add_action( 'woocommerce_before_checkout_form', 'frp_render_checkout_progress', 5 );
add_action( 'woocommerce_before_thankyou', 'frp_render_checkout_progress', 5 );

function frp_enqueue_checkout_progress_styles() {
    if ( ! class_exists( 'WooCommerce' ) || ! ( is_cart() || is_checkout() || is_order_received_page() ) ) {
        return;
    }
    $css_path = FR_CHILD_DIR . 'assets/css/checkout-progress.css';
    wp_enqueue_style(
        'fr-checkout-progress',
        FR_CHILD_URI . 'assets/css/checkout-progress.css',
        [ 'fr-custom-style' ],
        file_exists( $css_path ) ? filemtime( $css_path ) : CHILD_THEME_FR_ASTRA_CHILD_VERSION
    );
}
add_action( 'wp_enqueue_scripts', 'frp_enqueue_checkout_progress_styles', 30 );

/* =========================================
   Order Confirmation Confetti
   ========================================= */

function frp_enqueue_checkout_confetti() {

    if ( ! function_exists( 'is_order_received_page' ) ||
         ! is_order_received_page() ) {
        return;
    }

    $order_id = absint( get_query_var( 'order-received' ) );
    $order = wc_get_order( $order_id );

    if ( ! $order || ! $order->is_paid() ) {
        return;
    }

    $order_key = isset( $_GET['key'] )
        ? wc_clean( wp_unslash( $_GET['key'] ) )
        : '';

    if ( ! hash_equals( $order->get_order_key(), $order_key ) ) {
        return;
    }

    wp_enqueue_script(
        'fr-confetti-library',
        FR_CHILD_URI . 'assets/js/tsparticles.confetti.bundle.min.js',
        [],
        '3',
        true
    );

    wp_enqueue_script(
        'fr-checkout-confetti',
        FR_CHILD_URI . 'assets/js/checkout-confetti.js',
        [ 'jquery', 'fr-confetti-library' ],
        filemtime( FR_CHILD_DIR . 'assets/js/checkout-confetti.js' ),
        true
    );
}

add_action( 'wp_enqueue_scripts', 'frp_enqueue_checkout_confetti', 30 );