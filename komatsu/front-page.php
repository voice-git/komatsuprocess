<?php get_header(); ?>

	
	<div class="top-area">
		<div class="slide-area">
			<div class="slide-inner">
				<ul class="slide-1 pc">
					<li><a href="/ninja"><img class="" src="<?php echo get_template_directory_uri(); ?>/assets/images/top/bunner-04.png" width="" height="" alt="NINJA INK"></a></li>
					<li><a href="/items_name/art"><img class="" src="<?php echo get_template_directory_uri(); ?>/assets/images/top/bunner-02.png" width="" height="" alt="ART BRIGHT COLOR"></a></li>
					<li><a href="/items_name/night"><img class="" src="<?php echo get_template_directory_uri(); ?>/assets/images/top/bunner-01.png" width="" height="" alt="LUMI NIGHT"></a></li>
					<li><a href="/cycleshine/"><img class="" src="<?php echo get_template_directory_uri(); ?>/assets/images/top/bunner-08.jpg" width="" height="" alt="HIKALUS CycleShine"></a></li>
					<li><a href="/painting"><img class="" src="<?php echo get_template_directory_uri(); ?>/assets/images/top/bunner-06.png" width="" height="" alt="再帰性反射受託塗装"></a></li>
<!--
					<li class="hoverimg01"><a href="https://hikalus.shop-pro.jp/" target="_blank" rel="noopener"><img class="" src="<?php echo get_template_directory_uri(); ?>/assets/images/top/bunner-09.jpg" width="" height="" alt="セレクトショップ hikalus"></a></li>
					<li><a href="/ninjasheet"><img class="" src="<?php echo get_template_directory_uri(); ?>/assets/images/top/bunner-05.png" width="" height="" alt="NINJA SHEET"></a></li>
-->
<!-- 					<li><a href="/hikalus" target="_blank"><img class="" src="<?php echo get_template_directory_uri(); ?>/assets/images/top/hikalus.jpg" width="" height="" alt=""></a></li> -->
				</ul>
				<div class="slide-1 sp">
					<div><a href="/ninja"><img class="" src="<?php echo get_template_directory_uri(); ?>/assets/images/top/ink_b.png" width="" height="" alt="NINJA INK"></a></div>
					<div><a href="/items_name/art"><img class="" src="<?php echo get_template_directory_uri(); ?>/assets/images/top/art_b.png" width="" height="" alt="ART BRIGHT COLOR"></a></div>
					<div><a href="/items_name/night"><img class="" src="<?php echo get_template_directory_uri(); ?>/assets/images/top/chiku_b.png" width="" height="" alt="LUMI NIGHT"></a></div>
					<div><a href="/cycleshine/"><img class="" src="<?php echo get_template_directory_uri(); ?>/assets/images/top/bunner-08sp.jpg" width="" height="" alt="HIKALUS CycleShine"></a></div>
					<div><a href="/painting"><img class="" src="<?php echo get_template_directory_uri(); ?>/assets/images/top/jyuta_b.png" width="" height="" alt="再帰性反射受託塗装"></a></div>
<!--
					<div><a href="https://hikalus.shop-pro.jp/" target="_blank" rel="noopener"><img class="" src="<?php echo get_template_directory_uri(); ?>/assets/images/top/bunner-09sp.jpg" width="" height="" alt="セレクトショップ hikalus"></a></div>
					<div><a href="/ninjasheet"><img class="" src="<?php echo get_template_directory_uri(); ?>/assets/images/top/ninja_b.png" width="" height="" alt="NINJA SHEET"></a></div>
