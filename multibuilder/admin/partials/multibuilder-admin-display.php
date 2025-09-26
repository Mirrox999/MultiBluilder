<?php

/**
 * Provide a admin area view for the plugin
 *
 * This file is used to markup the admin-facing aspects of the plugin.
 *
 * @link       https://ellcards.com
 * @since      1.0.0
 *
 * @package    Multibuilder
 * @subpackage Multibuilder/admin/partials
 */
?>

<div class="wrap">
    <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
    
    <div class="multibuilder-admin-container">
        
        <!-- Header -->
        <div class="multibuilder-header">
            <div class="multibuilder-logo">
                <h2><?php _e('MultiBuilder Pro', 'multibuilder'); ?></h2>
                <p><?php _e('Visual & Code Editor for WordPress', 'multibuilder'); ?></p>
            </div>
            <div class="multibuilder-actions">
                <button id="mb-toggle-mode" class="button button-primary">
                    <?php _e('Switch to Code Mode', 'multibuilder'); ?>
                </button>
                <button id="mb-save-template" class="button button-secondary">
                    <?php _e('Save Template', 'multibuilder'); ?>
                </button>
            </div>
        </div>

        <!-- Main Editor -->
        <div class="multibuilder-editor-container">
            
            <!-- Sidebar -->
            <div class="multibuilder-sidebar">
                <div class="multibuilder-panel">
                    <h3><?php _e('Elements', 'multibuilder'); ?></h3>
                    <div class="multibuilder-elements">
                        <div class="mb-element" data-type="container">
                            <span class="dashicons dashicons-grid-view"></span>
                            <?php _e('Container', 'multibuilder'); ?>
                        </div>
                        <div class="mb-element" data-type="text">
                            <span class="dashicons dashicons-text"></span>
                            <?php _e('Text', 'multibuilder'); ?>
                        </div>
                        <div class="mb-element" data-type="heading">
                            <span class="dashicons dashicons-heading"></span>
                            <?php _e('Heading', 'multibuilder'); ?>
                        </div>
                        <div class="mb-element" data-type="image">
                            <span class="dashicons dashicons-format-image"></span>
                            <?php _e('Image', 'multibuilder'); ?>
                        </div>
                        <div class="mb-element" data-type="button">
                            <span class="dashicons dashicons-button"></span>
                            <?php _e('Button', 'multibuilder'); ?>
                        </div>
                        <div class="mb-element" data-type="spacer">
                            <span class="dashicons dashicons-minus"></span>
                            <?php _e('Spacer', 'multibuilder'); ?>
                        </div>
                    </div>
                </div>

                <!-- Templates Panel -->
                <div class="multibuilder-panel">
                    <h3><?php _e('Templates', 'multibuilder'); ?></h3>
                    <div class="multibuilder-templates">
                        <select id="mb-template-select">
                            <option value=""><?php _e('Select Template', 'multibuilder'); ?></option>
                            <?php
                            $templates_manager = new MultiBuilder_Templates();
                            $templates = $templates_manager->get_templates();
                            foreach ($templates as $key => $template) {
                                echo '<option value="' . esc_attr($key) . '">' . esc_html($template['name']) . '</option>';
                            }
                            ?>
                        </select>
                        <button id="mb-load-template" class="button"><?php _e('Load', 'multibuilder'); ?></button>
                    </div>
                </div>
            </div>

            <!-- Main Editor Area -->
            <div class="multibuilder-editor">
                
                <!-- Visual Editor -->
                <div id="mb-visual-editor" class="multibuilder-visual-editor">
                    <div class="multibuilder-canvas" id="mb-canvas">
                        <div class="multibuilder-placeholder">
                            <p><?php _e('Drag elements here to start building', 'multibuilder'); ?></p>
                        </div>
                    </div>
                </div>

                <!-- Code Editor -->
                <div id="mb-code-editor" class="multibuilder-code-editor" style="display: none;">
                    <textarea id="mb-code-textarea" placeholder="<?php _e('Enter your HTML/CSS code here...', 'multibuilder'); ?>"></textarea>
                </div>
            </div>

            <!-- Properties Panel -->
            <div class="multibuilder-properties" id="mb-properties">
                <h3><?php _e('Properties', 'multibuilder'); ?></h3>
                <div id="mb-properties-content">
                    <p><?php _e('Select an element to edit its properties', 'multibuilder'); ?></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Save Template Modal -->
    <div id="mb-save-modal" class="multibuilder-modal" style="display: none;">
        <div class="multibuilder-modal-content">
            <span class="multibuilder-modal-close">&times;</span>
            <h2><?php _e('Save Template', 'multibuilder'); ?></h2>
            <form id="mb-save-form">
                <p>
                    <label for="mb-template-name"><?php _e('Template Name:', 'multibuilder'); ?></label>
                    <input type="text" id="mb-template-name" name="template_name" required>
                </p>
                <p>
                    <button type="submit" class="button button-primary"><?php _e('Save Template', 'multibuilder'); ?></button>
                    <button type="button" class="button" onclick="jQuery('#mb-save-modal').hide()"><?php _e('Cancel', 'multibuilder'); ?></button>
                </p>
            </form>
        </div>
    </div>
</div>

<?php
/**
 * FILE: admin/partials/multibuilder-templates-display.php
 * Templates management page
 */
?>

<div class="wrap">
    <h1><?php _e('MultiBuilder Templates', 'multibuilder'); ?></h1>
    
    <div class="multibuilder-templates-page">
        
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
                            echo '<a href="#" class="button button-small mb-edit-template" data-template="' . esc_attr($key) . '">' . __('Edit', 'multibuilder') . '</a> ';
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

<?php
/**
 * FILE: admin/partials/multibuilder-settings-display.php
 * Settings page
 */
?>

<div class="wrap">
    <h1><?php _e('MultiBuilder Settings', 'multibuilder'); ?></h1>
    
    <form method="post" action="options.php">
        <?php
        settings_fields('multibuilder_options');
        do_settings_sections('multibuilder_options');
        $options = get_option('multibuilder_options');
        ?>
        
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
        </table>
        
        <?php submit_button(); ?>
    </form>
</div>
