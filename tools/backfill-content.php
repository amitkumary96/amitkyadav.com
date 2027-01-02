<?php
/** Additive legacy metadata backfill. Run from the WordPress root on an isolated clone. */
declare(strict_types=1);

if (PHP_SAPI !== 'cli') exit(1);
ob_start();
require getcwd().'/wp-load.php';
fwrite(STDERR, ob_get_clean());
if (wp_get_environment_type() !== 'local' ||
    !in_array(wp_parse_url(home_url(), PHP_URL_HOST), ['localhost','127.0.0.1'], true) ||
    !preg_match('~^(localhost|127[.]0[.]0[.]1)(:[0-9]{1,5})?$~D', DB_HOST)) {
    fwrite(STDERR, "Use an isolated local WordPress clone.\n");
    exit(2);
}
require_once WP_PLUGIN_DIR.'/amit-editorial/amit-editorial.php';
\AmitEditorial\register_content();

function build_manifest(): array {
    $rows = [];
    $skipped = 0;
    $posts = get_posts([
        'post_status'=>['publish','draft','private','pending','future'],
        'numberposts'=>-1, 'orderby'=>'ID', 'order'=>'ASC',
    ]);
    foreach ($posts as $post) {
        $id = $post->ID;
        $path = get_post_meta($id,'astro_path',true);
        if ($path === '') {
            $skipped++;
            continue;
        }
        $lang = get_post_meta($id,'astro_lang',true);
        $series = get_post_meta($id,'series_name',true);
        $chapter = get_post_meta($id,'series_order',true);
        $attachment = (int)get_post_thumbnail_id($id);
        $parts = explode('/',trim($path,'/'));
        $section = $parts[0] ?? '';
        $categories = wp_get_post_categories($id,['fields'=>'slugs']);
        $primary = array_values(array_intersect($categories,array_keys(\AmitEditorial\SECTIONS)));

        if (!preg_match('~^/(engineer|poet|story|life)/[^/?#]+/$~uD',$path) ||
            $primary !== [$section] || !\AmitEditorial\language($lang) ||
            ($attachment && get_post_type($attachment)!=='attachment') ||
            (($series === '') !== ($chapter === '')) ||
            ($chapter !== '' && !preg_match('/^[1-9][0-9]*$/D',(string)$chapter))) {
            throw new RuntimeException("Invalid or ambiguous legacy record for post $id");
        }
        if (isset($rows[$path])) throw new RuntimeException("Duplicate source path $path");

        $fields = ['legacy_path'=>$path,'section'=>$section,'language'=>$lang];
        if ($series !== '') {
            $fields['series'] = \AmitEditorial\text($series);
            $fields['chapter'] = (int)$chapter;
        }
        $source = array_merge(
            [$id,$path,$lang,$section,$series,$chapter,$attachment,get_post_meta($id,'astro_source',true)],
            array_map(fn($field)=>$post->$field,['post_title','post_content','post_excerpt','post_status','post_date','post_date_gmt','post_name','post_modified_gmt'])
        );
        $checksum = hash('sha256',serialize($source));
        $receipt = get_post_meta($id,'_amit_migration_receipt',true);
        $status = $receipt === $checksum ? 'already_applied' : 'ready';
        if ($receipt !== '' && $receipt !== $checksum) $status = 'conflict';
        foreach ($fields as $field=>$expected) {
            $present = metadata_exists('post',$id,'_amit_'.$field);
            $actual = get_post_meta($id,'_amit_'.$field,true);
            if (($present && (string)$actual !== (string)$expected) ||
                ($receipt !== '' && !$present)) $status = 'conflict';
        }
        $rows[$path] = ['post'=>$id,'attachment'=>$attachment,'checksum'=>$checksum,'status'=>$status,'fields'=>$fields];
    }
    ksort($rows);
    return ['version'=>1,'skipped_unmarked'=>$skipped,'records'=>$rows];
}

try {
    $manifest = build_manifest();
    $action = $argv[1] ?? 'plan';
    if ($action === 'plan') {
        echo json_encode($manifest, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR)."\n";
        exit(0);
    }
    if ($action !== 'apply' || empty($argv[2])) throw new RuntimeException('Usage: plan | apply MANIFEST');
    $approved = json_decode(file_get_contents($argv[2]),true,512,JSON_THROW_ON_ERROR);
    if ($approved !== $manifest) throw new RuntimeException('Current source or target changed. Review a fresh manifest.');
    foreach ($manifest['records'] as $path=>$row) {
        if ($row['status']==='conflict') throw new RuntimeException("Conflict for $path");
    }
    $written = 0;
    foreach ($manifest['records'] as $row) {
        if ($row['status']!=='ready') continue;
        foreach ($row['fields'] as $key=>$value) {
            $meta = '_amit_'.$key;
            if (!metadata_exists('post',$row['post'],$meta) && !add_post_meta($row['post'],$meta,wp_slash($value),true)) {
                throw new RuntimeException("Unable to save $meta");
            }
        }
        if (!add_post_meta($row['post'],'_amit_migration_receipt',$row['checksum'],true)) {
            throw new RuntimeException('Unable to save migration receipt');
        }
        $written++;
    }
    echo "Applied $written records\n";
} catch (Throwable $e) {
    fwrite(STDERR,$e->getMessage()."\n");
    exit(1);
}
