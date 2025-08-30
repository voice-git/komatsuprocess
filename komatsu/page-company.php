<?php
/*
Template Name: contact
*/
?>
<?php get_header(); ?>

<body class="company">
	<div class="company_top">
		<div class="other_top_inr">
			<div class="area">
				<h2><img src="<?php echo get_template_directory_uri(); ?>/assets/company_img/h2_company.png" width="500" height="86" alt="COMPANY 会社概要"></h2>
			</div>
			<div class="texture"></div>
		</div>
	</div>
	<div id="content_other">
		<div id="sidebar">
		</div>
		<?php while(has_sub_field('company')) : ?>
			<?php if(get_row_layout() == 'head_area') : ?>
				<section class="other_section">
					<div class="other_section_inr">
						<div class="area">
							<?php if( get_sub_field('head_area_head') ) { ?><h3><?php the_sub_field('head_area_head'); ?></h3><?php } ?>
							<?php if( get_sub_field('head_area_area') ) { ?><p><?php the_sub_field('head_area_area'); ?></p><?php } ?>
						</div>
					</div>
				</section>
			<?php elseif(get_row_layout() == 'head_area_img2_cap2') : ?>
				<section class="other_section">
					<div class="other_section_inr">
						<div class="area">
							<?php if( get_sub_field('head_area_img2_cap2_head') ) { ?><h3><?php the_sub_field('head_area_img2_cap2_head'); ?></h3><?php } ?>
							<?php if( get_sub_field('head_area_img2_cap2_area') ) { ?><p><?php the_sub_field('head_area_img2_cap2_area'); ?></p><?php } ?>
						</div>
					</div>
					<div class="other_section_inr">
						<div class="area_flex">
							<div class="flex_left">
								<?php if( get_sub_field('head_area_img2_cap2_img1') ) { ?><?php $imgid = get_sub_field('head_area_img2_cap2_img1');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="480" height="340" alt="<?php the_sub_field('head_area_img2_cap2_cap1'); ?>"><?php } ?>
								<?php if( get_sub_field('head_area_img2_cap2_cap1') ) { ?><p class="cap_b"><?php the_sub_field('head_area_img2_cap2_cap1'); ?></p><?php } ?>
							</div>
							<div class="flex_right">
								<?php if( get_sub_field('head_area_img2_cap2_img2') ) { ?><?php $imgid = get_sub_field('head_area_img2_cap2_img2');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="480" height="340" alt="<?php the_sub_field('head_area_img2_cap2_cap2'); ?>"><?php } ?>
								<?php if( get_sub_field('head_area_img2_cap2_cap2') ) { ?><p class="cap_b"><?php the_sub_field('head_area_img2_cap2_cap2'); ?></p><?php } ?>
							</div>
						</div>
					</div>
				</section>
			<?php elseif(get_row_layout() == 'head_area_img4_cap4') : ?>
				<section class="other_section">
					<div class="other_section_inr">
						<div class="area">
							<?php if( get_sub_field('head_area_img4_cap4_head') ) { ?><h3><?php the_sub_field('head_area_img4_cap4_head'); ?></h3><?php } ?>
							<?php if( get_sub_field('head_area_img4_cap4_area') ) { ?><p><?php the_sub_field('head_area_img4_cap4_area'); ?></p><?php } ?>
						</div>
					</div>
					<div class="other_section_inr">
						<div class="area_flex">
							<div class="">
								<?php if( get_sub_field('head_area_img4_cap4_img1') ) { ?><?php $imgid = get_sub_field('head_area_img4_cap4_img1');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="220" height="140" alt="<?php the_sub_field('head_area_img4_cap4_cap1'); ?>"><?php } ?>
								<?php if( get_sub_field('head_area_img4_cap4_cap1') ) { ?><p class="cap_b"><?php the_sub_field('head_area_img4_cap4_cap1'); ?></p><?php } ?>
							</div>
							<div class="left40">
								<?php if( get_sub_field('head_area_img4_cap4_img2') ) { ?><?php $imgid = get_sub_field('head_area_img4_cap4_img2');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="220" height="140" alt="<?php the_sub_field('head_area_img4_cap4_cap2'); ?>"><?php } ?>
								<?php if( get_sub_field('head_area_img4_cap4_cap2') ) { ?><p class="cap_b"><?php the_sub_field('head_area_img4_cap4_cap2'); ?></p><?php } ?>
							</div>
							<div class="left40">
								<?php if( get_sub_field('head_area_img4_cap4_img3') ) { ?><?php $imgid = get_sub_field('head_area_img4_cap4_img3');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="220" height="140" alt="<?php the_sub_field('head_area_img4_cap4_cap3'); ?>"><?php } ?>
								<?php if( get_sub_field('head_area_img4_cap4_cap3') ) { ?><p class="cap_b"><?php the_sub_field('head_area_img4_cap4_cap3'); ?></p><?php } ?>
							</div>
							<div class="left40">
								<?php if( get_sub_field('head_area_img4_cap4_img4') ) { ?><?php $imgid = get_sub_field('head_area_img4_cap4_img4');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="220" height="140" alt="<?php the_sub_field('head_area_img4_cap4_cap4'); ?>"><?php } ?>
								<?php if( get_sub_field('head_area_img4_cap4_cap4') ) { ?><p class="cap_b"><?php the_sub_field('head_area_img4_cap4_cap4'); ?></p><?php } ?>
							</div>
						</div>
					</div>
				</section>
			<?php elseif(get_row_layout() == 'head_area_img4_cap4_img4_cap4') : ?>
				<section class="other_section">
					<div class="other_section_inr">
						<div class="area">
							<?php if( get_sub_field('head_area_img4_cap4_img4_cap4_head') ) { ?><h3><?php the_sub_field('head_area_img4_cap4_img4_cap4_head'); ?></h3><?php } ?>
							<?php if( get_sub_field('head_area_img4_cap4_img4_cap4_area') ) { ?><p><?php the_sub_field('head_area_img4_cap4_img4_cap4_area'); ?></p><?php } ?>
						</div>
					</div>
					<div class="other_section_inr">
						<div class="area_flex">
							<div class="">
								<?php if( get_sub_field('head_area_img4_cap4_img4_cap4_img1') ) { ?><?php $imgid = get_sub_field('head_area_img4_cap4_img4_cap4_img1');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="220" height="140" alt="<?php the_sub_field('head_area_img4_cap4_img4_cap4_cap1'); ?>"><?php } ?>
								<?php if( get_sub_field('head_area_img4_cap4_img4_cap4_cap1') ) { ?><p class="cap_b"><?php the_sub_field('head_area_img4_cap4_img4_cap4_cap1'); ?></p><?php } ?>
							</div>
							<div class="left40">
								<?php if( get_sub_field('head_area_img4_cap4_img4_cap4_img2') ) { ?><?php $imgid = get_sub_field('head_area_img4_cap4_img4_cap4_img2');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="220" height="140" alt="<?php the_sub_field('head_area_img4_cap4_img4_cap4_cap2'); ?>"><?php } ?>
								<?php if( get_sub_field('head_area_img4_cap4_img4_cap4_cap2') ) { ?><p class="cap_b"><?php the_sub_field('head_area_img4_cap4_img4_cap4_cap2'); ?></p><?php } ?>
							</div>
							<div class="left40">
								<?php if( get_sub_field('head_area_img4_cap4_img4_cap4_img3') ) { ?><?php $imgid = get_sub_field('head_area_img4_cap4_img4_cap4_img3');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="220" height="140" alt="<?php the_sub_field('head_area_img4_cap4_img4_cap4_cap3'); ?>"><?php } ?>
								<?php if( get_sub_field('head_area_img4_cap4_img4_cap4_cap3') ) { ?><p class="cap_b"><?php the_sub_field('head_area_img4_cap4_img4_cap4_cap3'); ?></p><?php } ?>
							</div>
							<div class="left40">
								<?php if( get_sub_field('head_area_img4_cap4_img4_cap4_img4') ) { ?><?php $imgid = get_sub_field('head_area_img4_cap4_img4_cap4_img4');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="220" height="140" alt="<?php the_sub_field('head_area_img4_cap4_img4_cap4_cap4'); ?>"><?php } ?>
								<?php if( get_sub_field('head_area_img4_cap4_img4_cap4_cap4') ) { ?><p class="cap_b"><?php the_sub_field('head_area_img4_cap4_img4_cap4_cap4'); ?></p><?php } ?>
							</div>
						</div>
					</div>
					<div class="other_section_inr">
						<div class="area_flex">
							<div class="">
								<?php if( get_sub_field('head_area_img4_cap4_img4_cap4_img5') ) { ?><?php $imgid = get_sub_field('head_area_img4_cap4_img4_cap4_img5');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="220" height="140" alt="<?php the_sub_field('head_area_img4_cap4_img4_cap4_cap5'); ?>"><?php } ?>
								<?php if( get_sub_field('head_area_img4_cap4_img4_cap4_cap5') ) { ?><p class="cap_b"><?php the_sub_field('head_area_img4_cap4_img4_cap4_cap5'); ?></p><?php } ?>
							</div>
							<div class="left40">
								<?php if( get_sub_field('head_area_img4_cap4_img4_cap4_img6') ) { ?><?php $imgid = get_sub_field('head_area_img4_cap4_img4_cap4_img6');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="220" height="140" alt="<?php the_sub_field('head_area_img4_cap4_img4_cap4_cap6'); ?>"><?php } ?>
								<?php if( get_sub_field('head_area_img4_cap4_img4_cap4_cap6') ) { ?><p class="cap_b"><?php the_sub_field('head_area_img4_cap4_img4_cap4_cap6'); ?></p><?php } ?>
							</div>
							<div class="left40">
								<?php if( get_sub_field('head_area_img4_cap4_img4_cap4_img7') ) { ?><?php $imgid = get_sub_field('head_area_img4_cap4_img4_cap4_img7');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="220" height="140" alt="<?php the_sub_field('head_area_img4_cap4_img4_cap4_cap7'); ?>"><?php } ?>
								<?php if( get_sub_field('head_area_img4_cap4_img4_cap4_cap7') ) { ?><p class="cap_b"><?php the_sub_field('head_area_img4_cap4_img4_cap4_cap7'); ?></p><?php } ?>
							</div>
							<div class="left40">
								<?php if( get_sub_field('head_area_img4_cap4_img4_cap4_img8') ) { ?><?php $imgid = get_sub_field('head_area_img4_cap4_img4_cap4_img8');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="220" height="140" alt="<?php the_sub_field('head_area_img4_cap4_img4_cap4_cap8'); ?>"><?php } ?>
								<?php if( get_sub_field('head_area_img4_cap4_img4_cap4_cap8') ) { ?><p class="cap_b"><?php the_sub_field('head_area_img4_cap4_img4_cap4_cap8'); ?></p><?php } ?>
							</div>
						</div>
					</div>
				</section>
			<?php elseif(get_row_layout() == 'head_area_cap10_img10_area10') : ?>
				<section class="other_section">
					<div class="other_section_inr">
						<div class="area">
							<?php if( get_sub_field('head_area_cap10_img10_area10_head') ) { ?><h3><?php the_sub_field('head_area_cap10_img10_area10_head'); ?></h3><?php } ?>
							<?php if( get_sub_field('head_area_cap10_img10_area10_area') ) { ?><p><?php the_sub_field('head_area_cap10_img10_area10_area'); ?></p><?php } ?>
						</div>
					</div>
					<div class="other_section_inr">
						<div class="area_flex">
							<div class="flex_left">
								<?php if( get_sub_field('head_area_cap10_img10_area10_cap1') ) { ?><p class="cap_t"><?php the_sub_field('head_area_cap10_img10_area10_cap1'); ?></p><?php } ?>
								<?php if( get_sub_field('head_area_cap10_img10_area10_img1') ) { ?><?php $imgid = get_sub_field('head_area_cap10_img10_area10_img1');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="360" height="255" alt="<?php if( get_sub_field('head_area_cap10_img10_area10_cap1') ) { the_sub_field('head_area_cap10_img10_area10_cap1');} ?>"><?php } ?>
							</div>
							<div class="flex_right">
								<?php if( get_sub_field('head_area_cap10_img10_area10_cap1') ) { ?><p class="cap_t inr_sp_none">&nbsp;</p><?php } ?>
								<?php if( get_sub_field('head_area_cap10_img10_area10_area1') ) { ?><p><?php the_sub_field('head_area_cap10_img10_area10_area1'); ?></p><?php } ?>
							</div>
						</div>
					</div>
					<div class="other_section_inr">
						<div class="area_flex">
							<div class="flex_left">
								<?php if( get_sub_field('head_area_cap10_img10_area10_cap2') ) { ?><p class="cap_t"><?php the_sub_field('head_area_cap10_img10_area10_cap2'); ?></p><?php } ?>
								<?php if( get_sub_field('head_area_cap10_img10_area10_img2') ) { ?><?php $imgid = get_sub_field('head_area_cap10_img10_area10_img2');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="360" height="255" alt="<?php if( get_sub_field('head_area_cap10_img10_area10_cap2') ) { the_sub_field('head_area_cap10_img10_area10_cap2');} ?>"><?php } ?>
							</div>
							<div class="flex_right">
								<?php if( get_sub_field('head_area_cap10_img10_area10_cap2') ) { ?><p class="cap_t inr_sp_none">&nbsp;</p><?php } ?>
								<?php if( get_sub_field('head_area_cap10_img10_area10_area2') ) { ?><p><?php the_sub_field('head_area_cap10_img10_area10_area2'); ?></p><?php } ?>
							</div>
						</div>
					</div>
					<div class="other_section_inr">
						<div class="area_flex">
							<div class="flex_left">
								<?php if( get_sub_field('head_area_cap10_img10_area10_cap3') ) { ?><p class="cap_t"><?php the_sub_field('head_area_cap10_img10_area10_cap3'); ?></p><?php } ?>
								<?php if( get_sub_field('head_area_cap10_img10_area10_img3') ) { ?><?php $imgid = get_sub_field('head_area_cap10_img10_area10_img3');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="360" height="255" alt="<?php if( get_sub_field('head_area_cap10_img10_area10_cap3') ) { the_sub_field('head_area_cap10_img10_area10_cap3');} ?>"><?php } ?>
							</div>
							<div class="flex_right">
								<?php if( get_sub_field('head_area_cap10_img10_area10_cap3') ) { ?><p class="cap_t inr_sp_none">&nbsp;</p><?php } ?>
								<?php if( get_sub_field('head_area_cap10_img10_area10_area3') ) { ?><p><?php the_sub_field('head_area_cap10_img10_area10_area3'); ?></p><?php } ?>
							</div>
						</div>
					</div>
					<div class="other_section_inr">
						<div class="area_flex">
							<div class="flex_left">
								<?php if( get_sub_field('head_area_cap10_img10_area10_cap4') ) { ?><p class="cap_t"><?php the_sub_field('head_area_cap10_img10_area10_cap4'); ?></p><?php } ?>
								<?php if( get_sub_field('head_area_cap10_img10_area10_img4') ) { ?><?php $imgid = get_sub_field('head_area_cap10_img10_area10_img4');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="360" height="255" alt="<?php if( get_sub_field('head_area_cap10_img10_area10_cap4') ) { the_sub_field('head_area_cap10_img10_area10_cap4');} ?>"><?php } ?>
							</div>
							<div class="flex_right">
								<?php if( get_sub_field('head_area_cap10_img10_area10_cap4') ) { ?><p class="cap_t inr_sp_none">&nbsp;</p><?php } ?>
								<?php if( get_sub_field('head_area_cap10_img10_area10_area4') ) { ?><p><?php the_sub_field('head_area_cap10_img10_area10_area4'); ?></p><?php } ?>
							</div>
						</div>
					</div>
					<div class="other_section_inr">
						<div class="area_flex">
							<div class="flex_left">
								<?php if( get_sub_field('head_area_cap10_img10_area10_cap5') ) { ?><p class="cap_t"><?php the_sub_field('head_area_cap10_img10_area10_cap5'); ?></p><?php } ?>
								<?php if( get_sub_field('head_area_cap10_img10_area10_img5') ) { ?><?php $imgid = get_sub_field('head_area_cap10_img10_area10_img5');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="360" height="255" alt="<?php if( get_sub_field('head_area_cap10_img10_area10_cap5') ) { the_sub_field('head_area_cap10_img10_area10_cap5');} ?>"><?php } ?>
							</div>
							<div class="flex_right">
								<?php if( get_sub_field('head_area_cap10_img10_area10_cap5') ) { ?><p class="cap_t inr_sp_none">&nbsp;</p><?php } ?>
								<?php if( get_sub_field('head_area_cap10_img10_area10_area5') ) { ?><p><?php the_sub_field('head_area_cap10_img10_area10_area5'); ?></p><?php } ?>
							</div>
						</div>
					</div>
					<div class="other_section_inr">
						<div class="area_flex">
							<div class="flex_left">
								<?php if( get_sub_field('head_area_cap10_img10_area10_cap6') ) { ?><p class="cap_t"><?php the_sub_field('head_area_cap10_img10_area10_cap6'); ?></p><?php } ?>
								<?php if( get_sub_field('head_area_cap10_img10_area10_img6') ) { ?><?php $imgid = get_sub_field('head_area_cap10_img10_area10_img6');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="360" height="255" alt="<?php if( get_sub_field('head_area_cap10_img10_area10_cap6') ) { the_sub_field('head_area_cap10_img10_area10_cap6');} ?>"><?php } ?>
							</div>
							<div class="flex_right">
								<?php if( get_sub_field('head_area_cap10_img10_area10_cap6') ) { ?><p class="cap_t inr_sp_none">&nbsp;</p><?php } ?>
								<?php if( get_sub_field('head_area_cap10_img10_area10_area6') ) { ?><p><?php the_sub_field('head_area_cap10_img10_area10_area6'); ?></p><?php } ?>
							</div>
						</div>
					</div>
					<div class="other_section_inr">
						<div class="area_flex">
							<div class="flex_left">
								<?php if( get_sub_field('head_area_cap10_img10_area10_cap7') ) { ?><p class="cap_t"><?php the_sub_field('head_area_cap10_img10_area10_cap7'); ?></p><?php } ?>
								<?php if( get_sub_field('head_area_cap10_img10_area10_img7') ) { ?><?php $imgid = get_sub_field('head_area_cap10_img10_area10_img7');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="360" height="255" alt="<?php if( get_sub_field('head_area_cap10_img10_area10_cap7') ) { the_sub_field('head_area_cap10_img10_area10_cap7');} ?>"><?php } ?>
							</div>
							<div class="flex_right">
								<?php if( get_sub_field('head_area_cap10_img10_area10_cap7') ) { ?><p class="cap_t inr_sp_none">&nbsp;</p><?php } ?>
								<?php if( get_sub_field('head_area_cap10_img10_area10_area7') ) { ?><p><?php the_sub_field('head_area_cap10_img10_area10_area7'); ?></p><?php } ?>
							</div>
						</div>
					</div>
					<div class="other_section_inr">
						<div class="area_flex">
							<div class="flex_left">
								<?php if( get_sub_field('head_area_cap10_img10_area10_cap8') ) { ?><p class="cap_t"><?php the_sub_field('head_area_cap10_img10_area10_cap8'); ?></p><?php } ?>
								<?php if( get_sub_field('head_area_cap10_img10_area10_img8') ) { ?><?php $imgid = get_sub_field('head_area_cap10_img10_area10_img8');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="360" height="255" alt="<?php if( get_sub_field('head_area_cap10_img10_area10_cap8') ) { the_sub_field('head_area_cap10_img10_area10_cap8');} ?>"><?php } ?>
							</div>
							<div class="flex_right">
								<?php if( get_sub_field('head_area_cap10_img10_area10_cap8') ) { ?><p class="cap_t inr_sp_none">&nbsp;</p><?php } ?>
								<?php if( get_sub_field('head_area_cap10_img10_area10_area8') ) { ?><p><?php the_sub_field('head_area_cap10_img10_area10_area8'); ?></p><?php } ?>
							</div>
						</div>
					</div>
					<div class="other_section_inr">
						<div class="area_flex">
							<div class="flex_left">
								<?php if( get_sub_field('head_area_cap10_img10_area10_cap9') ) { ?><p class="cap_t"><?php the_sub_field('head_area_cap10_img10_area10_cap9'); ?></p><?php } ?>
								<?php if( get_sub_field('head_area_cap10_img10_area10_img9') ) { ?><?php $imgid = get_sub_field('head_area_cap10_img10_area10_img9');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="360" height="255" alt="<?php if( get_sub_field('head_area_cap10_img10_area10_cap9') ) { the_sub_field('head_area_cap10_img10_area10_cap9');} ?>"><?php } ?>
							</div>
							<div class="flex_right">
								<?php if( get_sub_field('head_area_cap10_img10_area10_cap9') ) { ?><p class="cap_t inr_sp_none">&nbsp;</p><?php } ?>
								<?php if( get_sub_field('head_area_cap10_img10_area10_area9') ) { ?><p><?php the_sub_field('head_area_cap10_img10_area10_area9'); ?></p><?php } ?>
							</div>
						</div>
					</div>
					<div class="other_section_inr">
						<div class="area_flex">
							<div class="flex_left">
								<?php if( get_sub_field('head_area_cap10_img10_area10_cap10') ) { ?><p class="cap_t"><?php the_sub_field('head_area_cap10_img10_area10_cap10'); ?></p><?php } ?>
								<?php if( get_sub_field('head_area_cap10_img10_area10_img10') ) { ?><?php $imgid = get_sub_field('head_area_cap10_img10_area10_img10');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="360" height="255" alt="<?php if( get_sub_field('head_area_cap10_img10_area10_cap10') ) { the_sub_field('head_area_cap10_img10_area10_cap10');} ?>"><?php } ?>
							</div>
							<div class="flex_right">
								<?php if( get_sub_field('head_area_cap10_img10_area10_cap10') ) { ?><p class="cap_t inr_sp_none">&nbsp;</p><?php } ?>
								<?php if( get_sub_field('head_area_cap10_img10_area10_area10') ) { ?><p><?php the_sub_field('head_area_cap10_img10_area10_area10'); ?></p><?php } ?>
							</div>
						</div>
					</div>
				</section>
			<?php elseif(get_row_layout() == 'company01') : ?>
				<section class="other_section">
					<div class="other_section_inr">
						<div class="area">
							<?php if( get_sub_field('company01_head1') ) { ?><h3><?php the_sub_field('company01_head1'); ?></h3><?php } ?>
							<?php if( get_sub_field('company01_area1') ) { ?><p class="mgb60"><?php the_sub_field('company01_area1'); ?></p><?php } ?>
							<?php if( get_sub_field('company01_head2') ) { ?><h3><?php the_sub_field('company01_head2'); ?></h3><?php } ?>
							<?php if( get_sub_field('company01_area2') ) { ?><p class="mgb60"><?php the_sub_field('company01_area2'); ?></p><?php } ?>
							<?php if( get_sub_field('company01_head3') ) { ?><h3><?php the_sub_field('company01_head3'); ?></h3><?php } ?>
							<?php if( get_sub_field('company01_area3') ) { ?><p><?php the_sub_field('company01_area3'); ?></p><?php } ?>
						</div>
					</div>
				</section>
			<?php elseif(get_row_layout() == 'company02') : ?>
				<section class="other_section">
					<div class="other_section_inr">
						<div class="area">
							<?php if( get_sub_field('company02_head') ) { ?><h3><?php the_sub_field('company02_head'); ?></h3><?php } ?>
						</div>
					</div>
					<?php if( get_sub_field('company02_table') ) { ?>
					<div>
						<div class="touch-caption">
							<p>スライドすると全体を表示します。</p>
						</div>
					</div>
					<div class="other_section_inr_table">
						<table class="other_table02 SCROLL">
							<tbody>
								<?php the_sub_field('company02_table'); ?>
							</tbody>
						</table>
					</div>
					<?php } ?>
					<div class="area_flex03">
						<?php if( get_sub_field('company02_area') ) { ?><p><?php the_sub_field('company02_area'); ?></p><?php } ?>
						<?php if( get_sub_field('company02_img') ) { ?><?php $imgid = get_sub_field('company02_img');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="413" height="100" alt="SECURITY ACTION セキュリティ対策自己宣言 ISO9001"><?php } ?>
					</div>
				</section>
			<?php elseif(get_row_layout() == 'company03') : ?>
				<section class="other_section">
					<div class="other_section_inr">
						<div class="area">
							<?php if( get_sub_field('company03_head') ) { ?><h3><?php the_sub_field('company03_head'); ?></h3><?php } ?>
							<?php if( get_sub_field('company03_area') ) { ?><p><?php the_sub_field('company03_area'); ?></p><?php } ?>
						</div>
					</div>
				</section>
			<?php elseif(get_row_layout() == 'company04') : ?>
				<section class="other_section">
					<div class="other_section_inr">
						<div class="area">
							<?php if( get_sub_field('company04_head') ) { ?><h3><?php the_sub_field('company04_head'); ?></h3><?php } ?>
						</div>
					</div>
					<?php if( get_sub_field('company04_table') ) { ?>
					<div>
						<div class="touch-caption">
							<p>スライドすると全体を表示します。</p>
						</div>
					</div>
					<div class="other_section_inr_table">
						<table class="other_table02 SCROLL">
							<tbody>
								<?php the_sub_field('company04_table'); ?>
							</tbody>
						</table>
					</div>
					<?php } ?>
				</section>
			<?php endif; ?>
		<?php endwhile; ?>


