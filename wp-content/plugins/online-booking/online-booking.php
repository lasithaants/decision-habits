<?php
/**
 * Plugin Name: Online Booking
 * Description: Luxury booking system with Admin Dashboard for Services, Dates, and 1.5h Slots.
 * Version: 2.1
 * Author: Gemini AI
 */

if (!defined('ABSPATH')) exit;

// 1. DATABASE INITIALIZATION
register_activation_hook(__FILE__, 'ob_advanced_db_init');
function ob_advanced_db_init() {
    global $wpdb;
    $charset_collate = $wpdb->get_charset_collate();

    $table_services = $wpdb->prefix . 'ob_services';
    $table_bookings = $wpdb->prefix . 'ob_bookings';

    $sql = "CREATE TABLE $table_services (
        id mediumint(9) NOT NULL AUTO_INCREMENT,
        service_name varchar(100) NOT NULL,
        PRIMARY KEY  (id)
    ) $charset_collate;
    
    CREATE TABLE $table_bookings (
        id mediumint(9) NOT NULL AUTO_INCREMENT,
        user_email varchar(100) NOT NULL,
        service_id mediumint(9) NOT NULL,
        booking_date date NOT NULL,
        time_slot varchar(50) NOT NULL,
        created_at datetime DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY  (id)
    ) $charset_collate;";

    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    dbDelta($sql);

    // Seed default service if empty
    if ($wpdb->get_var("SELECT COUNT(*) FROM $table_services") == 0) {
        $wpdb->insert($table_services, ['service_name' => '1-on-1 Strategy Session']);
    }
}

// 2. ADMIN MENU SETUP
add_action('admin_menu', 'ob_setup_admin_menu');
function ob_setup_admin_menu() {
    add_menu_page('Online Booking', 'Online Booking', 'manage_options', 'ob-main', 'ob_render_admin_dashboard', 'dashicons-calendar-alt');
}

// 3. TABBED DASHBOARD RENDER
function ob_render_admin_dashboard() {
    $active_tab = isset($_GET['tab']) ? $_GET['tab'] : 'analytics';
    ?>
    <div class="wrap">
        <h1>Online Booking Management</h1>
        <h2 class="nav-tab-wrapper">
            <a href="?page=ob-main&tab=analytics" class="nav-tab <?php echo $active_tab == 'analytics' ? 'nav-tab-active' : ''; ?>">Analytics</a>
            <a href="?page=ob-main&tab=settings" class="nav-tab <?php echo $active_tab == 'settings' ? 'nav-tab-active' : ''; ?>">Settings (Dates & TZ)</a>
            <a href="?page=ob-main&tab=services" class="nav-tab <?php echo $active_tab == 'services' ? 'nav-tab-active' : ''; ?>">Services</a>
            <a href="?page=ob-main&tab=slots" class="nav-tab <?php echo $active_tab == 'slots' ? 'nav-tab-active' : ''; ?>">Time Slots</a>
        </h2>

        <?php
        switch($active_tab) {
            case 'settings': ob_render_settings_tab(); break;
            case 'services': ob_render_services_tab(); break;
            case 'slots': ob_render_slots_tab(); break;
            default: ob_render_analytics_tab(); break;
        }
        ?>
    </div>
    <?php
}

// --- TAB FUNCTIONS ---

function ob_render_analytics_tab() {
    global $wpdb;
    $table = $wpdb->prefix . 'ob_bookings';
    $total = $wpdb->get_var("SELECT COUNT(*) FROM $table");
    $recent = $wpdb->get_results("SELECT b.*, s.service_name FROM $table b LEFT JOIN {$wpdb->prefix}ob_services s ON b.service_id = s.id ORDER BY b.created_at DESC LIMIT 10");
    ?>
    <div style="margin-top:20px;">
        <div class="card" style="background:#111; color:#d4b08c; border:1px solid #d4b08c; padding:20px; max-width:300px;">
            <h2 style="color:#fff;">Total Bookings</h2>
            <p style="font-size:32px; margin:0;"><?php echo esc_html($total); ?></p>
        </div>
        <h3>Recent Activity</h3>
        <table class="wp-list-table widefat fixed striped">
            <thead><tr><th>Email</th><th>Service</th><th>Date</th><th>Slot</th></tr></thead>
            <tbody>
                <?php foreach($recent as $r): ?>
                <tr><td><?php echo $r->user_email; ?></td><td><?php echo $r->service_name; ?></td><td><?php echo $r->booking_date; ?></td><td><?php echo $r->time_slot; ?></td></tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php
}

