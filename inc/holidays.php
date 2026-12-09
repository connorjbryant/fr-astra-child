<?php

if ( ! defined( 'ABSPATH' )){
    exit;
}

/* WP-CRON holiday check */
add_action( 'init', function(){
    if ( ! wp_next_scheduled( 'fr_daily_holiday_check' )){
        wp_schedule_event(
            time(),
            'daily',
            'fr_daily_holiday_check'
        );
    }
});

/* Holiday Reminder */
add_action('fr_daily_holiday_check', 'fr_check_upcoming_holidays');

function fr_check_upcoming_holidays() {
    $to = 'connor@flexrockperformance.com';
    $subject = 'Upcoming Holiday';

    $timezone = wp_timezone();
    $today = new DateTimeImmutable('today', $timezone);
    $year = (int) $today->format('Y');

    $holidays = [];

    foreach ([$year, $year + 1] as $holidayYear) {
        $holidays += [
            "New Year's Day $holidayYear" => "$holidayYear-01-01",
            "Memorial Day $holidayYear" => date('Y-m-d', strtotime("last monday of may $holidayYear")),
            "Labor Day $holidayYear" => date('Y-m-d', strtotime("first monday of september $holidayYear")),
            "Pre-Thanksgiving $holidayYear" => date('Y-m-d', strtotime("fourth wednesday of november $holidayYear")),
            "Thanksgiving $holidayYear" => date('Y-m-d', strtotime("fourth thursday of november $holidayYear")),
            "Christmas Eve $holidayYear" => "$holidayYear-12-24",
            "Christmas $holidayYear" => "$holidayYear-12-25",
            "Post Christmas $holidayYear" => "$holidayYear-12-28",
            "New Year's Eve $holidayYear" => "$holidayYear-12-31"
        ];
    }

    foreach ($holidays as $holidayName => $holidayDate) {
        $date = new DateTimeImmutable($holidayDate, $timezone);
        $daysUntil = (int) $today->diff($date)->format('%r%a');

        // Only send reminders within the next 7 days.
        if ($daysUntil < 0 || $daysUntil > 7) {
            continue;
        }

        // Prevent duplicate reminders.
        $key = 'fr_holiday_sent_' . md5($holidayName);

        if (get_option($key)) {
            continue;
        }

        $message = "$holidayName is coming up on " .
            $date->format('F j, Y') .
            " ($daysUntil days away). Remember you have it off.";

        if (wp_mail($to, $subject, $message)) {
            update_option($key, 1, false);
        }
    }
}

?>