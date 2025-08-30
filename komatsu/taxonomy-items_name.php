<?php get_header(); ?>

	<div class="taxtitle_wrap <?php $tax = get_taxonomy($taxonomy);echo $tax->name; ?>">
		<p class="tax_magic">MAGIC OF LIGHT</p>
		<h2 class="tax_title"><?php single_term_title(); ?></h2>
	</div>
	<div class="item_content">
		<div class="item_wrap">
			<?php
				$paged = get_query_var('paged') ? get_query_var('paged') : 1;
				$args = array(
					'posts_per_page' => 12, // 表示する投稿数
					'taxonomy' => 'items_name',
					'paged' => $paged,
					'term' => $term,           //タームのスラッグ
				);
				$the_query = new WP_Query($args); ?>
			<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
			<a href="<?php the_permalink(); ?>" class="block">
						<?php $images = get_field('img'); if( $images ): ?>
						<?php foreach( $images as $image ): ?>
						<div class="imgwrap"><img src="<?php echo $image['url']; ?>" alt=""></div>
						<?php break; ?>
						<?php endforeach; ?>
						<?php else: ?>
						<div class="imgwrap"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/tax/no_image.jpg" alt=""></div>
						<?php endif; ?>
				<h3 class="item_title"><?php the_title(); ?></h3>
			</a>
			<?php endwhile; ?>
			<div class="paging_wrap">
				<div class="paging_new">
					<?php if ( function_exists( 'pagination' ) ) :
						pagination( $the_query->max_num_pages, $paged );
						endif;
					 ?>					
				</div>
			</div>
			<?php wp_reset_postdata(); ?>
			<?php endif; wp_reset_query(); ?>
		</div>
	</div>




	<div class="top-area">
		<div class="product-area2">
			<div class="product-title">
				<video src="<?php echo get_template_directory_uri(); ?>/assets/images/common/product.mp4" loop autoplay muted playsinline></video>
				<p>小松プロセスのおすすめ商品</p>
			</div>
			<div class="product-flex">
				<div class="light-ninja">
					<div class="light-title">
						<p class="light">MAGIC OF LIGHT</p>
						<h2 class="title">NINJA INK</h2>
						<p class="txt">小松プロセスが開発した、<br>光に反応する不思議な特殊インク。<br>様々な素材に印刷可能。</p>
						<a href="/items_name/ninja/" class="button"><img class="" src="<?php echo get_template_directory_uri(); ?>/assets/images/top/cart_w.svg" width="" height="" alt="">NINJA INKの商品一覧へ</a>
					</div>
				</div>
				<div class="light-saiki">
					<div class="light-title">
						<p class="light">MAGIC OF LIGHT</p>
						<h2 class="title">再帰反射</h2>
						<p class="txt">社会の安全を支え、産業の意匠性を変える<br>光のテクノロジー。<br class="pc"><br class="pc"></p>
						<a href="/items_cat/item_mirror/" class="button"><img class="" src="<?php echo get_template_directory_uri(); ?>/assets/images/top/cart_w.svg" width="" height="" alt="">再帰反射の商品一覧へ</a>
					</div>
				</div>
				<div class="light-chikuko">
					<div class="light-title">
						<p class="light">MAGIC OF LIGHT</p>
						<h2 class="title">蓄 光</h2>
						<p class="txt">高輝度の蓄光技術。<br>インクやシートなど<br class="sp">様々なツールに光の魔法を。<br class="pc"><br class="pc"></p>
						<a href="/items_cat/item_chikuko/" class="button"><img class="" src="<?php echo get_template_directory_uri(); ?>/assets/images/top/cart_w.svg" width="" height="" alt="">蓄光の商品一覧へ</a>
					</div>
				</div>
			</div>
		</div>
		
		
		<div class="taxlink-area">
			<div class="category">
				<p class="title">CATEGORY</p>
				<p class="sub">カテゴリで選ぶ</p>
				<div class="termwrap">
					<?php $terms = get_terms('items_cat');
					foreach ( $terms as $term ){
						echo '<a href="/items_cat/'.$term->slug.'" class="block"><span>'.$term->name.'</span></a>';
					} ?>
				</div>
			</div>
			<div class="category cat_product">
				<p class="title">PRODUCT</p>
				<p class="sub">製品名で選ぶ</p>
				<div class="termwrap">
					<?php $terms = get_terms('items_name');
					foreach ( $terms as $term ){
						echo '<a href="/items_name/'.$term->slug.'" class="block"><span>'.$term->name.'</span></a>';
					} ?>
				</div>
			</div>
			<div class="category cat_use">
				<p class="title">USE</p>
				<p class="sub">用途で選ぶ</p>
				<div class="termwrap">
					<?php $terms = get_terms('items_use');
					foreach ( $terms as $term ){
						echo '<a href="/items_use/'.$term->slug.'" class="block"><span>'.$term->name.'</span></a>';
					} ?>
				</div>
			</div>
		</div>
		
		
		<div class="orignal-area"> 
			<div class="orignal-wrap">
				<div class="orignal-inner">
					<div class="orignal-title">
						<h2>ORIGINAL</h2>
						<p>オリジナルステッカー</p>
					</div>
					<div class="orignal-img">
						<img class="" src="<?php echo get_template_directory_uri(); ?>/assets/images/top/paint.jpg" width="" height="" alt="">
						<img class="" src="<?php echo get_template_directory_uri(); ?>/assets/images/top/paint2.jpg" width="" height="" alt="">
					</div>
					<h3>暗闇で光り輝く<br>世界に一つだけの<br class="sp">オリジナルステッカー</h3>
					<p class="txt">太陽光、蛍光灯、ブラックライトで発行する蓄光シート、光を反射する反射シートを使用して、世界に一つだけの暗闇で光り輝くオリジナルステッカーを作成します。 シートの裏側はシールになっているので壁や床に貼り付けることが可能です。また、表面へのラミネート加工や、裏側のマグネット加工も可能です。</p>
					<a href="https://komatsuprocess.co.jp/printcutting/" class="button">ご注文・詳細はこちら</a>
				</div>
			</div>
		</div>
		<div class="contact-area">
			<div class="contact-title">
				<video src="<?php echo get_template_directory_uri(); ?>/assets/images/common/q.mp4" loop autoplay muted playsinline></video>
				<p>商品に関するご質問やご相談は<br>こちらからお気軽にお問い合わせください。</p>
			</div>
			<div class="contact-inner">
				<div class="tel">
					<p class="info">電話でのお問い合わせ</p>
					<p class="info-detail">0761-55-2220</p>
					<p class="button">月曜-金曜 8:30-17:00</p>
				</div>
				<div class="mail">
					<p class="info">メールでのお問い合わせ</p>
					<p class="info-detail">時間を要する場合がございますので、<br>お急ぎの方はお電話にてお問合せください</p>
					<a href="/contact" class="button">お問い合わせフォーム</a>
				</div>
				<div class="faq">
					<p class="info">よくある質問</p>
					<p class="info-detail">お問い合わせの多い質問を載せています<br>こちらもあわせてご確認ください</p>
					<a href="/faq" class="button">よくある質問はこちら</a>
				</div>
			</div>
		</div>
		<div class="gallery-area">
			<div class="gallery-title">
				<video src="<?php echo get_template_directory_uri(); ?>/assets/images/common/commark.mp4" loop autoplay muted playsinline></video>
				<p>MAGIC PHOTO GALLERY</p>
			</div>
			<div class="gallery-detail">
				<img class="" src="<?php echo get_template_directory_uri(); ?>/assets/images/top/gal_pc.jpg" width="" height="" alt="">
			</div>
			<div class="foot-txt">
				<video src="<?php echo get_template_directory_uri(); ?>/assets/images/common/magic.mp4" loop autoplay muted playsinline></video>
				<img class="" src="<?php echo get_template_directory_uri(); ?>/assets/images/top/sun.svg" width="" height="" alt="">
			</div>
		</div>
		
	</div>
<?php get_footer(); ?>