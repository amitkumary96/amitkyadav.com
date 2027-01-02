<?php
require 'wp-load.php';
switch ($argv[1]) {
case 'seed':
    $fixtures=[
        ['poet','rat-aur-tum','rat-aur-tum.md','hi',0,'publish'],
        ['poet','jo-soya-nahi','jo-soya-nahi.md','hi',0,'publish'],
        ['poet','recitation-check','recitation-check.md','hi-Latn',0,'draft'],
        ...array_map(fn($n)=>['story','fixture-series-part-'.$n,"fixture-series/ch-0$n.md",'en',$n,'draft'],[1,2,3]),
    ];
    foreach ($fixtures as [$category,$slug,$file,$lang,$chapter,$status]) {
        $input = file_get_contents("/src/src/content/$category/$file");
        [, $front,$body] = explode("---\n",str_replace("\r\n","\n",$input),3);
        preg_match('/^title:\s*(.+)$/m',$front,$title);
        preg_match('/^date:\s*(.+)$/m',$front,$date);
        $term = term_exists($category,'category') ?: wp_insert_term($category,'category',['slug'=>$category]);
        $body = '<!-- wp:verse --><pre class="wp-block-verse">'.esc_html(trim($body)).'</pre><!-- /wp:verse -->';
        $fields=['astro_path'=>"/$category/$slug/",'astro_lang'=>$lang,'astro_source'=>$front];
        if($chapter)$fields+=['series_name'=>'Fixture Series','series_order'=>$chapter];
        $id=wp_insert_post(wp_slash(['post_title'=>trim($title[1],'"'),'post_status'=>$status,
            'post_name'=>$slug,'post_content'=>$body,'post_date'=>gmdate('Y-m-d H:i:s',strtotime($date[1])),
            'post_category'=>[(int)$term['term_id']],'meta_input'=>$fields]),true);
        if(is_wp_error($id))throw new RuntimeException($id->get_error_message());
    }
    break;
case 'snapshot':
    $output=[];
    foreach(get_posts(['numberposts'=>-1,'post_status'=>['draft','publish'],'orderby'=>'ID','order'=>'ASC']) as $post){
        $output[]=['post'=>get_object_vars($post),'category'=>wp_get_post_categories($post->ID),'source'=>get_post_meta($post->ID,'astro_source',true),'thumbnail'=>get_post_thumbnail_id($post->ID)];
    }
    echo hash('sha256',serialize([$output,get_option('permalink_structure')]))."\n";
    break;
case 'verify':
    require_once WP_PLUGIN_DIR.'/amit-editorial/amit-editorial.php';
    \AmitEditorial\register_content();
    wp_set_current_user(0);
    $chapters=[];
    foreach(get_posts(['numberposts'=>-1,'post_status'=>['draft','publish'],'meta_key'=>'_amit_legacy_path']) as $post){
        $id=$post->ID;
        if(get_post_meta($id,'_amit_language',true)!==get_post_meta($id,'astro_lang',true)) exit(3);
        if($chapter=get_post_meta($id,'_amit_chapter',true))$chapters[]=(int)$chapter;
        $result=rest_do_request(new WP_REST_Request('GET','/wp/v2/posts/'.$id));
        if($post->post_status==='draft' && $result->get_status()<400)exit(4);
        if(str_contains(wp_json_encode($result->get_data()),'_amit_'))exit(5);
    }
    sort($chapters);
    if($chapters!==[1,2,3])exit(6);
    echo "Language, ordered chapters and anonymous REST privacy verified\n";
    break;
case 'edit':
    $post=get_posts(['numberposts'=>1,'meta_key'=>'_amit_legacy_path','post_status'=>'draft'])[0];
    wp_update_post(wp_slash(['ID'=>$post->ID,'post_title'=>'New author edit after the migration']));
    break;
}
