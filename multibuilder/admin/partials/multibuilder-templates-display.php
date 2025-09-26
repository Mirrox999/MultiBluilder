<?php
/**
 * FILE: admin/partials/multibuilder-templates-display.php
 * Templates management page display
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}
?>

<div class="wrap">
    <h1><?php _e('MultiBuilder Templates', 'multibuilder'); ?></h1>
    
    <div class="multibuilder-templates-page">
        
        <!-- Add New Template -->
        <div class="multibuilder-add-template">
            <h2><?php _e('Create New Template', 'multibuilder'); ?></h2>
            <p><?php _e('Create a new template or manage existing ones.', 'multibuilder'); ?></p>
            <a href="<?php echo admin_url('admin.php?page=multibuilder'); ?>" class="button button-primary">
                <?php _e('Create New Template', 'multibuilder'); ?>
            </a>
        </div>

        <!-- Templates List -->
        <div class="multibuilder-templates-list">
            <h2><?php _e('Your Templates', 'multibuilder'); ?></h2>
            
            <table class="widefat fixed striped">
                <thead>
                    <tr>
                        <th><?php _e('Name', 'multibuilder'); ?></th>
                        <th><?php _e('Type', 'multibuilder'); ?></th>
                        <th><?php _e('Created', 'multibuilder'); ?></th>
                        <th><?php _e('Modified', 'multibuilder'); ?></th>
                        <th><?php _e('Actions', 'multibuilder'); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $templates_manager = new MultiBuilder_Templates();
                    $templates = $templates_manager->get_templates();
                    
                    if (empty($templates)) {
                        echo '<tr><td colspan="5">' . __('No templates found. Create your first template!', 'multibuilder') . '</td></tr>';
                    } else {
                        foreach ($templates as $key => $template) {
                            echo '<tr>';
                            echo '<td><strong>' . esc_html($template['name']) . '</strong></td>';
                            echo '<td>' . esc_html(ucfirst($template['type'])) . '</td>';
                            echo '<td>' . esc_html($template['created']) . '</td>';
                            echo '<td>' . esc_html($template['modified']) . '</td>';
                            echo '<td>';
                            echo '<a href="' . admin_url('admin.php?page=multibuilder&template=' . urlencode($key)) . '" class="button button-small">' . __('Edit', 'multibuilder') . '</a> ';
                            echo '<a href="#" class="button button-small mb-duplicate-template" data-template="' . esc_attr($key) . '">' . __('Duplicate', 'multibuilder') . '</a> ';
                            if ($template['type'] !== 'default') {
                                echo '<a href="#" class="button button-small button-link-delete mb-delete-template" data-template="' . esc_attr($key) . '">' . __('Delete', 'multibuilder') . '</a>';
                            }
                            echo '</td>';
                            echo '</tr>';
                        }
                    }
                    ?>
                </tbody>
            </table>
        </div>

        <!-- Import/Export -->
        <div class="multibuilder-import-export">
            <h2><?php _e('Import/Export Templates', 'multibuilder'); ?></h2>
            
            <div class="multibuilder-export">
                <h3><?php _e('Export Templates', 'multibuilder'); ?></h3>
                <p><?php _e('Download all your templates as a JSON file for backup or sharing.', 'multibuilder'); ?></p>
                <button id="mb-export-templates" class="button"><?php _e('Export Templates', 'multibuilder'); ?></button>
            </div>

            <div class="multibuilder-import">
                <h3><?php _e('Import Templates', 'multibuilder'); ?></h3>
                <p><?php _e('Import templates from a JSON file.', 'multibuilder'); ?></p>
                <form id="mb-import-form" enctype="multipart/form-data">
                    <input type="file" id="mb-import-file" accept=".json" />
                    <button type="submit" class="button"><?php _e('Import Templates', 'multibuilder'); ?></button>
                </form>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
jQuery(document).ready(function($) {
    // Export templates
    $('#mb-export-templates').on('click', function() {
        $.ajax({
            url: ajaxurl,
            type: 'POST',
            data: {
                action: 'multibuilder_export_templates',
                nonce: '<?php echo wp_create_nonce('multibuilder_nonce'); ?>'
            },
            success: function(response) {
                if (response.success) {
                    var blob = new Blob([response.data], {type: 'application/json'});
                    var url = URL.createObjectURL(blob);
                    var a = document.createElement('a');
                    a.href = url;
                    a.download = 'multibuilder-templates-<?php echo date('Y-m-d'); ?>.json';
                    document.body.appendChild(a);
                    a.click();
                    document.body.removeChild(a);
                    URL.revokeObjectURL(url);
                }
            }
        });
    });

    // Delete template
    $('.mb-delete-template').on('click', function(e) {
        e.preventDefault();
        if (!confirm('<?php _e('Are you sure you want to delete this template?', 'multibuilder'); ?>')) {
            return;
        }
        
        var templateName = $(this).data('template');
        var row = $(this).closest('tr');
        
        $.ajax({
            url: ajaxurl,
            type: 'POST',
            data: {
                action: 'multibuilder_delete_template',
                nonce: '<?php echo wp_create_nonce('multibuilder_nonce'); ?>',
                template_name: templateName
            },
            success: function(response) {
                if (response.success) {
                    row.fadeOut();
                    alert('<?php _e('Template deleted successfully!', 'multibuilder'); ?>');
                } else {
                    alert('<?php _e('Error deleting template.', 'multibuilder'); ?>');
                }
            }
        });
    });
});
</script>

<?php
/**
 * FILE: admin/partials/multibuilder-settings-display.php
 * Settings page display
 */
