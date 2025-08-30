<?php
/*
Template Name: faq
*/
?>
<?php get_header(); ?>

<div class="faq">
	<div class="faq_top">
		<div class="other_top_inr">
			<div class="area">
				<h2><img src="<?php echo get_template_directory_uri(); ?>/assets/faq_img/h2_faq.svg" width="130" height="75" alt="FAQ よくある質問"></h2>
			</div>
		</div>
	</div>
	<div id="content_other" style="margin-top: 15px;">
<!-- 		<p class="breadcrumb sp_none"><a href="<?php echo esc_url(home_url('/')); ?>">HOME</a><span>&gt;</span>FAQ</p> -->
		<div class="search_area">
<!-- 			<p class="search_text02">カテゴリで調べる</p> -->
			<form class="label_flex" name="form1">
				<ul class="label_flex_ul">
					<li class="first current"><label><span><input type="radio" name="group" value="" checked="checked">ALL</span></label></li>
					<li class="a"><label><span><input type="radio" name="group" value="a">アートブライトカラー</span></label></li>
					<li class="b"><label><span><input type="radio" name="group" value="b">ブライトコート</span></label></li>
					<li class="c"><label><span><input type="radio" name="group" value="c">ルミナイト</span></label></li>
					<li class="d"><label><span><input type="radio" name="group" value="d">NINJAINK&reg;</span></label></li>
					<li class="e"><label><span><input type="radio" name="group" value="e">光るロープ</span></label></li>
					<li class="f"><label><span><input type="radio" name="group" value="f">ピカラ</span></label></li>
					<li class="g"><label><span><input type="radio" name="group" value="g">光るチョーク</span></label></li>
					<li class="h"><label><span><input type="radio" name="group" value="h">その他</span></label></li>
				</ul>
			</form>
		</div>
		<div class="answer">
			<?php if(have_rows('faq')): ?>
			<?php while(have_rows('faq')): the_row(); ?>
				<div class="block" data-group="<?php
					$field = get_sub_field('種別');
						if($field == 1){
							echo 'a';
						}elseif($field == 2){
							echo 'b';
						}elseif($field == 3){
							echo 'c';
						}elseif($field == 4){
							echo 'd';
						}elseif($field == 5){
							echo 'e';
						}elseif($field == 6){
							echo 'f';
						}elseif($field == 7){
							echo 'g';
						}elseif($field == 8){
							echo 'h';
						} ?>">
					<div class="block_q">
						<img class="q" src="<?php echo get_template_directory_uri(); ?>/assets/faq_img/icon_q.svg" width="32" height="22" alt="Q.">
						<div class="qandcategory">
							<span><?php
					$field = get_sub_field('種別');
						if($field == 1){
							echo 'アートブライトカラー';
						}elseif($field == 2){
							echo 'ブライトコート';
						}elseif($field == 3){
							echo 'ルミナイト';
						}elseif($field == 4){
							echo 'NINJAINK&reg';
						}elseif($field == 5){
							echo '光るロープ';
						}elseif($field == 6){
							echo 'ピカラ';
						}elseif($field == 7){
							echo '光るチョーク';
						}elseif($field == 8){
							echo 'その他';
						} ?></span>
							<p><?php the_sub_field('質問'); ?></p>
						</div>
						<img class="arrow" src="<?php echo get_template_directory_uri(); ?>/assets/faq_img/arrow.svg" width="28" height="15" alt="">
					</div>
					<div class="block_a" style="display: none">
						<img class="a" src="<?php echo get_template_directory_uri(); ?>/assets/faq_img/icon_a.svg" width="30" height="23" alt="A">
						<p><?php the_sub_field('答え'); ?></p>
						<p style="display: none"><?php the_sub_field('キーワード'); ?></p>
					</div>
					<img class="arrowsp" src="<?php echo get_template_directory_uri(); ?>/assets/faq_img/arrow.svg" width="28" height="15" alt="">
				</div>
			<?php endwhile; ?>
			<?php endif; ?>
		</div>
		<div class="block noresults" style="cursor: default;display: none;">
			<div class="block_q">
				<p>一致する情報は見つかりませんでした。</p>
			</div>
		</div>
	</div>
<?php get_footer(); ?>