-->
<!-- 					<div><a href="/hikalus" target="_blank"><img class="" src="<?php echo get_template_directory_uri(); ?>/assets/images/top/hikalus_sp.jpg" width="" height="" alt=""></a></div> -->
				</div>
			</div>
		</div>
		<div class="news-area">
			<div class="news-title">
				<video class="speed" src="<?php echo get_template_directory_uri(); ?>/assets/images/common/news.mp4" loop autoplay muted playsinline></video>
				<p>ニュース＆リリース</p>
			</div>
			<div class="news-inner pc">
				<?php
		        $args = array(
			'post_type' => 'post', // 取得する投稿タイプのスラッグ
		            "posts_per_page" => 3
		        );
		        $the_query = new WP_Query($args);
		        if ($the_query->have_posts()) :
		            while ($the_query->have_posts()) : $the_query->the_post();
		        ?>
		        <?php $cat = get_the_category();$cat_name = $cat[0]->cat_name; ?>
		        <?php $cat = get_the_category();$cat_slug = $cat[0]->category_nicename;  ?>
				<div class="news-chi">
					<a class="news-wrap" href="<?php the_permalink(); ?>">
						<div class="img-area">
							<?php if(catch_that_image()): ?>
							<img class="" src="<?php echo catch_that_image(); ?>" width="" height="" alt="">
							<?php endif; ?>
						</div>
						<div class="news-detail">
							<div class="cat_day">
								<p class="day"><?php the_time('Y.m.d'); ?></p><p class="<?php echo $cat_slug; ?>"><?php echo $cat_name; ?></p>
							</div>
							<p class="title-area">
								<?php if (mb_strlen($post->post_title, 'UTF-8') > 30) {
									$title = mb_substr($post->post_title, 0, 30, 'UTF-8');
									echo $title . '…';
								} else {
									echo $post->post_title;
								} ?>
							</p>
						</div>
					</a>
				</div>
				<?php endwhile; endif; ?>
			</div>
			<a class="news-button pc" href="/archive_all">NEWS LIST</a>
			<div class="news-inner sp">
				<?php
		        $args = array(
		            "posts_per_page" => 3
		        );
		        $the_query = new WP_Query($args);
		        if ($the_query->have_posts()) :
		            while ($the_query->have_posts()) : $the_query->the_post();
		        ?>
		        <?php $category = get_the_category();$cat_name = $category[0]->cat_name; ?>
		        <?php $cat = get_the_category();$cat_slug = $cat[0]->category_nicename;  ?>
				<div class="news-chi">
					<a class="news-wrap" href="<?php the_permalink(); ?>">
						<div class="news-detail">
							<div class="cat_day">
								<p class="<?php echo $cat_slug; ?>"><?php echo $cat_name; ?></p><p class="day"><?php the_time('Y.m.d'); ?></p>
							</div>
							<p class="title-area">
								<?php if (mb_strlen($post->post_title, 'UTF-8') > 30) {
									$title = mb_substr($post->post_title, 0, 30, 'UTF-8');
									echo $title . '…';
								} else {
									echo $post->post_title;
								} ?>
							</p>
						</div>
					</a>
				</div>
				<?php endwhile; endif; ?>
				<a class="news-button" href="/archive_all">
					NEWS LIST
				</a>
			</div>
		</div>
		<div class="product-area">
			<div class="product-title">
				<video src="<?php echo get_template_directory_uri(); ?>/assets/images/common/product.mp4" loop autoplay muted playsinline></video>
				<p>小松プロセスのおすすめ商品</p>
			</div>
			<div class="light-cycle">
				<div class="light-title">
					<p class="light">MAGIC OF LIGHT</p>
					<h2 class="title">HIKALUS -cycle shine-</h2>
					<p class="txt">夜の走りを守りたい。<br class="sp">新しいリフレクトコート誕生！</p>
					<a href="/cycleshine/" class="button">詳細、お問い合わせはこちら</a>
				</div>
			</div>
<!--
			<div class="light-ninja">
				<div class="light-title">
					<p class="light">MAGIC OF LIGHT</p>
					<h2 class="title">NINJA INK</h2>
					<p class="txt">小松プロセスが開発した、<br class="sp">光に反応する不思議な特殊インク。<br>様々な素材に印刷可能。</p>
					<a href="/items_name/ninja" class="button"><img class="" src="<?php echo get_template_directory_uri(); ?>/assets/images/top/cart_w.svg" width="" height="" alt="">NINJA INKの商品一覧へ</a>
				</div>
			</div>
-->
			<div class="light-saiki">
				<div class="light-title">
					<p class="light">MAGIC OF LIGHT</p>
					<h2 class="title">再帰反射</h2>
					<p class="txt">社会の安全を支え、産業の意匠性を変える<br>光のテクノロジー。</p>
					<a href="/items_cat/item_mirror" class="button"><img class="" src="<?php echo get_template_directory_uri(); ?>/assets/images/top/cart_w.svg" width="" height="" alt="">再帰反射の商品一覧へ</a>
				</div>
			</div>
			<div class="light-chikuko">
				<div class="light-title">
					<p class="light">MAGIC OF LIGHT</p>
					<h2 class="title">蓄 光</h2>
					<p class="txt">高輝度の蓄光技術。<br>インクやシートなど<br class="sp">様々なツールに光の魔法を。</p>
					<a href="/items_cat/item_chikuko" class="button"><img class="" src="<?php echo get_template_directory_uri(); ?>/assets/images/top/cart_w.svg" width="" height="" alt="">蓄光の商品一覧へ</a>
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
						<img class="" src="<?php echo get_template_directory_uri(); ?>/assets/images/top/paint.jpg" width="418" height="290" alt="">
						<img class="" src="<?php echo get_template_directory_uri(); ?>/assets/images/top/paint2.jpg" width="418" height="290" alt="">
					</div>
					<h3>暗闇で光り輝く<br>世界に一つだけの<br class="sp">オリジナルステッカー</h3>
					<p class="txt">太陽光、蛍光灯、ブラックライトで発行する蓄光シート、光を反射する反射シートを使用して、世界に一つだけの暗闇で光り輝くオリジナルステッカーを作成します。 シートの裏側はシールになっているので壁や床に貼り付けることが可能です。また、表面へのラミネート加工や、裏側のマグネット加工も可能です。</p>
					<a class="button" href="/printcutting">ご注文・詳細はこちら</a>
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
					<p class="info-detail pc">0761-55-2220</p>
					<a class="info-detail sp" href="tel:0761552220">0761-55-2220</a>
					<p class="button pc">月曜-金曜 8:30-17:00</p>
					<a class="button sp" href="tel:0761552220">月曜-金曜 8:30-17:00</a>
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