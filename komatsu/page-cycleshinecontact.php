<?php
/*
Template Name: contact
*/
?>
<?php get_header(); ?>

<div class="contact cycleshine">
	<div class="contact_top">
		<div class="other_top_inr">
			<div class="area">
			<h2><img src="<?php echo get_template_directory_uri(); ?>/assets/contact_img/h2_contact-cycleshine.png" width="362" height="93" alt="CONTACT お問い合わせ"></h2>
			</div>
			<div class="texture"></div>
		</div>
	</div>
	<div id="content_other">
		<section class="other_section contacthcs_top">
			<div class="other_section_inr">
				<div class="area">
					<p class="contact_center">HIKALUS -cycle shine- お問合せフォーム</p>
				</div>
			</div>
		</section>
		<section class="other_section contacthcs">
			<div id="form_entry" action="" method="post">
			<?php echo do_shortcode( '[contact-form-7 id="19957" title="コンタクトフォーム _cycleshine" html_class="h-adr"]' ); ?>
			</div>

		</section>
	</div>
</div>

<?php get_footer(); ?>