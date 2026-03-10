<?php
/**
 * Advanced Home Page Editor with Specific Inputs
 * Targets: page-home.php
 */

class Para_Home_Editor {
    private $tabs = [
        'hero'       => '1. Hero',
       'coach'      => '2. Coach Profile', 
        'belief'     => '3. Core Belief',
        'model'      => '4. Coaching Model',
        'impact'     => '5. Org Impact',
        'industries' => '6. Industries & Engagement', // Added this
        'video'      => '6. Video'
    ];

    public function __construct() {
        add_action('add_meta_boxes', [$this, 'add_meta_box']);
        add_action('save_post', [$this, 'save_data']);
        add_action('admin_footer', [$this, 'admin_js']);
        add_action('admin_head', [$this, 'admin_styles']);
    }

    private function rich_editor($post_id, $id, $label) {
        $val = get_post_meta($post_id, '_para_' . $id, true);
        echo "<p><label><strong>$label</strong></label></p>";
        wp_editor($val, 'para_' . $id, [
            'textarea_name' => 'para_' . $id,
            'textarea_rows' => 10,
            'media_buttons' => true,
            'tinymce' => [ 'wpautop' => true ]
        ]);
    }

    public function add_meta_box() {
        add_meta_box('para_home_meta', 'Home Page Section Editor', [$this, 'render_tabs'], 'page', 'normal', 'high');
    }

