<?php
/**
 * Plugin Name: Wolf Profile
 * Description: Bloc "Profil" qui affiche, pour l'utilisateur connecte, les sections fournies par les autres plugins via le filtre wolf_profile_blocks.
 * Version: 1.0.0
 * Author: Wolfyz
 * Text Domain: wolf-profile
 */

if (! defined('ABSPATH')) {
    exit;
}

function wolf_profile_register_block(): void
{
    register_block_type(__DIR__ . '/block.json');
    register_block_type(__DIR__ . '/profile-button/block.json');
}
add_action('init', 'wolf_profile_register_block');

/**
 * Id of the profile page: the first published page showing the wolf/profile
 * block, or null. Cached until a page changes, since the "Mon espace" button
 * asks for it on every page of the site.
 */
function wolf_profile_page_id(): ?int
{
    $cached = get_transient('wolf_profile_page_id');
    if ($cached === false) {
        global $wpdb;
        $cached = (int) $wpdb->get_var($wpdb->prepare(
            "SELECT ID FROM {$wpdb->posts} WHERE post_type = 'page' AND post_status = 'publish' AND post_content LIKE %s ORDER BY menu_order, ID LIMIT 1",
            '%' . $wpdb->esc_like('<!-- wp:wolf/profile ') . '%'
        ));
        set_transient('wolf_profile_page_id', $cached, DAY_IN_SECONDS);
    }

    return (int) $cached > 0 ? (int) $cached : null;
}

function wolf_profile_forget_page_id(int $postId): void
{
    if (get_post_type($postId) === 'page') {
        delete_transient('wolf_profile_page_id');
    }
}
add_action('save_post', 'wolf_profile_forget_page_id');
add_action('deleted_post', 'wolf_profile_forget_page_id');

/**
 * The profile page is only for signed-in users: a visitor opening a page that
 * shows the profile block is sent to the login page, then back to it.
 */
function wolf_profile_require_login(): void
{
    if (is_user_logged_in() || ! is_singular()) {
        return;
    }

    $postId = (int) get_queried_object_id();
    if ($postId <= 0 || ! has_block('wolf/profile', $postId)) {
        return;
    }

    nocache_headers();
    wp_safe_redirect(wp_login_url((string) get_permalink($postId)));
    exit;
}
add_action('template_redirect', 'wolf_profile_require_login');

/**
 * Sections to show on the profile page of a user.
 *
 * Other plugins add theirs with the wolf_profile_blocks filter, keyed by a
 * unique id:
 *
 *     add_filter('wolf_profile_blocks', function (array $blocks, WP_User $user) {
 *         $blocks['memberships'] = [
 *             'title'    => __('Mes adhesions', 'wolf-membership'),
 *             'priority' => 20,                 // lower first, 10 by default
 *             'render'   => function (WP_User $user): string { return '...'; },
 *             // or, instead of render, a registered block:
 *             // 'block'      => 'wolf-membership/result',
 *             // 'attributes' => [],
 *         ];
 *         return $blocks;
 *     }, 10, 2);
 *
 * A section whose render returns an empty string is not shown.
 *
 * @return array<string, array{id: string, title: string, priority: int, html: string}>
 */
function wolf_profile_get_sections(WP_User $user): array
{
    $blocks = apply_filters('wolf_profile_blocks', [], $user);
    if (! is_array($blocks)) {
        return [];
    }

    $sections = [];
    $order = 0;
    foreach ($blocks as $id => $definition) {
        if (! is_array($definition)) {
            continue;
        }

        $html = wolf_profile_render_section($definition, $user);
        if (trim($html) === '') {
            continue;
        }

        $sections[] = [
            'id' => sanitize_html_class((string) $id),
            'title' => isset($definition['title']) ? (string) $definition['title'] : '',
            'priority' => isset($definition['priority']) ? (int) $definition['priority'] : 10,
            'order' => $order++,
            'html' => $html,
        ];
    }

    // Stable: same priority keeps the order the filters added them in
    usort($sections, function (array $a, array $b): int {
        return [$a['priority'], $a['order']] <=> [$b['priority'], $b['order']];
    });

    return $sections;
}

function wolf_profile_render_section(array $definition, WP_User $user): string
{
    if (isset($definition['render']) && is_callable($definition['render'])) {
        return (string) call_user_func($definition['render'], $user);
    }

    if (! empty($definition['block']) && is_string($definition['block'])) {
        $attributes = isset($definition['attributes']) && is_array($definition['attributes']) ? $definition['attributes'] : [];
        return render_block([
            'blockName' => $definition['block'],
            'attrs' => $attributes,
            'innerBlocks' => [],
            'innerHTML' => '',
            'innerContent' => [],
        ]);
    }

    return '';
}
