<?php
/**
 * Plugin Name: REVOLD Editorial Publication Type
 * Description: Explicit editorial classification for new/reviewed posts; no bulk reclassification.
 * Version: 1.0.1
 */
if (!defined('ABSPATH')) { exit; }
function rvblog_editorial_types() {
    return [''=>'Unclassified (review required)','news'=>'News','analysis'=>'Analysis',
        'opinion'=>'Opinion','investigation'=>'Investigation','research'=>'Research',
        'tutorial'=>'Tutorial','explainer'=>'Explainer','editorial'=>'Editorial','tracker'=>'Tracker (living news)'];
}
function rvblog_editorial_type_clean($value) {
    $value = strtolower(trim((string)$value));
    return array_key_exists($value,rvblog_editorial_types()) ? $value : '';
}
function rvblog_editorial_graph($graph,$type) {
    if (!is_array($graph) || $type === '' || !array_key_exists($type,rvblog_editorial_types())) { return $graph; }
    $article_types=['Article','NewsArticle','BlogPosting','TechArticle','AnalysisNewsArticle','OpinionNewsArticle'];
    foreach ($graph as &$piece) {
        if (!is_array($piece) || !isset($piece['@type'])) { continue; }
        $types=(array)$piece['@type'];
        if (!array_intersect($types,$article_types)) { continue; }
        $new=in_array($type,['news','tracker'],true)?'NewsArticle':'Article';
        $types=array_values(array_unique(array_merge(array_diff($types,$article_types),[$new])));
        $piece['@type']=count($types)===1?$types[0]:$types;
    }
    unset($piece);
    return $graph;
}
add_action('init',function(){
    register_post_meta('post','_revold_editorial_type',[
        'type'=>'string','single'=>true,'default'=>'',
        'sanitize_callback'=>'rvblog_editorial_type_clean',
        'auth_callback'=>function($allowed,$key,$post_id){return current_user_can('edit_post',(int)$post_id);},
        'show_in_rest'=>['schema'=>['type'=>'string','enum'=>array_keys(rvblog_editorial_types())]]
    ]);
});
add_action('add_meta_boxes_post',function(){
    add_meta_box('rvblog-editorial-type','REVOLD Editorial Type',function($post){
        wp_nonce_field('rvblog_editorial_type_save','rvblog_editorial_type_nonce');
        $current=rvblog_editorial_type_clean(get_post_meta($post->ID,'_revold_editorial_type',true));
        echo '<label for="rvblog-editorial-type-select">Publication type</label><br>';
        echo '<select id="rvblog-editorial-type-select" name="rvblog_editorial_type">';
        foreach(rvblog_editorial_types() as $value=>$label) {
            echo '<option value="'.esc_attr($value).'" '.selected($current,$value,false).'>'.esc_html($label).'</option>';
        }
        echo '</select><p>Only <strong>news</strong> and <strong>tracker</strong> enter the Google News sitemap and /feed/gn/. Explainers stay in Search (not the News magnet).</p>';
    },'post','side','default');
});
add_action('save_post_post',function($post_id){
    if (wp_is_post_revision($post_id)||wp_is_post_autosave($post_id)||!current_user_can('edit_post',$post_id)) {return;}
    if (!isset($_POST['rvblog_editorial_type_nonce'],$_POST['rvblog_editorial_type'])||!is_string($_POST['rvblog_editorial_type_nonce'])||!is_string($_POST['rvblog_editorial_type'])){return;}
    if (!wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['rvblog_editorial_type_nonce'])),'rvblog_editorial_type_save')){return;}
    update_post_meta($post_id,'_revold_editorial_type',rvblog_editorial_type_clean(wp_unslash($_POST['rvblog_editorial_type'])));
});
add_filter('wpseo_schema_graph',function($graph){
    if (!is_singular('post')) {return $graph;}
    return rvblog_editorial_graph($graph,rvblog_editorial_type_clean(get_post_meta(get_queried_object_id(),'_revold_editorial_type',true)));
},100);