?>

<div class="wrap">
    <h1><?php _e('MultiBuilder Settings', 'multibuilder'); ?></h1>
    
    <?php
    // Save settings
    if (isset($_POST['submit']) && check_admin_referer('multibuilder_settings')) {
        $options = array(
            'editor_mode' => sanitize_text_field($_POST['multibuilder_options']['editor_mode']),
            'enable_gutenberg_block' => isset($_POST['multibuilder_options']['enable_gutenberg_block']) ? 1 : 0,
            'enable_animations' => isset($_POST['multibuilder_options']['enable_animations']) ? 1 : 0,
            'animation_speed' => intval($_POST['multibuilder_options']['animation_speed']),
            'auto_save' => isset($_POST['multibuilder_options']['auto_save']) ? 1 : 0,
            'version' => MULTIBUILDER_VERSION
        );
        
        update_option('multibuilder_options', $options);
        echo '<div class="notice notice-success"><p>' . __('Settings saved successfully!', 'multibuilder') . '</p></div>';
    }
    
    $options = get_option('multibuilder_options', array(
        'editor_mode' => 'visual',
        'enable_gutenberg_block' => true,
        'enable_animations' => true,
        'animation_speed' => 300,
        'auto_save' => true
    ));
    ?>
    
    <form method="post" action="">
        <?php wp_nonce_field('multibuilder_settings'); ?>
        
        <table class="form-table">
            <tr>
                <th scope="row"><?php _e('Default Editor Mode', 'multibuilder'); ?></th>
                <td>
                    <select name="multibuilder_options[editor_mode]">
                        <option value="visual" <?php selected($options['editor_mode'], 'visual'); ?>><?php _e('Visual Mode', 'multibuilder'); ?></option>
                        <option value="code" <?php selected($options['editor_mode'], 'code'); ?>><?php _e('Code Mode', 'multibuilder'); ?></option>
                    </select>
                    <p class="description"><?php _e('Choose the default editor mode when opening MultiBuilder.', 'multibuilder'); ?></p>
                </td>
            </tr>
            
            <tr>
                <th scope="row"><?php _e('Enable Gutenberg Block', 'multibuilder'); ?></th>
                <td>
                    <input type="checkbox" name="multibuilder_options[enable_gutenberg_block]" value="1" <?php checked(1, $options['enable_gutenberg_block']); ?> />
                    <label><?php _e('Enable MultiBuilder block in Gutenberg editor', 'multibuilder'); ?></label>
                </td>
            </tr>
            
            <tr>
                <th scope="row"><?php _e('Enable Animations', 'multibuilder'); ?></th>
                <td>
                    <input type="checkbox" name="multibuilder_options[enable_animations]" value="1" <?php checked(1, $options['enable_animations']); ?> />
                    <label><?php _e('Enable animations on frontend', 'multibuilder'); ?></label>
                </td>
            </tr>
            
            <tr>
                <th scope="row"><?php _e('Animation Speed', 'multibuilder'); ?></th>
                <td>
                    <input type="number" name="multibuilder_options[animation_speed]" value="<?php echo esc_attr($options['animation_speed']); ?>" min="100" max="1000" step="50" />
                    <label><?php _e('milliseconds', 'multibuilder'); ?></label>
                    <p class="description"><?php _e('Speed of animations (100-1000ms)', 'multibuilder'); ?></p>
                </td>
            </tr>
            
            <tr>
                <th scope="row"><?php _e('Auto Save', 'multibuilder'); ?></th>
                <td>
                    <input type="checkbox" name="multibuilder_options[auto_save]" value="1" <?php checked(1, $options['auto_save']); ?> />
                    <label><?php _e('Automatically save work every 30 seconds', 'multibuilder'); ?></label>
                </td>
            </tr>
        </table>
        
        <?php submit_button(); ?>
    </form>
    
    <!-- Plugin Information -->
    <div class="multibuilder-info" style="margin-top: 40px; padding: 20px; background: #f8f9fa; border-radius: 8px;">
        <h2><?php _e('Plugin Information', 'multibuilder'); ?></h2>
        <table class="form-table">
            <tr>
                <th scope="row"><?php _e('Version', 'multibuilder'); ?></th>
                <td><?php echo MULTIBUILDER_VERSION; ?></td>
            </tr>
            <tr>
                <th scope="row"><?php _e('WordPress Version', 'multibuilder'); ?></th>
                <td><?php echo get_bloginfo('version'); ?></td>
            </tr>
            <tr>
                <th scope="row"><?php _e('PHP Version', 'multibuilder'); ?></th>
                <td><?php echo PHP_VERSION; ?></td>
            </tr>
            <tr>
                <th scope="row"><?php _e('Templates Count', 'multibuilder'); ?></th>
                <td>
                    <?php 
                    $templates_manager = new MultiBuilder_Templates();
                    $templates = $templates_manager->get_templates();
                    echo count($templates);
                    ?>
                </td>
            </tr>
        </table>
    </div>
</div>