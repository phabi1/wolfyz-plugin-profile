<?php
/**
 * Server-side render template for Wolf Profile block.
 *
 * @var array $attributes Block attributes.
 */

if (! defined('ABSPATH')) {
    exit;
}

$login_message = isset($attributes['loginMessage']) ? sanitize_text_field((string) $attributes['loginMessage']) : '';
$empty_message = isset($attributes['emptyMessage']) ? sanitize_text_field((string) $attributes['emptyMessage']) : '';

if (! is_user_logged_in()) {
    ?>
    <section <?php echo get_block_wrapper_attributes(['class' => 'wolf-profile wolf-profile--guest']); ?>>
        <p><?php echo esc_html($login_message); ?></p>
        <a class="wolf-profile-login wp-element-button" href="<?php echo esc_url(wp_login_url(get_permalink() ?: home_url('/'))); ?>">
            <?php esc_html_e('Se connecter', 'wolf-profile'); ?>
        </a>
    </section>
    <?php
    return;
}

$sections = wolf_profile_get_sections(wp_get_current_user());
?>
<section <?php echo get_block_wrapper_attributes(['class' => 'wolf-profile']); ?>>
    <?php if (empty($sections)) : ?>
        <p class="wolf-profile-empty"><?php echo esc_html($empty_message); ?></p>
    <?php else : ?>
        <?php foreach ($sections as $section) : ?>
            <div class="wolf-profile-section wolf-profile-section--<?php echo esc_attr($section['id']); ?>">
                <?php if ($section['title'] !== '') : ?>
                    <h3 class="wolf-profile-section-title"><?php echo esc_html($section['title']); ?></h3>
                <?php endif; ?>
                <div class="wolf-profile-section-content">
                    <?php
                    // HTML produced by the plugins that hooked the filter, which escape their own output
                    echo $section['html'];
                    ?>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
    <div class="wolf-profile-actions">
        <?php // Signs out of the auth server too (wolf-auth), then back to the home page ?>
        <a class="wolf-profile-logout wp-element-button" href="<?php echo esc_url(wp_logout_url(home_url('/'))); ?>">
            <?php esc_html_e('Se déconnecter', 'wolf-profile'); ?>
        </a>
    </div>
</section>
