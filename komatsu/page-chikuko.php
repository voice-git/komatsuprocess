<?php get_header(); ?>
	
	<div id="content_detail">
		<div class="page-title">
		<p class="page-title">高輝度蓄光シート<br>高輝度蓄光テープ&nbsp;ルミライン</p>
		<a href="/items_name/chikukoseat">ご購入はこちら<img class="siro" src="<?php echo get_template_directory_uri(); ?>/assets/images/top/cart_w.svg" width="24" height="18" alt=""><img class="kuro" src="<?php echo get_template_directory_uri(); ?>/assets/images/common/view_cart2.svg" width="24" height="18" alt=""></a>
		</div>
	
		<?php while(has_sub_field('chikuko')) : ?>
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
			<?php elseif(get_row_layout() == 'chikuko01') : ?>
				<section class="detail_section">
					<div class="detail_section_inr">
						<div class="detail_section_left">
							<?php if( get_sub_field('chikuko01_img1') ) { ?><?php $imgid = get_sub_field('chikuko01_img1');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="pc" src="<?php echo $img[0]; ?>" width="480" height="400" alt="高輝度蓄光テープ（通常時）"><?php } ?>
							<?php if( get_sub_field('chikuko01_img2') ) { ?><?php $imgid = get_sub_field('chikuko01_img1');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="sp" src="<?php echo $img[0]; ?>" width="480" height="290" alt="高輝度蓄光テープ（通常時）"><?php } ?>
						</div>
						<div class="detail_section_right">
							<?php if( get_sub_field('chikuko01_img3') ) { ?><?php $imgid = get_sub_field('chikuko01_img3');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="pc" src="<?php echo $img[0]; ?>" width="480" height="400" alt="高輝度蓄光テープ（蓄光時）"><?php } ?>
							<?php if( get_sub_field('chikuko01_img4') ) { ?><?php $imgid = get_sub_field('chikuko01_img4');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="sp" src="<?php echo $img[0]; ?>" width="480" height="290" alt="高輝度蓄光テープ（蓄光時）"><?php } ?>
						</div>
					</div>
				</section>
			<?php elseif(get_row_layout() == 'chikuko02') : ?>
				<section class="detail_section">
					<div class="detail_section_inr02">
						<?php if( get_sub_field('chikuko02_area') ) { ?><p><?php the_sub_field('chikuko02_area'); ?></p><?php } ?>
					</div>
				</section>
			<?php elseif(get_row_layout() == 'chikuko03') : ?>
				<section class="detail_section">
					<div class="detail_section_inr02">
						<?php if( get_sub_field('chikuko03_head') ) { ?><h3><?php the_sub_field('chikuko03_head'); ?></h3><?php } ?>
						<?php if( get_sub_field('chikuko03_area') ) { ?><p><?php the_sub_field('chikuko03_area'); ?></p><?php } ?>
					</div>
					<div class="detail_section_inr02">
						<?php if( get_sub_field('chikuko03_table') ) { ?>
						<div class="touch-caption">
							<p class="fa fa-hand-o-down fa-lg">スライドすると全体を表示します。</p>
						</div>
						<div class="detail_section_inr_table">
							<table class="detail_table SCROLL">
								<tbody>
									<?php echo wpautop(get_sub_field('chikuko03_table'), false); ?>
								</tbody>
							</table>
						</div>
						<?php } ?>
					</div>
					<div class="detail_section_inr02">
						<?php if( get_sub_field('chikuko03_cap1') ) { ?><p class="cap_t"><?php the_sub_field('chikuko03_cap1'); ?></p><?php } ?>
						<?php if( get_sub_field('chikuko03_img1') ) { ?><?php $imgid = get_sub_field('chikuko03_img1');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="pc" src="<?php echo $img[0]; ?>" width="1000" height="320" alt="高輝度蓄光シート 比較画像 蛍光灯下"><?php } ?>
						<?php if( get_sub_field('chikuko03_img1_2') ) { ?><?php $imgid = get_sub_field('chikuko03_img1_2');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="sp" src="<?php echo $img[0]; ?>" width="500" height="640" alt="高輝度蓄光シート 比較画像 蛍光灯下"><?php } ?>
					</div>
					<div class="detail_section_inr02">
						<?php if( get_sub_field('chikuko03_cap2') ) { ?><p class="cap_t"><?php the_sub_field('chikuko03_cap2'); ?></p><?php } ?>
						<?php if( get_sub_field('chikuko03_img2') ) { ?><?php $imgid = get_sub_field('chikuko03_img2');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="pc" src="<?php echo $img[0]; ?>" width="1000" height="320" alt="高輝度蓄光シート 比較画像 20分間光を当てて暗くした直後"><?php } ?>
						<?php if( get_sub_field('chikuko03_img2_2') ) { ?><?php $imgid = get_sub_field('chikuko03_img2_2');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="sp" src="<?php echo $img[0]; ?>" width="500" height="640" alt="高輝度蓄光シート 比較画像 20分間光を当てて暗くした直後"><?php } ?>
					</div>
					<div class="detail_section_inr02">
						<?php if( get_sub_field('chikuko03_cap3') ) { ?><p class="cap_t"><?php the_sub_field('chikuko03_cap3'); ?></p><?php } ?>
						<?php if( get_sub_field('chikuko03_img3') ) { ?><?php $imgid = get_sub_field('chikuko03_img3');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="pc" src="<?php echo $img[0]; ?>" width="1000" height="320" alt="高輝度蓄光シート 比較画像 20分間光を当てて暗くした直後"><?php } ?>
						<?php if( get_sub_field('chikuko03_img3_2') ) { ?><?php $imgid = get_sub_field('chikuko03_img3_2');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="sp" src="<?php echo $img[0]; ?>" width="500" height="640" alt="高輝度蓄光シート 比較画像 20分間光を当てて暗くした直後"><?php } ?>
					</div>
				</section>
			<?php elseif(get_row_layout() == 'chikuko04') : ?>
				<section class="detail_section b00sp">
					<div class="detail_section_inr03 b00sp">
						<ul class="pc section_inr_top rightsp">
							<?php if( get_field('chikuko_online_btn02') ) { ?><li><a href="<?php the_field('chikuko_online_btn02'); ?>" target="_blank"><img src="<?php echo get_template_directory_uri(); ?>/assets/common/img/btn_shohin.jpg" width="274" height="45" alt="商品購入ページへ"></a></li><?php } ?>
							<?php if( get_field('chikuko_fax_pdf02') ) { ?><li><a href="<?php the_field('chikuko_fax_pdf02'); ?>" target="_blank"><img src="<?php echo get_template_directory_uri(); ?>/assets/common/img/btn_fax.jpg" width="274" height="45" alt="FAXによる注文はこちら"></a></li><?php } ?>
						</ul>
						<h3 id="chikuko_change" class="b00sp">高輝度蓄光テープ　ルミライン</h3>
					</div>
				</section>
			<?php elseif(get_row_layout() == 'chikuko05') : ?>
				<section class="detail_section noline">
					<div class="detail_section_inr">
						<div class="detail_section_left">
							<?php if( get_sub_field('chikuko05_img1') ) { ?><?php $imgid = get_sub_field('chikuko05_img1');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="480" height="424" alt="高輝度蓄光テープ ルミライン（通常時）"><?php } ?>
						</div>
						<div class="detail_section_right">
							<?php if( get_sub_field('chikuko05_img2') ) { ?><?php $imgid = get_sub_field('chikuko05_img2');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="480" height="424" alt="高輝度蓄光テープ ルミライン（蓄光時）"><?php } ?>
						</div>
					</div>
					<div class="detail_section_inr02">
						<?php if( get_sub_field('chikuko05_area1') ) { ?><p><?php the_sub_field('chikuko05_area1'); ?></p><?php } ?>
					</div>
					<div class="detail_section_inr">
						<div class="detail_section_left">
							<?php if( get_sub_field('chikuko05_img3') ) { ?><?php $imgid = get_sub_field('chikuko05_img3');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="480" height="300" alt="高輝度蓄光テープ ルミライン"><?php } ?>
						</div>
						<div class="detail_section_right">
							<?php if( get_sub_field('chikuko05_img4') ) { ?><?php $imgid = get_sub_field('chikuko05_img4');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="480" height="300" alt="高輝度蓄光テープ ルミライン"><?php } ?>
						</div>
					</div>
					<div class="detail_section_inr02">
						<?php if( get_sub_field('chikuko05_area2') ) { ?><p><?php the_sub_field('chikuko05_area2'); ?></p><?php } ?>
					</div>
				</section>
			<?php elseif(get_row_layout() == 'chikuko06') : ?>
				<section class="detail_section">
					<div class="detail_section_inr02">
						<?php if( get_sub_field('chikuko06_head') ) { ?><h3><?php the_sub_field('chikuko06_head'); ?></h3><?php } ?>
						<?php if( get_sub_field('chikuko06_area') ) { ?><p><?php the_sub_field('chikuko06_area'); ?></p><?php } ?>
					</div>
				</section>
			<?php elseif(get_row_layout() == 'chikuko07') : ?>
				<section class="detail_section">
					<div class="detail_section_inr04">
						<?php if( get_sub_field('chikuko07_img1') ) { ?>
						<div>
							<p class="cap_t"><?php the_sub_field('chikuko07_cap1'); ?></p>
							<?php $imgid = get_sub_field('chikuko07_img1');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="153" height="153" alt="<?php the_sub_field('chikuko07_cap1'); ?>">
						</div><?php } ?>
						<?php if( get_sub_field('chikuko07_img2') ) { ?>
						<div class="left16">
							<p class="cap_t"><?php the_sub_field('chikuko07_cap2'); ?></p>
							<?php $imgid = get_sub_field('chikuko07_img2');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="153" height="153" alt="<?php the_sub_field('chikuko07_cap2'); ?>">
						</div><?php } ?>
						<?php if( get_sub_field('chikuko07_img3') ) { ?>
						<div class="left16">
							<p class="cap_t"><?php the_sub_field('chikuko07_cap3'); ?></p>
							<?php $imgid = get_sub_field('chikuko07_img3');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="153" height="153" alt="<?php the_sub_field('chikuko07_cap3'); ?>">
						</div><?php } ?>
						<?php if( get_sub_field('chikuko07_img4') ) { ?>
						<div class="left16">
							<p class="cap_t"><?php the_sub_field('chikuko07_cap4'); ?></p>
							<?php $imgid = get_sub_field('chikuko07_img4');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="153" height="153" alt="<?php the_sub_field('chikuko07_cap4'); ?>">
						</div><?php } ?>
						<?php if( get_sub_field('chikuko07_img5') ) { ?>
						<div class="left16">
							<p class="cap_t"><?php the_sub_field('chikuko07_cap5'); ?></p>
							<?php $imgid = get_sub_field('chikuko07_img5');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="153" height="153" alt="<?php the_sub_field('chikuko07_cap5'); ?>">
						</div><?php } ?>
						<?php if( get_sub_field('chikuko07_img6') ) { ?>
						<div class="left16">
							<p class="cap_t"><?php the_sub_field('chikuko07_cap6'); ?></p>
							<?php $imgid = get_sub_field('chikuko07_img6');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="153" height="153" alt="<?php the_sub_field('chikuko07_cap6'); ?>">
						</div><?php } ?>
					</div>
					<div class="detail_section_inr04">
						<div>
							<?php if( get_sub_field('chikuko07_img7') ) { ?><?php $imgid = get_sub_field('chikuko07_img7');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="420" height="300" alt="高輝度蓄光シート"><?php } ?>
						</div>
						<div class="left20">
							<?php if( get_sub_field('chikuko07_img8') ) { ?><?php $imgid = get_sub_field('chikuko07_img8');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="310" height="300" alt="高輝度蓄光シート 避難経路図"><?php } ?>
						</div>
						<div class="left20">
							<?php if( get_sub_field('chikuko07_img9') ) { ?><?php $imgid = get_sub_field('chikuko07_img9');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="230" height="300" alt="高輝度蓄光シート 津波 避難ビル"><?php } ?>
						</div>
					</div>
					<div class="detail_section_inr02">
						<?php if( get_sub_field('chikuko07_area') ) { ?><p><?php the_sub_field('chikuko07_area'); ?></p><?php } ?>
					</div>
				</section>
			<?php endif; ?>
		<?php endwhile; ?>
		<?php get_template_part('inc/tec_chikuko'); ?>
	</div>
	<?php get_footer(); ?>