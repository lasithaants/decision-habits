<?php
/**
 * Para About Page Editor - Clean Version 3.0
 */

class Para_About_Module {

    public function __construct() {
        add_action('add_meta_boxes', [$this, 'reg_about_metabox']);
        add_action('save_post', [$this, 'save_about_fields']);
        add_action('admin_footer', [$this, 'about_scripts']);
    }

    public function reg_about_metabox() {
        add_meta_box('para_abt_box', 'About Page Content', [$this, 'display_abt_editor'], 'page', 'normal', 'high');
    }

    public function display_abt_editor($post) {
        // Security check
        wp_nonce_field('abt_save_nonce', 'abt_nonce_field');

        // Layout UI
        echo '<div class="abt-editor-wrapper" style="display:flex; background:#fff; border:1px solid #ccd0d4; min-height:400px;">';
            
            // Sidebar Navigation
            echo '<ul class="abt-tabs-nav" style="width:200px; background:#f0f0f0; margin:0; padding:0; list-style:none; border-right:1px solid #ccc;">';
                echo '<li><a href="#abt-intro" class="abt-tab-link active">1. Introduction</a></li>';
                echo '<li><a href="#abt-values" class="abt-tab-link">2. About Para</a></li>';
                echo '<li><a href="#abt-method" class="abt-tab-link">3. Experience</a></li>';
                echo '<li><a href="#abt-video" class="abt-tab-link">3. Vidoe </a></li>';
            echo '</ul>';

            // Content Panels
            echo '<div class="abt-panels-holder" style="flex:1; padding:20px;">';

                // Tab 1: Intro
                echo '<div id="abt-intro" class="abt-section-panel">';
                    $this->create_input($post->ID, 'abt_heading', 'Main Title');
                    $this->create_editor($post->ID, 'abt_content', 'Biography / Mission Text');
                echo '</div>';

                // Tab 2: About Para
                echo '<div id="abt-values" class="abt-section-panel" style="display:none;">';
                                        
                    echo '<div class="abt-section-header-admin" style="margin-bottom:30px; padding:20px; background:#f8f9fa; border-left:4px solid #0073aa;">';
                            echo '<h3 style="margin-top:0;">Section Heading & Intro</h3>';
                            
                            // 1. Heading
                            $sec_heading = get_post_meta($post->ID, '_abt_para_heading', true);
                            echo '<p><label><strong>Main Section Heading</strong></label><br>';
                            echo '<input type="text" name="abt_para_heading" value="'.esc_attr($sec_heading).'" style="width:100%; padding:10px;"></p>';
                            
                            // 2. Description (The Rich Editor)
                            $sec_desc = get_post_meta($post->ID, '_abt_para_description', true);
                            echo '<p><label><strong>Section Description / Paragraphs</strong></label></p>';
                            
                            // We use a clean ID 'abtparadesc' here
                            wp_editor($sec_desc, 'abtparadesc', array(
                                'textarea_name' => 'abt_para_description', // This is what PHP looks for in $_POST
                                'textarea_rows' => 8,
                                'media_buttons' => false,
                                'tinymce'       => true,
                                'quicktags'     => true
                            ));
                        echo '</div>';

                echo '</div>';

                // Tab 3: Repeating Columns Section
                echo '<div id="abt-method" class="abt-section-panel" style="display:none;">';
                    echo '<h4>Three-Column Features / Services</h4>';
                    echo '<div id="sec3-repeater-container">';
                        $columns = get_post_meta($post->ID, '_abt_sec3_columns', true);
                        
                        if (is_array($columns)) {
                            foreach ($columns as $idx => $col) {
                                echo '<div class="sec3-column-row" style="background:#f9f9f9; padding:20px; border:1px solid #ccc; margin-bottom:20px; position:relative;">';
                                    echo '<strong>Column #' . ($idx + 1) . '</strong>';
                                    
                                    echo '<p><input type="text" name="abt_sec3_columns['.$idx.'][sub]" value="'.esc_attr($col['sub'] ?? '').'" placeholder="Subheading" style="width:100%;"></p>';
                                    echo '<p><input type="text" name="abt_sec3_columns['.$idx.'][title]" value="'.esc_attr($col['title'] ?? '').'" placeholder="Main Heading" style="width:100%; font-weight:bold;"></p>';
                                    
                                    echo '<p><textarea name="abt_sec3_columns['.$idx.'][desc]" placeholder="Main Description" style="width:100%; height:80px;">'.esc_textarea($col['desc'] ?? '').'</textarea></p>';
                                    echo '<p><input type="text" name="abt_sec3_columns['.$idx.'][short]" value="'.esc_attr($col['short'] ?? '').'" placeholder="Short Footer Text" style="width:100%; font-style:italic;"></p>';
                                    
                                    echo '<button type="button" class="button abt-remove-row" style="color:red;">Remove Column</button>';
                                echo '</div>';
                            }
                        }
                    echo '</div>';
                    echo '<button type="button" id="add-sec3-col" class="button button-primary">+ Add New Column</button>';

                    // JS Template for the Column
                    echo '<script type="text/html" id="sec3-tpl">
                        <div class="sec3-column-row" style="background:#f9f9f9; padding:20px; border:1px solid #ccc; margin-bottom:20px;">
                            <p><input type="text" name="abt_sec3_columns[INDEX][sub]" placeholder="Subheading" style="width:100%;"></p>
                            <p><input type="text" name="abt_sec3_columns[INDEX][title]" placeholder="Main Heading" style="width:100%; font-weight:bold;"></p>
                            <p><textarea name="abt_sec3_columns[INDEX][desc]" placeholder="Main Description" style="width:100%; height:80px;"></textarea></p>
                            <p><input type="text" name="abt_sec3_columns[INDEX][short]" placeholder="Short Footer Text" style="width:100%; font-style:italic;"></p>
                            <button type="button" class="button abt-remove-row" style="color:red;">Remove Column</button>
                        </div>
                    </script>';
                echo '</div>';
                // Tab 4: Video (Thumbnail & Link Only)
                echo '<div id="abt-video" class="abt-section-panel" style="display:none;">';
                    echo '<div class="abt-admin-card" style="padding:20px; background:#fff; border:1px solid #ddd; border-left:4px solid #ff0000;">';
                        
                        // 1. THUMBNAIL IMAGE
                        $thumb_id = get_post_meta($post->ID, '_abt_video_thumb_id', true);
                        $thumb_url = $thumb_id ? wp_get_attachment_image_url($thumb_id, 'medium') : '';
                        
                        echo '<p><label><strong>Video Thumbnail Image</strong></label></p>';
                        echo '<div id="video-thumb-preview" style="width:250px; height:140px; background:#f0f0f0; border:1px dashed #ccc; margin-bottom:10px; overflow:hidden; display:flex; align-items:center; justify-content:center;">';
                            if ($thumb_url) {
                                echo '<img src="'.esc_url($thumb_url).'" style="width:100%; height:100%; object-fit:cover;">';
                            } else {
                                echo '<span style="color:#999;">No image selected</span>';
                            }
                        echo '</div>';
                        echo '<input type="hidden" name="abt_video_thumb_id" id="abt_video_thumb_id" value="'.esc_attr($thumb_id).'">';
                        echo '<button type="button" class="button vid-thumb-upload">Select Thumbnail</button> ';
                        echo '<button type="button" class="button vid-thumb-remove" style="color:red;">Remove</button>';

                        echo '<hr style="margin:20px 0;">';

                        // 2. VIDEO LINK
                        $video_url = get_post_meta($post->ID, '_abt_video_url', true);
                        echo '<p><label><strong>Video Link (YouTube / Vimeo)</strong></label><br>';
                        echo '<input type="url" name="abt_video_url" value="'.esc_url($video_url).'" placeholder="https://www.youtube.com/watch?v=..." style="width:100%; padding:10px;"></p>';

                    echo '</div>';
                echo '</div>';

            echo '</div>'; // End panels-holder
        echo '</div>'; // End editor-wrapper

        // JS Templates for repeaters
        echo '<script type="text/html" id="val-tpl"><div class="value-item-row" style="background:#f9f9f9; padding:10px; border:1px solid #ddd; margin-bottom:10px;"><input type="text" name="abt_values_list[INDEX][title]" placeholder="Value Title" style="width:100%; margin-bottom:5px;"><textarea name="abt_values_list[INDEX][desc]" placeholder="Description" style="width:100%;"></textarea><button type="button" class="button abt-remove-row" style="color:red; margin-top:5px;">Remove</button></div></script>';
        echo '<script type="text/html" id="team-tpl"><div class="team-item-row" style="background:#f1f1f1; padding:10px; border:1px solid #ddd; margin-bottom:10px; display:flex; gap:10px;"><div style="width:80px; text-align:center;"><div class="img-preview" style="width:80px; height:80px; background:#fff; border:1px dashed #ccc; margin-bottom:5px;"></div><input type="hidden" name="abt_team_list[INDEX][img_id]" class="mem-img-id"><button type="button" class="button mem-upload" style="font-size:10px;">Select</button></div><div style="flex:1;"><input type="text" name="abt_team_list[INDEX][name]" placeholder="Name" style="width:100%; margin-bottom:5px;"><input type="text" name="abt_team_list[INDEX][role]" placeholder="Role" style="width:100%;"><button type="button" class="button abt-remove-row" style="color:red; margin-top:5px;">Remove Member</button></div></div></script>';
    }

