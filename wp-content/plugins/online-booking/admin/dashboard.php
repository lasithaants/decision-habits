<?php 
function ob_dashboard_page() {
    global $wpdb;
    $table_bookings = $wpdb->prefix . 'ob_bookings';
    
    // Total Bookings Analysis
    $total_count = $wpdb->get_var("SELECT COUNT(*) FROM $table_bookings");
    $recent_bookings = $wpdb->get_results("SELECT * FROM $table_bookings ORDER BY booking_date DESC LIMIT 5");

    echo '<div class="wrap"><h1>Booking Analytics</h1>';
    echo '<div class="card" style="max-width:300px; padding:20px; background:#111; color:#d4b08c; border:1px solid #d4b08c;">';
    echo '<h3>Total Appointments</h3>';
    echo '<p style="font-size:2em; margin:0;">' . esc_html($total_count) . '</p>';
    echo '</div>';

    echo '<h2>Recent Activity</h2>';
    echo '<table class="wp-list-table widefat fixed striped">';
    echo '<thead><tr><th>Email</th><th>Date</th><th>Slot</th></tr></thead><tbody>';
    foreach ($recent_bookings as $booking) {
        echo "<tr><td>{$booking->user_email}</td><td>{$booking->booking_date}</td><td>{$booking->time_slot}</td></tr>";
    }
    echo '</tbody></table></div>';
}
?>