    public function render_tabs($post) {
        $current_template = get_post_meta($post->ID, '_wp_page_template', true);
        $is_home = ($current_template === 'page-home.php'); 
        $style = $is_home ? 'display:flex;' : 'display:none;';

        wp_nonce_field('para_save_home', 'para_home_nonce');

        echo '<div id="para-home-editor-wrapper" style="' . $style . ' border:1px solid #ccd0d4; background:#fff;">';
            // Tab Sidebar
            echo '<ul class="para-tab-nav" style="width:200px; background:#f0f0f0; margin:0; border-right:1px solid #ccc; padding:0; list-style:none;">';
            foreach ($this->tabs as $id => $label) {
                echo "<li><a href='#tab-$id' style='display:block; padding:15px 12px; text-decoration:none; border-bottom:1px solid #ddd; color:#222; font-weight:600;'>$label</a></li>";
            }
            echo '</ul>';

            echo '<div class="para-tab-content" style="flex:1; padding:20px;">';

                // 1. HERO
                $this->row_start('hero');
                $this->input_field($post->ID, 'hero_title', 'Hero Title');
                $this->input_field($post->ID, 'hero_subtitle', 'Hero Subtitle');
                
                $this->row_end();

                // 2. COACH PROFILE
                $this->row_start('coach');
                    $this->rich_editor($post->ID, 'coach_description', 'Main Description');
                    echo '<hr>';
                    $this->area_field($post->ID, 'coach_quote', 'Quote Text');
                    echo '<hr><h4>Coach Highlights</h4>';
                    echo '<div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 10px;">';
                    for ($i = 1; $i <= 3; $i++) {
                        $img_id = get_post_meta($post->ID, "_para_coach_highlight_img_$i", true);
                        $img_url = wp_get_attachment_image_url($img_id, 'thumbnail');
                        echo '<div style="background:#f9f9f9; padding:10px; border:1px solid #ddd; text-align:center;">';
                            echo '<div class="para-img-preview" id="preview_'.$i.'" style="margin: 10px auto; width: 60px; height: 60px; border: 1px dashed #ccc; display: flex; align-items: center; justify-content: center; background: #fff;">';
                            echo $img_url ? '<img src="'.$img_url.'" style="width:50px; height:50px; object-fit:contain;">' : '<small>50x50</small>';
                            echo '</div>';
                            echo '<input type="hidden" name="para_coach_highlight_img_'.$i.'" id="img_input_'.$i.'" value="'.$img_id.'">';
                            echo '<button type="button" class="button para-upload-btn" data-id="'.$i.'">Select</button>';
                            $this->area_field($post->ID, "coach_highlight_text_$i", "Text Content");
                        echo '</div>';
                    }
                    echo '</div>';
                $this->row_end();

                // 3. CORE BELIEF
                $this->row_start('belief');
                    $this->area_field($post->ID, 'belief_desc', 'Description');
                    echo '<div id="belief-repeater-container">';
                        $belief_list = get_post_meta($post->ID, '_para_belief_list_items', true);
                        if (!empty($belief_list)) {
                            foreach ($belief_list as $value) {
                                echo '<div class="belief-item-row" style="display:flex; gap:10px; margin-bottom:10px;"><input type="text" name="para_belief_list_items[]" value="'.esc_attr($value).'" style="flex:1;"><button type="button" class="button remove-belief-row" style="color:red;">&times;</button></div>';
                            }
                        }
                    echo '</div>';
                    echo '<button type="button" id="add-belief-row" class="button button-primary">+ Add Belief Item</button>';
                    echo '<div id="belief-row-template" style="display:none;"><div class="belief-item-row" style="display:flex; gap:10px; margin-bottom:10px;"><input type="text" name="para_belief_list_items[]" value="" style="flex:1;"><button type="button" class="button remove-belief-row" style="color:red;">&times;</button></div></div>';
                $this->row_end();

                // 4. COACHING MODEL (Fixed Add-Item)
                $this->row_start('model');
                    $this->input_field($post->ID, 'model_heading', 'Section Main Heading');
                    echo '<div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px; margin-top:20px;">';
                        for ($i = 1; $i <= 4; $i++) {
                            echo '<div style="background:#f1f1f1; padding:15px; border:1px solid #ccc; border-radius:4px;">';
                                echo "<h4>Model $i</h4>";
                                $this->input_field($post->ID, "model_col_h_$i", "Heading");
                                echo "<div id='model-repeater-$i' class='model-repeater-container'>";
                                    $items = get_post_meta($post->ID, "_para_model_col_list_$i", true);
                                    if (is_array($items)) {
                                        foreach ($items as $val) {
                                            echo '<div class="model-item-row" style="display:flex; gap:5px; margin-bottom:5px;"><input type="text" name="para_model_col_list_'.$i.'[]" value="'.esc_attr($val).'" style="flex:1; font-size:12px;"><button type="button" class="button remove-model-row" style="color:red;">&times;</button></div>';
                                        }
                                    }
                                echo '</div>';
                                echo '<button type="button" class="button add-model-row" data-col="'.$i.'" style="width:100%; margin-top:10px;">+ Add Item</button>';
                            echo '</div>';
                        }
                    echo '</div>';
                    echo '<div id="model-row-template" style="display:none;"><div class="model-item-row" style="display:flex; gap:5px; margin-bottom:5px;"><input type="text" name="para_model_col_list_COL_ID[]" value="" style="flex:1; font-size:12px;"><button type="button" class="button remove-model-row" style="color:red;">&times;</button></div></div>';
                $this->row_end();

                // 5. ORGANISATIONAL IMPACT
                $this->row_start('impact');
                    echo '<div style="display:flex; gap:20px;">';
                        for ($i = 1; $i <= 2; $i++) {
                            echo '<div style="flex:1; background:#f9f9f9; padding:15px; border:1px solid #ddd; border-radius:4px;">';
                                echo "<h4 style='color:#0073aa;'>Column $i</h4>";
                                $this->input_field($post->ID, "imp_h$i", "Heading");
                                $this->input_field($post->ID, "imp_sh$i", "Sub-heading");

                                // Dynamic List Repeater for Impact
                                echo "<label><strong>Impact Points</strong></label>";
                                echo "<div id='impact-repeater-$i' class='impact-repeater-container' style='margin-top:10px;'>";
                                    $items = get_post_meta($post->ID, "_para_imp_list_$i", true);
                                    if (!empty($items) && is_array($items)) {
                                        foreach ($items as $val) {
                                            echo '<div class="impact-item-row" style="display:flex; gap:5px; margin-bottom:5px;">';
                                            echo '<input type="text" name="para_imp_list_'.$i.'[]" value="'.esc_attr($val).'" style="flex:1; font-size:12px;">';
                                            echo '<button type="button" class="button remove-impact-row" style="color:red; padding:0 5px;">&times;</button>';
                                            echo '</div>';
                                        }
                                    }
                                echo '</div>';
                                echo '<button type="button" class="button add-impact-row" data-col="'.$i.'" style="margin-top:5px; width:100%; border-style:dashed;">+ Add Impact Point</button>';
                            echo '</div>';
                        }
                    echo '</div>';

                    // Hidden template for Impact JS
                    echo '<div id="impact-row-template" style="display:none;">';
                        echo '<div class="impact-item-row" style="display:flex; gap:5px; margin-bottom:5px;">';
                        echo '<input type="text" name="para_imp_list_COL_ID[]" value="" style="flex:1; font-size:12px;" placeholder="Impact text...">';
                        echo '<button type="button" class="button remove-impact-row" style="color:red; padding:0 5px;">&times;</button>';
                        echo '</div>';
                    echo '</div>';
                $this->row_end();

                // 6. INDUSTRIES & ENGAGEMENT
                $this->row_start('industries');
                    echo '<div style="display:flex; gap:30px;">';
                        
                        // Left Side: Industry Ticker
                        echo '<div style="flex:1; background:#f9f9f9; padding:15px; border:1px solid #ddd;">';
                            echo '<h4>Industry Ticker Items</h4>';
                            echo '<div id="industry-ticker-container">';
                                $industries = get_post_meta($post->ID, '_para_industry_ticker', true);
                                if (is_array($industries)) {
                                    foreach ($industries as $val) {
                                        echo '<div class="industry-row" style="display:flex; gap:5px; margin-bottom:5px;">';
                                        echo '<input type="text" name="para_industry_ticker[]" value="'.esc_attr($val).'" style="flex:1;">';
                                        echo '<button type="button" class="button remove-industry" style="color:red;">&times;</button>';
                                        echo '</div>';
                                    }
                                }
                            echo '</div>';
                            echo '<button type="button" id="add-industry" class="button" style="width:100%; margin-top:10px;">+ Add Industry</button>';
                        echo '</div>';

                        // Right Side: Engagement Steps
                        echo '<div style="flex:2; background:#fff; padding:15px; border:1px solid #ddd;">';
                            echo '<h4>Engagement Steps (Right Side)</h4>';
                            echo '<div id="engagement-steps-container">';
                                $steps = get_post_meta($post->ID, '_para_engagement_steps', true); // Array of arrays
                                if (is_array($steps)) {
                                    foreach ($steps as $index => $step) {
                                        echo '<div class="step-row" style="background:#f1f1f1; padding:10px; margin-bottom:10px; border:1px solid #ccc;">';
                                            echo '<input type="text" name="para_engagement_steps['.$index.'][title]" value="'.esc_attr($step['title']).'" placeholder="Heading (e.g. Executive Coaching)" style="width:100%; margin-bottom:5px; font-weight:bold;">';
                                            echo '<textarea name="para_engagement_steps['.$index.'][desc]" placeholder="Description" style="width:100%; height:60px;">'.esc_textarea($step['desc']).'</textarea>';
                                            echo '<button type="button" class="button remove-step" style="color:red; margin-top:5px;">Remove Step</button>';
                                        echo '</div>';
                                    }
                                }
                            echo '</div>';
                            echo '<button type="button" id="add-step" class="button button-primary">+ Add Engagement Step</button>';
                        echo '</div>';
                    echo '</div>';

                    // Templates for JS
                    echo '<div id="industry-template" style="display:none;"><div class="industry-row" style="display:flex; gap:5px; margin-bottom:5px;"><input type="text" name="para_industry_ticker[]" value="" style="flex:1;"><button type="button" class="button remove-industry" style="color:red;">&times;</button></div></div>';
                    
                    echo '<div id="step-template" style="display:none;">';
                        echo '<div class="step-row" style="background:#f1f1f1; padding:10px; margin-bottom:10px; border:1px solid #ccc;">';
                            echo '<input type="text" name="para_engagement_steps[INDEX][title]" placeholder="Heading" style="width:100%; margin-bottom:5px; font-weight:bold;">';
                            echo '<textarea name="para_engagement_steps[INDEX][desc]" placeholder="Description" style="width:100%; height:60px;"></textarea>';
                            echo '<button type="button" class="button remove-step" style="color:red; margin-top:5px;">Remove Step</button>';
                        echo '</div>';
                    echo '</div>';
                $this->row_end();
               
            echo '</div>';
        echo '</div>';
    }

