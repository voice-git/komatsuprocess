
<?php get_header(); ?>

<div class="about">
	<div class="about_top">
		<div class="other_top_inr">
			<div class="area">
				<h2><img src="<?php echo get_template_directory_uri(); ?>/assets/about_img/h2_about.png" width="500" height="80" alt="ABOUT 事業内容"></h2>
			</div>
			<div class="texture"></div>
		</div>
	</div>
	<div id="content_other">
		
		<?php while(has_sub_field('about')) : ?>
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
								<?php if( get_sub_field('head_area_cap10_img10_area10_cap1') ) { ?><p class="cap_t pc">&nbsp;</p><?php } ?>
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
								<?php if( get_sub_field('head_area_cap10_img10_area10_cap2') ) { ?><p class="cap_t pc">&nbsp;</p><?php } ?>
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
								<?php if( get_sub_field('head_area_cap10_img10_area10_cap3') ) { ?><p class="cap_t pc">&nbsp;</p><?php } ?>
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
								<?php if( get_sub_field('head_area_cap10_img10_area10_cap4') ) { ?><p class="cap_t pc">&nbsp;</p><?php } ?>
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
								<?php if( get_sub_field('head_area_cap10_img10_area10_cap5') ) { ?><p class="cap_t pc">&nbsp;</p><?php } ?>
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
								<?php if( get_sub_field('head_area_cap10_img10_area10_cap6') ) { ?><p class="cap_t pc">&nbsp;</p><?php } ?>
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
								<?php if( get_sub_field('head_area_cap10_img10_area10_cap7') ) { ?><p class="cap_t pc">&nbsp;</p><?php } ?>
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
								<?php if( get_sub_field('head_area_cap10_img10_area10_cap8') ) { ?><p class="cap_t pc">&nbsp;</p><?php } ?>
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
								<?php if( get_sub_field('head_area_cap10_img10_area10_cap9') ) { ?><p class="cap_t pc">&nbsp;</p><?php } ?>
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
								<?php if( get_sub_field('head_area_cap10_img10_area10_cap10') ) { ?><p class="cap_t pc">&nbsp;</p><?php } ?>
								<?php if( get_sub_field('head_area_cap10_img10_area10_area10') ) { ?><p><?php the_sub_field('head_area_cap10_img10_area10_area10'); ?></p><?php } ?>
							</div>
						</div>
					</div>
				</section>
			<?php elseif(get_row_layout() == 'about01') : ?>
				<section class="other_section">
					<div class="other_section_inr">
						<div class="area">
							<?php if( get_sub_field('about01_head') ) { ?><h3><?php the_sub_field('about01_head'); ?></h3><?php } ?>
							<?php if( get_sub_field('about01_area') ) { ?><p><?php the_sub_field('about01_area'); ?></p><?php } ?>
							<?php if( get_sub_field('about01_imgpc') ) { ?><?php $imgid = get_sub_field('about01_imgpc');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="pc" src="<?php echo $img[0]; ?>" width="1000" height="339" alt=""><?php } ?>
							<?php if( get_sub_field('about01_imgsp') ) { ?><?php $imgid = get_sub_field('about01_imgsp');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="sp" src="<?php echo $img[0]; ?>" width="500" height="339" alt=""><?php } ?>
						</div>
					</div>
				</section>
			<?php elseif(get_row_layout() == 'about02') : ?>
				<section class="other_section">
					<div class="other_section_inr">
						<div class="area">
							<?php if( get_sub_field('about02_head') ) { ?><h4><?php the_sub_field('about02_head'); ?></h4><?php } ?>
							<?php if( get_sub_field('about02_area') ) { ?><p><?php the_sub_field('about02_area'); ?></p><?php } ?>
						</div>
					</div>
				</section>
			<?php elseif(get_row_layout() == 'about03') : ?>
				<section class="other_section">
					<div class="other_section_inr">
						<div class="area">
							<?php if( get_sub_field('about03_head') ) { ?><h4><?php the_sub_field('about03_head'); ?></h4><?php } ?>
							<?php if( get_sub_field('about03_area1') ) { ?><p><?php the_sub_field('about03_area1'); ?></p><?php } ?>
							<?php if( get_sub_field('about03_area2') ) { ?><p><?php the_sub_field('about03_area2'); ?></p><?php } ?>
							<?php if( get_sub_field('about03_area3') ) { ?><p><?php the_sub_field('about03_area3'); ?></p><?php } ?>
							<?php if( get_sub_field('about03_area4') ) { ?><p><?php the_sub_field('about03_area4'); ?></p><?php } ?>
							<?php if( get_sub_field('about03_area5') ) { ?><p class="last"><?php the_sub_field('about03_area5'); ?></p><?php } ?>
						</div>
					</div>
				</section>
			<?php endif; ?>
		<?php endwhile; ?>
	</div>
</div>
<?php get_footer(); ?>