<?php
/*
Template Name: archive_all
*/
?>
<?php get_header(); ?>

<div class="news">
	<div class="news_top">
		<div class="other_top_inr">
			<div class="area">
				<h2><img src="<?php echo get_template_directory_uri(); ?>/assets/news_img/h2_news.png" width="218" height="92" alt="NEWS ニュース"></h2>
			</div>
			<div class="texture"></div>
		</div>
	</div>
	<div id="content_other">
		<section class="other_section">
			<div class="other_section_inr">
				<div class="area_newsleft">
					<?php query_posts('posts_per_page=10'); if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
					<a href="<?php the_permalink(); ?>"><p><?php the_time(get_option('date_format')); ?>　<?php the_title(); ?></p></a>
					<?php endwhile; endif; ?>
				</div>
				<div class="area_newsright pc">
					<img class="online" src="<?php echo get_template_directory_uri(); ?>/assets/news_img/news_archive.jpg" width="95" height="13" alt="ARCHIVE">
					<?php wp_get_archives('type=monthly'); ?>
				</div>
			</div>
			<p class="newslist sp"><a href="archive_all">ニュース一覧</a></p>
			<div class="area_newsright sp">
				<img class="online" src="<?php echo get_template_directory_uri(); ?>/assets/news_img/news_archive.jpg" width="95" height="13" alt="ARCHIVE">
				<?php wp_get_archives('type=monthly'); ?>
			</div>
		</section>
	</div>
</div>

<?php get_footer(); ?>