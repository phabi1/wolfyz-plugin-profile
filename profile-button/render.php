<?php
/**
 * "Mon espace" button: fixed on the edge of the screen, links to the profile
 * page (first published page showing the wolf/profile block). Hidden on the
 * profile page itself and when there is no profile page.
 *
 * @var array $attributes Block attributes.
 */

if (! defined('ABSPATH')) {
    exit;
}

$page_id = wolf_profile_page_id();
if ($page_id === null || (is_singular() && (int) get_queried_object_id() === $page_id)) {
    return;
}

$label = isset($attributes['label']) && trim((string) $attributes['label']) !== ''
    ? sanitize_text_field((string) $attributes['label'])
    : __('Mon espace', 'wolf-profile');
$side = ($attributes['side'] ?? 'right') === 'left' ? 'left' : 'right';
?>
<a <?php echo get_block_wrapper_attributes([
    'class' => 'wolf-profile-button wolf-profile-button--' . $side . ' wp-element-button',
    'href' => esc_url((string) get_permalink($page_id)),
]); ?>><?php echo esc_html($label); ?></a>