    private function row_start($id) { echo "<div id='tab-$id' class='para-panel' style='display:none;'>"; }
    private function row_end() { echo "</div>"; }
    private function input_field($post_id, $id, $label) {
        $val = get_post_meta($post_id, '_para_' . $id, true);
        echo "<p><label><strong>$label</strong></label><br><input type='text' name='para_$id' value='".esc_attr($val)."' style='width:100%;'></p>";
    }
    private function area_field($post_id, $id, $label) {
        $val = get_post_meta($post_id, '_para_' . $id, true);
        echo "<p><label><strong>$label</strong></label><br><textarea name='para_$id' style='width:100%; height:80px;'>".esc_textarea($val)."</textarea></p>";
    }

    public function admin_styles() {
        echo '<style>.para-tab-nav li a:focus { box-shadow: none; } .para-panel h4 { border-bottom: 1px solid #eee; padding-bottom: 5px; }</style>';
    }

    public function save_data($post_id) {
        if (!isset($_POST['para_home_nonce']) || !wp_verify_nonce($_POST['para_home_nonce'], 'para_save_home')) return;
        
        // Save Arrays (Belief & Model)
        $array_keys = ['para_belief_list_items', 
        'para_model_col_list_1', 
        'para_model_col_list_2', 
        'para_model_col_list_3',
         'para_model_col_list_4',
         'para_imp_list_1', 
         'para_imp_list_2',
         'para_industry_ticker',
         'para_engagement_steps'];

        foreach($array_keys as $key) {
            if (isset($_POST[$key])) {
                update_post_meta($post_id, '_' . $key, array_filter(array_map('sanitize_text_field', $_POST[$key])));
            }
        }

// Save Repeaters (Arrays)
foreach($array_keys as $key) {
    if (isset($_POST[$key]) && is_array($_POST[$key])) {
        
        if ($key === 'para_engagement_steps') {
            // 1. Remove any steps that have neither a title nor a description
            $filtered_steps = array_filter($_POST[$key], function($step) {
                return !empty($step['title']) || !empty($step['desc']);
            });

            // 2. CRITICAL: Reset the keys so the array starts at 0
            $final_steps = array_values($filtered_steps);
            
            update_post_meta($post_id, '_' . $key, $final_steps); 
        } else {
            // For flat arrays (industries, model lists, etc.)
            $filtered_list = array_filter(array_map('sanitize_text_field', $_POST[$key]));
            
            // Reset keys to ensure index 0 exists
            update_post_meta($post_id, '_' . $key, array_values($filtered_list));
        }
    } else {
        delete_post_meta($post_id, '_' . $key);
    }
}
    }

