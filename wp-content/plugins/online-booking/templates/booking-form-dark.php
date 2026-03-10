<?php
/**
 * Layout: Dynamic Luxury Booking Form
 * This file handles real-time calendar generation based on the current date.
 */

global $wpdb;

// 1. Link Assets
wp_enqueue_style('ob-luxury-style', plugins_url('../assets/booking.css', __FILE__));
wp_enqueue_script('ob-luxury-script', plugins_url('../assets/booking-logic.js', __FILE__), array('jquery'), null, true);

// 2. Fetch Dashboard Settings
$active_slots = get_option('ob_active_slots', []);
$timezone = get_option('ob_timezone', 'GMT+5:30');
$services = $wpdb->get_results("SELECT * FROM {$wpdb->prefix}ob_services");

// 3. Dynamic Date Logic
// Get month/year from URL or default to current
$month = isset($_GET['ob_m']) ? intval($_GET['ob_m']) : intval(date('m'));
$year  = isset($_GET['ob_y']) ? intval($_GET['ob_y']) : intval(date('Y'));

$timestamp = mktime(0, 0, 0, $month, 1, $year);
$month_name = date('F Y', $timestamp);
$days_in_month = cal_days_in_month(CAL_GREGORIAN, $month, $year);
$first_day_of_month = date('N', $timestamp); // 1 (Mon) to 7 (Sun)

// Navigation Links
$prev_m = ($month == 1) ? 12 : $month - 1;
$prev_y = ($month == 1) ? $year - 1 : $year;
$next_m = ($month == 12) ? 1 : $month + 1;
$next_y = ($month == 12) ? $year + 1 : $year;
?>

<div class="luxury-booking-container" id="ob-booking-ui">
    
    <div class="booking-calendar-header">
        <div class="calendar-nav-row">
            <h2 class="serif-font"><?php echo $month_name; ?></h2>
            <div class="calendar-arrows">
                <a href="?ob_m=<?php echo $prev_m; ?>&ob_y=<?php echo $prev_y; ?>" class="arrow">‹</a>
                <a href="?ob_m=<?php echo $next_m; ?>&ob_y=<?php echo $next_y; ?>" class="arrow">›</a>
            </div>
        </div>
        
        <div class="calendar-day-labels">
            <span>MON</span><span>TUE</span><span>WED</span><span>THU</span><span>FRI</span><span>SAT</span><span>SUN</span>
        </div>
    </div>

    <div class="calendar-grid">
        <?php
        // Padding for empty start days
        for ($i = 1; $i < $first_day_of_month; $i++) {
            echo '<div class="calendar-date empty"></div>';
        }

        // Days Loop
        for ($day = 1; $day <= $days_in_month; $day++) {
            $current_iter_date = sprintf('%04d-%02d-%02d', $year, $month, $day);
            $is_today = ($current_iter_date == date('Y-m-d')) ? 'active' : '';
            
            echo '<div class="calendar-date ' . $is_today . '" data-date="' . $current_iter_date . '" onclick="selectDate(this)">' . $day . '</div>';
        }
        ?>
    </div>

    <div class="booking-slots-wrapper">
        <div class="slots-overlay-container" id="slots-display">
            <?php if (!empty($active_slots)) : ?>
                <?php foreach ($active_slots as $slot) : ?>
                    <div class="booking-slot-item gold-accent-bg" data-slot="<?php echo esc_attr($slot); ?>" onclick="highlightSlot(this)">
                        <div class="slot-time-info">
                            <span><?php echo esc_html($slot); ?></span>
                        </div>
                        <div class="slot-availability">2 spaces available</div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <div class="booking-footer-form">
        <select class="obsidian-select" id="service-selection">
            <option value="" disabled selected>Select Session Type</option>
            <?php foreach ($services as $service) : ?>
                <option value="<?php echo $service->id; ?>"><?php echo esc_html($service->service_name); ?></option>
            <?php endforeach; ?>
        </select>
        
        <input type="email" id="user-email" class="obsidian-input" placeholder="Professional Email Address">
        <button type="button" class="btn-confirm-inquiry" id="submit-booking">Confirm & Sync Calendar</button>
        
        <p class="notification-status">
            Timezone: <?php echo esc_html($timezone); ?> | SMS not included at this stage.
        </p>
    </div>
</div>

<script>
function selectDate(el) {
    document.querySelectorAll('.calendar-date').forEach(d => d.classList.remove('active'));
    el.classList.add('active');
    // You can add an AJAX call here to fetch specific slots for this date
}

function highlightSlot(el) {
    document.querySelectorAll('.booking-slot-item').forEach(s => s.style.border = 'none');
    el.style.border = '2px solid white';
}
</script>