<?php
/**
 * Plugin Name: Amit Editorial
 * Description: Content fields and topics for Amit's journal.
 * Version: 0.1.0
 */
namespace AmitEditorial;

defined('ABSPATH') || exit;

const SECTIONS = ['engineer'=>'Technology', 'poet'=>'Poetry', 'story'=>'Stories', 'life'=>'Life'];
const TOPICS = ['ai'=>'AI', 'tools'=>'Tools', 'engineering'=>'Engineering', 'qa'=>'QA', 'tutorials'=>'Tutorials'];
const LANGUAGES = ['hi','hi-Latn','en'];

function text($value): string {
    return is_string($value) ? sanitize_text_field($value) : '';
}
function language($value): string {
    return in_array($value, LANGUAGES, true) ? $value : '';
}
function section($value): string {
    return is_string($value) && isset(SECTIONS[$value]) ? $value : '';
}
function source_list($values): array {
    $sources = [];
    foreach (is_array($values) ? $values : [] as $source) {
        if (!is_array($source)) continue;
        $url = esc_url_raw(text($source['url'] ?? ''), ['https','http']);
        $date = text($source['date'] ?? '');
        if (!$url || !wp_parse_url($url, PHP_URL_HOST)) continue;
        if ($date && (!preg_match('/^(\d{4})-(\d{2})-(\d{2})$/D', $date, $match) || !checkdate((int)$match[2], (int)$match[3], (int)$match[1]))) continue;
        $sources[] = ['url'=>$url, 'title'=>text($source['title'] ?? ''), 'date'=>$date];
    }
    return $sources;
}
function register_content(): void {
    register_taxonomy('amit_topic', 'post', [
        'label'=>__('Topics','amit-editorial'), 'public'=>false, 'show_ui'=>true,
        'show_in_rest'=>true, 'rewrite'=>false, 'hierarchical'=>false,
    ]);
    $can_edit = static function ($allowed, $key, $post_id, $user_id) {
        return user_can($user_id, 'edit_post', $post_id);
    };
    $fields = [
        'section'=>['string', __NAMESPACE__.'\section'],
        'language'=>['string', __NAMESPACE__.'\language'],
        'translation_group'=>['string', 'sanitize_text_field'],
        'source_version'=>['string', 'sanitize_text_field'],
        'review_state'=>['string', static fn($v)=>in_array($v,['draft','needs_review','approved'],true)?$v:'draft'],
        'roman_override'=>['string', 'sanitize_textarea_field'],
        'series'=>['string', 'sanitize_text_field'],
        'chapter'=>['integer', 'absint'],
        'sources'=>['array', __NAMESPACE__.'\source_list'],
        'original_media_url'=>['string', static fn($v)=>esc_url_raw(text($v),['https','http'])],
        'audio_attachment'=>['integer', static fn($v)=>wp_attachment_is('audio', absint($v)) ? absint($v) : 0],
        'pin_rank'=>['integer', 'absint'],
        'summary'=>['string', 'sanitize_textarea_field'],
        'legacy_path'=>['string', 'sanitize_text_field'],
        'migration_receipt'=>['string', 'sanitize_text_field'],
    ];
    foreach ($fields as $field => [$type, $sanitize]) {
        register_post_meta('post', '_amit_'.$field, [
            'type'=>$type, 'single'=>true, 'sanitize_callback'=>$sanitize,
            'auth_callback'=>$can_edit, 'show_in_rest'=>false,
            'revisions_enabled'=>$field !== 'migration_receipt',
        ]);
    }
}
add_action('init', __NAMESPACE__.'\register_content');

function seed_topics(): void {
    register_content();
    foreach (TOPICS as $slug=>$label) {
        if (!term_exists($slug,'amit_topic')) wp_insert_term($label,'amit_topic',['slug'=>$slug]);
    }
}
register_activation_hook(__FILE__, __NAMESPACE__.'\seed_topics');

if (wp_get_environment_type() !== 'local') return;
require_once __DIR__ . '/bilingual.php';
register_activation_hook(__FILE__, __NAMESPACE__.'\install_pairs');

require_once __DIR__ . '/public-editions.php';
