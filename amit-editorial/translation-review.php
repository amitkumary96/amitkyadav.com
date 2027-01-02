<?php
namespace AmitEditorial;

function review_url(int $id): string {
    return add_query_arg(['page'=>'amit-translation-review','post_id'=>$id],admin_url('admin.php'));
}
add_action('add_meta_boxes_post',static function() {
    add_meta_box('amit-translation-review',__('Languages','amit-editorial'),static function($post) {
        echo '<a href="'.esc_url(review_url($post->ID)).'">'.esc_html__('Review saved editions','amit-editorial').'</a>';
    },'post','side');
});
function review_form(int $id,string $op,string $label,string $stamp=''): void {
    echo '<form method="post" action="'.esc_url(admin_url('admin-post.php')).'">';
    wp_nonce_field('amit_pair_'.$op.'_'.$id);
    foreach (['action'=>'amit_pair','op'=>$op,'post_id'=>$id,'stamp'=>$stamp] as $name=>$value) {
        printf('<input type="hidden" name="%s" value="%s">',esc_attr($name),esc_attr($value));
    }
    if ($op === 'set_language') {
        echo '<label>Original language <select name="language" required><option value="">Choose</option><option value="hi">Hindi</option><option value="en">English</option><option value="hi-Latn">Roman Hindi</option></select></label>';
    }
    if ($op === 'roman') {
        printf('<label>Manual Roman Hindi<br><textarea class="large-text" rows="6" name="roman">%s</textarea></label>',
            esc_textarea(get_post_meta($id,'_amit_roman_override',true)));
    }
    if ($op === 'schedule') echo '<label>Release time (Asia/Kolkata) <input required name="when" type="datetime-local"></label>';
    submit_button($label,'secondary');
    echo '</form>';
}
add_action('admin_menu',static function() {
    add_submenu_page(null,'Translation review','Translation review','edit_posts','amit-translation-review',__NAMESPACE__.'\review_page');
});
function review_page(): void {
    $id = absint($_GET['post_id'] ?? 0);
    if (!$id || !current_user_can('edit_post',$id)) wp_die('Editing permission required.','',['response'=>403]);
    $row = edition($id);
    $other = $row ? partner($row) : null;
    echo '<div class="wrap"><h1>Translation review</h1>';
    if (article_language($id) === 'hi') review_form($id,'roman','Save Roman reading text');
    if (!$other) {
        $lang = get_post_meta($id,'_amit_language',true);
        if (in_array($lang,LANGUAGES,true)) review_form($id,'create','Create '.($lang==='en'?'Hindi':'English').' draft');
        else review_form($id,'set_language','Save original language');
    } else {
        $target = (int)($row->is_source ? $other->post_id : $row->post_id);
        foreach ([$row,$other] as $entry) {
            $p = get_post($entry->post_id);
            if (!$p || !current_user_can('edit_post',$p->ID)) wp_die('Edition access required.','',['response'=>403]);
            printf('<h2>%s · %s</h2><p>%s</p><a href="%s">Edit</a> · <a href="%s" target="_blank" rel="noopener">Preview saved edition</a>',
                esc_html($entry->is_source?'Original':'Translation'),esc_html($entry->lang),esc_html($p->post_title),
                esc_url(get_edit_post_link($p->ID,'raw')),esc_url(get_preview_post_link($p)));
        }
        $error = get_post_meta($target,'_amit_release_error',true);
        if ($error) echo '<p role="status">'.esc_html($error).'</p>';
        if (get_post_status($target) === 'future') {
            echo '<p role="status">Scheduled for '.esc_html(wp_date('Y-m-d H:i',strtotime(get_post_field('post_date_gmt',$target).' UTC'),new \DateTimeZone('Asia/Kolkata'))).' (Asia/Kolkata)</p>';
        }
        if (current_user_can('publish_posts')) {
            try {
                $stamp = review_stamp($target);
                if (hash_equals(edition($target)->approved,$stamp)) {
                    if (get_post_status(partner(edition($target))->post_id) === 'publish') review_form($target,'release','Publish approved translation',$stamp);
                    else review_form($target,'pair','Publish original and approved translation',$stamp);
                    review_form($target,'schedule','Schedule approved translation',$stamp);
                }
                else review_form($target,'approve','Approve saved versions',$stamp);
            } catch (\RuntimeException $error) { echo '<p>'.esc_html($error->getMessage()).'</p>'; }
        }
    }
    echo '</div>';
}
add_action('admin_post_amit_pair',static function() {
    $id = absint($_POST['post_id'] ?? 0);
    $op = sanitize_key($_POST['op'] ?? '');
    check_admin_referer('amit_pair_'.$op.'_'.$id);
    try {
        switch ($op) {
            case 'roman':
                if (!current_user_can('edit_post',$id) || article_language($id) !== 'hi') throw new \RuntimeException('Hindi edition access required.');
                update_post_meta($id,'_amit_roman_override',wp_slash(sanitize_textarea_field(wp_unslash($_POST['roman'] ?? ''))));
                break;
            case 'set_language':
                $lang = sanitize_key($_POST['language'] ?? '');
                $lang = $lang === 'hi-latn' ? 'hi-Latn' : $lang;
                if (!current_user_can('edit_post',$id) || get_post_type($id) !== 'post' || edition($id) || !in_array($lang,LANGUAGES,true)) throw new \RuntimeException('Cannot change this original language.');
                update_post_meta($id,'_amit_language',$lang);
                break;
            case 'create':
                $id = create_translation($id,get_post_meta($id,'_amit_language',true)==='en'?'hi':'en');
                break;
            case 'approve':
                approve_translation($id,sanitize_text_field($_POST['stamp'] ?? ''));
                break;
            case 'pair':
                release_pair($id,sanitize_text_field($_POST['stamp'] ?? ''));
                break;
            case 'schedule':
                reviewer($id);
                $stamp = sanitize_text_field($_POST['stamp'] ?? '');
                $when = sanitize_text_field($_POST['when'] ?? '');
                $date = \DateTimeImmutable::createFromFormat('!Y-m-d\TH:i',$when,new \DateTimeZone('Asia/Kolkata'));
                if (!$date || $date->format('Y-m-d\TH:i') !== $when || $date->getTimestamp() < time()+60 ||
                    !hash_equals(review_stamp($id),$stamp) || !hash_equals(edition($id)->approved,$stamp)) throw new \RuntimeException('Review the editions and select a future time.');
                $utc = gmdate('Y-m-d H:i:s',$date->getTimestamp());
                $result = wp_update_post(['ID'=>$id,'post_status'=>'future','post_date_gmt'=>$utc,'post_date'=>get_date_from_gmt($utc),'edit_date'=>true],true);
                if (is_wp_error($result)) throw new \RuntimeException($result->get_error_message());
                break;
            case 'release':
                reviewer($id);
                if (!hash_equals(review_stamp($id),sanitize_text_field($_POST['stamp'] ?? ''))) throw new \RuntimeException('Reload the review.');
                release_translation($id);
                break;
            default: throw new \RuntimeException('Unknown action.');
        }
    } catch (\RuntimeException $error) { wp_die(esc_html($error->getMessage()),'Translation review',['response'=>409,'back_link'=>true]); }
    wp_safe_redirect(review_url($id));
    exit;
});
