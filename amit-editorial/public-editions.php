<?php
namespace AmitEditorial;

const PUBLIC_SECTIONS = ['engineer'=>'technology','poet'=>'poetry','story'=>'stories','life'=>'life'];

function article_language(int $id): string {
    return language(get_post_meta($id,'_amit_language',true))
        ?: language(get_post_meta($id,'astro_lang',true));
}
function article_path(\WP_Post $post): string {
    $legacy = get_post_meta($post->ID,'_amit_legacy_path',true);
    if ($legacy && preg_match('~^/(engineer|poet|story|life)/[^/]+/$~D',$legacy)) return $legacy;
    $lang = article_language($post->ID);
    $section = get_post_meta($post->ID,'_amit_section',true);
    if (!$lang || !isset(PUBLIC_SECTIONS[$section]) || !$post->post_name ||
        preg_match('/^(?:feed|rdf|rss|rss2|atom|embed|page|comment-page-\d+|\d+)$/D',$post->post_name)) return '';
    return ($lang === 'en' ? '/' : '/hi/').PUBLIC_SECTIONS[$section].'/'.$post->post_name.'/';
}
function public_path(\WP_Post $post): string {
    $path = article_path($post);
    return $path && !get_page_by_path(trim($path,'/'),OBJECT,'page') ? $path : '';
}
add_filter('post_link',static function($url,$post,$leave_name) {
    if ($leave_name || $post->post_status !== 'publish') return $url;
    $path = public_path($post);
    return $path ? home_url($path) : $url;
},20,3);

// Resolve only exact article paths inside WordPress's existing base URL.
add_action('parse_request',static function($request) {
    $path = '/'.trim($request->request,'/').'/';
    if (isset($_GET['preview']) || !preg_match('~^/(?:hi/)?(?:technology|poetry|stories|life|engineer|poet|story)/([^/]+)/$~D',$path,$match)) return;
    global $wpdb;
    $slug = sanitize_title($match[1]);
    $ids = $wpdb->get_col($wpdb->prepare("SELECT ID FROM $wpdb->posts WHERE post_name=%s AND post_type='post' AND post_status='publish'",$slug));
    foreach ($ids as $id) {
        if (rawurldecode(public_path(get_post($id))) !== rawurldecode($path)) continue;
        $request->query_vars = ['p'=>(int)$id,'post_type'=>'post'];
        break;
    }
});
function public_alternate(int $id): ?\WP_Post {
    global $wpdb;
    $row = edition($id);
    if ($row && $row->is_source) $id = (int)(partner($row)->public_id ?? 0);
    else {
        $draft = $wpdb->get_var($wpdb->prepare('SELECT post_id FROM '.pair_table().' WHERE public_id=%d',$id));
        $linked = $draft ? partner(edition((int)$draft)) : null;
        $id = (int)($linked->post_id ?? 0);
    }
    $alternate = $id ? get_post($id) : null;
    return $alternate && $alternate->post_status === 'publish' && !$alternate->post_password ? $alternate : null;
}
add_action('wp_head',static function() {
    if (!is_singular('post') || is_preview()) return;
    $post = get_queried_object();
    $alternate = $post->post_password ? null : public_alternate($post->ID);
    if (!$alternate) return;
    foreach ([$post,$alternate] as $entry) {
        printf("<link rel=\"alternate\" hreflang=\"%s\" href=\"%s\">\n",
            esc_attr(article_language($entry->ID)),esc_url(get_permalink($entry)));
    }
});
add_filter('the_content',static function($content) {
    if (!is_singular('post') || !is_main_query() || !in_the_loop() || is_feed() || post_password_required()) return $content;
    $id = get_the_ID();
    $lang = article_language($id);
    if (!$lang) return $content;
    $alternate = is_preview() ? null : public_alternate($id);
    $link = $alternate ? sprintf('<a href="%s" hreflang="%s">%s</a>',
        esc_url(get_permalink($alternate)),esc_attr(article_language($alternate->ID)),
        esc_html(article_language($alternate->ID)==='en'?'English':'हिन्दी')) : '';
    $toggle = '';
    if ($lang === 'hi') {
        $override = (string)get_post_meta($id,'_amit_roman_override',true);
        $toggle = '<button type="button" hidden data-amit-roman aria-pressed="false">'.esc_html__('Roman Hindi','amit-editorial').'</button>';
        if ($override !== '') $toggle .= '<template data-amit-roman-override>'.esc_html($override).'</template>';
    }
    return ($link || $toggle ? '<nav aria-label="'.esc_attr__('Reading language','amit-editorial').'">'.$link.$toggle.'</nav>' : '')
        .'<div lang="'.esc_attr($lang).'" data-amit-reading>'.$content.'</div>';
},20);
add_action('wp_enqueue_scripts',static function() {
    if (!is_singular('post') || article_language(get_queried_object_id()) !== 'hi') return;
    wp_enqueue_script_module('amit-roman',plugins_url('roman.js',__FILE__),[],'0.1.0');
});
