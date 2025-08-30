<?php get_header(); ?>

<div class="news">
	<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
	<div id="content_other">
		<section class="other_section">
			<div class="other_section_inr">
				<div class="area_newsleft">
					<h3><?php the_title(); ?></h3>
					<p><?php the_content(); ?></p>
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
		<?php endwhile; endif; ?>
	</div>
</div>


<?php get_footer(); ?>