<br><br><br>
<div class="development">
		<?php while(has_sub_field('development',204)) : ?>
			<?php if(get_row_layout() == 'head_area') : ?>
				<section class="other_section">
					<div class="other_section_inr">
						<div class="area">
							<?php if( get_sub_field('head_area_head') ) { ?><h3><?php the_sub_field('head_area_head'); ?></h3><?php } ?>
							<?php if( get_sub_field('head_area_area') ) { ?><p><?php the_sub_field('head_area_area'); ?></p><?php } ?>
						</div>
					</div>
				</section>
			<?php elseif(get_row_layout() == 'head_area_img2_cap2') : ?>
				<section class="other_section">
					<div class="other_section_inr">
						<div class="area">
							<?php if( get_sub_field('head_area_img2_cap2_head') ) { ?><h3><?php the_sub_field('head_area_img2_cap2_head'); ?></h3><?php } ?>
							<?php if( get_sub_field('head_area_img2_cap2_area') ) { ?><p><?php the_sub_field('head_area_img2_cap2_area'); ?></p><?php } ?>
						</div>
					</div>
					<div class="other_section_inr">
						<div class="area_flex">
							<div class="flex_left">
								<?php if( get_sub_field('head_area_img2_cap2_img1') ) { ?><?php $imgid = get_sub_field('head_area_img2_cap2_img1');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="480" height="340" alt="<?php the_sub_field('head_area_img2_cap2_cap1'); ?>"><?php } ?>
								<?php if( get_sub_field('head_area_img2_cap2_cap1') ) { ?><p class="cap_b"><?php the_sub_field('head_area_img2_cap2_cap1'); ?></p><?php } ?>
							</div>
							<div class="flex_right">
								<?php if( get_sub_field('head_area_img2_cap2_img2') ) { ?><?php $imgid = get_sub_field('head_area_img2_cap2_img2');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="480" height="340" alt="<?php the_sub_field('head_area_img2_cap2_cap2'); ?>"><?php } ?>
								<?php if( get_sub_field('head_area_img2_cap2_cap2') ) { ?><p class="cap_b"><?php the_sub_field('head_area_img2_cap2_cap2'); ?></p><?php } ?>
							</div>
						</div>
					</div>
				</section>
			<?php elseif(get_row_layout() == 'head_area_img4_cap4') : ?>
				<section class="other_section">
					<div class="other_section_inr">
						<div class="area">
							<?php if( get_sub_field('head_area_img4_cap4_head') ) { ?><h3><?php the_sub_field('head_area_img4_cap4_head'); ?></h3><?php } ?>
							<?php if( get_sub_field('head_area_img4_cap4_area') ) { ?><p><?php the_sub_field('head_area_img4_cap4_area'); ?></p><?php } ?>
						</div>
					</div>
					<div class="other_section_inr">
						<div class="area_flex">
							<div class="">
								<?php if( get_sub_field('head_area_img4_cap4_img1') ) { ?><?php $imgid = get_sub_field('head_area_img4_cap4_img1');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="220" height="140" alt="<?php the_sub_field('head_area_img4_cap4_cap1'); ?>"><?php } ?>
								<?php if( get_sub_field('head_area_img4_cap4_cap1') ) { ?><p class="cap_b"><?php the_sub_field('head_area_img4_cap4_cap1'); ?></p><?php } ?>
							</div>
							<div class="left40">
								<?php if( get_sub_field('head_area_img4_cap4_img2') ) { ?><?php $imgid = get_sub_field('head_area_img4_cap4_img2');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="220" height="140" alt="<?php the_sub_field('head_area_img4_cap4_cap2'); ?>"><?php } ?>
								<?php if( get_sub_field('head_area_img4_cap4_cap2') ) { ?><p class="cap_b"><?php the_sub_field('head_area_img4_cap4_cap2'); ?></p><?php } ?>
							</div>
							<div class="left40">
								<?php if( get_sub_field('head_area_img4_cap4_img3') ) { ?><?php $imgid = get_sub_field('head_area_img4_cap4_img3');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="220" height="140" alt="<?php the_sub_field('head_area_img4_cap4_cap3'); ?>"><?php } ?>
								<?php if( get_sub_field('head_area_img4_cap4_cap3') ) { ?><p class="cap_b"><?php the_sub_field('head_area_img4_cap4_cap3'); ?></p><?php } ?>
							</div>
							<div class="left40">
								<?php if( get_sub_field('head_area_img4_cap4_img4') ) { ?><?php $imgid = get_sub_field('head_area_img4_cap4_img4');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="220" height="140" alt="<?php the_sub_field('head_area_img4_cap4_cap4'); ?>"><?php } ?>
								<?php if( get_sub_field('head_area_img4_cap4_cap4') ) { ?><p class="cap_b"><?php the_sub_field('head_area_img4_cap4_cap4'); ?></p><?php } ?>
							</div>
						</div>
					</div>
				</section>
			<?php elseif(get_row_layout() == 'head_area_img4_cap4_img4_cap4') : ?>
				<section class="other_section">
					<div class="other_section_inr">
						<div class="area">
							<?php if( get_sub_field('head_area_img4_cap4_img4_cap4_head') ) { ?><h3><?php the_sub_field('head_area_img4_cap4_img4_cap4_head'); ?></h3><?php } ?>
							<?php if( get_sub_field('head_area_img4_cap4_img4_cap4_area') ) { ?><p><?php the_sub_field('head_area_img4_cap4_img4_cap4_area'); ?></p><?php } ?>
						</div>
					</div>
					<div class="other_section_inr">
						<div class="area_flex">
							<div class="">
								<?php if( get_sub_field('head_area_img4_cap4_img4_cap4_img1') ) { ?><?php $imgid = get_sub_field('head_area_img4_cap4_img4_cap4_img1');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="220" height="140" alt="<?php the_sub_field('head_area_img4_cap4_img4_cap4_cap1'); ?>"><?php } ?>
								<?php if( get_sub_field('head_area_img4_cap4_img4_cap4_cap1') ) { ?><p class="cap_b"><?php the_sub_field('head_area_img4_cap4_img4_cap4_cap1'); ?></p><?php } ?>
							</div>
							<div class="left40">
								<?php if( get_sub_field('head_area_img4_cap4_img4_cap4_img2') ) { ?><?php $imgid = get_sub_field('head_area_img4_cap4_img4_cap4_img2');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="220" height="140" alt="<?php the_sub_field('head_area_img4_cap4_img4_cap4_cap2'); ?>"><?php } ?>
								<?php if( get_sub_field('head_area_img4_cap4_img4_cap4_cap2') ) { ?><p class="cap_b"><?php the_sub_field('head_area_img4_cap4_img4_cap4_cap2'); ?></p><?php } ?>
							</div>
							<div class="left40">
								<?php if( get_sub_field('head_area_img4_cap4_img4_cap4_img3') ) { ?><?php $imgid = get_sub_field('head_area_img4_cap4_img4_cap4_img3');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="220" height="140" alt="<?php the_sub_field('head_area_img4_cap4_img4_cap4_cap3'); ?>"><?php } ?>
								<?php if( get_sub_field('head_area_img4_cap4_img4_cap4_cap3') ) { ?><p class="cap_b"><?php the_sub_field('head_area_img4_cap4_img4_cap4_cap3'); ?></p><?php } ?>
							</div>
							<div class="left40">
								<?php if( get_sub_field('head_area_img4_cap4_img4_cap4_img4') ) { ?><?php $imgid = get_sub_field('head_area_img4_cap4_img4_cap4_img4');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="220" height="140" alt="<?php the_sub_field('head_area_img4_cap4_img4_cap4_cap4'); ?>"><?php } ?>
								<?php if( get_sub_field('head_area_img4_cap4_img4_cap4_cap4') ) { ?><p class="cap_b"><?php the_sub_field('head_area_img4_cap4_img4_cap4_cap4'); ?></p><?php } ?>
							</div>
						</div>
					</div>
					<div class="other_section_inr">
						<div class="area_flex">
							<div class="">
								<?php if( get_sub_field('head_area_img4_cap4_img4_cap4_img5') ) { ?><?php $imgid = get_sub_field('head_area_img4_cap4_img4_cap4_img5');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="220" height="140" alt="<?php the_sub_field('head_area_img4_cap4_img4_cap4_cap5'); ?>"><?php } ?>
								<?php if( get_sub_field('head_area_img4_cap4_img4_cap4_cap5') ) { ?><p class="cap_b"><?php the_sub_field('head_area_img4_cap4_img4_cap4_cap5'); ?></p><?php } ?>
							</div>
							<div class="left40">
								<?php if( get_sub_field('head_area_img4_cap4_img4_cap4_img6') ) { ?><?php $imgid = get_sub_field('head_area_img4_cap4_img4_cap4_img6');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="220" height="140" alt="<?php the_sub_field('head_area_img4_cap4_img4_cap4_cap6'); ?>"><?php } ?>
								<?php if( get_sub_field('head_area_img4_cap4_img4_cap4_cap6') ) { ?><p class="cap_b"><?php the_sub_field('head_area_img4_cap4_img4_cap4_cap6'); ?></p><?php } ?>
							</div>
							<div class="left40">
								<?php if( get_sub_field('head_area_img4_cap4_img4_cap4_img7') ) { ?><?php $imgid = get_sub_field('head_area_img4_cap4_img4_cap4_img7');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="220" height="140" alt="<?php the_sub_field('head_area_img4_cap4_img4_cap4_cap7'); ?>"><?php } ?>
								<?php if( get_sub_field('head_area_img4_cap4_img4_cap4_cap7') ) { ?><p class="cap_b"><?php the_sub_field('head_area_img4_cap4_img4_cap4_cap7'); ?></p><?php } ?>
							</div>
							<div class="left40">
								<?php if( get_sub_field('head_area_img4_cap4_img4_cap4_img8') ) { ?><?php $imgid = get_sub_field('head_area_img4_cap4_img4_cap4_img8');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="220" height="140" alt="<?php the_sub_field('head_area_img4_cap4_img4_cap4_cap8'); ?>"><?php } ?>
								<?php if( get_sub_field('head_area_img4_cap4_img4_cap4_cap8') ) { ?><p class="cap_b"><?php the_sub_field('head_area_img4_cap4_img4_cap4_cap8'); ?></p><?php } ?>
							</div>
						</div>
					</div>
				</section>
			<?php elseif(get_row_layout() == 'head_area_cap10_img10_area10') : ?>
				<section class="other_section">
					<div class="other_section_inr">
						<div class="area">
							<?php if( get_sub_field('head_area_cap10_img10_area10_head') ) { ?><h3><?php the_sub_field('head_area_cap10_img10_area10_head'); ?></h3><?php } ?>
							<?php if( get_sub_field('head_area_cap10_img10_area10_area') ) { ?><p><?php the_sub_field('head_area_cap10_img10_area10_area'); ?></p><?php } ?>
						</div>
					</div>
					<div class="other_section_inr">
						<div class="area_flex">
							<div class="flex_left">
								<?php if( get_sub_field('head_area_cap10_img10_area10_cap1') ) { ?><p class="cap_t"><?php the_sub_field('head_area_cap10_img10_area10_cap1'); ?></p><?php } ?>
								<?php if( get_sub_field('head_area_cap10_img10_area10_img1') ) { ?><?php $imgid = get_sub_field('head_area_cap10_img10_area10_img1');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="360" height="255" alt="<?php if( get_sub_field('head_area_cap10_img10_area10_cap1') ) { the_sub_field('head_area_cap10_img10_area10_cap1');} ?>"><?php } ?>
							</div>
							<div class="flex_right">
								<?php if( get_sub_field('head_area_cap10_img10_area10_cap1') ) { ?><p class="cap_t inr_sp_none">&nbsp;</p><?php } ?>
								<?php if( get_sub_field('head_area_cap10_img10_area10_area1') ) { ?><p><?php the_sub_field('head_area_cap10_img10_area10_area1'); ?></p><?php } ?>
							</div>
						</div>
					</div>
					<div class="other_section_inr">
						<div class="area_flex">
							<div class="flex_left">
								<?php if( get_sub_field('head_area_cap10_img10_area10_cap2') ) { ?><p class="cap_t"><?php the_sub_field('head_area_cap10_img10_area10_cap2'); ?></p><?php } ?>
								<?php if( get_sub_field('head_area_cap10_img10_area10_img2') ) { ?><?php $imgid = get_sub_field('head_area_cap10_img10_area10_img2');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="360" height="255" alt="<?php if( get_sub_field('head_area_cap10_img10_area10_cap2') ) { the_sub_field('head_area_cap10_img10_area10_cap2');} ?>"><?php } ?>
							</div>
							<div class="flex_right">
								<?php if( get_sub_field('head_area_cap10_img10_area10_cap2') ) { ?><p class="cap_t inr_sp_none">&nbsp;</p><?php } ?>
								<?php if( get_sub_field('head_area_cap10_img10_area10_area2') ) { ?><p><?php the_sub_field('head_area_cap10_img10_area10_area2'); ?></p><?php } ?>
							</div>
						</div>
					</div>
					<div class="other_section_inr">
						<div class="area_flex">
							<div class="flex_left">
								<?php if( get_sub_field('head_area_cap10_img10_area10_cap3') ) { ?><p class="cap_t"><?php the_sub_field('head_area_cap10_img10_area10_cap3'); ?></p><?php } ?>
								<?php if( get_sub_field('head_area_cap10_img10_area10_img3') ) { ?><?php $imgid = get_sub_field('head_area_cap10_img10_area10_img3');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="360" height="255" alt="<?php if( get_sub_field('head_area_cap10_img10_area10_cap3') ) { the_sub_field('head_area_cap10_img10_area10_cap3');} ?>"><?php } ?>
							</div>
							<div class="flex_right">
								<?php if( get_sub_field('head_area_cap10_img10_area10_cap3') ) { ?><p class="cap_t inr_sp_none">&nbsp;</p><?php } ?>
								<?php if( get_sub_field('head_area_cap10_img10_area10_area3') ) { ?><p><?php the_sub_field('head_area_cap10_img10_area10_area3'); ?></p><?php } ?>
							</div>
						</div>
					</div>
					<div class="other_section_inr">
						<div class="area_flex">
							<div class="flex_left">
								<?php if( get_sub_field('head_area_cap10_img10_area10_cap4') ) { ?><p class="cap_t"><?php the_sub_field('head_area_cap10_img10_area10_cap4'); ?></p><?php } ?>
								<?php if( get_sub_field('head_area_cap10_img10_area10_img4') ) { ?><?php $imgid = get_sub_field('head_area_cap10_img10_area10_img4');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="360" height="255" alt="<?php if( get_sub_field('head_area_cap10_img10_area10_cap4') ) { the_sub_field('head_area_cap10_img10_area10_cap4');} ?>"><?php } ?>
							</div>
							<div class="flex_right">
								<?php if( get_sub_field('head_area_cap10_img10_area10_cap4') ) { ?><p class="cap_t inr_sp_none">&nbsp;</p><?php } ?>
								<?php if( get_sub_field('head_area_cap10_img10_area10_area4') ) { ?><p><?php the_sub_field('head_area_cap10_img10_area10_area4'); ?></p><?php } ?>
							</div>
						</div>
					</div>
					<div class="other_section_inr">
						<div class="area_flex">
							<div class="flex_left">
								<?php if( get_sub_field('head_area_cap10_img10_area10_cap5') ) { ?><p class="cap_t"><?php the_sub_field('head_area_cap10_img10_area10_cap5'); ?></p><?php } ?>
								<?php if( get_sub_field('head_area_cap10_img10_area10_img5') ) { ?><?php $imgid = get_sub_field('head_area_cap10_img10_area10_img5');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="360" height="255" alt="<?php if( get_sub_field('head_area_cap10_img10_area10_cap5') ) { the_sub_field('head_area_cap10_img10_area10_cap5');} ?>"><?php } ?>
							</div>
							<div class="flex_right">
								<?php if( get_sub_field('head_area_cap10_img10_area10_cap5') ) { ?><p class="cap_t inr_sp_none">&nbsp;</p><?php } ?>
								<?php if( get_sub_field('head_area_cap10_img10_area10_area5') ) { ?><p><?php the_sub_field('head_area_cap10_img10_area10_area5'); ?></p><?php } ?>
							</div>
						</div>
					</div>
					<div class="other_section_inr">
						<div class="area_flex">
							<div class="flex_left">
								<?php if( get_sub_field('head_area_cap10_img10_area10_cap6') ) { ?><p class="cap_t"><?php the_sub_field('head_area_cap10_img10_area10_cap6'); ?></p><?php } ?>
								<?php if( get_sub_field('head_area_cap10_img10_area10_img6') ) { ?><?php $imgid = get_sub_field('head_area_cap10_img10_area10_img6');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="360" height="255" alt="<?php if( get_sub_field('head_area_cap10_img10_area10_cap6') ) { the_sub_field('head_area_cap10_img10_area10_cap6');} ?>"><?php } ?>
							</div>
							<div class="flex_right">
								<?php if( get_sub_field('head_area_cap10_img10_area10_cap6') ) { ?><p class="cap_t inr_sp_none">&nbsp;</p><?php } ?>
								<?php if( get_sub_field('head_area_cap10_img10_area10_area6') ) { ?><p><?php the_sub_field('head_area_cap10_img10_area10_area6'); ?></p><?php } ?>
							</div>
						</div>
					</div>
					<div class="other_section_inr">
						<div class="area_flex">
							<div class="flex_left">
								<?php if( get_sub_field('head_area_cap10_img10_area10_cap7') ) { ?><p class="cap_t"><?php the_sub_field('head_area_cap10_img10_area10_cap7'); ?></p><?php } ?>
								<?php if( get_sub_field('head_area_cap10_img10_area10_img7') ) { ?><?php $imgid = get_sub_field('head_area_cap10_img10_area10_img7');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="360" height="255" alt="<?php if( get_sub_field('head_area_cap10_img10_area10_cap7') ) { the_sub_field('head_area_cap10_img10_area10_cap7');} ?>"><?php } ?>
							</div>
							<div class="flex_right">
								<?php if( get_sub_field('head_area_cap10_img10_area10_cap7') ) { ?><p class="cap_t inr_sp_none">&nbsp;</p><?php } ?>
								<?php if( get_sub_field('head_area_cap10_img10_area10_area7') ) { ?><p><?php the_sub_field('head_area_cap10_img10_area10_area7'); ?></p><?php } ?>
							</div>
						</div>
					</div>
					<div class="other_section_inr">
						<div class="area_flex">
							<div class="flex_left">
								<?php if( get_sub_field('head_area_cap10_img10_area10_cap8') ) { ?><p class="cap_t"><?php the_sub_field('head_area_cap10_img10_area10_cap8'); ?></p><?php } ?>
								<?php if( get_sub_field('head_area_cap10_img10_area10_img8') ) { ?><?php $imgid = get_sub_field('head_area_cap10_img10_area10_img8');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="360" height="255" alt="<?php if( get_sub_field('head_area_cap10_img10_area10_cap8') ) { the_sub_field('head_area_cap10_img10_area10_cap8');} ?>"><?php } ?>
							</div>
							<div class="flex_right">
								<?php if( get_sub_field('head_area_cap10_img10_area10_cap8') ) { ?><p class="cap_t inr_sp_none">&nbsp;</p><?php } ?>
								<?php if( get_sub_field('head_area_cap10_img10_area10_area8') ) { ?><p><?php the_sub_field('head_area_cap10_img10_area10_area8'); ?></p><?php } ?>
							</div>
						</div>
					</div>
					<div class="other_section_inr">
						<div class="area_flex">
							<div class="flex_left">
								<?php if( get_sub_field('head_area_cap10_img10_area10_cap9') ) { ?><p class="cap_t"><?php the_sub_field('head_area_cap10_img10_area10_cap9'); ?></p><?php } ?>
								<?php if( get_sub_field('head_area_cap10_img10_area10_img9') ) { ?><?php $imgid = get_sub_field('head_area_cap10_img10_area10_img9');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="360" height="255" alt="<?php if( get_sub_field('head_area_cap10_img10_area10_cap9') ) { the_sub_field('head_area_cap10_img10_area10_cap9');} ?>"><?php } ?>
							</div>
							<div class="flex_right">
								<?php if( get_sub_field('head_area_cap10_img10_area10_cap9') ) { ?><p class="cap_t inr_sp_none">&nbsp;</p><?php } ?>
								<?php if( get_sub_field('head_area_cap10_img10_area10_area9') ) { ?><p><?php the_sub_field('head_area_cap10_img10_area10_area9'); ?></p><?php } ?>
							</div>
						</div>
					</div>
					<div class="other_section_inr">
						<div class="area_flex">
							<div class="flex_left">
								<?php if( get_sub_field('head_area_cap10_img10_area10_cap10') ) { ?><p class="cap_t"><?php the_sub_field('head_area_cap10_img10_area10_cap10'); ?></p><?php } ?>
								<?php if( get_sub_field('head_area_cap10_img10_area10_img10') ) { ?><?php $imgid = get_sub_field('head_area_cap10_img10_area10_img10');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="360" height="255" alt="<?php if( get_sub_field('head_area_cap10_img10_area10_cap10') ) { the_sub_field('head_area_cap10_img10_area10_cap10');} ?>"><?php } ?>
							</div>
							<div class="flex_right">
								<?php if( get_sub_field('head_area_cap10_img10_area10_cap10') ) { ?><p class="cap_t inr_sp_none">&nbsp;</p><?php } ?>
								<?php if( get_sub_field('head_area_cap10_img10_area10_area10') ) { ?><p><?php the_sub_field('head_area_cap10_img10_area10_area10'); ?></p><?php } ?>
							</div>
						</div>
					</div>
				</section>
			<?php elseif(get_row_layout() == 'development01') : ?>
				<section class="other_section">
					<div class="other_section_inr">
						<div class="area">
							<?php if( get_sub_field('development01_head') ) { ?><h3><?php the_sub_field('development01_head'); ?></h3><?php } ?>
							<?php if( get_sub_field('development01_area1') ) { ?><p><?php the_sub_field('development01_area1'); ?></p><?php } ?>
						</div>
					</div>
					<?php if( get_sub_field('development01_table') ) { ?>
					<div>
						<div class="touch-caption">
							<p class="fa fa-hand-o-down fa-lg">スライドすると全体を表示します。</p>
						</div>
					</div>
					<div class="other_section_inr_table">
						<table class="other_table03 SCROLL">
							<tbody>
								<?php the_sub_field('development01_table'); ?>
							</tbody>
						</table>
					</div>
					<?php } ?>
						<?php if( get_sub_field('development01_area2') ) { ?><p><?php the_sub_field('development01_area2'); ?></p><?php } ?>
				</section>
			<?php elseif(get_row_layout() == 'development02') : ?>
				<section class="other_section">
					<div class="other_section_inr">
						<div class="area">
							<?php if( get_sub_field('development02_head') ) { ?><h3><?php the_sub_field('development02_head'); ?></h3><?php } ?>
							<div class="red">
								<?php if( get_sub_field('development02_area_red1') ) { ?><p><?php the_sub_field('development02_area_red1'); ?></p><?php } ?>
							</div>
							<div class="red">
								<?php if( get_sub_field('development02_area_red1-2') ) { ?><p class="rlast"><?php the_sub_field('development02_area_red1-2'); ?></p><?php } ?>
							</div>
							<?php if( get_sub_field('development02_area1') ) { ?><p><?php the_sub_field('development02_area1'); ?></p><?php } ?>
						</div>
						<div class="area">
							<div class="red">
								<?php if( get_sub_field('development02_area_red2') ) { ?><p class="rlast"><?php the_sub_field('development02_area_red2'); ?></p><?php } ?>
							</div>
							<?php if( get_sub_field('development02_area2') ) { ?><p><?php the_sub_field('development02_area2'); ?></p><?php } ?>
						</div>
						<div class="area">
							<div class="red">
								<?php if( get_sub_field('development02_area_red3') ) { ?><p class="rlast"><?php the_sub_field('development02_area_red3'); ?></p><?php } ?>
							</div>
							<?php if( get_sub_field('development02_area3') ) { ?><p><?php the_sub_field('development02_area3'); ?></p><?php } ?>
						</div>
						<div class="area">
							<div class="red">
								<?php if( get_sub_field('development02_area_red4') ) { ?><p class="rlast"><?php the_sub_field('development02_area_red4'); ?></p><?php } ?>
							</div>
							<?php if( get_sub_field('development02_area4') ) { ?><p><?php the_sub_field('development02_area4'); ?></p><?php } ?>
						</div>
						<div class="area">
							<div class="red">
								<?php if( get_sub_field('development02_area_red5') ) { ?><p class="rlast"><?php the_sub_field('development02_area_red5'); ?></p><?php } ?>
							</div>
							<?php if( get_sub_field('development02_area5') ) { ?><p><?php the_sub_field('development02_area5'); ?></p><?php } ?>
						</div>
						<div class="area">
							<div class="red">
								<?php if( get_sub_field('development02_area_red6') ) { ?><p class="rlast"><?php the_sub_field('development02_area_red6'); ?></p><?php } ?>
							</div>
							<?php if( get_sub_field('development02_area6') ) { ?><p><?php the_sub_field('development02_area6'); ?></p><?php } ?>
						</div>
						<div class="area">
							<div class="red">
								<?php if( get_sub_field('development02_area_red7') ) { ?><p class="rlast"><?php the_sub_field('development02_area_red7'); ?></p><?php } ?>
							</div>
							<?php if( get_sub_field('development02_area7') ) { ?><p><?php the_sub_field('development02_area7'); ?></p><?php } ?>
						</div>
					</div>
					<?php if( get_sub_field('development02_area8') ) { ?><p><?php the_sub_field('development02_area8'); ?></p><?php } ?>
				</section>
			<?php endif; ?>
		<?php endwhile; ?>
	</div>
</div>
		<div id="content_other">
			<section class="other_section">
			    <div class="other_section_inr">
			        <div class="area">
			            <h3>アクセスマップ</h3>
			            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d11086.203778364903!2d136.43991658309514!3d36.44484690832275!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x5ff84df1439b56e5%3A0xdb2ad6685d2c781!2z77yI5qCq77yJ5bCP5p2-44OX44Ot44K744K5!5e0!3m2!1sja!2sjp!4v1599751454668!5m2!1sja!2sjp" width="800" height="600" frameborder="0" style="border:0;width: 100%;height: 340px;" allowfullscreen="" aria-hidden="false" tabindex="0"></iframe>
			        </div>
			    </div>
			</section>
		</div>


<?php get_footer(); ?>