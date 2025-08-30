<?php
/*
Template Name: contact
*/
?>
<?php get_header(); ?>

<div class="contact">
	<div class="contact_top">
		<div class="other_top_inr">
			<div class="area">
				<h2><img class="pdf_title" src="<?php echo get_template_directory_uri(); ?>/assets/contact_img/catalog.png" width="633" height="50" alt="CONTACT お問い合わせ"></h2>
			</div>
			<div class="texture"></div>
		</div>
	</div>
	<div id="content_other">
		<section class="other_section">
			<div class="other_section_inr">
				<div class="area">
					<p class="contact_center">このたびは、弊社にご興味をお持ち頂き<br class="sp">誠にありがとうございます。<br>商品のご質問、入稿データの送付方法、<br class="spk">採用についてなど何なりとお問い合わせください。<br>※マークがついている箇所は必須項目になります。</p>
				</div>
			</div>
		</section>
		<section class="other_section">
			<div id="form_entry" action="" method="post">
			<?php echo do_shortcode( '[contact-form-7 id="10547" title="お問い合わせ" html_class="h-adr"]' ); ?>
			</div>

		</section>
	</div>
</div>

<?php get_footer(); ?>