function ob_render_settings_tab() {
    if (isset($_POST['ob_save_settings'])) {
        update_option('ob_start_date', $_POST['ob_start_date']);
        update_option('ob_end_date', $_POST['ob_end_date']);
        update_option('ob_timezone', $_POST['ob_timezone']);
        echo '<div class="updated"><p>Date Range & Timezone Updated.</p></div>';
    }
    ?>
    <form method="post" action="" style="background:#fff; padding:20px; margin-top:20px; border:1px solid #ccd0d4;">
        <h3>Active Date Range</h3>
        <table class="form-table">
            <tr><th>Start Date</th><td><input type="date" name="ob_start_date" value="<?php echo get_option('ob_start_date'); ?>"></td></tr>
            <tr><th>End Date</th><td><input type="date" name="ob_end_date" value="<?php echo get_option('ob_end_date'); ?>"></td></tr>
            <tr><th>Timezone</th><td>
                <select name="ob_timezone">
                    <option value="GMT+0" <?php selected(get_option('ob_timezone'), 'GMT+0'); ?>>GMT+0</option>
                    <option value="GMT+5:30" <?php selected(get_option('ob_timezone'), 'GMT+5:30'); ?>>GMT+5:30</option>
                </select>
            </td></tr>
        </table>
        <input type="submit" name="ob_save_settings" class="button button-primary" value="Save Settings">
    </form>
    <?php
}

function ob_render_services_tab() {
    global $wpdb;
    $table = $wpdb->prefix . 'ob_services';
    if (isset($_POST['add_service'])) {
        $wpdb->insert($table, ['service_name' => sanitize_text_field($_POST['s_name'])]);
    }
    if (isset($_GET['delete_s'])) {
        $wpdb->delete($table, ['id' => intval($_GET['delete_s'])]);
    }
    $services = $wpdb->get_results("SELECT * FROM $table");
    ?>
    <div style="background:#fff; padding:20px; margin-top:20px; border:1px solid #ccd0d4;">
        <h3>Manage Services</h3>
        <form method="post" style="margin-bottom:20px;">
            <input type="text" name="s_name" placeholder="Service Name" required>
            <input type="submit" name="add_service" class="button button-secondary" value="Add New Service">
        </form>
        <ul style="list-style:disc; margin-left:20px;">
            <?php foreach($services as $s): ?>
                <li><?php echo esc_html($s->service_name); ?> - <a href="?page=ob-main&tab=services&delete_s=<?php echo $s->id; ?>" style="color:red;">Remove</a></li>
            <?php endforeach; ?>
        </ul>
    </div>
    <?php
}

function ob_render_slots_tab() {
    $all_slots = ["09:00 - 10:30", "11:00 - 12:30", "14:00 - 15:30", "16:00 - 17:30", "18:00 - 19:30"];
    if (isset($_POST['ob_save_slots'])) {
        update_option('ob_active_slots', $_POST['active_slots']);
        echo '<div class="updated"><p>Active Slots Updated.</p></div>';
    }
    $active_slots = get_option('ob_active_slots', []);
    ?>
    <form method="post" style="background:#fff; padding:20px; margin-top:20px; border:1px solid #ccd0d4;">
        <h3>Select Active 1.5-Hour Slots</h3>
        <?php foreach($all_slots as $slot): ?>
            <p><label><input type="checkbox" name="active_slots[]" value="<?php echo $slot; ?>" <?php checked(in_array($slot, $active_slots)); ?>> <?php echo $slot; ?></label></p>
        <?php endforeach; ?>
        <input type="submit" name="ob_save_slots" class="button button-primary" value="Update Slots">
    </form>
    <?php
}

// 4. FRONTEND SHORTCODE
add_shortcode('online_booking_form', 'ob_frontend_shortcode_render');
function ob_frontend_shortcode_render() {
    ob_start();
    // Path to the dark template we designed
    $template = plugin_dir_path(__FILE__) . 'templates/booking-form-dark.php';
    if (file_exists($template)) {
        include($template);
    }
    return ob_get_clean();
}
/**
 * Direct PHP function for the Booking Layout
 * Usage in template: if(function_exists('render_luxury_booking')) { render_luxury_booking(); }
 */
function render_luxury_booking() {
    global $wpdb;
    
    // Fetch Dynamic Data from your Dashboard Settings
    $services = $wpdb->get_results("SELECT * FROM {$wpdb->prefix}ob_services");
    $active_slots = get_option('ob_active_slots', []);
    $start_date = get_option('ob_start_date');
    $end_date = get_option('ob_end_date');
    $timezone = get_option('ob_timezone', 'UTC');

    // Include the layout file
    $template_path = plugin_dir_path(__FILE__) . 'templates/booking-form-dark.php';
    if (file_exists($template_path)) {
        include($template_path);
    }
}