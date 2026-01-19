<?php
if ( ! defined( 'ABSPATH' ) ) exit;
/**
 * Select field html
 */
?>
<td>
    <select name="sasws_settings[<?php echo esc_attr($field_Key); ?>]"
            class="sasws-select sasws-select-field"
            <?php if (!empty($field['data_hide'])) : ?>
                data-hide="<?php echo esc_attr($field['data_hide']); ?>"
            <?php endif; ?>>

        <?php foreach ($field['options'] as $option_value => $option_label) : 
            $data_show_attr = isset($field['data_show_map'][$option_value]) ? $field['data_show_map'][$option_value] : ''; ?>
            <option
                value="<?php echo esc_attr($option_value); ?>"
                <?php if ($data_show_attr) : ?>
                    data-show="<?php echo esc_attr($data_show_attr); ?>"
                <?php endif; ?>
                <?php selected($field_Val, $option_value); ?>>
                <?php echo esc_html($option_label); ?>
            </option>
        <?php endforeach; ?>
    </select>

    <?php if (!empty($field['description'])) : ?><p class="description"><?php echo esc_html($field['description']); ?></p><?php endif; ?>

    <?php if (!empty($field['link_class']) && !empty($field['link_url']) && !empty($field['link_text'])) : ?>
        <p class="<?php echo esc_attr($field['link_class']); ?>">
            <a href="<?php echo esc_url($field['link_url']); ?>">
                <?php echo esc_html($field['link_text']); ?>
            </a>
        </p>
    <?php endif; ?>

</td>

