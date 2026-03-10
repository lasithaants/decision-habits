<?php
class Para_Coach_Page_Editor {

    public function __construct() {
        add_action('add_meta_boxes', [$this, 'add_coaching_meta_box']);
        add_action('save_post', [$this, 'save_coaching_data']);
    }

    public function add_coaching_meta_box() {
        add_meta_box(
            'para_coaching_meta', 
            'Coaching Page Content Editor', 
            [$this, 'render_coaching_tabs'], 
            'page', 
            'normal', 
            'high'
        );
    }

    private function rich_editor($post_id, $id, $label) {
        $val = get_post_meta($post_id, '_para_' . $id, true);
        echo "<p><label><strong>$label</strong></label></p>";
        wp_editor($val, 'para_' . $id, [
            'textarea_name' => 'para_' . $id,
            'textarea_rows' => 10,
            'media_buttons' => false,
            'tinymce' => ['wpautop' => true]
        ]);
    }

    public function render_coaching_tabs($post) {
        wp_nonce_field('para_save_coaching', 'para_coaching_nonce');

        echo '<div id="para-coaching-editor-wrapper" style="display:flex; border:1px solid #ccd0d4; background:#fff;">';
            
            // Tab Navigation
            echo '<ul class="para-tab-nav" style="width:200px; background:#f0f0f0; margin:0; border-right:1px solid #ccc; padding:0; list-style:none;">';
                echo "<li><a href='#coach-who' style='display:block; padding:15px 12px; text-decoration:none; border-bottom:1px solid #ddd; color:#222; font-weight:600;'>1. Target Audience</a></li>";
                echo "<li><a href='#coach-gain' style='display:block; padding:15px 12px; text-decoration:none; border-bottom:1px solid #ddd; color:#222; font-weight:600;'>2. Gains & Benefits</a></li>";
                echo "<li><a href='#coach-steps' style='display:block; padding:15px 12px; text-decoration:none; border-bottom:1px solid #ddd; color:#222; font-weight:600;'>3. Coaching Process</a></li>";
                echo "<li><a href='#coach-faq' style='display:block; padding:15px 12px; text-decoration:none; border-bottom:1px solid #ddd; color:#222; font-weight:600;'>4. FAQ Section</a></li>";
            echo '</ul>';

            // Content Panels
            echo '<div class="para-tab-content" style="flex:1; padding:20px;">';
                
                echo "<div id='coach-who' class='para-panel'>";
                    $this->rich_editor($post->ID, 'coach_who_for', 'Who This Coaching Is For (Bullet Points)');
                echo "</div>";

                echo "<div id='coach-gain' class='para-panel' style='display:none;'>";
                    $this->rich_editor($post->ID, 'coach_gains', 'Key Benefits & Outcomes');
                echo "</div>";

                echo "<div id='coach-steps' class='para-panel' style='display:none;'>";
                    $this->rich_editor($post->ID, 'coach_process', 'Step-by-Step Process');
                echo "</div>";

                echo "<div id='coach-faq' class='para-panel' style='display:none;'>";
                    $this->rich_editor($post->ID, 'coach_faq', 'Frequently Asked Questions');
                echo "</div>";

            echo '</div>';
        echo '</div>';
    }

    public function save_coaching_data($post_id) {
        if (!isset($_POST['para_coaching_nonce']) || !wp_verify_nonce($_POST['para_coaching_nonce'], 'para_save_coaching')) return;
        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;

        $fields = ['coach_who_for', 'coach_gains', 'coach_process', 'coach_faq'];
        foreach ($fields as $field) {
            if (isset($_POST['para_' . $field])) {
                update_post_meta($post_id, '_para_' . $field, wp_kses_post($_POST['para_' . $field]));
            }
        }
    }
}
new Para_Coach_Page_Editor();