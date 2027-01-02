<?php
/**
 * Plugin Name: Amit Write
 * Description: Mobile writing shortcuts for the staging editor.
 * Version: 0.1.2
 */
namespace AmitWrite;

defined('ABSPATH') || exit;
$local = wp_get_environment_type() === 'local' && defined('AMIT_WRITE_LOCAL_TEST') && AMIT_WRITE_LOCAL_TEST &&
    in_array(wp_parse_url(home_url(),PHP_URL_HOST),['127.0.0.1','localhost'],true);
if (!$local && untrailingslashit(home_url()) !== 'https://staging.amitkyadav.com/editorlab') {
    return;
}

const SECTIONS = [
    'engineer' => ['Technology', 'AI updates, tools and QA', 'en'],
    'poet'     => ['Poetry', 'कविता और पाठ', 'hi'],
    'story'    => ['Stories', 'कहानियाँ और अध्याय', 'hi-Latn'],
    'life'     => ['Life', 'Photos, videos and personal notes', 'hi-Latn'],
];

// A shared cache can continue serving a withdrawn test post in the feed.
add_action('template_redirect', function () {
    if (is_feed()) {
        nocache_headers();
        header('CDN-Cache-Control: no-store');
        header('X-LiteSpeed-Cache-Control: no-cache');
    }
}, 1);

register_activation_hook(__FILE__, function () {
    foreach (SECTIONS as $slug => [$title]) {
        if (!get_term_by('slug', $slug, 'category')) {
            $result = wp_insert_term($title, 'category', ['slug' => $slug]);
            if (is_wp_error($result)) {
                wp_die(esc_html($result->get_error_message()));
            }
        }
    }
});

add_action('admin_menu', function () {
    add_menu_page('Write', 'Write', 'edit_posts', 'amit-write', __NAMESPACE__ . '\\desk', 'dashicons-edit', 3);
});

// The hosting assistant opens over the full editor on narrow screens.
add_action('admin_enqueue_scripts', function ($hook) {
    $writing = $hook === 'toplevel_page_amit-write'
        || (in_array($hook, ['post.php', 'post-new.php'], true) && get_current_screen()->post_type === 'post');
    if ($writing) {
        wp_dequeue_script('hostinger_chatbot');
        wp_dequeue_style('hostinger_chatbot');
        wp_dequeue_style('hostinger_chatbot_vendor');
    }
}, PHP_INT_MAX);

function desk() {
    $drafts = get_posts([
        'author' => get_current_user_id(),
        'post_status' => 'draft',
        'orderby' => 'modified',
        'numberposts' => 5,
    ]);
    ?>
    <div id="amit-write" class="wrap">
        <style>
            #amit-write{max-width:680px;margin:24px auto 60px;padding:0 14px 0 4px;color:#1c2836}
            #amit-write h1{font-size:32px;font-weight:650;letter-spacing:-1px}
            #amit-write h2{margin:28px 0 12px;font-size:17px}
            #amit-write a{display:flex;justify-content:space-between;align-items:center;gap:12px;padding:14px 16px;min-height:32px;background:white;color:#174970;border:1px solid #ced8df;border-radius:10px;margin:8px 0;text-decoration:none;font-size:16px;line-height:1.4;overflow-wrap:anywhere}
            #amit-write a:hover,#amit-write a:focus{border-color:#22669d}
            #amit-write small{display:block;color:#495b68;font-size:14px;margin-top:3px}
            #amit-write p{line-height:1.6;font-size:14px}
        </style>
        <h1>Write</h1>
        <h2>New post</h2>
        <?php foreach (SECTIONS as $slug => [$name, $description]) : ?>
            <a href="<?php echo esc_url(add_query_arg('amit_section', $slug, admin_url('post-new.php'))); ?>">
                <span><strong><?php echo esc_html($name); ?></strong><small><?php echo esc_html($description); ?></small></span>
                <span aria-hidden="true">＋</span>
            </a>
        <?php endforeach; ?>
        <p>Use + for images, galleries, audio and links. In a poem, use a Verse block to keep line breaks. Save draft, then choose View → Preview in new tab before publishing.</p>
        <h2>Continue writing</h2>
        <?php foreach ($drafts as $draft) : ?>
            <a href="<?php echo esc_url(get_edit_post_link($draft->ID)); ?>">
                <span><?php echo esc_html($draft->post_title ?: 'Untitled draft'); ?>
                    <small><?php echo esc_html(get_the_modified_date('j M Y, H:i', $draft)); ?></small>
                </span><span aria-hidden="true">→</span>
            </a>
        <?php endforeach; ?>
        <a href="<?php echo esc_url(admin_url('edit.php')); ?>">All posts →</a>
    </div>
    <?php
}

add_filter('block_editor_settings_all', function ($settings, $context) {
    if (isset($context->post) && $context->post->post_type === 'post') {
        $settings['autosaveInterval'] = 20;
    }
    return $settings;
}, 10, 2);

add_action('enqueue_block_editor_assets', function () {
    global $post, $pagenow;
    if ($pagenow !== 'post-new.php' || !$post || $post->post_type !== 'post' || $post->post_status !== 'auto-draft') {
        return;
    }
    $section = sanitize_key($_GET['amit_section'] ?? '');
    if (!isset(SECTIONS[$section])) {
        return;
    }
    $category = get_term_by('slug', $section, 'category');
    if (!$category) {
        return;
    }
    if (function_exists('AmitEditorial\register_content') && current_user_can('edit_post',$post->ID)) {
        update_post_meta($post->ID,'_amit_section',$section);
        update_post_meta($post->ID,'_amit_language',in_array($section,['engineer','poet'],true) ? SECTIONS[$section][2] : '');
    }
    wp_enqueue_script('amit-write-start', plugins_url('start.js', __FILE__), ['wp-data', 'wp-editor', 'wp-dom-ready'], '0.1.0', true);
    wp_add_inline_script('amit-write-start', 'window.amitStart = ' . wp_json_encode([
        'post' => (int) $post->ID,
        'category' => (int) $category->term_id,
    ]) . ';', 'before');
});

add_filter('language_attributes', function ($attrs) {
    if (function_exists('AmitEditorial\article_language') || !is_singular('post')) {
        return $attrs;
    }
    foreach (SECTIONS as $slug => $section) {
        if (has_category($slug, get_queried_object_id())) {
            $lang = get_post_meta(get_queried_object_id(), 'astro_lang', true) ?: $section[2];
            if (in_array($lang, ['hi', 'hi-Latn', 'en'], true)) {
                return preg_replace('/\blang="[^"]*"/', 'lang="' . $lang . '"', $attrs, 1);
            }
        }
    }
    return $attrs;
});
