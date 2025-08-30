<?php get_header(); ?>
<div id="result-wrap">

<?php
global $wp_query;
$total_results = $wp_query->found_posts;
$search_query = get_search_query();
?>
<p class="result">「<?php echo $search_query; ?>」の検索結果<span>（<?php echo $total_results; ?>件）</span></p>

<?php /*?>検索内容に該当するものがあった場合<?php */?>
<?php if( $total_results >0 ): ?>
<div id="result-list">
	<div class="item_content">
		<div class="item_wrap">


<?php $search_query = new WP_Query( array( 'post_type' => get_query_var( 'post_type', 'items' ), 'paged' => get_query_var( 'paged', 1 ), 's' => get_search_query() ) ); ?>
<?php if(have_posts()):	while(have_posts()): the_post(); ?>
			<a href="<?php the_permalink(); ?>" class="block">
						<?php $images = get_field('img'); if( $images ): ?>
						<?php foreach( $images as $image ): ?>
						<div class="imgwrap"><img src="<?php echo $image['url']; ?>" alt=""></div>
						<?php break; ?>
						<?php endforeach; ?>
						<?php endif; ?>
				<h3 class="item_title"><?php the_title(); ?></h3>
			</a>
			<?php wp_reset_postdata(); ?>


<?php endwhile; endif; ?>
		</div>
	</div>
<!-- /#result-list --></div>
<!-- /#result-wrap --></div>

<?php /*?>wp_pagenavi用の記述※不要であれば削除<?php */?>
<?php if(function_exists('wp_pagenavi')){
wp_pagenavi(array('query'=>$wp_query));
}
?>
<?php wp_reset_postdata(); ?>

<?php /*?>検索内容に該当するものがなかった場合<?php */?>
<?php else: ?>
<div id="result-list">
<p class="result2">「<?php echo $search_query; ?> 」に一致する情報は見つかりませんでした。</p>
<div class="form"><?php get_search_form(); ?></div>
<!-- /#result-list --></div>
<!-- /#result-wrap --></div>

<?php endif; ?>

<?php get_footer(); ?>