<?php
namespace AmitEditorial;

use RuntimeException;

function pair_table(): string {
    global $wpdb;
    return $wpdb->prefix.'amit_languages';
}
function install_pairs(): void {
    global $wpdb;
    require_once ABSPATH.'wp-admin/includes/upgrade.php';
    $table = pair_table();
    dbDelta("CREATE TABLE $table (
        post_id bigint(20) unsigned NOT NULL,
        group_id char(36) NOT NULL,
        lang varchar(8) NOT NULL,
        is_source tinyint NOT NULL,
        reviewer_id bigint(20) unsigned NOT NULL DEFAULT 0,
        approved char(64) NOT NULL DEFAULT '',
        generation bigint(20) unsigned NOT NULL DEFAULT 0,
        public_id bigint(20) unsigned DEFAULT NULL,
        PRIMARY KEY  (post_id),
        UNIQUE KEY edition (group_id,lang),
        UNIQUE KEY released (public_id)
    ) ".$wpdb->get_charset_collate().';');
}
function edition(int $id) {
    global $wpdb;
    return $wpdb->get_row($wpdb->prepare('SELECT * FROM '.pair_table().' WHERE post_id=%d',$id));
}
function partner($row) {
    global $wpdb;
    return $wpdb->get_row($wpdb->prepare('SELECT * FROM '.pair_table().' WHERE group_id=%s AND post_id<>%d',$row->group_id,$row->post_id));
}
function create_translation(int $source, string $lang): int {
    global $wpdb;
    $post = get_post($source);
    $original = get_post_meta($source,'_amit_language',true);
    if (!$post || $post->post_type !== 'post' || $post->post_status === 'trash' ||
        !current_user_can('edit_post',$source) || !current_user_can('edit_posts') ||
        !in_array($original,['hi','en','hi-Latn'],true) || $lang !== ($original === 'en' ? 'hi' : 'en')) {
        throw new RuntimeException('Select an editable original and its other language.');
    }
    $table = pair_table();
    if ($wpdb->get_var($wpdb->prepare("SELECT post_id FROM $table WHERE public_id=%d",$source))) {
        throw new RuntimeException('Use the original editorial record.');
    }
    $row = edition($source);
    if (!$row) {
        $wpdb->query($wpdb->prepare("INSERT INTO $table (post_id,group_id,lang,is_source) VALUES (%d,%s,%s,1) ON DUPLICATE KEY UPDATE post_id=post_id",$source,wp_generate_uuid4(),$original));
        $row = edition($source);
    }
    if (!$row || !$row->is_source || $row->lang !== $original) throw new RuntimeException('Original language conflict.');
    $other = partner($row);
    if ($other) return (int)$other->post_id;
    $id = wp_insert_post(wp_slash(['post_title'=>$post->post_title,'post_status'=>'draft','post_category'=>wp_get_post_categories($source),
        'meta_input'=>['_amit_language'=>$lang,'_amit_section'=>get_post_meta($source,'_amit_section',true)]]),true);
    if (is_wp_error($id)) throw new RuntimeException($id->get_error_message());
    $inserted = $wpdb->query($wpdb->prepare("INSERT INTO $table (post_id,group_id,lang,is_source) VALUES (%d,%s,%s,0) ON DUPLICATE KEY UPDATE post_id=post_id",$id,$row->group_id,$lang));
    if ($inserted !== 1 || !edition($id)) {
        wp_delete_post($id,true);
        $winner = partner($row);
        if ($winner) return (int)$winner->post_id;
        throw new RuntimeException('Pair registration failed.');
    }
    return $id;
}
function editorial_values(int $id): array {
    $meta = [];
    foreach (['section','summary','language','sources','series','chapter','audio_attachment','original_media_url','roman_override','pin_rank'] as $key) {
        $meta['_amit_'.$key] = get_post_meta($id,'_amit_'.$key,true);
    }
    $meta['_thumbnail_id'] = get_post_thumbnail_id($id);
    $terms = [];
    foreach (get_object_taxonomies('post') as $tax) {
        $ids = wp_get_object_terms($id,$tax,['fields'=>'ids']);
        if (is_wp_error($ids)) throw new RuntimeException('Cannot read editorial terms.');
        sort($ids,SORT_NUMERIC);
        $terms[$tax] = array_map('intval',$ids);
    }
    $p = get_post($id);
    if (!$p || in_array($p->post_status,['trash','auto-draft'],true)) throw new RuntimeException('An edition is unavailable.');
    return [['post_title'=>$p->post_title,'post_content'=>$p->post_content,'post_excerpt'=>$p->post_excerpt,'post_author'=>$p->post_author],$meta,$terms];
}
function review_stamp(int $id): string {
    $target = edition($id);
    if (!$target || $target->is_source || !($source = partner($target))) throw new RuntimeException('Expected a translation draft.');
    $parts = [];
    foreach ([$source,$target] as $row) {
        $values = editorial_values((int)$row->post_id);
        if ($values[1]['_amit_language'] !== $row->lang) throw new RuntimeException('Edition language changed.');
        $media = array_filter([(int)$values[1]['_thumbnail_id'],(int)$values[1]['_amit_audio_attachment']]);
        $blocks = parse_blocks($values[0]['post_content']);
        while ($blocks) {
            $block = array_pop($blocks);
            foreach ($block['innerBlocks'] as $child) $blocks[] = $child;
            if (in_array($block['blockName'],['core/image','core/gallery','core/audio','core/video','core/file','core/media-text','core/cover'],true)) {
                $attrs = $block['attrs'];
                foreach (array_merge($attrs['ids'] ?? [],[$attrs['id'] ?? 0,$attrs['mediaId'] ?? 0]) as $attachment) {
                    if ((int)$attachment) $media[] = (int)$attachment;
                }
            }
        }
        $assets = [];
        foreach (array_unique($media) as $attachment) {
            $item = get_post($attachment);
            $assets[$attachment] = $item ? [$item->post_title,$item->post_excerpt,$item->post_modified_gmt,
                get_post_meta($attachment,'_wp_attachment_image_alt',true),get_post_meta($attachment,'_wp_attached_file',true),
                wp_get_attachment_metadata($attachment)] : null;
        }
        $parts[] = [$row->post_id,$row->generation,$values,$assets];
    }
    return hash('sha256',serialize($parts));
}
function reviewer(int $id): void {
    $row = edition($id);
    $source = $row ? partner($row) : null;
    if (!$source || $row->is_source || !current_user_can('publish_posts') || !current_user_can('edit_post',$id) ||
        !current_user_can('edit_post',(int)$source->post_id)) throw new RuntimeException('Editorial approval permission required.');
}
function approve_translation(int $id,string $seen): void {
    global $wpdb;
    reviewer($id);
    if (!hash_equals(review_stamp($id),$seen) || !trim(get_post_field('post_content',$id,'raw'))) throw new RuntimeException('Review the latest nonempty translation.');
    if ($wpdb->update(pair_table(),['approved'=>$seen,'reviewer_id'=>get_current_user_id()],['post_id'=>$id]) === false) throw new RuntimeException('Approval save failed.');
}
add_action('wp_restore_post_revision',static function($id) {
    global $wpdb;
    $wpdb->query($wpdb->prepare('UPDATE '.pair_table().' SET generation=generation+1 WHERE post_id=%d',$id));
});
add_filter('wp_insert_post_data',static function($data,$arr) {
    if ($data['post_type'] === 'post' && !empty($arr['ID']) && $data['post_status'] === 'publish') {
        $row = edition((int)$arr['ID']);
        if ($row && !$row->is_source) $data['post_status'] = 'draft';
    }
    return $data;
},99,2);