    public function admin_js() {
    ?>
    <script>
        jQuery(document).ready(function($) {
            
            /**
             * 1. Smart Template Toggle
             * This ensures that only the relevant editor is visible
             */
                function checkTemplate() {
                    var template = $('#page_template').val();

                    // 1. Hide the entire Meta Boxes by their WordPress IDs
                    $('#para_home_meta, #para_abt_box').hide();
                    
                    // 2. Hide the "No Template" notice by default
                    $('#para-no-template-notice').show();

                    // 3. Logic to show the correct box based on template selection
                    if (template === 'page-home.php') {
                        $('#para_home_meta').show();
                        // Ensure the internal wrapper is set to flex for your tab layout
                        $('#para-home-editor-wrapper').css('display', 'flex'); 
                        $('#para-no-template-notice').hide();
                    } 
                    else if (template === 'page-about.php') {
                        $('#para_abt_box').show();
                        $('#para-no-template-notice').hide();
                    }
                    // Add similar logic for page-coaching.php if it has its own meta box ID
                }

                // Trigger on change and on initial page load
                $(document).on('change', '#page_template', checkTemplate);
                checkTemplate();// Run on page load

            /**
             * 2. Refined Tab Switching
             * We use 'closest' to ensure clicking a tab in 'About' 
             * doesn't affect panels in 'Home'
             */
            $(document).on('click', '.para-tab-nav a, .abt-tab-link', function(e) {
                e.preventDefault();
                var $wrapper = $(this).closest('.postbox'); // Scopes to the current meta box
                
                $wrapper.find('.para-tab-nav a, .abt-tab-link').removeClass('active').css({'background': 'transparent', 'font-weight': 'normal'});
                $(this).addClass('active').css({'background': '#fff', 'font-weight': 'bold'});
                
                $wrapper.find('.para-panel, .abt-section-panel').hide();
                $($(this).attr('href')).show();
            });

            // Trigger first tab for both editors on load
            $('.para-tab-nav a:first-child, .abt-tab-link:first-child').click();

            /**
             * 3. Video Thumbnail Uploader (Integrated)
             */
            $(document).on('click', '.vid-thumb-upload', function(e) {
                e.preventDefault();
                var $btn = $(this);
                wp.media({ 
                    title: 'Select Video Thumbnail',
                    multiple: false 
                }).on('select', function() {
                    var attachment = this.get('selection').first().toJSON();
                    $('#abt_video_thumb_id').val(attachment.id);
                    $('#video-thumb-preview').html('<img src="'+attachment.url+'" style="width:100%; height:100%; object-fit:cover;">');
                }).open();
            });

            $(document).on('click', '.vid-thumb-remove', function(e) {
                e.preventDefault();
                $('#abt_video_thumb_id').val('');
                $('#video-thumb-preview').html('<span style="color:#999;">No image selected</span>');
            });

            /**
             * 4. Existing Repeater Logic (Beliefs, Coaching, Impact, etc.)
             */
            $('#add-belief-row').on('click', function(e) {
                e.preventDefault();
                $('#belief-repeater-container').append($('#belief-row-template').html());
            });

            $(document).on('click', '.add-model-row', function(e) {
                e.preventDefault();
                var colId = $(this).data('col');
                var html = $('#model-row-template').html().replace(/COL_ID/g, colId);
                $('#model-repeater-' + colId).append(html);
            });

            $(document).on('click', '.remove-belief-row, .remove-model-row, .abt-remove-row', function() {
                $(this).closest('div').parent().remove();
            });

            // ... rest of your image upload and industry ticker logic ...
        });
    </script>
    <?php
}
}
new Para_Home_Editor();