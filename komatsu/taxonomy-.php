<?php
$paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
$taxonomy_name  = get_query_var('taxonomy');
$tax_posts = get_posts(array('post_type' => get_post_type(), 'taxonomy' => $taxonomy_name, 'term' => $taxonomy->slug ) );
$term_var = get_query_var( 'term' );
$myQuery = new WP_Query();
$param = array(
    'paged' => $paged,
    'posts_per_page' => '表示件数',
    'post_type' => 'カスタム投稿タイプ名',
    'taxonomy' => $taxonomy_name,
    'term' => $term_var,
    'meta_query' =>  array(
    array(
        'key' => 'カスタムフィールドの名称',
        'value' => 'ON'
    )
    )
);
	$myQuery->query($param);
?>
<?php if($myQuery->have_posts()): while($myQuery->have_posts()) : $myQuery->the_post(); ?>
ループ内記述
<?php endwhile; endif; ?>
<?php wp_reset_postdata(); ?>