    private function create_input($post_id, $key, $label) {
        $val = get_post_meta($post_id, '_' . $key, true);
        echo "<p><label><strong>$label</strong></label><br><input type='text' name='$key' value='".esc_attr($val)."' style='width:100%;'></p>";
    }

    private function create_editor($post_id, $key, $label) {
        $val = get_post_meta($post_id, '_' . $key, true);
        echo "<p><label><strong>$label</strong></label></p>";
        wp_editor($val, 'edit' . $key, ['textarea_name' => $key, 'textarea_rows' => 6]);
    }

public function save_about_fields($post_id) {
    // 1. Security & Permissions
    if (!isset($_POST['abt_nonce_field']) || !wp_verify_nonce($_POST['abt_nonce_field'], 'abt_save_nonce')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;

    // 2. Save Section 3 Repeater (The 3-Side Columns)
    if (isset($_POST['abt_sec3_columns']) && is_array($_POST['abt_sec3_columns'])) {
        $sanitized_columns = [];
        
        foreach ($_POST['abt_sec3_columns'] as $col) {
            // Only save if at least the title or desc is filled
            if (!empty($col['title']) || !empty($col['desc'])) {
                $sanitized_columns[] = [
                    'sub'   => sanitize_text_field($col['sub']),
                    'title' => sanitize_text_field($col['title']),
                    'desc'  => sanitize_textarea_field($col['desc']),
                    'short' => sanitize_text_field($col['short']),
                ];
            }
        }
        update_post_meta($post_id, '_abt_sec3_columns', $sanitized_columns);
    } else {
        // If all items were removed, delete the meta
        delete_post_meta($post_id, '_abt_sec3_columns');
    }

    // 3. Save your other existing fields (Section 1 and 2)
    if (isset($_POST['abt_para_heading'])) {
        update_post_meta($post_id, '_abt_para_heading', sanitize_text_field($_POST['abt_para_heading']));
    }
    
    if (isset($_POST['abt_para_description'])) {
        update_post_meta($post_id, '_abt_para_description', wp_kses_post($_POST['abt_para_description']));
    }
    // Save Video Data
        if (isset($_POST['abt_video_thumb_id'])) {
            update_post_meta($post_id, '_abt_video_thumb_id', sanitize_text_field($_POST['abt_video_thumb_id']));
        }
        if (isset($_POST['abt_video_url'])) {
            update_post_meta($post_id, '_abt_video_url', esc_url_raw($_POST['abt_video_url']));
        }
}
public function about_scripts() {
        ?>
        <style>
            .abt-tab-link { display:block; padding:15px; text-decoration:none; color:#333; border-bottom:1px solid #ddd; font-weight:600; }
            .abt-tab-link.active { background:#fff; color:#0073aa; border-left:4px solid #0073aa; }
            .abt-section-panel { background: #fff; border: 1px solid #ddd; padding: 20px; }
        </style>
        
        <script>
            jQuery(document).ready(function($) {
                // 1. Tab Switching Logic
                $(document).on('click', '.abt-tab-link', function(e) {
                    e.preventDefault();
                    $('.abt-tab-link').removeClass('active');
                    $(this).addClass('active');
                    $('.abt-section-panel').hide();
                    $($(this).attr('href')).show();
                });

                // 2. Repeater Logic: Organizational Values
                $('#abt-add-value').click(function(e) {
                    e.preventDefault();
                    var i = $('#values-list-holder .value-item-row').length;
                    $('#values-list-holder').append($('#val-tpl').html().replace(/INDEX/g, i));
                });

                // 3. Repeater Logic: Section 3 (3-Side Columns)
                $('#add-sec3-col').click(function(e) {
                    e.preventDefault();
                    var index = $('#sec3-repeater-container .sec3-column-row').length;
                    var html = $('#sec3-tpl').html().replace(/INDEX/g, index);
                    $('#sec3-repeater-container').append(html);
                });

                // 4. Repeater Logic: Team Members
                $('#abt-add-team').click(function(e) {
                    e.preventDefault();
                    var i = $('#team-list-holder .team-item-row').length;
                    $('#team-list-holder').append($('#team-tpl').html().replace(/INDEX/g, i));
                });

                // 5. General Remove Row Logic
                $(document).on('click', '.abt-remove-row', function() { 
                    $(this).closest('div').parent().remove(); 
                });

                // 6. Media Upload for Team Members
                $(document).on('click', '.mem-upload', function(e) {
                    e.preventDefault();
                    var b = $(this);
                    wp.media({ multiple: false }).on('select', function() {
                        var a = this.get('selection').first().toJSON();
                        b.siblings('.mem-img-id').val(a.id);
                        b.parent().find('.img-preview').html('<img src="'+a.url+'" style="width:100%;height:100%;object-fit:cover;">');
                    }).open();
                });

                // 7. Video Thumbnail Media Uploader
                $(document).on('click', '.vid-thumb-upload', function(e) {
                    e.preventDefault();
                    var frame = wp.media({
                        title: 'Select Video Thumbnail',
                        button: { text: 'Use this image' },
                        multiple: false
                    });

                    frame.on('select', function() {
                        var attachment = frame.state().get('selection').first().toJSON();
                        $('#abt_video_thumb_id').val(attachment.id);
                        $('#video-thumb-preview').html('<img src="'+attachment.url+'" style="width:100%; height:100%; object-fit:cover;">');
                    });
                    frame.open();
                });

                // 8. Video Thumbnail Remove
                $(document).on('click', '.vid-thumb-remove', function(e) {
                    e.preventDefault();
                    $('#abt_video_thumb_id').val('');
                    $('#video-thumb-preview').html('<span style="color:#999;">No image selected</span>');
                });
                
                // Ensure Rich Text Editor content is saved on 'Update'
                $(document).on('click', '#publish, #save-post', function() {
                    if(typeof tinyMCE !== 'undefined') {
                        tinyMCE.triggerSave();
                    }
                });
            });
        </script>
        <?php
    }
}
new Para_About_Module();