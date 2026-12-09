<?php

if ( ! defined ( 'ABSPATH' )){
    exit;
}

/**
 * Temporary Sept 22–30, 2026 order delay notice.
 * Automatically stops displaying October 1, 2026.
 */

function fr_show_september_order_delay_notice() {
    $today = wp_date('Y-m-d');

    return $today >= '2026-09-22' && $today <= '2026-09-30';
}

/**
 * Cart page.
 */
add_action('woocommerce_before_cart', 'fr_september_cart_delay_notice', 5);

function fr_september_cart_delay_notice() {
    if (!fr_show_september_order_delay_notice()) {
        return;
    }

    echo '<div class="woocommerce-info fr-order-delay-notice">';
    echo '<strong>Orders placed Sept. 23–30 may experience a 1–1½ week delay as we expand our machining capacity. Thank you for your patience!</strong>';
    echo '</div>';
}

/**
 * Before checkout.
 */
add_action('woocommerce_before_checkout_form', 'fr_september_order_delay_notice', 5);

function fr_september_order_delay_notice() {
    if (!fr_show_september_order_delay_notice()) {
        return;
    }

    echo '<div class="woocommerce-info fr-order-delay-notice">';
    echo '<strong>Orders placed Sept. 23–30 may be delayed by 1–1½ weeks as we expand our machining capacity.</strong>';
    echo '</div>';
}

/**
 * WooCommerce order emails.
 */
add_action('woocommerce_email_order_details', 'fr_september_email_delay_notice', 5, 4);

function fr_september_email_delay_notice($order, $sent_to_admin, $plain_text, $email) {
    if (!fr_show_september_order_delay_notice()) {
        return;
    }

    if ($plain_text) {
        echo "\nSept 23–30 orders may be delayed 1–1½ weeks as we add machining capacity.\n\n";
        return;
    }

    echo '<p style="margin: 0 0 20px;">';
    echo '<strong>Sept 23–30 orders may be delayed 1–1½ weeks as we add machining capacity.</strong>';
    echo '</p>';
}

/* Custom coupon stacking error message */
add_filter('woocommerce_coupon_error', 'fr_coupon_stacking_message', 10, 3);

function fr_coupon_stacking_message($message, $error_code, $coupon){

    if ($error_code === WC_Coupon::E_WC_COUPON_ALREADY_APPLIED_INDIV_USE_ONLY){
        $message = 'Coupon stacking is not allowed, except for veteran discounts.';
    }

    return $message;
}

/* Canadian shipping disclaimer */
add_action(
    'woocommerce_review_order_before_submit',
    'frp_canada_shipping_disclaimer',
    10
);

function frp_canada_shipping_disclaimer() {

    if ( ! WC()->customer || ! WC()->cart ) {
        return;
    }

    if ( ! WC()->cart->needs_shipping() ) {
        return;
    }

    if ( WC()->customer->get_shipping_country() !== 'CA' ) {
        return;
    }

    ?>
    <div class="frp-canada-disclaimer" role="alert">

        <strong>
            <i class="fas fa-exclamation-triangle"
               aria-hidden="true"></i>
            Important Notice for Canadian Customers
        </strong>

        <p>
            Customers are responsible for all applicable
            import duties, taxes, customs brokerage fees,
            and any additional charges associated with
            shipments to Canada. These fees are not included
            in the purchase price or shipping costs.
        </p>

        <?php
        woocommerce_form_field('canada_consent', array(
            'type'        => 'checkbox',
            'class'       => array('form-row'),
            'label_class' => array('woocommerce-form__label woocommerce-form__label-for-checkbox checkbox'),
            'input_class' => array('woocommerce-form__input woocommerce-form__input-checkbox input-checkbox'),
            'required'    => true,
            'label'       => 'I\'ve read and accept these terms.',
        ));
        ?>

    </div>
    <?php
}

/* Require acknowledgment for Canadian shipments */
add_action('woocommerce_checkout_process', 'canada_not_approved');

function canada_not_approved() {

    if ( ! WC()->cart || ! WC()->cart->needs_shipping() ) {
        return;
    }

    $country = ! empty($_POST['ship_to_different_address'])
        ? ($_POST['shipping_country'] ?? '')
        : ($_POST['billing_country'] ?? '');

    if ( $country === 'CA' && empty($_POST['canada_consent']) ) {
        wc_add_notice(
            __('Please acknowledge the Canadian shipping disclaimer.'),
            'error'
        );
    }
}

/* Save acknowledgment to order metadata */
add_action(
    'woocommerce_checkout_create_order',
    'frp_save_canada_consent',
    10,
    2
);

function frp_save_canada_consent($order, $data) {

    if (
        WC()->cart &&
        WC()->cart->needs_shipping() &&
        $order->get_shipping_country() === 'CA' &&
        ! empty($_POST['canada_consent'])
    ) {
        $order->update_meta_data('_canada_consent', 'yes');
    }
}

/* Display acknowledgment in admin order details */
add_action(
    'woocommerce_admin_order_data_after_shipping_address',
    'frp_display_canada_consent'
);

function frp_display_canada_consent($order) {

    if ( $order->get_meta('_canada_consent') === 'yes' ) {
        echo '<p><strong>Canadian Shipping Disclaimer:</strong> Accepted</p>';
    }
}