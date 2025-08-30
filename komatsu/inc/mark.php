<div id="content_detail">
		<?php while(has_sub_field('mark',180)) : ?>
			<?php if(get_row_layout() == 'head_area') : ?>
				<section class="detail_section">
					<div class="detail_section_inr02">
						<?php if( get_sub_field('head_area_head') ) { ?><h3><?php echo custom_nl2br_acf_field(get_sub_field('head_area_head', false, false)); ?></h3><?php } ?>
						<?php if( get_sub_field('head_area_area') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('head_area_area', false, false)); ?></p><?php } ?>
					</div>
				</section>
			<?php elseif(get_row_layout() == 'head_area_img2_cap2') : ?>
				<section class="detail_section">
					<div class="detail_section_inr02">
						<?php if( get_sub_field('head_area_img2_cap2_head') ) { ?><h3><?php echo custom_nl2br_acf_field(get_sub_field('head_area_img2_cap2_head', false, false)); ?></h3><?php } ?>
						<?php if( get_sub_field('head_area_img2_cap2_area') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('head_area_img2_cap2_area', false, false)); ?></p><?php } ?>
					</div>
					<div class="detail_section_inr">
						<div class="detail_section_left">
							<?php if( get_sub_field('head_area_img2_cap2_img1') ) { ?><?php $imgid = get_sub_field('head_area_img2_cap2_img1');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="480" height="340" alt="<?php echo custom_nl2br_acf_field(get_sub_field('head_area_img2_cap2_cap1', false, false)); ?>"><?php } ?>
							<?php if( get_sub_field('head_area_img2_cap2_cap1') ) { ?><p class="cap_b"><?php echo custom_nl2br_acf_field(get_sub_field('head_area_img2_cap2_cap1', false, false)); ?></p><?php } ?>
						</div>
						<div class="detail_section_right">
							<?php if( get_sub_field('head_area_img2_cap2_img2') ) { ?><?php $imgid = get_sub_field('head_area_img2_cap2_img2');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="480" height="340" alt="<?php echo custom_nl2br_acf_field(get_sub_field('head_area_img2_cap2_cap2', false, false)); ?>"><?php } ?>
							<?php if( get_sub_field('head_area_img2_cap2_cap2') ) { ?><p class="cap_b"><?php echo custom_nl2br_acf_field(get_sub_field('head_area_img2_cap2_cap2', false, false)); ?></p><?php } ?>
						</div>
					</div>
				</section>
			<?php elseif(get_row_layout() == 'head_area_img4_cap4') : ?>
				<section class="detail_section">
					<div class="detail_section_inr02">
						<?php if( get_sub_field('head_area_img4_cap4_head') ) { ?><h3><?php echo custom_nl2br_acf_field(get_sub_field('head_area_img4_cap4_head', false, false)); ?></h3><?php } ?>
						<?php if( get_sub_field('head_area_img4_cap4_area') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('head_area_img4_cap4_area', false, false)); ?></p><?php } ?>
					</div>
					<div class="detail_section_inr04">
						<div class="">
							<?php if( get_sub_field('head_area_img4_cap4_img1') ) { ?><?php $imgid = get_sub_field('head_area_img4_cap4_img1');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="220" height="140" alt="<?php echo custom_nl2br_acf_field(get_sub_field('head_area_img4_cap4_cap1', false, false)); ?>"><?php } ?>
							<?php if( get_sub_field('head_area_img4_cap4_cap1') ) { ?><p class="cap_b"><?php echo custom_nl2br_acf_field(get_sub_field('head_area_img4_cap4_cap1', false, false)); ?></p><?php } ?>
						</div>
						<div class="left40">
							<?php if( get_sub_field('head_area_img4_cap4_img2') ) { ?><?php $imgid = get_sub_field('head_area_img4_cap4_img2');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="220" height="140" alt="<?php echo custom_nl2br_acf_field(get_sub_field('head_area_img4_cap4_cap2', false, false)); ?>"><?php } ?>
							<?php if( get_sub_field('head_area_img4_cap4_cap2') ) { ?><p class="cap_b"><?php echo custom_nl2br_acf_field(get_sub_field('head_area_img4_cap4_cap2', false, false)); ?></p><?php } ?>
						</div>
						<div class="left40">
							<?php if( get_sub_field('head_area_img4_cap4_img3') ) { ?><?php $imgid = get_sub_field('head_area_img4_cap4_img3');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="220" height="140" alt="<?php echo custom_nl2br_acf_field(get_sub_field('head_area_img4_cap4_cap3', false, false)); ?>"><?php } ?>
							<?php if( get_sub_field('head_area_img4_cap4_cap3') ) { ?><p class="cap_b"><?php echo custom_nl2br_acf_field(get_sub_field('head_area_img4_cap4_cap3', false, false)); ?></p><?php } ?>
						</div>
						<div class="left40">
							<?php if( get_sub_field('head_area_img4_cap4_img4') ) { ?><?php $imgid = get_sub_field('head_area_img4_cap4_img4');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="220" height="140" alt="<?php echo custom_nl2br_acf_field(get_sub_field('head_area_img4_cap4_cap4', false, false)); ?>"><?php } ?>
							<?php if( get_sub_field('head_area_img4_cap4_cap4') ) { ?><p class="cap_b"><?php echo custom_nl2br_acf_field(get_sub_field('head_area_img4_cap4_cap4', false, false)); ?></p><?php } ?>
						</div>
					</div>
				</section>
			<?php elseif(get_row_layout() == 'head_area_img4_cap4_img4_cap4') : ?>
				<section class="detail_section">
					<div class="detail_section_inr02">
						<?php if( get_sub_field('head_area_img4_cap4_img4_cap4_head') ) { ?><h3><?php echo custom_nl2br_acf_field(get_sub_field('head_area_img4_cap4_img4_cap4_head', false, false)); ?></h3><?php } ?>
						<?php if( get_sub_field('head_area_img4_cap4_img4_cap4_area') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('head_area_img4_cap4_img4_cap4_area', false, false)); ?></p><?php } ?>
					</div>
					<div class="detail_section_inr04">
						<div class="">
							<?php if( get_sub_field('head_area_img4_cap4_img4_cap4_img1') ) { ?><?php $imgid = get_sub_field('head_area_img4_cap4_img4_cap4_img1');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="220" height="140" alt="<?php echo custom_nl2br_acf_field(get_sub_field('head_area_img4_cap4_img4_cap4_cap1', false, false)); ?>"><?php } ?>
							<?php if( get_sub_field('head_area_img4_cap4_img4_cap4_cap1') ) { ?><p class="cap_b"><?php echo custom_nl2br_acf_field(get_sub_field('head_area_img4_cap4_img4_cap4_cap1', false, false)); ?></p><?php } ?>
						</div>
						<div class="left40">
							<?php if( get_sub_field('head_area_img4_cap4_img4_cap4_img2') ) { ?><?php $imgid = get_sub_field('head_area_img4_cap4_img4_cap4_img2');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="220" height="140" alt="<?php echo custom_nl2br_acf_field(get_sub_field('head_area_img4_cap4_img4_cap4_cap2', false, false)); ?>"><?php } ?>
							<?php if( get_sub_field('head_area_img4_cap4_img4_cap4_cap2') ) { ?><p class="cap_b"><?php echo custom_nl2br_acf_field(get_sub_field('head_area_img4_cap4_img4_cap4_cap2', false, false)); ?></p><?php } ?>
						</div>
						<div class="left40">
							<?php if( get_sub_field('head_area_img4_cap4_img4_cap4_img3') ) { ?><?php $imgid = get_sub_field('head_area_img4_cap4_img4_cap4_img3');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="220" height="140" alt="<?php echo custom_nl2br_acf_field(get_sub_field('head_area_img4_cap4_img4_cap4_cap3', false, false)); ?>"><?php } ?>
							<?php if( get_sub_field('head_area_img4_cap4_img4_cap4_cap3') ) { ?><p class="cap_b"><?php echo custom_nl2br_acf_field(get_sub_field('head_area_img4_cap4_img4_cap4_cap3', false, false)); ?></p><?php } ?>
						</div>
						<div class="left40">
							<?php if( get_sub_field('head_area_img4_cap4_img4_cap4_img4') ) { ?><?php $imgid = get_sub_field('head_area_img4_cap4_img4_cap4_img4');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="220" height="140" alt="<?php echo custom_nl2br_acf_field(get_sub_field('head_area_img4_cap4_img4_cap4_cap4', false, false)); ?>"><?php } ?>
							<?php if( get_sub_field('head_area_img4_cap4_img4_cap4_cap4') ) { ?><p class="cap_b"><?php echo custom_nl2br_acf_field(get_sub_field('head_area_img4_cap4_img4_cap4_cap4', false, false)); ?></p><?php } ?>
						</div>
					</div>
					<div class="detail_section_inr04">
						<div class="">
							<?php if( get_sub_field('head_area_img4_cap4_img4_cap4_img5') ) { ?><?php $imgid = get_sub_field('head_area_img4_cap4_img4_cap4_img5');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="220" height="140" alt="<?php echo custom_nl2br_acf_field(get_sub_field('head_area_img4_cap4_img4_cap4_cap5', false, false)); ?>"><?php } ?>
							<?php if( get_sub_field('head_area_img4_cap4_img4_cap4_cap5') ) { ?><p class="cap_b"><?php echo custom_nl2br_acf_field(get_sub_field('head_area_img4_cap4_img4_cap4_cap5', false, false)); ?></p><?php } ?>
						</div>
						<div class="left40">
							<?php if( get_sub_field('head_area_img4_cap4_img4_cap4_img6') ) { ?><?php $imgid = get_sub_field('head_area_img4_cap4_img4_cap4_img6');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="220" height="140" alt="<?php echo custom_nl2br_acf_field(get_sub_field('head_area_img4_cap4_img4_cap4_cap6', false, false)); ?>"><?php } ?>
							<?php if( get_sub_field('head_area_img4_cap4_img4_cap4_cap6') ) { ?><p class="cap_b"><?php echo custom_nl2br_acf_field(get_sub_field('head_area_img4_cap4_img4_cap4_cap6', false, false)); ?></p><?php } ?>
						</div>
						<div class="left40">
							<?php if( get_sub_field('head_area_img4_cap4_img4_cap4_img7') ) { ?><?php $imgid = get_sub_field('head_area_img4_cap4_img4_cap4_img7');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="220" height="140" alt="<?php echo custom_nl2br_acf_field(get_sub_field('head_area_img4_cap4_img4_cap4_cap7', false, false)); ?>"><?php } ?>
							<?php if( get_sub_field('head_area_img4_cap4_img4_cap4_cap7') ) { ?><p class="cap_b"><?php echo custom_nl2br_acf_field(get_sub_field('head_area_img4_cap4_img4_cap4_cap7', false, false)); ?></p><?php } ?>
						</div>
						<div class="left40">
							<?php if( get_sub_field('head_area_img4_cap4_img4_cap4_img8') ) { ?><?php $imgid = get_sub_field('head_area_img4_cap4_img4_cap4_img8');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="220" height="140" alt="<?php echo custom_nl2br_acf_field(get_sub_field('head_area_img4_cap4_img4_cap4_cap8', false, false)); ?>"><?php } ?>
							<?php if( get_sub_field('head_area_img4_cap4_img4_cap4_cap8') ) { ?><p class="cap_b"><?php echo custom_nl2br_acf_field(get_sub_field('head_area_img4_cap4_img4_cap4_cap8', false, false)); ?></p><?php } ?>
						</div>
					</div>
				</section>
			<?php elseif(get_row_layout() == 'head_area_cap10_img10_area10') : ?>
				<section class="detail_section">
					<div class="detail_section_inr02">
						<?php if( get_sub_field('head_area_cap10_img10_area10_head') ) { ?><h3><?php echo custom_nl2br_acf_field(get_sub_field('head_area_cap10_img10_area10_head', false, false)); ?></h3><?php } ?>
						<?php if( get_sub_field('head_area_cap10_img10_area10_area') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('head_area_cap10_img10_area10_area', false, false)); ?></p><?php } ?>
					</div>
					<div class="detail_section_inr">
						<div class="detail_section_left02">
							<?php if( get_sub_field('head_area_cap10_img10_area10_cap1') ) { ?><p class="cap_t"><?php echo custom_nl2br_acf_field(get_sub_field('head_area_cap10_img10_area10_cap1', false, false)); ?></p><?php } ?>
							<?php if( get_sub_field('head_area_cap10_img10_area10_img1') ) { ?><?php $imgid = get_sub_field('head_area_cap10_img10_area10_img1');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="360" height="255" alt="<?php if( get_sub_field('head_area_cap10_img10_area10_cap1') ) { echo custom_nl2br_acf_field(get_sub_field('head_area_cap10_img10_area10_cap1', false, false));} ?>"><?php } ?>
						</div>
						<div class="detail_section_right02">
							<?php if( get_sub_field('head_area_cap10_img10_area10_cap1') ) { ?><p class="cap_t pc">&nbsp;</p><?php } ?>
							<?php if( get_sub_field('head_area_cap10_img10_area10_area1') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('head_area_cap10_img10_area10_area1', false, false)); ?></p><?php } ?>
						</div>
					</div>
					<div class="detail_section_inr">
						<div class="detail_section_left02">
							<?php if( get_sub_field('head_area_cap10_img10_area10_cap2') ) { ?><p class="cap_t"><?php echo custom_nl2br_acf_field(get_sub_field('head_area_cap10_img10_area10_cap2', false, false)); ?></p><?php } ?>
							<?php if( get_sub_field('head_area_cap10_img10_area10_img2') ) { ?><?php $imgid = get_sub_field('head_area_cap10_img10_area10_img2');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="360" height="255" alt="<?php if( get_sub_field('head_area_cap10_img10_area10_cap2') ) { echo custom_nl2br_acf_field(get_sub_field('head_area_cap10_img10_area10_cap2', false, false));} ?>"><?php } ?>
						</div>
						<div class="detail_section_right02">
							<?php if( get_sub_field('head_area_cap10_img10_area10_cap2') ) { ?><p class="cap_t pc">&nbsp;</p><?php } ?>
							<?php if( get_sub_field('head_area_cap10_img10_area10_area2') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('head_area_cap10_img10_area10_area2', false, false)); ?></p><?php } ?>
						</div>
					</div>
					<div class="detail_section_inr">
						<div class="detail_section_left02">
							<?php if( get_sub_field('head_area_cap10_img10_area10_cap3') ) { ?><p class="cap_t"><?php echo custom_nl2br_acf_field(get_sub_field('head_area_cap10_img10_area10_cap3', false, false)); ?></p><?php } ?>
							<?php if( get_sub_field('head_area_cap10_img10_area10_img3') ) { ?><?php $imgid = get_sub_field('head_area_cap10_img10_area10_img3');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="360" height="255" alt="<?php if( get_sub_field('head_area_cap10_img10_area10_cap3') ) { echo custom_nl2br_acf_field(get_sub_field('head_area_cap10_img10_area10_cap3', false, false));} ?>"><?php } ?>
						</div>
						<div class="detail_section_right02">
							<?php if( get_sub_field('head_area_cap10_img10_area10_cap3') ) { ?><p class="cap_t pc">&nbsp;</p><?php } ?>
							<?php if( get_sub_field('head_area_cap10_img10_area10_area3') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('head_area_cap10_img10_area10_area3', false, false)); ?></p><?php } ?>
						</div>
					</div>
					<div class="detail_section_inr">
						<div class="detail_section_left02">
							<?php if( get_sub_field('head_area_cap10_img10_area10_cap4') ) { ?><p class="cap_t"><?php echo custom_nl2br_acf_field(get_sub_field('head_area_cap10_img10_area10_cap4', false, false)); ?></p><?php } ?>
							<?php if( get_sub_field('head_area_cap10_img10_area10_img4') ) { ?><?php $imgid = get_sub_field('head_area_cap10_img10_area10_img4');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="360" height="255" alt="<?php if( get_sub_field('head_area_cap10_img10_area10_cap4') ) { echo custom_nl2br_acf_field(get_sub_field('head_area_cap10_img10_area10_cap4', false, false));} ?>"><?php } ?>
						</div>
						<div class="detail_section_right02">
							<?php if( get_sub_field('head_area_cap10_img10_area10_cap4') ) { ?><p class="cap_t pc">&nbsp;</p><?php } ?>
							<?php if( get_sub_field('head_area_cap10_img10_area10_area4') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('head_area_cap10_img10_area10_area4', false, false)); ?></p><?php } ?>
						</div>
					</div>
					<div class="detail_section_inr">
						<div class="detail_section_left02">
							<?php if( get_sub_field('head_area_cap10_img10_area10_cap5') ) { ?><p class="cap_t"><?php echo custom_nl2br_acf_field(get_sub_field('head_area_cap10_img10_area10_cap5', false, false)); ?></p><?php } ?>
							<?php if( get_sub_field('head_area_cap10_img10_area10_img5') ) { ?><?php $imgid = get_sub_field('head_area_cap10_img10_area10_img5');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="360" height="255" alt="<?php if( get_sub_field('head_area_cap10_img10_area10_cap5') ) { echo custom_nl2br_acf_field(get_sub_field('head_area_cap10_img10_area10_cap5', false, false));} ?>"><?php } ?>
						</div>
						<div class="detail_section_right02">
							<?php if( get_sub_field('head_area_cap10_img10_area10_cap5') ) { ?><p class="cap_t pc">&nbsp;</p><?php } ?>
							<?php if( get_sub_field('head_area_cap10_img10_area10_area5') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('head_area_cap10_img10_area10_area5', false, false)); ?></p><?php } ?>
						</div>
					</div>
					<div class="detail_section_inr">
						<div class="detail_section_left02">
							<?php if( get_sub_field('head_area_cap10_img10_area10_cap6') ) { ?><p class="cap_t"><?php echo custom_nl2br_acf_field(get_sub_field('head_area_cap10_img10_area10_cap6', false, false)); ?></p><?php } ?>
							<?php if( get_sub_field('head_area_cap10_img10_area10_img6') ) { ?><?php $imgid = get_sub_field('head_area_cap10_img10_area10_img6');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="360" height="255" alt="<?php if( get_sub_field('head_area_cap10_img10_area10_cap6') ) { echo custom_nl2br_acf_field(get_sub_field('head_area_cap10_img10_area10_cap6', false, false));} ?>"><?php } ?>
						</div>
						<div class="detail_section_right02">
							<?php if( get_sub_field('head_area_cap10_img10_area10_cap6') ) { ?><p class="cap_t pc">&nbsp;</p><?php } ?>
							<?php if( get_sub_field('head_area_cap10_img10_area10_area6') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('head_area_cap10_img10_area10_area6', false, false)); ?></p><?php } ?>
						</div>
					</div>
					<div class="detail_section_inr">
						<div class="detail_section_left02">
							<?php if( get_sub_field('head_area_cap10_img10_area10_cap7') ) { ?><p class="cap_t"><?php echo custom_nl2br_acf_field(get_sub_field('head_area_cap10_img10_area10_cap7', false, false)); ?></p><?php } ?>
							<?php if( get_sub_field('head_area_cap10_img10_area10_img7') ) { ?><?php $imgid = get_sub_field('head_area_cap10_img10_area10_img7');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="360" height="255" alt="<?php if( get_sub_field('head_area_cap10_img10_area10_cap7') ) { echo custom_nl2br_acf_field(get_sub_field('head_area_cap10_img10_area10_cap7', false, false));} ?>"><?php } ?>
						</div>
						<div class="detail_section_right02">
							<?php if( get_sub_field('head_area_cap10_img10_area10_cap7') ) { ?><p class="cap_t pc">&nbsp;</p><?php } ?>
							<?php if( get_sub_field('head_area_cap10_img10_area10_area7') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('head_area_cap10_img10_area10_area7', false, false)); ?></p><?php } ?>
						</div>
					</div>
					<div class="detail_section_inr">
						<div class="detail_section_left02">
							<?php if( get_sub_field('head_area_cap10_img10_area10_cap8') ) { ?><p class="cap_t"><?php echo custom_nl2br_acf_field(get_sub_field('head_area_cap10_img10_area10_cap8', false, false)); ?></p><?php } ?>
							<?php if( get_sub_field('head_area_cap10_img10_area10_img8') ) { ?><?php $imgid = get_sub_field('head_area_cap10_img10_area10_img8');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="360" height="255" alt="<?php if( get_sub_field('head_area_cap10_img10_area10_cap8') ) { echo custom_nl2br_acf_field(get_sub_field('head_area_cap10_img10_area10_cap8', false, false));} ?>"><?php } ?>
						</div>
						<div class="detail_section_right02">
							<?php if( get_sub_field('head_area_cap10_img10_area10_cap8') ) { ?><p class="cap_t pc">&nbsp;</p><?php } ?>
							<?php if( get_sub_field('head_area_cap10_img10_area10_area8') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('head_area_cap10_img10_area10_area8', false, false)); ?></p><?php } ?>
						</div>
					</div>
					<div class="detail_section_inr">
						<div class="detail_section_left02">
							<?php if( get_sub_field('head_area_cap10_img10_area10_cap9') ) { ?><p class="cap_t"><?php echo custom_nl2br_acf_field(get_sub_field('head_area_cap10_img10_area10_cap9', false, false)); ?></p><?php } ?>
							<?php if( get_sub_field('head_area_cap10_img10_area10_img9') ) { ?><?php $imgid = get_sub_field('head_area_cap10_img10_area10_img9');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="360" height="255" alt="<?php if( get_sub_field('head_area_cap10_img10_area10_cap9') ) { echo custom_nl2br_acf_field(get_sub_field('head_area_cap10_img10_area10_cap9', false, false));} ?>"><?php } ?>
						</div>
						<div class="detail_section_right02">
							<?php if( get_sub_field('head_area_cap10_img10_area10_cap9') ) { ?><p class="cap_t pc">&nbsp;</p><?php } ?>
							<?php if( get_sub_field('head_area_cap10_img10_area10_area9') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('head_area_cap10_img10_area10_area9', false, false)); ?></p><?php } ?>
						</div>
					</div>
					<div class="detail_section_inr">
						<div class="detail_section_left02">
							<?php if( get_sub_field('head_area_cap10_img10_area10_cap10') ) { ?><p class="cap_t"><?php echo custom_nl2br_acf_field(get_sub_field('head_area_cap10_img10_area10_cap10', false, false)); ?></p><?php } ?>
							<?php if( get_sub_field('head_area_cap10_img10_area10_img10') ) { ?><?php $imgid = get_sub_field('head_area_cap10_img10_area10_img10');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="360" height="255" alt="<?php if( get_sub_field('head_area_cap10_img10_area10_cap10') ) { echo custom_nl2br_acf_field(get_sub_field('head_area_cap10_img10_area10_cap10', false, false));} ?>"><?php } ?>
						</div>
						<div class="detail_section_right02">
							<?php if( get_sub_field('head_area_cap10_img10_area10_cap10') ) { ?><p class="cap_t pc">&nbsp;</p><?php } ?>
							<?php if( get_sub_field('head_area_cap10_img10_area10_area10') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('head_area_cap10_img10_area10_area10', false, false)); ?></p><?php } ?>
						</div>
					</div>
				</section>
			<?php elseif(get_row_layout() == 'mark01') : ?>
				<section class="detail_section">
					<div class="detail_section_inr">
						<div class="detail_section_left">
							<?php if( get_sub_field('mark01_img1') ) { ?><?php $imgid = get_sub_field('mark01_img1');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="480" height="400" alt="作業着（反射時）"><?php } ?>
						</div>
						<div class="detail_section_right">
							<?php if( get_sub_field('mark01_img2') ) { ?><?php $imgid = get_sub_field('mark01_img2');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="480" height="400" alt="作業着（蓄光時）"><?php } ?>
						</div>
					</div>
				</section>
			<?php elseif(get_row_layout() == 'mark02') : ?>
				<section class="detail_section">
					<div class="detail_section_inr02">
						<?php if( get_sub_field('mark02_head') ) { ?><h3><?php echo custom_nl2br_acf_field(get_sub_field('mark02_head', false, false)); ?></h3><?php } ?>
						<?php if( get_sub_field('mark02_area') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('mark02_area', false, false)); ?></p><?php } ?>
					</div>
					<div class="detail_section_inr04">
						<div>
							<?php if( get_sub_field('mark02_img1') ) { ?><?php $imgid = get_sub_field('mark02_img1');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="306" height="306" alt="転写シート　いぬとバイク（通常時）"><?php } ?>
						</div>
						<div class="left40">
							<?php if( get_sub_field('mark02_img2') ) { ?><?php $imgid = get_sub_field('mark02_img2');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="306" height="306" alt="転写シート　asw（通常時）"><?php } ?>
						</div>
						<div class="left40">
							<?php if( get_sub_field('mark02_img3') ) { ?><?php $imgid = get_sub_field('mark02_img3');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="306" height="306" alt="転写シート　安全第一（通常時）"><?php } ?>
						</div>
					</div>
				</section>
			<?php elseif(get_row_layout() == 'mark03') : ?>
				<section class="detail_section">
					<div class="detail_section_inr02">
						<?php if( get_sub_field('mark03_head') ) { ?><h3><?php echo custom_nl2br_acf_field(get_sub_field('mark03_head', false, false)); ?></h3><?php } ?>
						<?php if( get_sub_field('mark03_area') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('mark03_area', false, false)); ?></p><?php } ?>
					</div>
				</section>
			<?php endif; ?>
		<?php endwhile; ?>
		<div class="catalogarea">
			<?php get_template_part('inc/catalog'); ?>
		</div>
	</div>