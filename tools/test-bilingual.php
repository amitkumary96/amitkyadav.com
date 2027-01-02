<?php
require 'wp-load.php';
use function AmitEditorial\{create_translation,approve_translation,release_translation,review_stamp,edition,partner};
if (PHP_SAPI !== 'cli' || wp_get_environment_type() !== 'local' || wp_parse_url(home_url(),PHP_URL_HOST) !== '127.0.0.1' ||
    !preg_match('/^127\.0\.0\.1(:[0-9]+)?$/D',DB_HOST)) exit(2);
function ok($value,$name) {
    if (!$value) throw new RuntimeException("Failed: $name");
    echo "PASS $name\n";
}
function denied($fn,$name) {
    try { $fn(); } catch (RuntimeException $error) { ok(true,$name); return; }
    ok(false,$name);
}
$admin = get_user_by('login',getenv('LAB_USER'));
wp_set_current_user($admin->ID);
if (($argv[1] ?? '') === 'race') {
    echo create_translation((int)$argv[2],'hi');
    exit;
}
$source = wp_insert_post(['post_title'=>'Local AI brief','post_content'=>'Original','post_status'=>'draft','meta_input'=>['_amit_language'=>'en','_amit_section'=>'engineer']]);
$id = create_translation($source,'hi');
ok(create_translation($source,'hi') === $id && (int)partner(edition($id))->post_id === $source,'reciprocal and repeatable pair');
denied(fn()=>create_translation($source,'en'),'same language refused');
wp_update_post(['ID'=>$source,'post_status'=>'publish']);
ok(get_post_status($source)==='publish' && get_post_status($id)==='draft','original publishes independently');
wp_update_post(['ID'=>$id,'post_content'=>'पहला संस्करण','post_status'=>'publish']);
ok(get_post_status($id)==='draft','ordinary publish keeps working copy private');
denied(fn()=>release_translation($id),'unapproved release blocked');
$seen = review_stamp($id);
wp_set_current_user(0);
denied(fn()=>approve_translation($id,$seen),'anonymous approval blocked');
$r=rest_do_request('/wp/v2/posts/'.$id);
ok($r->get_status()>=400,'anonymous REST excludes translation draft');
wp_set_current_user($admin->ID);
update_post_meta($source,'_amit_summary','Updated summary');
denied(fn()=>approve_translation($id,$seen),'outdated review screen refused');
approve_translation($id,review_stamp($id));
$public=release_translation($id);
ok(get_post_status($public)==='publish' && get_post_field('post_content',$public,'raw')==='पहला संस्करण','approved edition published');
ok(!current_user_can('edit_post',$public),'public snapshot protected from direct editor changes');
wp_update_post(['ID'=>$id,'post_content'=>'दूसरा संस्करण']);
denied(fn()=>release_translation($id),'edited translation needs new approval');
ok(get_post_field('post_content',$public,'raw')==='पहला संस्करण','last approved edition remains visible');
$approvalBeforeAutosave = review_stamp($id);
$autosaveRequest = new WP_REST_Request('POST','/wp/v2/posts/'.$source.'/autosaves');
$autosaveRequest->set_param('title','Uncommitted source autosave');
$savedTarget = $id;
$autosave = rest_do_request($autosaveRequest);
$id = $savedTarget;
ok($autosave->get_status() < 300 && get_post_field('post_title',$source,'raw')==='Local AI brief' &&
    review_stamp($id)===$approvalBeforeAutosave,'Gutenberg autosave does not change the saved published source');
$rev=wp_save_post_revision($id);
if (!$rev) $rev=array_key_first(wp_get_post_revisions($id));
approve_translation($id,review_stamp($id));
wp_restore_post_revision($rev);
denied(fn()=>release_translation($id),'native revision restore invalidates approval');
function schedule_due($id) {
    global $wpdb;
    $future=gmdate('Y-m-d H:i:s',time()+7200);
    wp_update_post(['ID'=>$id,'post_status'=>'future','post_date'=>get_date_from_gmt($future),'post_date_gmt'=>$future,'edit_date'=>true]);
    ok(get_post_status($id)==='future' && wp_next_scheduled('amit_publish_reviewed_translation',[$id]) && !wp_next_scheduled('publish_future_post',[$id]),'native UTC event registered');
    do_action('amit_publish_reviewed_translation',$id);
    ok(get_post_status($id)==='future','early cron leaves schedule intact');
    $wpdb->update($wpdb->posts,['post_date_gmt'=>gmdate('Y-m-d H:i:s',time()-5)],['ID'=>$id]);
    clean_post_cache($id);
    do_action('amit_publish_reviewed_translation',$id);
}
approve_translation($id,review_stamp($id));
wp_set_post_tags($source,['changed']);
schedule_due($id);
ok(get_post_status($id)==='draft' && get_post_meta($id,'_amit_release_error',true) && get_post_field('post_content',$public,'raw')==='पहला संस्करण','stale scheduled release held');
approve_translation($id,review_stamp($id));
schedule_due($id);
ok(get_post_status($id)==='draft' && (int)edition($id)->public_id===$public && get_post_field('post_content',$public,'raw')===get_post_field('post_content',$id,'raw'),'due approved revision updates same public edition');
wp_trash_post($id);
denied(fn()=>release_translation($id),'trashed working edition blocked');
wp_untrash_post($id);
ok(create_translation($source,'hi')===$id,'restored pair retains identity');

