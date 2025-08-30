<?php get_header(); ?>
	
	<div id="content_detail">
		<div class="page-title">
		<p>蓄光式避難誘導標識<br>蓄光式消防標識</p>
		<a href="/items_name/chikukosticker">ご購入はこちら<img class="siro" src="<?php echo get_template_directory_uri(); ?>/assets/images/top/cart_w.svg" width="24" height="18" alt=""><img class="kuro" src="<?php echo get_template_directory_uri(); ?>/assets/images/common/view_cart2.svg" width="24" height="18" alt=""></a>
		</div>
		
		<?php while(has_sub_field('fluorescentsigns')) : ?>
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
							<?php if( get_sub_field('head_area_cap10_img10_area10_cap1') ) { ?><p class="cap_t inr_sp_none">&nbsp;</p><?php } ?>
							<?php if( get_sub_field('head_area_cap10_img10_area10_area1') ) { ?><p><?php the_sub_field('head_area_cap10_img10_area10_area1'); ?></p><?php } ?>
						</div>
					</div>
					<div class="detail_section_inr">
						<div class="detail_section_left02">
							<?php if( get_sub_field('head_area_cap10_img10_area10_cap2') ) { ?><p class="cap_t"><?php the_sub_field('head_area_cap10_img10_area10_cap2'); ?></p><?php } ?>
							<?php if( get_sub_field('head_area_cap10_img10_area10_img2') ) { ?><?php $imgid = get_sub_field('head_area_cap10_img10_area10_img2');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="360" height="255" alt="<?php if( get_sub_field('head_area_cap10_img10_area10_cap2') ) { the_sub_field('head_area_cap10_img10_area10_cap2');} ?>"><?php } ?>
						</div>
						<div class="detail_section_right02">
							<?php if( get_sub_field('head_area_cap10_img10_area10_cap2') ) { ?><p class="cap_t inr_sp_none">&nbsp;</p><?php } ?>
							<?php if( get_sub_field('head_area_cap10_img10_area10_area2') ) { ?><p><?php the_sub_field('head_area_cap10_img10_area10_area2'); ?></p><?php } ?>
						</div>
					</div>
					<div class="detail_section_inr">
						<div class="detail_section_left02">
							<?php if( get_sub_field('head_area_cap10_img10_area10_cap3') ) { ?><p class="cap_t"><?php the_sub_field('head_area_cap10_img10_area10_cap3'); ?></p><?php } ?>
							<?php if( get_sub_field('head_area_cap10_img10_area10_img3') ) { ?><?php $imgid = get_sub_field('head_area_cap10_img10_area10_img3');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="360" height="255" alt="<?php if( get_sub_field('head_area_cap10_img10_area10_cap3') ) { the_sub_field('head_area_cap10_img10_area10_cap3');} ?>"><?php } ?>
						</div>
						<div class="detail_section_right02">
							<?php if( get_sub_field('head_area_cap10_img10_area10_cap3') ) { ?><p class="cap_t inr_sp_none">&nbsp;</p><?php } ?>
							<?php if( get_sub_field('head_area_cap10_img10_area10_area3') ) { ?><p><?php the_sub_field('head_area_cap10_img10_area10_area3'); ?></p><?php } ?>
						</div>
					</div>
					<div class="detail_section_inr">
						<div class="detail_section_left02">
							<?php if( get_sub_field('head_area_cap10_img10_area10_cap4') ) { ?><p class="cap_t"><?php the_sub_field('head_area_cap10_img10_area10_cap4'); ?></p><?php } ?>
							<?php if( get_sub_field('head_area_cap10_img10_area10_img4') ) { ?><?php $imgid = get_sub_field('head_area_cap10_img10_area10_img4');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="360" height="255" alt="<?php if( get_sub_field('head_area_cap10_img10_area10_cap4') ) { the_sub_field('head_area_cap10_img10_area10_cap4');} ?>"><?php } ?>
						</div>
						<div class="detail_section_right02">
							<?php if( get_sub_field('head_area_cap10_img10_area10_cap4') ) { ?><p class="cap_t inr_sp_none">&nbsp;</p><?php } ?>
							<?php if( get_sub_field('head_area_cap10_img10_area10_area4') ) { ?><p><?php the_sub_field('head_area_cap10_img10_area10_area4'); ?></p><?php } ?>
						</div>
					</div>
					<div class="detail_section_inr">
						<div class="detail_section_left02">
							<?php if( get_sub_field('head_area_cap10_img10_area10_cap5') ) { ?><p class="cap_t"><?php the_sub_field('head_area_cap10_img10_area10_cap5'); ?></p><?php } ?>
							<?php if( get_sub_field('head_area_cap10_img10_area10_img5') ) { ?><?php $imgid = get_sub_field('head_area_cap10_img10_area10_img5');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="360" height="255" alt="<?php if( get_sub_field('head_area_cap10_img10_area10_cap5') ) { the_sub_field('head_area_cap10_img10_area10_cap5');} ?>"><?php } ?>
						</div>
						<div class="detail_section_right02">
							<?php if( get_sub_field('head_area_cap10_img10_area10_cap5') ) { ?><p class="cap_t inr_sp_none">&nbsp;</p><?php } ?>
							<?php if( get_sub_field('head_area_cap10_img10_area10_area5') ) { ?><p><?php the_sub_field('head_area_cap10_img10_area10_area5'); ?></p><?php } ?>
						</div>
					</div>
					<div class="detail_section_inr">
						<div class="detail_section_left02">
							<?php if( get_sub_field('head_area_cap10_img10_area10_cap6') ) { ?><p class="cap_t"><?php the_sub_field('head_area_cap10_img10_area10_cap6'); ?></p><?php } ?>
							<?php if( get_sub_field('head_area_cap10_img10_area10_img6') ) { ?><?php $imgid = get_sub_field('head_area_cap10_img10_area10_img6');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="360" height="255" alt="<?php if( get_sub_field('head_area_cap10_img10_area10_cap6') ) { the_sub_field('head_area_cap10_img10_area10_cap6');} ?>"><?php } ?>
						</div>
						<div class="detail_section_right02">
							<?php if( get_sub_field('head_area_cap10_img10_area10_cap6') ) { ?><p class="cap_t inr_sp_none">&nbsp;</p><?php } ?>
							<?php if( get_sub_field('head_area_cap10_img10_area10_area6') ) { ?><p><?php the_sub_field('head_area_cap10_img10_area10_area6'); ?></p><?php } ?>
						</div>
					</div>
					<div class="detail_section_inr">
						<div class="detail_section_left02">
							<?php if( get_sub_field('head_area_cap10_img10_area10_cap7') ) { ?><p class="cap_t"><?php the_sub_field('head_area_cap10_img10_area10_cap7'); ?></p><?php } ?>
							<?php if( get_sub_field('head_area_cap10_img10_area10_img7') ) { ?><?php $imgid = get_sub_field('head_area_cap10_img10_area10_img7');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="360" height="255" alt="<?php if( get_sub_field('head_area_cap10_img10_area10_cap7') ) { the_sub_field('head_area_cap10_img10_area10_cap7');} ?>"><?php } ?>
						</div>
						<div class="detail_section_right02">
							<?php if( get_sub_field('head_area_cap10_img10_area10_cap7') ) { ?><p class="cap_t inr_sp_none">&nbsp;</p><?php } ?>
							<?php if( get_sub_field('head_area_cap10_img10_area10_area7') ) { ?><p><?php the_sub_field('head_area_cap10_img10_area10_area7'); ?></p><?php } ?>
						</div>
					</div>
					<div class="detail_section_inr">
						<div class="detail_section_left02">
							<?php if( get_sub_field('head_area_cap10_img10_area10_cap8') ) { ?><p class="cap_t"><?php the_sub_field('head_area_cap10_img10_area10_cap8'); ?></p><?php } ?>
							<?php if( get_sub_field('head_area_cap10_img10_area10_img8') ) { ?><?php $imgid = get_sub_field('head_area_cap10_img10_area10_img8');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="360" height="255" alt="<?php if( get_sub_field('head_area_cap10_img10_area10_cap8') ) { the_sub_field('head_area_cap10_img10_area10_cap8');} ?>"><?php } ?>
						</div>
						<div class="detail_section_right02">
							<?php if( get_sub_field('head_area_cap10_img10_area10_cap8') ) { ?><p class="cap_t inr_sp_none">&nbsp;</p><?php } ?>
							<?php if( get_sub_field('head_area_cap10_img10_area10_area8') ) { ?><p><?php the_sub_field('head_area_cap10_img10_area10_area8'); ?></p><?php } ?>
						</div>
					</div>
					<div class="detail_section_inr">
						<div class="detail_section_left02">
							<?php if( get_sub_field('head_area_cap10_img10_area10_cap9') ) { ?><p class="cap_t"><?php the_sub_field('head_area_cap10_img10_area10_cap9'); ?></p><?php } ?>
							<?php if( get_sub_field('head_area_cap10_img10_area10_img9') ) { ?><?php $imgid = get_sub_field('head_area_cap10_img10_area10_img9');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="360" height="255" alt="<?php if( get_sub_field('head_area_cap10_img10_area10_cap9') ) { the_sub_field('head_area_cap10_img10_area10_cap9');} ?>"><?php } ?>
						</div>
						<div class="detail_section_right02">
							<?php if( get_sub_field('head_area_cap10_img10_area10_cap9') ) { ?><p class="cap_t inr_sp_none">&nbsp;</p><?php } ?>
							<?php if( get_sub_field('head_area_cap10_img10_area10_area9') ) { ?><p><?php the_sub_field('head_area_cap10_img10_area10_area9'); ?></p><?php } ?>
						</div>
					</div>
					<div class="detail_section_inr">
						<div class="detail_section_left02">
							<?php if( get_sub_field('head_area_cap10_img10_area10_cap10') ) { ?><p class="cap_t"><?php the_sub_field('head_area_cap10_img10_area10_cap10'); ?></p><?php } ?>
							<?php if( get_sub_field('head_area_cap10_img10_area10_img10') ) { ?><?php $imgid = get_sub_field('head_area_cap10_img10_area10_img10');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="360" height="255" alt="<?php if( get_sub_field('head_area_cap10_img10_area10_cap10') ) { the_sub_field('head_area_cap10_img10_area10_cap10');} ?>"><?php } ?>
						</div>
						<div class="detail_section_right02">
							<?php if( get_sub_field('head_area_cap10_img10_area10_cap10') ) { ?><p class="cap_t inr_sp_none">&nbsp;</p><?php } ?>
							<?php if( get_sub_field('head_area_cap10_img10_area10_area10') ) { ?><p><?php the_sub_field('head_area_cap10_img10_area10_area10'); ?></p><?php } ?>
						</div>
					</div>
				</section>
			<?php elseif(get_row_layout() == 'fluorescentsigns01') : ?>
				<section class="detail_section">
					<div class="detail_section_inr">
						<div class="detail_section_left">
							<?php if( get_sub_field('fluorescentsigns01_img1') ) { ?><?php $imgid = get_sub_field('fluorescentsigns01_img1');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="480" height="400" alt="蓄光式避難誘導標識（通常時）"><?php } ?>
						</div>
						<div class="detail_section_right">
							<?php if( get_sub_field('fluorescentsigns01_img2') ) { ?><?php $imgid = get_sub_field('fluorescentsigns01_img2');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="480" height="400" alt="蓄光式避難誘導標識（蓄光時）"><?php } ?>
						</div>
					</div>
					<div class="detail_section_inr02">
						<?php if( get_sub_field('fluorescentsigns01_area1') ) { ?><p><?php the_sub_field('fluorescentsigns01_area1'); ?></p><?php } ?><br><br>
					</div>
					<div class="detail_section_inr04">
						<div>
							<?php if( get_sub_field('fluorescentsigns01_cap3') ) { ?><p class="cap_t"><?php the_sub_field('fluorescentsigns01_cap3'); ?></p><?php } ?>
							<?php if( get_sub_field('fluorescentsigns01_img3') ) { ?><?php $imgid = get_sub_field('fluorescentsigns01_img3');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="235" height="120" alt="<?php the_sub_field('fluorescentsigns01_cap3'); ?> <?php the_sub_field('fluorescentsigns01_cap3_2'); ?>"><?php } ?>
							<?php if( get_sub_field('fluorescentsigns01_cap3_2') ) { ?><p class="cap_b"><?php the_sub_field('fluorescentsigns01_cap3_2'); ?></p><?php } ?>
						</div>
						<div class="left20 b60sp">
							<p class="cap_t inr_sp_none">&nbsp;</p>
							<?php if( get_sub_field('fluorescentsigns01_img4') ) { ?><?php $imgid = get_sub_field('fluorescentsigns01_img4');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="235" height="120" alt="<?php the_sub_field('fluorescentsigns01_cap3'); ?> <?php the_sub_field('fluorescentsigns01_cap4_2'); ?>"><?php } ?>
							<?php if( get_sub_field('fluorescentsigns01_cap4_2') ) { ?><p class="cap_b"><?php the_sub_field('fluorescentsigns01_cap4_2'); ?></p><?php } ?>
						</div>
						<div class="left20">
							<?php if( get_sub_field('fluorescentsigns01_cap5') ) { ?><p class="cap_t"><?php the_sub_field('fluorescentsigns01_cap5'); ?></p><?php } ?>
							<?php if( get_sub_field('fluorescentsigns01_img5') ) { ?><?php $imgid = get_sub_field('fluorescentsigns01_img5');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="235" height="120" alt="<?php the_sub_field('fluorescentsigns01_cap5'); ?> <?php the_sub_field('fluorescentsigns01_cap5_2'); ?>"><?php } ?>
							<?php if( get_sub_field('fluorescentsigns01_cap5_2') ) { ?><p class="cap_b"><?php the_sub_field('fluorescentsigns01_cap5_2'); ?></p><?php } ?>
						</div>
						<div class="left20 b60sp">
							<p class="cap_t inr_sp_none">&nbsp;</p>
							<?php if( get_sub_field('fluorescentsigns01_img6') ) { ?><?php $imgid = get_sub_field('fluorescentsigns01_img6');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="235" height="120" alt="<?php the_sub_field('fluorescentsigns01_cap5'); ?> <?php the_sub_field('fluorescentsigns01_cap6_2'); ?>"><?php } ?>
							<?php if( get_sub_field('fluorescentsigns01_cap6_2') ) { ?><p class="cap_b"><?php the_sub_field('fluorescentsigns01_cap6_2'); ?></p><?php } ?>
						</div>
					</div>
					<div class="detail_section_inr04cap">
						<?php if( get_sub_field('fluorescentsigns01_cap7') ) { ?><p class="left2"><?php the_sub_field('fluorescentsigns01_cap7'); ?></p><?php } ?>
						<?php if( get_sub_field('fluorescentsigns01_cap9') ) { ?><p class="middle2"><?php the_sub_field('fluorescentsigns01_cap9'); ?></p><?php } ?>
						<?php if( get_sub_field('fluorescentsigns01_cap11') ) { ?><p class="right2"><?php the_sub_field('fluorescentsigns01_cap11'); ?></p><?php } ?>
					</div>
					<div class="detail_section_inr04">
						<div>
							<?php if( get_sub_field('fluorescentsigns01_img7') ) { ?><?php $imgid = get_sub_field('fluorescentsigns01_img7');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="150" height="150" alt="<?php the_sub_field('fluorescentsigns01_cap7'); ?> <?php the_sub_field('fluorescentsigns01_cap7_2'); ?>"><?php } ?>
							<?php if( get_sub_field('fluorescentsigns01_cap7_2') ) { ?><p class="cap_b"><?php the_sub_field('fluorescentsigns01_cap7_2'); ?></p><?php } ?>
						</div>
						<div class="left20 b60sp">
							<?php if( get_sub_field('fluorescentsigns01_img8') ) { ?><?php $imgid = get_sub_field('fluorescentsigns01_img8');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="150" height="150" alt="<?php the_sub_field('fluorescentsigns01_cap7'); ?> <?php the_sub_field('fluorescentsigns01_cap8_2'); ?>"><?php } ?>
							<?php if( get_sub_field('fluorescentsigns01_cap8_2') ) { ?><p class="cap_b"><?php the_sub_field('fluorescentsigns01_cap8_2'); ?></p><?php } ?>
						</div>
						<div class="left20">
							<?php if( get_sub_field('fluorescentsigns01_img9') ) { ?><?php $imgid = get_sub_field('fluorescentsigns01_img9');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="150" height="150" alt="<?php the_sub_field('fluorescentsigns01_cap9'); ?> <?php the_sub_field('fluorescentsigns01_cap9_2'); ?>"><?php } ?>
							<?php if( get_sub_field('fluorescentsigns01_cap9_2') ) { ?><p class="cap_b"><?php the_sub_field('fluorescentsigns01_cap9_2'); ?></p><?php } ?>
						</div>
						<div class="left20 b60sp">
							<?php if( get_sub_field('fluorescentsigns01_img10') ) { ?><?php $imgid = get_sub_field('fluorescentsigns01_img10');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="150" height="150" alt="<?php the_sub_field('fluorescentsigns01_cap9'); ?> <?php the_sub_field('fluorescentsigns01_cap10_2'); ?>"><?php } ?>
							<?php if( get_sub_field('fluorescentsigns01_cap10_2') ) { ?><p class="cap_b"><?php the_sub_field('fluorescentsigns01_cap10_2'); ?></p><?php } ?>
						</div>
						<div class="left20">
							<?php if( get_sub_field('fluorescentsigns01_img11') ) { ?><?php $imgid = get_sub_field('fluorescentsigns01_img11');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="150" height="150" alt="<?php the_sub_field('fluorescentsigns01_cap11'); ?> <?php the_sub_field('fluorescentsigns01_cap11_2'); ?>"><?php } ?>
							<?php if( get_sub_field('fluorescentsigns01_cap11_2') ) { ?><p class="cap_b"><?php the_sub_field('fluorescentsigns01_cap11_2'); ?></p><?php } ?>
						</div>
						<div class="left20">
							<?php if( get_sub_field('fluorescentsigns01_img12') ) { ?><?php $imgid = get_sub_field('fluorescentsigns01_img12');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="150" height="150" alt="<?php the_sub_field('fluorescentsigns01_cap11'); ?> <?php the_sub_field('fluorescentsigns01_cap12_2'); ?>"><?php } ?>
							<?php if( get_sub_field('fluorescentsigns01_cap12_2') ) { ?><p class="cap_b"><?php the_sub_field('fluorescentsigns01_cap12_2'); ?></p><?php } ?>
						</div>
					</div>
				</section>
			<?php elseif(get_row_layout() == 'fluorescentsigns02') : ?>
				<section class="detail_section">
					<div class="detail_section_inr02">
						<?php if( get_sub_field('fluorescentsigns02_head') ) { ?><h3><?php the_sub_field('fluorescentsigns02_head'); ?></h3><?php } ?>
					</div>
					<div class="detail_section_inr02">
						<?php if( get_sub_field('fluorescentsigns02_area') ) { ?><p><?php the_sub_field('fluorescentsigns02_area'); ?></p><?php } ?>
					</div>
				</section>
			<?php elseif(get_row_layout() == 'fluorescentsigns03') : ?>
				<section class="detail_section">
					<div class="detail_section_inr02">
						<?php if( get_sub_field('fluorescentsigns03_head') ) { ?><h3><?php the_sub_field('fluorescentsigns03_head'); ?></h3><?php } ?>
						<?php if( get_sub_field('fluorescentsigns03_area1') ) { ?><p><?php the_sub_field('fluorescentsigns03_area1'); ?></p><?php } ?>
					</div>
					<div class="detail_section_inr02">
						<?php if( get_sub_field('fluorescentsigns03_area2') ) { ?><p><?php the_sub_field('fluorescentsigns03_area2'); ?></p><?php } ?>
					</div>
					<div class="detail_section_inr02">
						<?php if( get_sub_field('fluorescentsigns03_head2') ) { ?><h4><?php the_sub_field('fluorescentsigns03_head2'); ?></h4><?php } ?>
						<?php if( get_sub_field('fluorescentsigns03_area3') ) { ?><p><?php the_sub_field('fluorescentsigns03_area3'); ?></p><?php } ?>
					</div>
					<div class="detail_section_inr02">
						<?php if( get_sub_field('fluorescentsigns03_head3') ) { ?><h4><?php the_sub_field('fluorescentsigns03_head3'); ?></h4><?php } ?>
						<?php if( get_sub_field('fluorescentsigns03_area4') ) { ?><p><?php the_sub_field('fluorescentsigns03_area4'); ?></p><?php } ?>
					</div>
					<div class="detail_section_inr">
						<div class="detail_section_left">
							<?php if( get_sub_field('fluorescentsigns03_img1') ) { ?><?php $imgid = get_sub_field('fluorescentsigns03_img1');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="480" height="340" alt="蓄光式誘導標識の設置図01"><?php } ?>
						</div>
						<div class="detail_section_right">
							<?php if( get_sub_field('fluorescentsigns03_img2') ) { ?><?php $imgid = get_sub_field('fluorescentsigns03_img2');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="480" height="340" alt="蓄光式誘導標識の設置図02"><?php } ?>
						</div>
					</div><br><br>
					<div class="detail_section_inr02">
						<?php if( get_sub_field('fluorescentsigns03_img3') ) { ?><?php $imgid = get_sub_field('fluorescentsigns03_img3');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="inr_sp_none" src="<?php echo $img[0]; ?>" width="1000" height="420" alt="避難口までの歩行距離が15m以下で設置箇所の照度が200ﾙｸｽ以上→「C200級」(12cm角以上)消防認定品以上 、避難口までの歩行距離が15m以上22.5m以下で設置箇所の照度が120~350ﾙｸｽ未満→「S50級」(15cm角)消防認定品、350ﾙｸｽ以上→「A50級」(15cm角以上)消防認定品 、避難口までの歩行距離が22.5m以上30m以下で設置箇所の照度が120~350ﾙｸｽ未満→「S50級」(20cm角)、350ﾙｸｽ以上→「A50級」(20cm角)消防認定品以上"><?php } ?><br><br>
						<?php if( get_sub_field('fluorescentsigns03_img4') ) { ?><?php $imgid = get_sub_field('fluorescentsigns03_img4');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="inr_sp_block" src="<?php echo $img[0]; ?>" width="480" height="875" alt="避難口までの歩行距離が15m以下で設置箇所の照度が200ﾙｸｽ以上→「C200級」(12cm角以上)消防認定品以上 、避難口までの歩行距離が15m以上22.5m以下で設置箇所の照度が120~350ﾙｸｽ未満→「S50級」(15cm角)消防認定品、350ﾙｸｽ以上→「A50級」(15cm角以上)消防認定品 、避難口までの歩行距離が22.5m以上30m以下で設置箇所の照度が120~350ﾙｸｽ未満→「S50級」(20cm角)、350ﾙｸｽ以上→「A50級」(20cm角)消防認定品以上"><?php } ?><br><br>
					</div>
					<div class="detail_section_inr02">
						<?php if( get_sub_field('fluorescentsigns03_area5') ) { ?><p><?php the_sub_field('fluorescentsigns03_area5'); ?></p><?php } ?>
					</div>
					<div class="detail_section_inr02">
						<?php if( get_sub_field('fluorescentsigns03_head4') ) { ?><h4><?php the_sub_field('fluorescentsigns03_head4'); ?></h4><?php } ?>
						<?php if( get_sub_field('fluorescentsigns03_area6') ) { ?><p><?php the_sub_field('fluorescentsigns03_area6'); ?></p><?php } ?>
					</div>
				</section>
			<?php elseif(get_row_layout() == 'fluorescentsigns04') : ?>
				<section class="detail_section">
					<div class="detail_section_inr02">
						<?php if( get_sub_field('fluorescentsigns04_head') ) { ?><h3><?php the_sub_field('fluorescentsigns04_head'); ?></h3><?php } ?>
						<?php if( get_sub_field('fluorescentsigns04_area') ) { ?><p><?php the_sub_field('fluorescentsigns04_area'); ?></p><?php } ?>
					</div>
					<?php if( get_sub_field('fluorescentsigns04_table') ) { ?>
					<div class="touch-caption">
						<p class="fa fa-hand-o-down fa-lg">スライドすると全体を表示します。</p>
					</div>
					<div class="detail_section_inr_table">
						<table class="detail_table SCROLL">
							<tbody>
								<?php the_sub_field('fluorescentsigns04_table'); ?>
							</tbody>
						</table>
					</div>
					<?php } ?>
				</section>
			<?php elseif(get_row_layout() == 'fluorescentsigns05') : ?>
				<section class="detail_section">
					<div class="detail_section_inr02">
						<?php if( get_sub_field('fluorescentsigns05_head') ) { ?><h3><?php the_sub_field('fluorescentsigns05_head'); ?></h3><?php } ?>
						<?php if( get_sub_field('fluorescentsigns05_area') ) { ?><p><?php the_sub_field('fluorescentsigns05_area'); ?></p><?php } ?>
					</div>
					<div class="detail_section_inr04">
						<div>
							<?php if( get_sub_field('fluorescentsigns05_img1') ) { ?><?php $imgid = get_sub_field('fluorescentsigns05_img1');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="235" height="120" alt="蓄光式避難誘導標識 オリジナルデザイン 通常時"><?php } ?>
						</div>
						<div class="left20">
							<?php if( get_sub_field('fluorescentsigns05_img2') ) { ?><?php $imgid = get_sub_field('fluorescentsigns05_img2');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="235" height="120" alt="蓄光式避難誘導標識 オリジナルデザイン 蓄光時"><?php } ?>
						</div>
						<div class="left20">
							<?php if( get_sub_field('fluorescentsigns05_img3') ) { ?><?php $imgid = get_sub_field('fluorescentsigns05_img3');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="235" height="120" alt="蓄光式避難誘導標識 オリジナルデザイン 通常時"><?php } ?>
						</div>
						<div class="left20">
							<?php if( get_sub_field('fluorescentsigns05_img4') ) { ?><?php $imgid = get_sub_field('fluorescentsigns05_img4');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="235" height="120" alt="蓄光式避難誘導標識 オリジナルデザイン 蓄光時"><?php } ?>
						</div>
					</div>
					<div class="detail_section_inr04">
						<div>
							<?php if( get_sub_field('fluorescentsigns05_img5') ) { ?><?php $imgid = get_sub_field('fluorescentsigns05_img5');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="235" height="237" alt="監視カメラ作動中標識 オリジナルデザイン 通常時"><?php } ?>
						</div>
						<div class="left20">
							<?php if( get_sub_field('fluorescentsigns05_img6') ) { ?><?php $imgid = get_sub_field('fluorescentsigns05_img6');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="235" height="237" alt="監視カメラ作動中標識 オリジナルデザイン 蓄光時"><?php } ?>
						</div>
						<div class="left20">
							<?php if( get_sub_field('fluorescentsigns05_img7') ) { ?><?php $imgid = get_sub_field('fluorescentsigns05_img7');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="235" height="237" alt="監視カメラ作動中標識 オリジナルデザイン 通常時"><?php } ?>
						</div>
						<div class="left20">
							<?php if( get_sub_field('fluorescentsigns05_img8') ) { ?><?php $imgid = get_sub_field('fluorescentsigns05_img8');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="235" height="237" alt="監視カメラ作動中標識 オリジナルデザイン 蓄光時"><?php } ?>
						</div>
					</div>
				</section>
			<?php endif; ?>
		<?php endwhile; ?>
	</div>
<?php get_footer(); ?>