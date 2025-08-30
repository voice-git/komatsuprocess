<?php get_header(); ?>
	
	<div id="content_detail">
		<div class="page-title">
		<p>ブライトコート</p>
		<a href="/items_name/brightcoat">ご購入はこちら<img class="siro" src="<?php echo get_template_directory_uri(); ?>/assets/images/top/cart_w.svg" width="24" height="18" alt=""><img class="kuro" src="<?php echo get_template_directory_uri(); ?>/assets/images/common/view_cart2.svg" width="24" height="18" alt=""></a>
		</div>
	
		<?php while(has_sub_field('bright')) : ?>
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
			<?php elseif(get_row_layout() == 'bright_img') : ?>
				<section class="detail_section">
					<div class="detail_section_inr02">
						<?php if( get_sub_field('bright_img_img') ) { ?><?php $imgid = get_sub_field('bright_img_img');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="1000" height="400" alt="光る水性塗料ブライトコート"><?php } ?>
					</div>
				</section>
			<?php elseif(get_row_layout() == 'bright_head_area_img2_area') : ?>
				<section class="detail_section">
					<div class="detail_section_inr02">
						<?php if( get_sub_field('bright_head_area_img2_area_head') ) { ?><h3><?php the_sub_field('bright_head_area_img2_area_head'); ?></h3><?php } ?>
						<?php if( get_sub_field('bright_head_area_img2_area_area1') ) { ?><p><?php the_sub_field('bright_head_area_img2_area_area1'); ?></p><?php } ?>
					</div>
					<div class="detail_section_inr">
						<div class="detail_section_left">
							<?php if( get_sub_field('bright_head_area_img2_area_img1') ) { ?><?php $imgid = get_sub_field('bright_head_area_img2_area_img1');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="480" height="340" alt="光る水性塗料,道路（日中）"><?php } ?>
						</div>
						<div class="detail_section_right">
							<?php if( get_sub_field('bright_head_area_img2_area_img2') ) { ?><?php $imgid = get_sub_field('bright_head_area_img2_area_img2');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="480" height="340" alt="光る水性塗料,道路（夜間）"><?php } ?>
						</div>
					</div>
					<div class="detail_section_inr02">
						<?php if( get_sub_field('bright_head_area_img2_area_area2') ) { ?><p><?php the_sub_field('bright_head_area_img2_area_area2'); ?></p><?php } ?>
					</div>
				</section>
			<?php elseif(get_row_layout() == 'bright_head_cap2_img4_cap2_img4_area') : ?>
				<section class="detail_section">
					<div class="detail_section_inr02">
						<?php if( get_sub_field('bright_head_cap2_img4_cap2_img4_area_head') ) { ?><h3><?php the_sub_field('bright_head_cap2_img4_cap2_img4_area_head'); ?></h3><?php } ?>
					</div>
					<div class="detail_section_inr04cap">
						<?php if( get_sub_field('bright_head_cap2_img4_cap2_img4_area_cap1') ) { ?><p class="left"><?php the_sub_field('bright_head_cap2_img4_cap2_img4_area_cap1'); ?></p><?php } ?>
						<?php if( get_sub_field('bright_head_cap2_img4_cap2_img4_area_cap2') ) { ?><p class="right"><?php the_sub_field('bright_head_cap2_img4_cap2_img4_area_cap2'); ?></p><?php } ?>
					</div>
					<div class="detail_section_inr04">
						<div class="">
							<?php if( get_sub_field('bright_head_cap2_img4_cap2_img4_area_cap1') ) { ?><p class="sp"><?php the_sub_field('bright_head_cap2_img4_cap2_img4_area_cap1'); ?></p><?php } ?>
							<?php if( get_sub_field('bright_head_cap2_img4_cap2_img4_area_img1') ) { ?><?php $imgid = get_sub_field('bright_head_cap2_img4_cap2_img4_area_img1');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="220" height="140" alt="光る水性塗料,<?php the_sub_field('bright_head_cap2_img4_cap2_img4_area_cap1'); ?>"><?php } ?>
						</div>
						<div class="left40">
							<?php if( get_sub_field('bright_head_cap2_img4_cap2_img4_area_img2') ) { ?><?php $imgid = get_sub_field('bright_head_cap2_img4_cap2_img4_area_img2');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="220" height="140" alt="光る水性塗料,<?php the_sub_field('bright_head_cap2_img4_cap2_img4_area_cap1'); ?>"><?php } ?>
						</div>
						<div class="left40">
							<?php if( get_sub_field('bright_head_cap2_img4_cap2_img4_area_cap2') ) { ?><p class="sp"><?php the_sub_field('bright_head_cap2_img4_cap2_img4_area_cap2'); ?></p><?php } ?>
							<?php if( get_sub_field('bright_head_cap2_img4_cap2_img4_area_img3') ) { ?><?php $imgid = get_sub_field('bright_head_cap2_img4_cap2_img4_area_img3');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="220" height="140" alt="光る水性塗料,<?php the_sub_field('bright_head_cap2_img4_cap2_img4_area_cap2'); ?>"><?php } ?>
						</div>
						<div class="left40">
							<?php if( get_sub_field('bright_head_cap2_img4_cap2_img4_area_img4') ) { ?><?php $imgid = get_sub_field('bright_head_cap2_img4_cap2_img4_area_img4');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="220" height="140" alt="光る水性塗料,<?php the_sub_field('bright_head_cap2_img4_cap2_img4_area_cap2'); ?>"><?php } ?>
						</div>
					</div>
					<div class="detail_section_inr04cap">
						<?php if( get_sub_field('bright_head_cap2_img4_cap2_img4_area_cap3') ) { ?><p class="left"><?php the_sub_field('bright_head_cap2_img4_cap2_img4_area_cap3'); ?></p><?php } ?>
						<?php if( get_sub_field('bright_head_cap2_img4_cap2_img4_area_cap4') ) { ?><p class="right"><?php the_sub_field('bright_head_cap2_img4_cap2_img4_area_cap4'); ?></p><?php } ?>
					</div>
					<div class="detail_section_inr04">
						<div class="">
							<?php if( get_sub_field('bright_head_cap2_img4_cap2_img4_area_cap3') ) { ?><p class="sp"><?php the_sub_field('bright_head_cap2_img4_cap2_img4_area_cap3'); ?></p><?php } ?>
							<?php if( get_sub_field('bright_head_cap2_img4_cap2_img4_area_img5') ) { ?><?php $imgid = get_sub_field('bright_head_cap2_img4_cap2_img4_area_img5');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="220" height="140" alt="光る水性塗料,<?php the_sub_field('bright_head_cap2_img4_cap2_img4_area_cap3'); ?>"><?php } ?>
						</div>
						<div class="left40">
							<?php if( get_sub_field('bright_head_cap2_img4_cap2_img4_area_img6') ) { ?><?php $imgid = get_sub_field('bright_head_cap2_img4_cap2_img4_area_img6');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="220" height="140" alt="光る水性塗料,<?php the_sub_field('bright_head_cap2_img4_cap2_img4_area_cap3'); ?>"><?php } ?>
						</div>
						<div class="left40">
							<?php if( get_sub_field('bright_head_cap2_img4_cap2_img4_area_cap4') ) { ?><p class="sp"><?php the_sub_field('bright_head_cap2_img4_cap2_img4_area_cap4'); ?></p><?php } ?>
							<?php if( get_sub_field('bright_head_cap2_img4_cap2_img4_area_img7') ) { ?><?php $imgid = get_sub_field('bright_head_cap2_img4_cap2_img4_area_img7');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="220" height="140" alt="光る水性塗料,<?php the_sub_field('bright_head_cap2_img4_cap2_img4_area_cap4'); ?>"><?php } ?>
						</div>
						<div class="left40">
							<?php if( get_sub_field('bright_head_cap2_img4_cap2_img4_area_img8') ) { ?><?php $imgid = get_sub_field('bright_head_cap2_img4_cap2_img4_area_img8');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="220" height="140" alt="光る水性塗料,<?php the_sub_field('bright_head_cap2_img4_cap2_img4_area_cap4'); ?>"><?php } ?>
						</div>
					</div>
					<div class="detail_section_inr02">
						<?php if( get_sub_field('bright_head_cap2_img4_cap2_img4_area_area') ) { ?><p><?php the_sub_field('bright_head_cap2_img4_cap2_img4_area_area'); ?></p><?php } ?>
					</div>
				</section>
			<?php elseif(get_row_layout() == 'bright_head_area2_table_area2_table') : ?>
				<section class="detail_section">
					<div class="detail_section_inr02">
						<?php if( get_sub_field('bright_head_area2_table_area2_table_head') ) { ?><h3><?php the_sub_field('bright_head_area2_table_area2_table_head'); ?></h3><?php } ?>
						<?php if( get_sub_field('bright_head_area2_table_area2_table_area1') ) { ?><p><?php the_sub_field('bright_head_area2_table_area2_table_area1'); ?></p><?php } ?>
					</div>
					<div class="detail_section_inr02">
						<?php if( get_sub_field('bright_head_area2_table_area2_table_area2') ) { ?><p><?php the_sub_field('bright_head_area2_table_area2_table_area2'); ?></p><?php } ?>
						<div class="touch-caption">
							<p class="fa fa-hand-o-down fa-lg">スライドすると全体を表示します。</p>
						</div>
						<div class="detail_section_inr_table">
							<table class="detail_table SCROLL">
								<tbody>
									<?php if( get_sub_field('bright_head_area2_table_area2_table_table1') ) {the_sub_field('bright_head_area2_table_area2_table_table1');} ?>
								</tbody>
							</table>
						</div>
						<?php if( get_sub_field('bright_head_area2_table_area2_table_area3') ) { ?><p><?php the_sub_field('bright_head_area2_table_area2_table_area3'); ?></p><?php } ?>
					</div>
					<div class="detail_section_inr02">
						<?php if( get_sub_field('bright_head_area2_table_area2_table_area4') ) { ?><p><?php the_sub_field('bright_head_area2_table_area2_table_area4'); ?></p><?php } ?>
						<div class="touch-caption">
							<p class="fa fa-hand-o-down fa-lg">スライドすると全体を表示します。</p>
						</div>
						<div class="detail_section_inr_table">
							<table class="detail_table SCROLL">
								<tbody>
									<?php if( get_sub_field('bright_head_area2_table_area2_table_table2') ) {the_sub_field('bright_head_area2_table_area2_table_table2');} ?>
								</tbody>
							</table>
						</div>
					</div>
				</section>
			<?php elseif(get_row_layout() == 'bright_head_area_img') : ?>
				<section class="detail_section">
					<div class="detail_section_inr03">
						<?php if( get_sub_field('bright_head_area_img_head') ) { ?><h3><?php the_sub_field('bright_head_area_img_head'); ?></h3><?php } ?>
						<?php if( get_sub_field('bright_head_area_img_area') ) { ?><p><?php the_sub_field('bright_head_area_img_area'); ?></p><?php } ?>
						<?php if( get_sub_field('bright_head_area_img_img') ) { ?><?php $imgid = get_sub_field('bright_head_area_img_img');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="section_inr_bottom netis_sp" src="<?php echo $img[0]; ?>" width="305" height="140" alt="NETIS 登録番号:HRー070013ーV"><?php } ?>
					</div>
				</section>
			<?php elseif(get_row_layout() == 'bright_head_area3_img_area2_img_area2_img_area2_img2_area2_img2_area') : ?>
				<section class="detail_section">
					<div class="detail_section_inr02">
						<?php if( get_sub_field('bright_head_area3_img_area2_img_area2_img_area2_img2_area2_img2_area_head') ) { ?><h3><?php the_sub_field('bright_head_area3_img_area2_img_area2_img_area2_img2_area2_img2_area_head'); ?></h3><?php } ?>
						<?php if( get_sub_field('bright_head_area3_img_area2_img_area2_img_area2_img2_area2_img2_area_head_area1') ) { ?><p><?php the_sub_field('bright_head_area3_img_area2_img_area2_img_area2_img2_area2_img2_area_head_area1'); ?></p><?php } ?>
					</div>
					<div class="detail_section_inr02">
						<?php if( get_sub_field('bright_head_area3_img_area2_img_area2_img_area2_img2_area2_img2_area_head_area2') ) { ?><p><?php the_sub_field('bright_head_area3_img_area2_img_area2_img_area2_img2_area2_img2_area_head_area2'); ?></p><?php } ?>
					</div>
					<div class="detail_section_inr">
						<div class="detail_section_left02">
							<?php if( get_sub_field('bright_head_area3_img_area2_img_area2_img_area2_img2_area2_img2_area_head_area3') ) { ?><p class="cap_t"><?php the_sub_field('bright_head_area3_img_area2_img_area2_img_area2_img2_area2_img2_area_head_area3'); ?></p><?php } ?>
							<?php if( get_sub_field('bright_head_area3_img_area2_img_area2_img_area2_img2_area2_img2_area_img1') ) { ?><?php $imgid = get_sub_field('bright_head_area3_img_area2_img_area2_img_area2_img2_area2_img2_area_img1');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="360" height="255" alt="下地処理"><?php } ?>
						</div>
						<div class="detail_section_right02">
							<p class="cap_t pc">&nbsp;</p>
							<?php if( get_sub_field('bright_head_area3_img_area2_img_area2_img_area2_img2_area2_img2_area_head_area4') ) { ?><p><?php the_sub_field('bright_head_area3_img_area2_img_area2_img_area2_img2_area2_img2_area_head_area4'); ?></p><?php } ?>
						</div>
					</div>
					<div class="detail_section_inr">
						<div class="detail_section_left02">
							<?php if( get_sub_field('bright_head_area3_img_area2_img_area2_img_area2_img2_area2_img2_area_head_area5') ) { ?><p class="cap_t"><?php the_sub_field('bright_head_area3_img_area2_img_area2_img_area2_img2_area2_img2_area_head_area5'); ?></p><?php } ?>
							<?php if( get_sub_field('bright_head_area3_img_area2_img_area2_img_area2_img2_area2_img2_area_img2') ) { ?><?php $imgid = get_sub_field('bright_head_area3_img_area2_img_area2_img_area2_img2_area2_img2_area_img2');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="360" height="255" alt="コンクリートシーラー等の塗装"><?php } ?>
						</div>
						<div class="detail_section_right02">
							<p class="cap_t pc">&nbsp;</p>
							<?php if( get_sub_field('bright_head_area3_img_area2_img_area2_img_area2_img2_area2_img2_area_head_area6') ) { ?><p><?php the_sub_field('bright_head_area3_img_area2_img_area2_img_area2_img2_area2_img2_area_head_area6'); ?></p><?php } ?>
						</div>
					</div>
					<div class="detail_section_inr">
						<div class="detail_section_left02">
							<?php if( get_sub_field('bright_head_area3_img_area2_img_area2_img_area2_img2_area2_img2_area_head_area7') ) { ?><p class="cap_t"><?php the_sub_field('bright_head_area3_img_area2_img_area2_img_area2_img2_area2_img2_area_head_area7'); ?></p><?php } ?>
							<?php if( get_sub_field('bright_head_area3_img_area2_img_area2_img_area2_img2_area2_img2_area_img3') ) { ?><?php $imgid = get_sub_field('bright_head_area3_img_area2_img_area2_img_area2_img2_area2_img2_area_img3');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="360" height="255" alt="下塗り塗装"><?php } ?>
						</div>
						<div class="detail_section_right02">
							<p class="cap_t pc">&nbsp;</p>
							<?php if( get_sub_field('bright_head_area3_img_area2_img_area2_img_area2_img2_area2_img2_area_head_area8') ) { ?><p><?php the_sub_field('bright_head_area3_img_area2_img_area2_img_area2_img2_area2_img2_area_head_area8'); ?></p><?php } ?>
						</div>
					</div>
					<div class="detail_section_inr">
						<div class="detail_section_left02">
							<?php if( get_sub_field('bright_head_area3_img_area2_img_area2_img_area2_img2_area2_img2_area_head_area9') ) { ?><p class="cap_t"><?php the_sub_field('bright_head_area3_img_area2_img_area2_img_area2_img2_area2_img2_area_head_area9'); ?></p><?php } ?>
							<?php if( get_sub_field('bright_head_area3_img_area2_img_area2_img_area2_img2_area2_img2_area_img4') ) { ?><?php $imgid = get_sub_field('bright_head_area3_img_area2_img_area2_img_area2_img2_area2_img2_area_img4');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="360" height="255" alt="ブライトコート塗装"><?php } ?>
						</div>
						<div class="detail_section_right02">
							<p class="cap_t pc">&nbsp;</p>
							<?php if( get_sub_field('bright_head_area3_img_area2_img_area2_img_area2_img2_area2_img2_area_img5') ) { ?><?php $imgid = get_sub_field('bright_head_area3_img_area2_img_area2_img_area2_img2_area2_img2_area_img5');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="360" height="255" alt="ブライトコート塗装（2回塗り）"><?php } ?>
						</div>
					</div>
					<div class="detail_section_inr02">
						<?php if( get_sub_field('bright_head_area3_img_area2_img_area2_img_area2_img2_area2_img2_area_head_area10') ) { ?><p><?php the_sub_field('bright_head_area3_img_area2_img_area2_img_area2_img2_area2_img2_area_head_area10'); ?></p><?php } ?>
					</div>
					<div class="detail_section_inr">
						<div class="detail_section_left02">
							<?php if( get_sub_field('bright_head_area3_img_area2_img_area2_img_area2_img2_area2_img2_area_head_area11') ) { ?><p class="cap_t"><?php the_sub_field('bright_head_area3_img_area2_img_area2_img_area2_img2_area2_img2_area_head_area11'); ?></p><?php } ?>
							<?php if( get_sub_field('bright_head_area3_img_area2_img_area2_img_area2_img2_area2_img2_area_img6') ) { ?><?php $imgid = get_sub_field('bright_head_area3_img_area2_img_area2_img_area2_img2_area2_img2_area_img6');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="360" height="255" alt="上塗り剤「セラコート」塗装"><?php } ?>
						</div>
						<div class="detail_section_right02">
							<p class="cap_t pc">&nbsp;</p>
							<?php if( get_sub_field('bright_head_area3_img_area2_img_area2_img_area2_img2_area2_img2_area_img7') ) { ?><?php $imgid = get_sub_field('bright_head_area3_img_area2_img_area2_img_area2_img2_area2_img2_area_img7');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="360" height="255" alt="仕上がり"><?php } ?>
						</div>
					</div>
					<div class="detail_section_inr02">
						<?php if( get_sub_field('bright_head_area3_img_area2_img_area2_img_area2_img2_area2_img2_area_head_area12') ) { ?><p><?php the_sub_field('bright_head_area3_img_area2_img_area2_img_area2_img2_area2_img2_area_head_area12'); ?></p><?php } ?>
					</div>
				</section>
			<?php endif; ?>
		<?php endwhile; ?>
	</div>
<?php get_footer(); ?>