foreach (['hi','hi-Latn'] as $lang) {
    $original=wp_insert_post(['post_title'=>'कविता','post_content'=>'रात','meta_input'=>['_amit_language'=>$lang]]);
    $english=create_translation($original,'en');
    ok(get_post_status($english)==='draft' && get_post_field('post_content',$english,'raw')==='','poem starts with a blank private English edition: '.$lang);
}
wp_update_post(['ID'=>$english,'post_content'=>'An independently written English version']);
$checked=review_stamp($english);
denied(fn()=>\AmitEditorial\release_pair($english,$checked),'pair preflight blocks both before approval');
ok(get_post_status($original)==='draft','failed preflight leaves original private');
approve_translation($english,$checked);
$released=\AmitEditorial\release_pair($english,$checked);
ok(get_post_status($original)==='publish' && get_post_status($released)==='publish','approved pair releases both editions');
$asset=wp_insert_attachment(['post_title'=>'Local cover','post_mime_type'=>'image/png']);
update_post_meta($id,'_thumbnail_id',$asset);
approve_translation($id,review_stamp($id));
update_post_meta($asset,'_wp_attachment_image_alt','Updated cover description');
denied(fn()=>release_translation($id),'referenced attachment edit invalidates approval');
$guest=wp_insert_user(['user_login'=>'local_other_author','user_pass'=>wp_generate_password(),'role'=>'author']);
wp_set_current_user($guest);
denied(fn()=>approve_translation($id,review_stamp($id)),'other author cannot approve editors pair');
wp_set_current_user($admin->ID);
$recovery=wp_insert_post(['post_title'=>'Recovery fixture','post_content'=>'Source body','meta_input'=>['_amit_language'=>'en','_amit_section'=>'engineer']]);
$revised=create_translation($recovery,'hi');
wp_update_post(['ID'=>$revised,'post_title'=>'Recovery translated','post_content'=>'Reviewable body']);
$stamp=review_stamp($revised);
approve_translation($revised,$stamp);
$fail=static function($empty,$post) { return $empty || ($post['post_title']==='Recovery translated' && $post['post_status']==='publish'); };
add_filter('wp_insert_post_empty_content',$fail,99,2);
denied(fn()=>\AmitEditorial\release_pair($revised,$stamp),'simulated second write failure reports pending release');
ok(get_post_status($recovery)==='publish' && !edition($revised)->public_id,'original remains live and failed public clone is rolled back');
remove_filter('wp_insert_post_empty_content',$fail,99);
$retry=release_translation($revised);
ok(get_post_status($retry)==='publish' && release_translation($revised)===$retry,'retry releases once and reuses public ID');
ok(wp_delete_post($revised,true)===false,'deletion preserves a released pair');
wp_delete_post($retry,true);
denied(fn()=>release_translation($revised),'deleted public edition requires fresh approval');
approve_translation($revised,review_stamp($revised));
ok(release_translation($revised)!==$retry,'approved replacement recovers deleted release');

$parent=wp_insert_post(['post_type'=>'page','post_title'=>'Technology','post_name'=>'technology','post_status'=>'publish']);
wp_insert_post(['post_type'=>'page','post_title'=>'Collision page','post_name'=>'collision-fixture','post_parent'=>$parent,'post_status'=>'publish']);
$collision=wp_insert_post(['post_title'=>'Collision article','post_name'=>'collision-fixture','post_status'=>'publish','meta_input'=>['_amit_section'=>'engineer','_amit_language'=>'en']]);
ok(\AmitEditorial\public_path(get_post($collision))==='','existing page wins route collision');

$race=wp_insert_post(['post_title'=>'Concurrent fixture','meta_input'=>['_amit_language'=>'en']]);
echo "LOCAL_FIXTURES $race $id\n";