function release_translation(int $id,bool $cron=false): int {
    global $wpdb;
    if ($wpdb->query('START TRANSACTION') === false) throw new RuntimeException('Cannot start release.');
    try {
        $wpdb->get_results($wpdb->prepare('SELECT post_id FROM '.pair_table().' WHERE post_id=%d FOR UPDATE',$id));
        $public = write_release($id,$cron);
        if ($wpdb->query('COMMIT') === false) throw new RuntimeException('Cannot commit release.');
        return $public;
    } catch (\Throwable $error) {
        $wpdb->query('ROLLBACK');
        $row = edition($id);
        if ($row && $row->public_id) clean_post_cache($row->public_id);
        throw $error;
    }
}
function write_release(int $id,bool $cron): int {
    global $wpdb;
    if (!$cron) reviewer($id);
    $target = edition($id);
    $source = $target ? partner($target) : null;
    if (!$target || $target->is_source || !$source || get_post_status($source->post_id) !== 'publish' ||
        post_password_required_for_pair((int)$source->post_id) || !hash_equals($target->approved,review_stamp($id))) {
        throw new RuntimeException('Release requires a public original and current approval.');
    }
    $table = pair_table();
    if ($cron && (!user_can($target->reviewer_id,'publish_posts') || !user_can($target->reviewer_id,'edit_post',$id) ||
        !user_can($target->reviewer_id,'edit_post',$source->post_id))) throw new RuntimeException('Reviewer access changed.');
    [$fields,$meta,$terms] = editorial_values($id);
    $public = (int)$target->public_id;
    if (!$public) {
        $public = wp_insert_post(wp_slash(['post_title'=>$fields['post_title'],'post_name'=>sanitize_title($fields['post_title']).'-'.strtolower($target->lang), 'post_status'=>'draft']),true);
        if (is_wp_error($public)) throw new RuntimeException($public->get_error_message());
        $claimed = $wpdb->query($wpdb->prepare("UPDATE $table SET public_id=%d WHERE post_id=%d AND public_id IS NULL",$public,$id));
        if ($claimed !== 1) {
            wp_delete_post($public,true);
            throw new RuntimeException('Release conflict. Reload the pair.');
        }
    }
    if (!get_post($public) || get_post_status($public) === 'trash') throw new RuntimeException('Restore the release record first.');
    foreach ($terms as $tax=>$ids) {
        $result = wp_set_object_terms($public,$ids,$tax);
        if (is_wp_error($result)) throw new RuntimeException($result->get_error_message());
    }
    foreach ($meta as $key=>$value) {
        if ($value === '' || $value === false) delete_post_meta($public,$key);
        else update_post_meta($public,$key,wp_slash($value));
    }
    if (!hash_equals($target->approved,review_stamp($id))) throw new RuntimeException('An edition changed while releasing.');
    $result = wp_update_post(wp_slash($fields+['ID'=>$public,'post_status'=>'publish']),true);
    if (is_wp_error($result)) throw new RuntimeException($result->get_error_message());
    if (get_post_status($public) !== 'publish') throw new RuntimeException('WordPress did not publish the translation.');
    if (get_post_status($id) === 'future') {
        $parked = wp_update_post(['ID'=>$id,'post_status'=>'draft'],true);
        if (is_wp_error($parked)) throw new RuntimeException($parked->get_error_message());
        wp_clear_scheduled_hook('publish_future_post',[$id]);
    }
    delete_post_meta($id,'_amit_release_error');
    return $public;
}
function release_pair(int $target,string $seen): int {
    reviewer($target);
    $row = edition($target);
    $source = (int)partner($row)->post_id;
    if (!hash_equals(review_stamp($target),$seen) || !hash_equals($row->approved,$seen) ||
        !in_array(get_post_status($source),['draft','pending','publish'],true) || post_password_required_for_pair($source)) {
        throw new RuntimeException('Review both editions before releasing the pair.');
    }
    if (get_post_status($source) !== 'publish') {
        $result = wp_update_post(['ID'=>$source,'post_status'=>'publish'],true);
        if (is_wp_error($result) || get_post_status($source) !== 'publish') throw new RuntimeException('Original was not released. Check its status.');
    }
    try {
        return release_translation($target);
    } catch (RuntimeException $error) {
        throw new RuntimeException('Original is live. Translation release is pending. '.$error->getMessage());
    }
}
function post_password_required_for_pair(int $id): bool {
    return (string)get_post_field('post_password',$id,'raw') !== '';
}
function publish_due_edition($id): void {
    $row = edition((int)$id);
    if (!$row || $row->is_source) {
        check_and_publish_future_post($id);
        return;
    }
    $post = get_post($id);
    if (!$post || $post->post_status !== 'future') return;
    $due = strtotime($post->post_date_gmt.' UTC');
    if ($due > time()) {
        wp_schedule_single_event($due,'publish_future_post',[$id]);
        return;
    }
    try {
        release_translation($id,true);
    } catch (RuntimeException $error) {
        update_post_meta($id,'_amit_release_error',$error->getMessage());
    }
    wp_update_post(['ID'=>$id,'post_status'=>'draft']);
}
remove_action('publish_future_post','check_and_publish_future_post');
add_action('publish_future_post',__NAMESPACE__.'\publish_due_edition');
// Keep the native future post and UTC timestamp. Only the translation callback may release it.
// A disabled plugin leaves a private scheduled edition with no executable release callback.
add_filter('schedule_event',static function($event) {
    if ($event && $event->hook === 'publish_future_post') {
        $row = edition((int)($event->args[0] ?? 0));
        if ($row && !$row->is_source) {
            $event->hook = 'amit_publish_reviewed_translation';
            wp_clear_scheduled_hook($event->hook,$event->args);
        }
    }
    return $event;
});
add_action('amit_publish_reviewed_translation',__NAMESPACE__.'\publish_due_edition');
add_action('transition_post_status',static function($new,$old,$post) {
    if ($old === 'future' && $new !== 'future') wp_clear_scheduled_hook('amit_publish_reviewed_translation',[(int)$post->ID]);
},10,3);
add_filter('map_meta_cap',static function($caps,$cap,$user,$args) {
    global $wpdb;
    if ($cap === 'edit_post' && !empty($args[0]) && $wpdb->get_var($wpdb->prepare('SELECT post_id FROM '.pair_table().' WHERE public_id=%d',$args[0]))) return ['do_not_allow'];
    return $caps;
},20,4);

