

<div class="tecnology">
	<div id="content_other">
		
		<?php while(has_sub_field('tecnology' ,10982)) : ?>
			<?php if(get_row_layout() == 'head_area') : ?>
				<section class="other_section">
					<div class="other_section_inr">
						<div class="area">
							<?php if( get_sub_field('head_area_head') ) { ?><h3><?php echo custom_nl2br_acf_field(get_sub_field('head_area_head', false, false)); ?></h3><?php } ?>
							<?php if( get_sub_field('head_area_area') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('head_area_area', false, false)); ?></p><?php } ?>
						</div>
					</div>
				</section>
			<?php elseif(get_row_layout() == 'head_area_img2_cap2') : ?>
				<section class="other_section">
					<div class="other_section_inr">
						<div class="area">
							<?php if( get_sub_field('head_area_img2_cap2_head') ) { ?><h3><?php echo custom_nl2br_acf_field(get_sub_field('head_area_img2_cap2_head', false, false)); ?></h3><?php } ?>
							<?php if( get_sub_field('head_area_img2_cap2_area') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('head_area_img2_cap2_area', false, false)); ?></p><?php } ?>
						</div>
					</div>
					<div class="other_section_inr">
						<div class="area_flex">
							<div class="flex_left">
								<?php if( get_sub_field('head_area_img2_cap2_img1') ) { ?><?php $imgid = get_sub_field('head_area_img2_cap2_img1');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="480" height="340" alt="<?php echo custom_nl2br_acf_field(get_sub_field('head_area_img2_cap2_cap1', false, false)); ?>"><?php } ?>
								<?php if( get_sub_field('head_area_img2_cap2_cap1') ) { ?><p class="cap_b"><?php echo custom_nl2br_acf_field(get_sub_field('head_area_img2_cap2_cap1', false, false)); ?></p><?php } ?>
							</div>
							<div class="flex_right">
								<?php if( get_sub_field('head_area_img2_cap2_img2') ) { ?><?php $imgid = get_sub_field('head_area_img2_cap2_img2');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="480" height="340" alt="<?php echo custom_nl2br_acf_field(get_sub_field('head_area_img2_cap2_cap2', false, false)); ?>"><?php } ?>
								<?php if( get_sub_field('head_area_img2_cap2_cap2') ) { ?><p class="cap_b"><?php echo custom_nl2br_acf_field(get_sub_field('head_area_img2_cap2_cap2', false, false)); ?></p><?php } ?>
							</div>
						</div>
					</div>
				</section>
			<?php elseif(get_row_layout() == 'head_area_img4_cap4') : ?>
				<section class="other_section">
					<div class="other_section_inr">
						<div class="area">
							<?php if( get_sub_field('head_area_img4_cap4_head') ) { ?><h3><?php echo custom_nl2br_acf_field(get_sub_field('head_area_img4_cap4_head', false, false)); ?></h3><?php } ?>
							<?php if( get_sub_field('head_area_img4_cap4_area') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('head_area_img4_cap4_area', false, false)); ?></p><?php } ?>
						</div>
					</div>
					<div class="other_section_inr">
						<div class="area_flex">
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
					</div>
				</section>
			<?php elseif(get_row_layout() == 'head_area_img4_cap4_img4_cap4') : ?>
				<section class="other_section">
					<div class="other_section_inr">
						<div class="area">
							<?php if( get_sub_field('head_area_img4_cap4_img4_cap4_head') ) { ?><h3><?php echo custom_nl2br_acf_field(get_sub_field('head_area_img4_cap4_img4_cap4_head', false, false)); ?></h3><?php } ?>
							<?php if( get_sub_field('head_area_img4_cap4_img4_cap4_area') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('head_area_img4_cap4_img4_cap4_area', false, false)); ?></p><?php } ?>
						</div>
					</div>
					<div class="other_section_inr">
						<div class="area_flex">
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
					</div>
					<div class="other_section_inr">
						<div class="area_flex">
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
					</div>
				</section>
			<?php elseif(get_row_layout() == 'head_area_cap10_img10_area10') : ?>
				<section class="other_section">
					<div class="other_section_inr">
						<div class="area">
							<?php if( get_sub_field('head_area_cap10_img10_area10_head') ) { ?><h3><?php echo custom_nl2br_acf_field(get_sub_field('head_area_cap10_img10_area10_head', false, false)); ?></h3><?php } ?>
							<?php if( get_sub_field('head_area_cap10_img10_area10_area') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('head_area_cap10_img10_area10_area', false, false)); ?></p><?php } ?>
						</div>
					</div>
					<div class="other_section_inr">
						<div class="area_flex">
							<div class="flex_left">
								<?php if( get_sub_field('head_area_cap10_img10_area10_cap1') ) { ?><p class="cap_t"><?php echo custom_nl2br_acf_field(get_sub_field('head_area_cap10_img10_area10_cap1', false, false)); ?></p><?php } ?>
								<?php if( get_sub_field('head_area_cap10_img10_area10_img1') ) { ?><?php $imgid = get_sub_field('head_area_cap10_img10_area10_img1');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="360" height="255" alt="<?php if( get_sub_field('head_area_cap10_img10_area10_cap1') ) { echo custom_nl2br_acf_field(get_sub_field('head_area_cap10_img10_area10_cap1', false, false));} ?>"><?php } ?>
							</div>
							<div class="flex_right">
								<?php if( get_sub_field('head_area_cap10_img10_area10_cap1') ) { ?><p class="cap_t pc">&nbsp;</p><?php } ?>
								<?php if( get_sub_field('head_area_cap10_img10_area10_area1') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('head_area_cap10_img10_area10_area1', false, false)); ?></p><?php } ?>
							</div>
						</div>
					</div>
					<div class="other_section_inr">
						<div class="area_flex">
							<div class="flex_left">
								<?php if( get_sub_field('head_area_cap10_img10_area10_cap2') ) { ?><p class="cap_t"><?php echo custom_nl2br_acf_field(get_sub_field('head_area_cap10_img10_area10_cap2', false, false)); ?></p><?php } ?>
								<?php if( get_sub_field('head_area_cap10_img10_area10_img2') ) { ?><?php $imgid = get_sub_field('head_area_cap10_img10_area10_img2');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="360" height="255" alt="<?php if( get_sub_field('head_area_cap10_img10_area10_cap2') ) { echo custom_nl2br_acf_field(get_sub_field('head_area_cap10_img10_area10_cap2', false, false));} ?>"><?php } ?>
							</div>
							<div class="flex_right">
								<?php if( get_sub_field('head_area_cap10_img10_area10_cap2') ) { ?><p class="cap_t pc">&nbsp;</p><?php } ?>
								<?php if( get_sub_field('head_area_cap10_img10_area10_area2') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('head_area_cap10_img10_area10_area2', false, false)); ?></p><?php } ?>
							</div>
						</div>
					</div>
					<div class="other_section_inr">
						<div class="area_flex">
							<div class="flex_left">
								<?php if( get_sub_field('head_area_cap10_img10_area10_cap3') ) { ?><p class="cap_t"><?php echo custom_nl2br_acf_field(get_sub_field('head_area_cap10_img10_area10_cap3', false, false)); ?></p><?php } ?>
								<?php if( get_sub_field('head_area_cap10_img10_area10_img3') ) { ?><?php $imgid = get_sub_field('head_area_cap10_img10_area10_img3');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="360" height="255" alt="<?php if( get_sub_field('head_area_cap10_img10_area10_cap3') ) { echo custom_nl2br_acf_field(get_sub_field('head_area_cap10_img10_area10_cap3', false, false));} ?>"><?php } ?>
							</div>
							<div class="flex_right">
								<?php if( get_sub_field('head_area_cap10_img10_area10_cap3') ) { ?><p class="cap_t pc">&nbsp;</p><?php } ?>
								<?php if( get_sub_field('head_area_cap10_img10_area10_area3') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('head_area_cap10_img10_area10_area3', false, false)); ?></p><?php } ?>
							</div>
						</div>
					</div>
					<div class="other_section_inr">
						<div class="area_flex">
							<div class="flex_left">
								<?php if( get_sub_field('head_area_cap10_img10_area10_cap4') ) { ?><p class="cap_t"><?php echo custom_nl2br_acf_field(get_sub_field('head_area_cap10_img10_area10_cap4', false, false)); ?></p><?php } ?>
								<?php if( get_sub_field('head_area_cap10_img10_area10_img4') ) { ?><?php $imgid = get_sub_field('head_area_cap10_img10_area10_img4');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="360" height="255" alt="<?php if( get_sub_field('head_area_cap10_img10_area10_cap4') ) { echo custom_nl2br_acf_field(get_sub_field('head_area_cap10_img10_area10_cap4', false, false));} ?>"><?php } ?>
							</div>
							<div class="flex_right">
								<?php if( get_sub_field('head_area_cap10_img10_area10_cap4') ) { ?><p class="cap_t pc">&nbsp;</p><?php } ?>
								<?php if( get_sub_field('head_area_cap10_img10_area10_area4') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('head_area_cap10_img10_area10_area4', false, false)); ?></p><?php } ?>
							</div>
						</div>
					</div>
					<div class="other_section_inr">
						<div class="area_flex">
							<div class="flex_left">
								<?php if( get_sub_field('head_area_cap10_img10_area10_cap5') ) { ?><p class="cap_t"><?php echo custom_nl2br_acf_field(get_sub_field('head_area_cap10_img10_area10_cap5', false, false)); ?></p><?php } ?>
								<?php if( get_sub_field('head_area_cap10_img10_area10_img5') ) { ?><?php $imgid = get_sub_field('head_area_cap10_img10_area10_img5');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="360" height="255" alt="<?php if( get_sub_field('head_area_cap10_img10_area10_cap5') ) { echo custom_nl2br_acf_field(get_sub_field('head_area_cap10_img10_area10_cap5', false, false));} ?>"><?php } ?>
							</div>
							<div class="flex_right">
								<?php if( get_sub_field('head_area_cap10_img10_area10_cap5') ) { ?><p class="cap_t pc">&nbsp;</p><?php } ?>
								<?php if( get_sub_field('head_area_cap10_img10_area10_area5') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('head_area_cap10_img10_area10_area5', false, false)); ?></p><?php } ?>
							</div>
						</div>
					</div>
					<div class="other_section_inr">
						<div class="area_flex">
							<div class="flex_left">
								<?php if( get_sub_field('head_area_cap10_img10_area10_cap6') ) { ?><p class="cap_t"><?php echo custom_nl2br_acf_field(get_sub_field('head_area_cap10_img10_area10_cap6', false, false)); ?></p><?php } ?>
								<?php if( get_sub_field('head_area_cap10_img10_area10_img6') ) { ?><?php $imgid = get_sub_field('head_area_cap10_img10_area10_img6');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="360" height="255" alt="<?php if( get_sub_field('head_area_cap10_img10_area10_cap6') ) { echo custom_nl2br_acf_field(get_sub_field('head_area_cap10_img10_area10_cap6', false, false));} ?>"><?php } ?>
							</div>
							<div class="flex_right">
								<?php if( get_sub_field('head_area_cap10_img10_area10_cap6') ) { ?><p class="cap_t pc">&nbsp;</p><?php } ?>
								<?php if( get_sub_field('head_area_cap10_img10_area10_area6') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('head_area_cap10_img10_area10_area6', false, false)); ?></p><?php } ?>
							</div>
						</div>
					</div>
					<div class="other_section_inr">
						<div class="area_flex">
							<div class="flex_left">
								<?php if( get_sub_field('head_area_cap10_img10_area10_cap7') ) { ?><p class="cap_t"><?php echo custom_nl2br_acf_field(get_sub_field('head_area_cap10_img10_area10_cap7', false, false)); ?></p><?php } ?>
								<?php if( get_sub_field('head_area_cap10_img10_area10_img7') ) { ?><?php $imgid = get_sub_field('head_area_cap10_img10_area10_img7');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="360" height="255" alt="<?php if( get_sub_field('head_area_cap10_img10_area10_cap7') ) { echo custom_nl2br_acf_field(get_sub_field('head_area_cap10_img10_area10_cap7', false, false));} ?>"><?php } ?>
							</div>
							<div class="flex_right">
								<?php if( get_sub_field('head_area_cap10_img10_area10_cap7') ) { ?><p class="cap_t pc">&nbsp;</p><?php } ?>
								<?php if( get_sub_field('head_area_cap10_img10_area10_area7') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('head_area_cap10_img10_area10_area7', false, false)); ?></p><?php } ?>
							</div>
						</div>
					</div>
					<div class="other_section_inr">
						<div class="area_flex">
							<div class="flex_left">
								<?php if( get_sub_field('head_area_cap10_img10_area10_cap8') ) { ?><p class="cap_t"><?php echo custom_nl2br_acf_field(get_sub_field('head_area_cap10_img10_area10_cap8', false, false)); ?></p><?php } ?>
								<?php if( get_sub_field('head_area_cap10_img10_area10_img8') ) { ?><?php $imgid = get_sub_field('head_area_cap10_img10_area10_img8');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="360" height="255" alt="<?php if( get_sub_field('head_area_cap10_img10_area10_cap8') ) { echo custom_nl2br_acf_field(get_sub_field('head_area_cap10_img10_area10_cap8', false, false));} ?>"><?php } ?>
							</div>
							<div class="flex_right">
								<?php if( get_sub_field('head_area_cap10_img10_area10_cap8') ) { ?><p class="cap_t pc">&nbsp;</p><?php } ?>
								<?php if( get_sub_field('head_area_cap10_img10_area10_area8') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('head_area_cap10_img10_area10_area8', false, false)); ?></p><?php } ?>
							</div>
						</div>
					</div>
					<div class="other_section_inr">
						<div class="area_flex">
							<div class="flex_left">
								<?php if( get_sub_field('head_area_cap10_img10_area10_cap9') ) { ?><p class="cap_t"><?php echo custom_nl2br_acf_field(get_sub_field('head_area_cap10_img10_area10_cap9', false, false)); ?></p><?php } ?>
								<?php if( get_sub_field('head_area_cap10_img10_area10_img9') ) { ?><?php $imgid = get_sub_field('head_area_cap10_img10_area10_img9');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="360" height="255" alt="<?php if( get_sub_field('head_area_cap10_img10_area10_cap9') ) { echo custom_nl2br_acf_field(get_sub_field('head_area_cap10_img10_area10_cap9', false, false));} ?>"><?php } ?>
							</div>
							<div class="flex_right">
								<?php if( get_sub_field('head_area_cap10_img10_area10_cap9') ) { ?><p class="cap_t pc">&nbsp;</p><?php } ?>
								<?php if( get_sub_field('head_area_cap10_img10_area10_area9') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('head_area_cap10_img10_area10_area9', false, false)); ?></p><?php } ?>
							</div>
						</div>
					</div>
					<div class="other_section_inr">
						<div class="area_flex">
							<div class="flex_left">
								<?php if( get_sub_field('head_area_cap10_img10_area10_cap10') ) { ?><p class="cap_t"><?php echo custom_nl2br_acf_field(get_sub_field('head_area_cap10_img10_area10_cap10', false, false)); ?></p><?php } ?>
								<?php if( get_sub_field('head_area_cap10_img10_area10_img10') ) { ?><?php $imgid = get_sub_field('head_area_cap10_img10_area10_img10');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="360" height="255" alt="<?php if( get_sub_field('head_area_cap10_img10_area10_cap10') ) { echo custom_nl2br_acf_field(get_sub_field('head_area_cap10_img10_area10_cap10', false, false));} ?>"><?php } ?>
							</div>
							<div class="flex_right">
								<?php if( get_sub_field('head_area_cap10_img10_area10_cap10') ) { ?><p class="cap_t pc">&nbsp;</p><?php } ?>
								<?php if( get_sub_field('head_area_cap10_img10_area10_area10') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('head_area_cap10_img10_area10_area10', false, false)); ?></p><?php } ?>
							</div>
						</div>
					</div>
				</section>
			<?php elseif(get_row_layout() == 'tecnology01') : ?>
				<section class="other_section">
					<div class="other_section_inr">
						<div class="area">
							<?php if( get_sub_field('tecnology01_head') ) { ?><h4><?php echo custom_nl2br_acf_field(get_sub_field('tecnology01_head', false, false)); ?></h4><?php } ?>
							<?php if( get_sub_field('tecnology01_area') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('tecnology01_area', false, false)); ?></p><?php } ?>
						</div>
						<?php if( get_sub_field('tecnology01_imgpc') ) { ?><?php $imgid = get_sub_field('tecnology01_imgpc');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="pc" src="<?php echo $img[0]; ?>" width="1000" height="450" alt="乱反射　斜面反射　再帰反射の図"><?php } ?>
						<?php if( get_sub_field('tecnology01_imgsp') ) { ?><?php $imgid = get_sub_field('tecnology01_imgsp');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="sp" src="<?php echo $img[0]; ?>" width="1000" height="2364" alt="乱反射　斜面反射　再帰反射の図"><?php } ?>
					</div>
				</section>
			<?php elseif(get_row_layout() == 'tecnology02') : ?>
				<section class="other_section">
					<div class="other_section_inr">
						<div class="area">
							<?php if( get_sub_field('tecnology02_head') ) { ?><h4><?php echo custom_nl2br_acf_field(get_sub_field('tecnology02_head', false, false)); ?></h4><?php } ?>
							<?php if( get_sub_field('tecnology02_area') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('tecnology02_area', false, false)); ?></p><?php } ?>
						</div>
						<?php if( get_sub_field('tecnology02_imgpc') ) { ?><?php $imgid = get_sub_field('tecnology02_imgpc');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="pc" src="<?php echo $img[0]; ?>" width="1000" height="340" alt="再帰反射の図"><?php } ?>
						<?php if( get_sub_field('tecnology02_imgsp') ) { ?><?php $imgid = get_sub_field('tecnology02_imgsp');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="sp" src="<?php echo $img[0]; ?>" width="1000" height="756" alt="再帰反射の図"><?php } ?>
					</div>
				</section>
			<?php elseif(get_row_layout() == 'tecnology03') : ?>
				<section class="other_section">
					<div class="other_section_inr">
						<div class="area">
							<?php if( get_sub_field('tecnology03_head') ) { ?><h4><?php echo custom_nl2br_acf_field(get_sub_field('tecnology03_head', false, false)); ?></h4><?php } ?>
							<?php if( get_sub_field('tecnology03_area1') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('tecnology03_area1', false, false)); ?></p><?php } ?>
						</div>
						<div class="grayback">
							<?php if( get_sub_field('tecnology03_area2') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('tecnology03_area2', false, false)); ?></p><?php } ?>
						</div>
						<?php if( get_sub_field('tecnology03_imgpc') ) { ?><?php $imgid = get_sub_field('tecnology03_imgpc');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="pc" src="<?php echo $img[0]; ?>" width="1000" height="500" alt="再帰反射の図"><?php } ?>
						<?php if( get_sub_field('tecnology03_imgsp') ) { ?><?php $imgid = get_sub_field('tecnology03_imgsp');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="sp" src="<?php echo $img[0]; ?>" width="1000" height="822" alt="再帰反射の図"><?php } ?>
					</div>
						<?php if( get_sub_field('tecnology03_area3') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('tecnology03_area3', false, false)); ?></p><?php } ?>
					<div class="other_section_inr_tabletop">
						<div class="area">
							<div class="tabletop">
								<?php if( get_sub_field('tecnology03_area4') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('tecnology03_area4', false, false)); ?></p><?php } ?>
							</div>
						</div>
					</div>
					<?php if( get_sub_field('tecnology03_table1') ) { ?>
					<div>
						<div class="touch-caption">
							<p class="fa fa-hand-o-down fa-lg">スライドすると全体を表示します。</p>
						</div>
					</div>
					<div class="other_section_inr_table">
						<table class="other_table SCROLL">
							<tbody>
								<?php echo custom_nl2br_acf_field(get_sub_field('tecnology03_table1', false, false)); ?>
							</tbody>
						</table>
						<p class="cap_b"><?php echo custom_nl2br_acf_field(get_sub_field('tecnology03_area5', false, false)); ?></p>
					</div>
					<?php } ?>
					<div class="other_section_inr_tabletop">
						<div class="area">
							<div class="tabletop">
								<?php if( get_sub_field('tecnology03_area6') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('tecnology03_area6', false, false)); ?></p><?php } ?>
							</div>
						</div>
					</div>
					<?php if( get_sub_field('tecnology03_table2') ) { ?>
					<div>
						<div class="touch-caption">
							<p class="fa fa-hand-o-down fa-lg">スライドすると全体を表示します。</p>
						</div>
					</div>
					<div class="other_section_inr_table">
						<table class="other_table SCROLL">
							<tbody>
								<?php echo custom_nl2br_acf_field(get_sub_field('tecnology03_table2', false, false)); ?>
							</tbody>
						</table>
						<p class="cap_b"><?php echo custom_nl2br_acf_field(get_sub_field('tecnology03_area7', false, false)); ?></p>
					</div>
					<?php } ?>
					<div class="other_section_inr_tabletop">
						<div class="area">
							<div class="tabletop">
								<?php if( get_sub_field('tecnology03_area8') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('tecnology03_area8', false, false)); ?></p><?php } ?>
							</div>
						</div>
					</div>
					<?php if( get_sub_field('tecnology03_table3') ) { ?>
					<div>
						<div class="touch-caption">
							<p class="fa fa-hand-o-down fa-lg">スライドすると全体を表示します。</p>
						</div>
					</div>
					<div class="other_section_inr_table">
						<table class="other_table SCROLL">
							<tbody>
								<?php echo custom_nl2br_acf_field(get_sub_field('tecnology03_table3', false, false)); ?>
							</tbody>
						</table>
						<p class="cap_b"><?php echo custom_nl2br_acf_field(get_sub_field('tecnology03_area9', false, false)); ?></p>
					</div>
					<?php } ?>
				</section>
			<?php elseif(get_row_layout() == 'tecnology04') : ?>
				<section class="other_section">
					<div class="other_section_inr">
						<div class="area">
							<?php if( get_sub_field('tecnology04_head') ) { ?><h3><?php echo custom_nl2br_acf_field(get_sub_field('tecnology04_head', false, false)); ?></h3><?php } ?>
							<?php if( get_sub_field('tecnology04_area') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('tecnology04_area', false, false)); ?></p><?php } ?>
						</div>
						<div class="area_flex">
							<?php if( get_sub_field('tecnology04_img1') ) { ?><?php $imgid = get_sub_field('tecnology04_img1');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="480" height="498" alt="良い例　目の横から出た光は目の位置に帰ってきますので再帰反射を確認し易いです。"><?php } ?>
							<?php if( get_sub_field('tecnology04_img2') ) { ?><?php $imgid = get_sub_field('tecnology04_img2');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="mgl40" src="<?php echo $img[0]; ?>" width="480" height="498" alt="悪い例　腰の位置から出た光は腰の位置に帰ってきますので再帰反射を確認し難いです。"><?php } ?>
						</div>
					</div>
				</section>
			<?php elseif(get_row_layout() == 'tecnology05') : ?>
				<section id="chikuko" class="other_section">
					<div class="other_section_inr">
						<div class="area">
							<?php if( get_sub_field('tecnology05_head1') ) { ?><h3><?php echo custom_nl2br_acf_field(get_sub_field('tecnology05_head1', false, false)); ?></h3><?php } ?>
							<?php if( get_sub_field('tecnology05_area1') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('tecnology05_area1', false, false)); ?></p><?php } ?>
						</div>
						<div class="area_flex">
							<?php if( get_sub_field('tecnology05_img1') ) { ?><?php $imgid = get_sub_field('tecnology05_img1');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="480" height="340" alt="蓄光シート 通常時"><?php } ?>
							<?php if( get_sub_field('tecnology05_img2') ) { ?><?php $imgid = get_sub_field('tecnology05_img2');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="mgl40" src="<?php echo $img[0]; ?>" width="480" height="340" alt="蓄光シート 反射時"><?php } ?>
						</div>
					</div>
					<div class="other_section_inr">
						<div class="area">
							<?php if( get_sub_field('tecnology05_head2') ) { ?><h4><?php echo custom_nl2br_acf_field(get_sub_field('tecnology05_head2', false, false)); ?></h4><?php } ?>
							<?php if( get_sub_field('tecnology05_area2') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('tecnology05_area2', false, false)); ?></p><?php } ?>
						</div>
					</div>
					<div class="other_section_inr">
						<div class="area">
							<?php if( get_sub_field('tecnology05_head3') ) { ?><h4><?php echo custom_nl2br_acf_field(get_sub_field('tecnology05_head3', false, false)); ?></h4><?php } ?>
							<?php if( get_sub_field('tecnology05_area3') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('tecnology05_area3', false, false)); ?></p><?php } ?>
						</div>
					</div>
					<div class="other_section_inr_tabletop">
						<div class="area">
							<div class="tabletop">
								<?php if( get_sub_field('tecnology05_area4') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('tecnology05_area4', false, false)); ?></p><?php } ?>
							</div>
						</div>
					</div>
					<?php if( get_sub_field('tecnology05_table') ) { ?>
					<div>
						<div class="touch-caption">
							<p class="fa fa-hand-o-down fa-lg">スライドすると全体を表示します。</p>
						</div>
					</div>
					<div class="other_section_inr_table">
						<table class="other_table SCROLL">
							<tbody>
								<?php echo custom_nl2br_acf_field(get_sub_field('tecnology05_table', false, false)); ?>
							</tbody>
						</table>
					</div>
					<?php } ?>
					<div class="other_section_inr">
						<div class="area">
							<?php if( get_sub_field('tecnology05_area5') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('tecnology05_area5', false, false)); ?></p><?php } ?>
						</div>
						<div class="area_flex">
							<?php if( get_sub_field('tecnology05_img3') ) { ?><?php $imgid = get_sub_field('tecnology05_img3');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="480" height="195" alt="蓄光式誘導標式 通常時"><?php } ?>
							<?php if( get_sub_field('tecnology05_img4') ) { ?><?php $imgid = get_sub_field('tecnology05_img4');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="mgl40" src="<?php echo $img[0]; ?>" width="480" height="195" alt="蓄光式誘導標式 反射時"><?php } ?>
						</div>
					</div>
				</section>
			<?php endif; ?>
		<?php endwhile; ?>
	</div>
	</div>