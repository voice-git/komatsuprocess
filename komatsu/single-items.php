<?php get_header(); ?>
	
	<div class="content-item">
		 <div class="item-inner">
			 <div class="title-area">
				 <?php if (have_posts()) :while ( have_posts() ) : the_post(); ?>
				 <?php
					$terms = get_the_terms( $post->ID, 'items_cat');
					if($terms){
						foreach ( $terms as $term ){
							echo '<div class="cat-name '.$term->slug, ' items_cat'.'">'.$term->name.'</div>'; //タームのリンク
						}
					}
					?>
					<?php
					$terms = get_the_terms( $post->ID, 'items_use');
					if($terms){
						foreach ( $terms as $term ){
							echo '<div class="cat-name '.$term->slug, ' items_use'.'">'.$term->name.'</div>'; //タームのリンク
						}
					}
					?>
				 <h1 class="item-name"><?php the_title(); ?></h1>
			 </div>
			 <div class="detail-area">
				 <div class="img-area">
					 <div class="main-img_area mainImage">
						 <?php $images = get_field('img'); if( $images ): ?>
				<?php foreach( $images as $image ): ?>
						 <img class="" src="<?php echo $image['url']; ?>" alt="">
						 <?php break; ?>
				<?php endforeach; ?>
				<?php endif; ?>
				
					 </div>
					 <div class="sub-img_area thumbnails">
						 <?php $images = get_field('img'); if( $images ): ?>
						 <?php foreach( $images as $image ): ?>
						 <span class="chi-img"><img class="" src="<?php echo $image['url']; ?>" alt=""></span>
						 <?php endforeach; ?>
						 <?php endif; ?>
					 </div>
				 </div>
				 <div class="relation-area">
					 <?php if(have_rows('類似商品リンク')): ?>
				<?php while(have_rows('類似商品リンク')): the_row(); ?>
					 <div class="box-1">
						 <p class="relation-title"><?php the_sub_field('項目名'); ?></p>
						 
						 <?php if(have_rows('オプション詳細')): ?>
				<?php while(have_rows('オプション詳細')): the_row(); ?>
				<?php
					$terms = get_the_terms( $post->ID, 'items_cat');
					if($terms){
						foreach ( $terms as $term ){
								echo ('<a href="') ;
								echo (the_sub_field('url')) ;
								echo ('" class="relatuon-box ') ;
								echo ($term->slug);
								echo ('">'); //タームのリンク
								echo (the_sub_field('なまえ'));
								echo ('</a>'); //タームのリンク
						}
					}
					?>
<!-- 						 <a href="<?php the_sub_field('url'); ?>" class="relatuon-box"><?php the_sub_field('なまえ'); ?></a> -->
						 <?php endwhile; ?>
				<?php endif; ?>
				
					 </div>
					 <?php endwhile; ?>
				<?php endif; ?>
				 </div>
				 <div class="item-detail-area">
					 <div class="detail-top">
<!-- 						 <p class="text-1">¥10,000以上の購入で送料無料</p> -->
						 <a class="text-2" href="https://komatsuprocess.shop-pro.jp/?mode=sk#delivery" target="_blank;" style="border-top: none;">送料についてはこちら</a>
						 <p class="text-3">出荷：代金お支払い後、7営業日以内（土日祝除く）に出荷致します。</p>
					 </div>
					 <div class="detail-bottom">
						 <?php if( get_field('カラーミーコード') ) { echo get_field('カラーミーコード', false, false); } ?>
					 </div>
				 </div>
			 </div>
			 <div class="place-list">
				<?php if(have_rows('テーブル')): ?>
				<?php while(have_rows('テーブル')): the_row(); ?>
				<div class="table-area">
				<p><?php the_sub_field('title'); ?></p>
				<?php the_sub_field('table'); ?>
				</div>
				<?php endwhile; ?>
				<?php endif; ?>
			 </div>
			 <div class="item-explan">
				 
				<?php $text_field = get_field('この商品について'); ?>
				<h2>この商品について</h2>
				 <p><?php echo $text_field; ?></p>
			 </div>
			 <?php if( get_field('取説pdf') ) { ?>
			 <div class="download-area">
				 <a class="download" href="<?php the_field('取説pdf'); ?>" download>取り扱い説明書ダウンロード</a>
			 </div>
			 <?php } ?>
			 <div class="recommend-area">
				 <h2>オススメ製品</h2>
				 <div class="rec-list">
					  <?php if(have_rows('おすすめ')): ?>
							 	<?php while(have_rows('おすすめ')): the_row(); ?>
					 <div class="rec-item">
						
						 <div class="rec-item-img">
							 <a href="<?php the_sub_field('url2'); ?>"><img class="" src="<?php $imgid = get_sub_field('商品画像');$img = wp_get_attachment_image_src( $imgid , 'full' ) ;echo $img[0]; ?>" alt=""></a>
						 </div>
						 <p class="rec-item-name"><?php the_sub_field('商品名'); ?></p>
					 </div>
					 <?php endwhile; ?>
				<?php endif; ?>
				 </div>
			 </div>
			 
			 <?php endwhile; endif; ?>

		 </div>
	</div>
	
<div id="content_detail">
<?php
if(has_term('art','items_name')):
?>
		<?php get_template_part('inc/art'); ?>
	
<?php elseif(has_term('chikukosticker','items_name')): ?>

		<?php get_template_part('inc/chikuko'); ?>

<?php elseif(has_term('chain','items_name')): ?>

		<?php get_template_part('inc/chain'); ?>


<?php elseif(has_term('rope','items_name')): ?>

		<?php get_template_part('inc/rope'); ?>


<?php elseif(has_term('mark','items_name')): ?>

		<?php get_template_part('inc/mark'); ?>


<?php elseif(has_term('marker','items_name')): ?>

		<?php get_template_part('inc/marker'); ?>



<?php elseif(has_term('ninja','items_name')): ?>

		<?php get_template_part('inc/ninja'); ?>


<?php elseif(has_term('ninjaseat','items_name')): ?>

		<?php get_template_part('inc/ninja'); ?>


<?php elseif(has_term('no1','items_name')): ?>

		<?php get_template_part('inc/no1'); ?>


<?php elseif(has_term('pikala','items_name')): ?>

		<?php get_template_part('inc/pikala'); ?>

<?php elseif(has_term('brightcoat','items_name')): ?>

		<?php get_template_part('inc/brightcoat'); ?>


<?php elseif(has_term('night','items_name')): ?>

		<?php get_template_part('inc/night'); ?>


<?php elseif(has_term('chikukoseat','items_name')): ?>

		<?php get_template_part('inc/chikuko'); ?>


<?php elseif(has_term('reflection','items_name')): ?>

		<?php get_template_part('inc/reflection'); ?>


<?php elseif(has_term('chikuko','items_name')): ?>

		<?php get_template_part('inc/chikuko'); ?>


<?php elseif(has_term('keiko','items_name')): ?>

		<?php get_template_part('inc/keiko'); ?>


<?php elseif(has_term('printcutting','items_name')): ?>

		<?php get_template_part('inc/printcutting'); ?>
		

<?php elseif(has_term('ninjasheet','items_name')): ?>

		<?php get_template_part('inc/ninjasheet'); ?>



<?php endif; ?>

<?php $gpt=get_post_type(); ?>

</div>	
	
<?php get_footer(); ?>