function touch_edition(int $id): void {
    global $wpdb;
    $wpdb->query($wpdb->prepare('UPDATE '.pair_table().' SET generation=generation+1 WHERE post_id=%d',$id));
}
add_action('post_updated',static function($id,$after,$before) {
    if ($after->post_type !== 'post') return;
    foreach (['post_title','post_content','post_excerpt','post_author','post_password'] as $key) {
        if ($after->$key !== $before->$key) { touch_edition($id); return; }
    }
    if ($after->post_status === 'trash' || $before->post_status === 'trash') touch_edition($id);
},10,3);
foreach (['added_post_meta','updated_post_meta','deleted_post_meta'] as $action) {
    add_action($action,static function($unused,$id,$key) {
        if ($key === '_thumbnail_id' || (str_starts_with($key,'_amit_') && $key !== '_amit_release_error')) touch_edition($id);
    },10,3);
}
add_action('set_object_terms',static function($id,$terms,$ids,$tax,$append,$old) {
    if (get_post_type($id) !== 'post') return;
    $ids = array_map('intval',$ids); $old = array_map('intval',$old);
    sort($ids); sort($old);
    if ($ids !== $old) touch_edition($id);
},10,6);
add_filter('rest_pre_insert_post',static function($prepared,$request) {
    if (!is_wp_error($prepared) && $request->get_param('status') === 'publish' && $request->get_param('id')) {
        $row = edition((int)$request->get_param('id'));
        if ($row && !$row->is_source) return new \WP_Error('translation_review',__('Open Translation review to publish the saved edition.','amit-editorial'),['status'=>409]);
    }
    return $prepared;
},10,2);
require_once __DIR__.'/translation-review.php';

add_filter('pre_delete_post',static function($delete,$post) {
    $row = $post->post_type === 'post' ? edition($post->ID) : null;
    if ($row && ($row->public_id || ($row->is_source && (partner($row)->public_id ?? null)))) return false;
    return $delete;
},10,2);
add_action('deleted_post',static function($id,$post) {
    if ($post->post_type !== 'post') return;
    global $wpdb;
    $table = pair_table();
    $row = edition($id);
    if ($row && $row->is_source && ($other = partner($row))) {
        $wpdb->delete($table,['post_id'=>$other->post_id]);
        wp_clear_scheduled_hook('amit_publish_reviewed_translation',[(int)$other->post_id]);
        wp_update_post(['ID'=>(int)$other->post_id,'post_status'=>'draft']);
    }
    $wpdb->delete($table,['post_id'=>$id]);
    $wpdb->query($wpdb->prepare("UPDATE $table SET public_id=NULL,approved='' WHERE public_id=%d",$id));
},10,2);
