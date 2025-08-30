<?php get_header(); ?>
	
	<div id="content_detail">
		<div class="page-title">
		<p class="page-title">フラッシュサイン</p>
		</div>
		<?php while(has_sub_field('flashsign',166)) : ?>
			<?php if(get_row_layout() == 'head_area') : ?>
				<section class="detail_section">
					<div class="detail_section_inr02">
						<?php if( get_sub_field('head_area_head') ) { ?><h3><?php the_sub_field('head_area_head'); ?></h3><?php } ?>
						<?php if( get_sub_field('head_area_area') ) { ?><p><?php the_sub_field('head_area_area'); ?></p><?php } ?>
					</div>
				</section>
			<?php elseif(get_row_layout() == 'head_area_img2_cap2') : ?>
				<section class="detail_section">
					<div class="detail_section_inr02">
						<?php if( get_sub_field('head_area_img2_cap2_head') ) { ?><h3><?php the_sub_field('head_area_img2_cap2_head'); ?></h3><?php } ?>
						<?php if( get_sub_field('head_area_img2_cap2_area') ) { ?><p><?php the_sub_field('head_area_img2_cap2_area'); ?></p><?php } ?>
					</div>
					<div class="detail_section_inr">
						<div class="detail_section_left">
							<?php if( get_sub_field('head_area_img2_cap2_img1') ) { ?><?php $imgid = get_sub_field('head_area_img2_cap2_img1');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="480" height="340" alt="<?php the_sub_field('head_area_img2_cap2_cap1'); ?>"><?php } ?>
							<?php if( get_sub_field('head_area_img2_cap2_cap1') ) { ?><p class="cap_b"><?php the_sub_field('head_area_img2_cap2_cap1'); ?></p><?php } ?>
						</div>
						<div class="detail_section_right">
							<?php if( get_sub_field('head_area_img2_cap2_img2') ) { ?><?php $imgid = get_sub_field('head_area_img2_cap2_img2');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="480" height="340" alt="<?php the_sub_field('head_area_img2_cap2_cap2'); ?>"><?php } ?>
							<?php if( get_sub_field('head_area_img2_cap2_cap2') ) { ?><p class="cap_b"><?php the_sub_field('head_area_img2_cap2_cap2'); ?></p><?php } ?>
						</div>
					</div>
				</section>
			<?php elseif(get_row_layout() == 'head_area_img4_cap4') : ?>
				<section class="detail_section">
					<div class="detail_section_inr02">
						<?php if( get_sub_field('head_area_img4_cap4_head') ) { ?><h3><?php the_sub_field('head_area_img4_cap4_head'); ?></h3><?php } ?>
						<?php if( get_sub_field('head_area_img4_cap4_area') ) { ?><p><?php the_sub_field('head_area_img4_cap4_area'); ?></p><?php } ?>
					</div>
					<div class="detail_section_inr04">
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
				</section>
			<?php elseif(get_row_layout() == 'head_area_img4_cap4_img4_cap4') : ?>
				<section class="detail_section">
					<div class="detail_section_inr02">
						<?php if( get_sub_field('head_area_img4_cap4_img4_cap4_head') ) { ?><h3><?php the_sub_field('head_area_img4_cap4_img4_cap4_head'); ?></h3><?php } ?>
						<?php if( get_sub_field('head_area_img4_cap4_img4_cap4_area') ) { ?><p><?php the_sub_field('head_area_img4_cap4_img4_cap4_area'); ?></p><?php } ?>
					</div>
					<div class="detail_section_inr04">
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
					<div class="detail_section_inr04">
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
				</section>
			<?php elseif(get_row_layout() == 'head_area_cap10_img10_area10') : ?>
				<section class="detail_section">
					<div class="detail_section_inr02">
						<?php if( get_sub_field('head_area_cap10_img10_area10_head') ) { ?><h3><?php the_sub_field('head_area_cap10_img10_area10_head'); ?></h3><?php } ?>
						<?php if( get_sub_field('head_area_cap10_img10_area10_area') ) { ?><p><?php the_sub_field('head_area_cap10_img10_area10_area'); ?></p><?php } ?>
					</div>
					<div class="detail_section_inr">
						<div class="detail_section_left02">
							<?php if( get_sub_field('head_area_cap10_img10_area10_cap1') ) { ?><p class="cap_t"><?php the_sub_field('head_area_cap10_img10_area10_cap1'); ?></p><?php } ?>
							<?php if( get_sub_field('head_area_cap10_img10_area10_img1') ) { ?><?php $imgid = get_sub_field('head_area_cap10_img10_area10_img1');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="360" height="255" alt="<?php if( get_sub_field('head_area_cap10_img10_area10_cap1') ) { the_sub_field('head_area_cap10_img10_area10_cap1');} ?>"><?php } ?>
						</div>
						<div class="detail_section_right02">
							<?php if( get_sub_field('head_area_cap10_img10_area10_cap1') ) { ?><p class="cap_t pc">&nbsp;</p><?php } ?>
							<?php if( get_sub_field('head_area_cap10_img10_area10_area1') ) { ?><p><?php the_sub_field('head_area_cap10_img10_area10_area1'); ?></p><?php } ?>
						</div>
					</div>
					<div class="detail_section_inr">
						<div class="detail_section_left02">
							<?php if( get_sub_field('head_area_cap10_img10_area10_cap2') ) { ?><p class="cap_t"><?php the_sub_field('head_area_cap10_img10_area10_cap2'); ?></p><?php } ?>
							<?php if( get_sub_field('head_area_cap10_img10_area10_img2') ) { ?><?php $imgid = get_sub_field('head_area_cap10_img10_area10_img2');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="360" height="255" alt="<?php if( get_sub_field('head_area_cap10_img10_area10_cap2') ) { the_sub_field('head_area_cap10_img10_area10_cap2');} ?>"><?php } ?>
						</div>
						<div class="detail_section_right02">
							<?php if( get_sub_field('head_area_cap10_img10_area10_cap2') ) { ?><p class="cap_t pc">&nbsp;</p><?php } ?>
							<?php if( get_sub_field('head_area_cap10_img10_area10_area2') ) { ?><p><?php the_sub_field('head_area_cap10_img10_area10_area2'); ?></p><?php } ?>
						</div>
					</div>
					<div class="detail_section_inr">
						<div class="detail_section_left02">
							<?php if( get_sub_field('head_area_cap10_img10_area10_cap3') ) { ?><p class="cap_t"><?php the_sub_field('head_area_cap10_img10_area10_cap3'); ?></p><?php } ?>
							<?php if( get_sub_field('head_area_cap10_img10_area10_img3') ) { ?><?php $imgid = get_sub_field('head_area_cap10_img10_area10_img3');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="360" height="255" alt="<?php if( get_sub_field('head_area_cap10_img10_area10_cap3') ) { the_sub_field('head_area_cap10_img10_area10_cap3');} ?>"><?php } ?>
						</div>
						<div class="detail_section_right02">
							<?php if( get_sub_field('head_area_cap10_img10_area10_cap3') ) { ?><p class="cap_t pc">&nbsp;</p><?php } ?>
							<?php if( get_sub_field('head_area_cap10_img10_area10_area3') ) { ?><p><?php the_sub_field('head_area_cap10_img10_area10_area3'); ?></p><?php } ?>
						</div>
					</div>
					<div class="detail_section_inr">
						<div class="detail_section_left02">
							<?php if( get_sub_field('head_area_cap10_img10_area10_cap4') ) { ?><p class="cap_t"><?php the_sub_field('head_area_cap10_img10_area10_cap4'); ?></p><?php } ?>
							<?php if( get_sub_field('head_area_cap10_img10_area10_img4') ) { ?><?php $imgid = get_sub_field('head_area_cap10_img10_area10_img4');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="360" height="255" alt="<?php if( get_sub_field('head_area_cap10_img10_area10_cap4') ) { the_sub_field('head_area_cap10_img10_area10_cap4');} ?>"><?php } ?>
						</div>
						<div class="detail_section_right02">
							<?php if( get_sub_field('head_area_cap10_img10_area10_cap4') ) { ?><p class="cap_t pc">&nbsp;</p><?php } ?>
							<?php if( get_sub_field('head_area_cap10_img10_area10_area4') ) { ?><p><?php the_sub_field('head_area_cap10_img10_area10_area4'); ?></p><?php } ?>
						</div>
					</div>
					<div class="detail_section_inr">
						<div class="detail_section_left02">
							<?php if( get_sub_field('head_area_cap10_img10_area10_cap5') ) { ?><p class="cap_t"><?php the_sub_field('head_area_cap10_img10_area10_cap5'); ?></p><?php } ?>
							<?php if( get_sub_field('head_area_cap10_img10_area10_img5') ) { ?><?php $imgid = get_sub_field('head_area_cap10_img10_area10_img5');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="360" height="255" alt="<?php if( get_sub_field('head_area_cap10_img10_area10_cap5') ) { the_sub_field('head_area_cap10_img10_area10_cap5');} ?>"><?php } ?>
						</div>
						<div class="detail_section_right02">
							<?php if( get_sub_field('head_area_cap10_img10_area10_cap5') ) { ?><p class="cap_t pc">&nbsp;</p><?php } ?>
							<?php if( get_sub_field('head_area_cap10_img10_area10_area5') ) { ?><p><?php the_sub_field('head_area_cap10_img10_area10_area5'); ?></p><?php } ?>
						</div>
					</div>
					<div class="detail_section_inr">
						<div class="detail_section_left02">
							<?php if( get_sub_field('head_area_cap10_img10_area10_cap6') ) { ?><p class="cap_t"><?php the_sub_field('head_area_cap10_img10_area10_cap6'); ?></p><?php } ?>
							<?php if( get_sub_field('head_area_cap10_img10_area10_img6') ) { ?><?php $imgid = get_sub_field('head_area_cap10_img10_area10_img6');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="360" height="255" alt="<?php if( get_sub_field('head_area_cap10_img10_area10_cap6') ) { the_sub_field('head_area_cap10_img10_area10_cap6');} ?>"><?php } ?>
						</div>
						<div class="detail_section_right02">
							<?php if( get_sub_field('head_area_cap10_img10_area10_cap6') ) { ?><p class="cap_t pc">&nbsp;</p><?php } ?>
							<?php if( get_sub_field('head_area_cap10_img10_area10_area6') ) { ?><p><?php the_sub_field('head_area_cap10_img10_area10_area6'); ?></p><?php } ?>
						</div>
					</div>
					<div class="detail_section_inr">
						<div class="detail_section_left02">
							<?php if( get_sub_field('head_area_cap10_img10_area10_cap7') ) { ?><p class="cap_t"><?php the_sub_field('head_area_cap10_img10_area10_cap7'); ?></p><?php } ?>
							<?php if( get_sub_field('head_area_cap10_img10_area10_img7') ) { ?><?php $imgid = get_sub_field('head_area_cap10_img10_area10_img7');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="360" height="255" alt="<?php if( get_sub_field('head_area_cap10_img10_area10_cap7') ) { the_sub_field('head_area_cap10_img10_area10_cap7');} ?>"><?php } ?>
						</div>
						<div class="detail_section_right02">
							<?php if( get_sub_field('head_area_cap10_img10_area10_cap7') ) { ?><p class="cap_t pc">&nbsp;</p><?php } ?>
							<?php if( get_sub_field('head_area_cap10_img10_area10_area7') ) { ?><p><?php the_sub_field('head_area_cap10_img10_area10_area7'); ?></p><?php } ?>
						</div>
					</div>
					<div class="detail_section_inr">
						<div class="detail_section_left02">
							<?php if( get_sub_field('head_area_cap10_img10_area10_cap8') ) { ?><p class="cap_t"><?php the_sub_field('head_area_cap10_img10_area10_cap8'); ?></p><?php } ?>
							<?php if( get_sub_field('head_area_cap10_img10_area10_img8') ) { ?><?php $imgid = get_sub_field('head_area_cap10_img10_area10_img8');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="360" height="255" alt="<?php if( get_sub_field('head_area_cap10_img10_area10_cap8') ) { the_sub_field('head_area_cap10_img10_area10_cap8');} ?>"><?php } ?>
						</div>
						<div class="detail_section_right02">
							<?php if( get_sub_field('head_area_cap10_img10_area10_cap8') ) { ?><p class="cap_t pc">&nbsp;</p><?php } ?>
							<?php if( get_sub_field('head_area_cap10_img10_area10_area8') ) { ?><p><?php the_sub_field('head_area_cap10_img10_area10_area8'); ?></p><?php } ?>
						</div>
					</div>
					<div class="detail_section_inr">
						<div class="detail_section_left02">
							<?php if( get_sub_field('head_area_cap10_img10_area10_cap9') ) { ?><p class="cap_t"><?php the_sub_field('head_area_cap10_img10_area10_cap9'); ?></p><?php } ?>
							<?php if( get_sub_field('head_area_cap10_img10_area10_img9') ) { ?><?php $imgid = get_sub_field('head_area_cap10_img10_area10_img9');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="360" height="255" alt="<?php if( get_sub_field('head_area_cap10_img10_area10_cap9') ) { the_sub_field('head_area_cap10_img10_area10_cap9');} ?>"><?php } ?>
						</div>
						<div class="detail_section_right02">
							<?php if( get_sub_field('head_area_cap10_img10_area10_cap9') ) { ?><p class="cap_t pc">&nbsp;</p><?php } ?>
							<?php if( get_sub_field('head_area_cap10_img10_area10_area9') ) { ?><p><?php the_sub_field('head_area_cap10_img10_area10_area9'); ?></p><?php } ?>
						</div>
					</div>
					<div class="detail_section_inr">
						<div class="detail_section_left02">
							<?php if( get_sub_field('head_area_cap10_img10_area10_cap10') ) { ?><p class="cap_t"><?php the_sub_field('head_area_cap10_img10_area10_cap10'); ?></p><?php } ?>
							<?php if( get_sub_field('head_area_cap10_img10_area10_img10') ) { ?><?php $imgid = get_sub_field('head_area_cap10_img10_area10_img10');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="360" height="255" alt="<?php if( get_sub_field('head_area_cap10_img10_area10_cap10') ) { the_sub_field('head_area_cap10_img10_area10_cap10');} ?>"><?php } ?>
						</div>
						<div class="detail_section_right02">
							<?php if( get_sub_field('head_area_cap10_img10_area10_cap10') ) { ?><p class="cap_t pc">&nbsp;</p><?php } ?>
							<?php if( get_sub_field('head_area_cap10_img10_area10_area10') ) { ?><p><?php the_sub_field('head_area_cap10_img10_area10_area10'); ?></p><?php } ?>
						</div>
					</div>
				</section>
			<?php elseif(get_row_layout() == 'flashsign01') : ?>
				<section class="detail_section">
					<div class="detail_section_inr">
						<div class="detail_section_left">
							<?php if( get_sub_field('flashsign01_img1') ) { ?><?php $imgid = get_sub_field('flashsign01_img1');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="480" height="340" alt="フラッシュサイン 道路の縁石 日中"><?php } ?>
						</div>
						<div class="detail_section_right">
							<?php if( get_sub_field('flashsign01_img2') ) { ?><?php $imgid = get_sub_field('flashsign01_img2');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="480" height="340" alt="フラッシュサイン 道路の縁石 夜間"><?php } ?>
						</div>
					</div>
				</section>
			<?php elseif(get_row_layout() == 'flashsign02') : ?>
				<section class="detail_section">
					<div class="detail_section_inr">
						<div class="detail_section_left">
							<img src="<?php echo get_template_directory_uri(); ?>/assets/flashsign_img/img_flashsign03.jpg" width="480" height="340" alt="歩車道境界ブロック">
						</div>
						<div class="detail_section_right">
						<?php if( get_sub_field('flashsign02_head') ) { ?><h3><?php the_sub_field('flashsign02_head'); ?></h3><?php } ?>
						<?php if( get_sub_field('flashsign02_area') ) { ?><p><?php the_sub_field('flashsign02_area'); ?></p><?php } ?>
						</div>
					</div>
				</section>
			<?php elseif(get_row_layout() == 'flashsign02-2') : ?>
				<section class="detail_section">
					<div class="detail_section_inr">
						<div class="detail_section_left">
							<?php if( get_sub_field('flashsign02_img1-2') ) { ?><?php $imgid = get_sub_field('flashsign02_img1-2');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="480" height="340" alt="歩車道境界ブロック"><?php } ?>
						</div>
						<div class="detail_section_right">
						<?php if( get_sub_field('flashsign02_head-2') ) { ?><h3><?php the_sub_field('flashsign02_head-2'); ?></h3><?php } ?>
						<?php if( get_sub_field('flashsign02_area-2') ) { ?><p><?php the_sub_field('flashsign02_area-2'); ?></p><?php } ?>
						</div>
					</div>
				</section>
			<?php elseif(get_row_layout() == 'flashsign03') : ?>
				<section class="detail_section">
					<div class="detail_section_inr02">
						<?php if( get_sub_field('flashsign03_head') ) { ?><h3><?php the_sub_field('flashsign03_head'); ?></h3><?php } ?>
						<?php if( get_sub_field('flashsign03_area') ) { ?><p><?php the_sub_field('flashsign03_area'); ?></p><?php } ?>
					</div>
					<div class="detail_section_inr">
						<div class="detail_section_left">
							<?php if( get_sub_field('flashsign03_area1') ) { ?><p class="cap_t"><?php the_sub_field('flashsign03_area1'); ?></p><?php } ?>
							<?php if( get_sub_field('flashsign03_img1') ) { ?><?php $imgid = get_sub_field('flashsign03_img1');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="480" height="340" alt="フラッシュサイン先付けタイプ施工例"><?php } ?>
						</div>
						<div class="detail_section_right">
							<?php if( get_sub_field('flashsign03_img2') ) { ?><p class="cap_t">&nbsp;</p>
							<?php $imgid = get_sub_field('flashsign03_img2');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="480" height="340" alt="フラッシュサイン（反射）"><?php } ?>
						</div>
					</div>
					<div class="detail_section_inr">
						<div class="detail_section_left">
							<?php if( get_sub_field('flashsign03_area3') ) { ?><p class="cap_t"><?php the_sub_field('flashsign03_area3'); ?></p><?php } ?>
							<?php if( get_sub_field('flashsign03_img3') ) { ?><?php $imgid = get_sub_field('flashsign03_img3');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="480" height="340" alt="フラッシュサイン後付けタイプ施工例"><?php } ?>
						</div>
						<div class="detail_section_right">
							<?php if( get_sub_field('flashsign03_img4') ) { ?><p class="cap_t">&nbsp;</p>
							<?php $imgid = get_sub_field('flashsign03_img4');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="480" height="340" alt="フラッシュサイン（反射）"><?php } ?>
						</div>
					</div>
				</section>
			<?php elseif(get_row_layout() == 'flashsign04') : ?>
				<section class="detail_section">
					<div class="detail_section_inr02">
						<h3><?php the_sub_field('flashsign04_head'); ?></h3>
						<p><?php the_sub_field('flashsign04_area1'); ?></p>
					</div>
					<div class="detail_section_inr02">
						<p><?php the_sub_field('flashsign04_area2'); ?></p>
						<?php if( get_sub_field('flashsign04_table1') ) { ?>
						<div class="touch-caption">
							<p class="fa fa-hand-o-down fa-lg">スライドすると全体を表示します。</p>
						</div>
						<div class="detail_section_inr_table">
							<table class="detail_table SCROLL tw650">
								<tbody>
									<?php the_sub_field('flashsign04_table1'); ?>
								</tbody>
							</table>
							<?php if( get_sub_field('flashsign04_area3') ) { ?><p class="cap_b"><?php the_sub_field('flashsign04_area3'); ?></p><?php } ?>
						</div>
						<?php } ?>
					</div>
					<div class="detail_section_inr02">
						<?php if( get_sub_field('flashsign04_area4') ) { ?><p><?php the_sub_field('flashsign04_area4'); ?></p><?php } ?>
						<?php if( get_sub_field('flashsign04_table2') ) { ?>
						<div class="touch-caption">
							<p class="fa fa-hand-o-down fa-lg">スライドすると全体を表示します。</p>
						</div>
						<div class="detail_section_inr_table">
							<table class="detail_table SCROLL">
								<tbody>
									<?php the_sub_field('flashsign04_table2'); ?>
								</tbody>
							</table>
						</div>
						<?php } ?>
					</div>
				</section>
			<?php elseif(get_row_layout() == 'flashsign05') : ?>
				<section class="detail_section">
					<div class="detail_section_inr03">
						<?php if( get_sub_field('flashsign05_head') ) { ?><h3><?php the_sub_field('flashsign05_head'); ?></h3><?php } ?>
						<?php if( get_sub_field('flashsign05_area') ) { ?><p><?php the_sub_field('flashsign05_area'); ?></p><?php } ?>
					</div>
					<div class="detail_section_inr">
						<div class="detail_section_left">
							<?php if( get_sub_field('flashsign05_area1') ) { ?><p class="cap_t"><?php the_sub_field('flashsign05_area1'); ?></p><?php } ?>
							<?php if( get_sub_field('flashsign05_img1') ) { ?><?php $imgid = get_sub_field('flashsign05_img1');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="480" height="340" alt="型枠"><?php } ?>
						</div>
						<div class="detail_section_right">
							<?php if( get_sub_field('flashsign05_area2') ) { ?><p class="cap_t"><?php the_sub_field('flashsign05_area2'); ?></p><?php } ?>
							<?php if( get_sub_field('flashsign05_img2') ) { ?><?php $imgid = get_sub_field('flashsign05_img2');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="480" height="340" alt="打設"><?php } ?>
						</div>
					</div>
					<div class="detail_section_inr">
						<div class="detail_section_left">
							<?php if( get_sub_field('flashsign05_area3') ) { ?><p class="cap_t"><?php the_sub_field('flashsign05_area3'); ?></p><?php } ?>
							<?php if( get_sub_field('flashsign05_img3') ) { ?><?php $imgid = get_sub_field('flashsign05_img3');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="480" height="340" alt="脱型し完成"><?php } ?>
						</div>
						<div class="detail_section_right">
							<?php if( get_sub_field('flashsign05_area4') ) { ?><p class="cap_t"><?php the_sub_field('flashsign05_area4'); ?></p><?php } ?>
							<?php if( get_sub_field('flashsign05_img4') ) { ?><?php $imgid = get_sub_field('flashsign05_img4');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="480" height="340" alt=""><?php } ?>
						</div>
					</div><br><br><br>
					<div class="detail_section_inr03">
						<?php if( get_sub_field('flashsign05_area5') ) { ?><p><?php the_sub_field('flashsign05_area5'); ?></p><?php } ?>
					</div>
					<div class="detail_section_inr">
						<div class="detail_section_left">
							<?php if( get_sub_field('flashsign05_area6') ) { ?><p class="cap_t"><?php the_sub_field('flashsign05_area6'); ?></p><?php } ?>
							<?php if( get_sub_field('flashsign05_img6') ) { ?><?php $imgid = get_sub_field('flashsign05_img6');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="480" height="340" alt="下処理"><?php } ?>
						</div>
						<div class="detail_section_right">
							<?php if( get_sub_field('flashsign05_area7') ) { ?><p class="cap_t"><?php the_sub_field('flashsign05_area7'); ?></p><?php } ?>
							<?php if( get_sub_field('flashsign05_img7') ) { ?><?php $imgid = get_sub_field('flashsign05_img7');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="480" height="340" alt="KPボンド塗付"><?php } ?>
						</div>
					</div>
					<div class="detail_section_inr">
						<div class="detail_section_left">
							<?php if( get_sub_field('flashsign05_area8') ) { ?><p class="cap_t"><?php the_sub_field('flashsign05_area8'); ?></p><?php } ?>
							<?php if( get_sub_field('flashsign05_img8') ) { ?><?php $imgid = get_sub_field('flashsign05_img8');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="480" height="340" alt="シート貼り付け"><?php } ?>
						</div>
						<div class="detail_section_right">
							<?php if( get_sub_field('flashsign05_area9') ) { ?><p class="cap_t"><?php the_sub_field('flashsign05_area9'); ?></p><?php } ?>
							<?php if( get_sub_field('flashsign05_img9') ) { ?><?php $imgid = get_sub_field('flashsign05_img9');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="480" height="340" alt="完成"><?php } ?>
						</div>
					</div>
				</section>
			<?php elseif(get_row_layout() == '見出し文章文章9画像9') : ?>
				<section class="detail_section">
					<div class="detail_section_inr03">
						<?php if( get_sub_field('flashsign05-02_head') ) { ?><h3><?php the_sub_field('flashsign05-02_head'); ?></h3><?php } ?>
						<?php if( get_sub_field('flashsign05-02_area') ) { ?><p><?php the_sub_field('flashsign05-02_area'); ?></p><?php } ?>
					</div>
					<div class="detail_section_inr">
						<div class="detail_section_left">
							<?php if( get_sub_field('flashsign05-02_area1') ) { ?><p class="cap_t"><?php the_sub_field('flashsign05-02_area1'); ?></p><?php } ?>
							<?php if( get_sub_field('flashsign05-02_img1') ) { ?><?php $imgid = get_sub_field('flashsign05-02_img1');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="480" height="340" alt="型枠"><?php } ?>
						</div>
						<div class="detail_section_right">
							<?php if( get_sub_field('flashsign05-02_area2') ) { ?><p class="cap_t"><?php the_sub_field('flashsign05-02_area2'); ?></p><?php } ?>
							<?php if( get_sub_field('flashsign05-02_img2') ) { ?><?php $imgid = get_sub_field('flashsign05-02_img2');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="480" height="340" alt="打設"><?php } ?>
						</div>
					</div>
					<div class="detail_section_inr">
						<div class="detail_section_left">
							<?php if( get_sub_field('flashsign05-02_area3') ) { ?><p class="cap_t"><?php the_sub_field('flashsign05-02_area3'); ?></p><?php } ?>
							<?php if( get_sub_field('flashsign05-02_img3') ) { ?><?php $imgid = get_sub_field('flashsign05-02_img3');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="480" height="340" alt="脱型し完成"><?php } ?>
						</div>
						<div class="detail_section_right">
							<?php if( get_sub_field('flashsign05-02_area4') ) { ?><p class="cap_t"><?php the_sub_field('flashsign05-02_area4'); ?></p><?php } ?>
							<?php if( get_sub_field('flashsign05-02_img4') ) { ?><?php $imgid = get_sub_field('flashsign05-02_img4');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="480" height="340" alt=""><?php } ?>
						</div>
					</div><br><br><br>
					<div class="detail_section_inr03">
						<?php if( get_sub_field('flashsign05-02_area5') ) { ?><p><?php the_sub_field('flashsign05-02_area5'); ?></p><?php } ?>
					</div>
					<div class="detail_section_inr">
						<div class="detail_section_left">
							<?php if( get_sub_field('flashsign05-02_area6') ) { ?><p class="cap_t"><?php the_sub_field('flashsign05-02_area6'); ?></p><?php } ?>
							<?php if( get_sub_field('flashsign05-02_img6') ) { ?><?php $imgid = get_sub_field('flashsign05-02_img6');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="480" height="340" alt="下処理"><?php } ?>
						</div>
						<div class="detail_section_right">
							<?php if( get_sub_field('flashsign05-02_area7') ) { ?><p class="cap_t"><?php the_sub_field('flashsign05-02_area7'); ?></p><?php } ?>
							<?php if( get_sub_field('flashsign05-02_img7') ) { ?><?php $imgid = get_sub_field('flashsign05-02_img7');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="480" height="340" alt="KPボンド塗付"><?php } ?>
						</div>
					</div>
					<div class="detail_section_inr">
						<div class="detail_section_left">
							<?php if( get_sub_field('flashsign05-02_area8') ) { ?><p class="cap_t"><?php the_sub_field('flashsign05-02_area8'); ?></p><?php } ?>
							<?php if( get_sub_field('flashsign05-02_img8') ) { ?><?php $imgid = get_sub_field('flashsign05-02_img8');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="480" height="340" alt="シート貼り付け"><?php } ?>
						</div>
						<div class="detail_section_right">
							<?php if( get_sub_field('flashsign05-02_area9') ) { ?><p class="cap_t"><?php the_sub_field('flashsign05-02_area9'); ?></p><?php } ?>
							<?php if( get_sub_field('flashsign05-02_img9') ) { ?><?php $imgid = get_sub_field('flashsign05-02_img9');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="480" height="340" alt="完成"><?php } ?>
						</div>
					</div>
				</section>
			<?php elseif(get_row_layout() == 'flashsign06') : ?>
				<section class="detail_section">
					<div class="detail_section_inr02">
						<?php if( get_sub_field('flashsign06_head') ) { ?><h3><?php the_sub_field('flashsign06_head'); ?></h3><?php } ?>
						<?php if( get_sub_field('flashsign06_area') ) { ?><p><?php the_sub_field('flashsign06_area'); ?></p><?php } ?>
					</div>
				</section>
			<?php elseif(get_row_layout() == 'flashsign07') : ?>
				<section class="detail_section">
					<div class="detail_section_inr02">
						<?php if( get_sub_field('flashsign07_head') ) { ?><h3><?php the_sub_field('flashsign07_head'); ?></h3><?php } ?>
						<?php if( get_sub_field('flashsign07_area') ) { ?><p><?php the_sub_field('flashsign07_area'); ?></p><?php } ?>
					</div>
					<div class="detail_section_inr">
						<div class="detail_section_left">
							<video class="detail_mov" src="<?php echo get_template_directory_uri(); ?>/assets/flashsign_img/flashsign01.mp4" muted controls></video>
							<?php if( get_sub_field('flashsign07_area1') ) { ?><p class="cap_b"><?php the_sub_field('flashsign07_area1'); ?></p><?php } ?>
						</div>
						<div class="detail_section_right">
							<video class="detail_mov" src="<?php echo get_template_directory_uri(); ?>/assets/flashsign_img/flashsign02.mp4" muted controls></video>
							<?php if( get_sub_field('flashsign07_area2') ) { ?><p class="cap_b"><?php the_sub_field('flashsign07_area2'); ?></p><?php } ?>
						</div>
					</div>
					<div class="detail_section_inr">
						<div class="detail_section_left">
							<video class="detail_mov" src="<?php echo get_template_directory_uri(); ?>/assets/flashsign_img/flashsign03.mp4" muted controls></video>
							<?php if( get_sub_field('flashsign07_area3') ) { ?><p class="cap_b"><?php the_sub_field('flashsign07_area3'); ?></p><?php } ?>
						</div>
						<div class="detail_section_right">
							<video class="detail_mov" src="<?php echo get_template_directory_uri(); ?>/assets/flashsign_img/flashsign04.mp4" muted controls></video>
							<?php if( get_sub_field('flashsign07_area4') ) { ?><p class="cap_b"><?php the_sub_field('flashsign07_area4'); ?></p><?php } ?>
						</div>
					</div>
				</section>
			<?php endif; ?>
		<?php endwhile; ?>
	</div>
	<?php get_footer(); ?>