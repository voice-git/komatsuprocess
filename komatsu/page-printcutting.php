<?php
/*
Template Name: contact
*/
?>
<?php get_header(); ?>

<div class="print">
<!--
	<div class="print_top">
		<div class="other_top_inr">
			<div class="area">
				<h2><img src="<?php echo get_template_directory_uri(); ?>/assets/printcutting_img/h2_print.png" width="647" height="95" alt="PRINT & CUTTING 印刷・カッティング"></h2>
			</div>
			<div class="texture"></div>
		</div>
	</div>
-->
	<div id="content_other" class="mgtsp">
		
		<?php while(has_sub_field('printcutting')) : ?>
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
			<?php elseif(get_row_layout() == 'printcutting01') : ?>
				<section class="other_section">
					<div class="other_section_inr">
						<div class="area">
							<?php if( get_sub_field('printcutting01_head') ) { ?><h3><?php echo custom_nl2br_acf_field(get_sub_field('printcutting01_head', false, false)); ?></h3><?php } ?>
							<?php if( get_sub_field('printcutting01_area01') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('printcutting01_area01', false, false)); ?></p><?php } ?>
						</div>
						<div class="area_flex">
							<?php if( get_sub_field('printcutting01_img01') ) { ?><?php $imgid = get_sub_field('printcutting01_img01');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="mgb20" src="<?php echo $img[0]; ?>" width="480" height="340" alt="印刷・カッティング"><?php } ?>
							<?php if( get_sub_field('printcutting01_img02') ) { ?><?php $imgid = get_sub_field('printcutting01_img02');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="mgl40" src="<?php echo $img[0]; ?>" width="480" height="340" alt="印刷・カッティング"><?php } ?>
						</div>
					</div>
					<div class="other_section_inr">
						<div class="area">
							<?php if( get_sub_field('printcutting01_area02') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('printcutting01_area02', false, false)); ?></p><?php } ?>
						</div>
					</div>
				</section>
			<?php elseif(get_row_layout() == 'printcutting02') : ?>
				<section class="other_section">
					<div class="other_section_inr">
						<div class="area">
							<?php if( get_sub_field('printcutting02_head01') ) { ?><h3><?php echo custom_nl2br_acf_field(get_sub_field('printcutting02_head01', false, false)); ?></h3><?php } ?>
						</div>
						<div class="area_flex">
							<div class="flow_left">
								<?php if( get_sub_field('printcutting02_head02') ) { ?><h4><?php echo custom_nl2br_acf_field(get_sub_field('printcutting02_head02', false, false)); ?></h4><?php } ?>
								<?php if( get_sub_field('printcutting02_area01') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('printcutting02_area01', false, false)); ?></p><?php } ?><br>
								<?php if( get_sub_field('printcutting02_area02') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('printcutting02_area02', false, false)); ?></p><?php } ?>
							</div>
							<div class="flow_right">
								<?php if( get_sub_field('printcutting02_head03') ) { ?><h4><?php echo custom_nl2br_acf_field(get_sub_field('printcutting02_head03', false, false)); ?></h4><?php } ?>
								<div class="flow_box">
									<div class="flow_box2">
										<?php if( get_sub_field('printcutting02_area03') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('printcutting02_area03', false, false)); ?></p><?php } ?>
									</div>
									<span>&#9660;</span>
									<div class="flow_box2">
										<?php if( get_sub_field('printcutting02_area04') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('printcutting02_area04', false, false)); ?></p><?php } ?>
									</div>
									<span>&#9660;</span>
									<div class="flow_box3">
										<?php if( get_sub_field('printcutting02_area05') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('printcutting02_area05', false, false)); ?></p><?php } ?>
										<?php if( get_sub_field('printcutting02_area06') ) { ?><p class="flow_black"><?php echo custom_nl2br_acf_field(get_sub_field('printcutting02_area06', false, false)); ?></p><?php } ?>
									</div>
									<span>&#9660;</span>
									<div class="flow_box3">
										<?php if( get_sub_field('printcutting02_area07') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('printcutting02_area07', false, false)); ?></p><?php } ?>
										<?php if( get_sub_field('printcutting02_area08') ) { ?><p class="flow_black"><?php echo custom_nl2br_acf_field(get_sub_field('printcutting02_area08', false, false)); ?></p><?php } ?>
									</div>
								</div>
							</div>
						</div>
					</div>
				</section>
			<?php elseif(get_row_layout() == 'printcutting03') : ?>
				<section class="other_section">
					<div class="other_section_inr">
						<div class="area">
							<?php if( get_sub_field('printcutting03_head01') ) { ?><h5><?php echo custom_nl2br_acf_field(get_sub_field('printcutting03_head01', false, false)); ?></h5><?php } ?>
							<?php if( get_sub_field('printcutting03_area01') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('printcutting03_area01', false, false)); ?></p><?php } ?>
							<?php if( get_sub_field('printcutting03_area02') ) { ?><p class="flow_black2"><?php echo custom_nl2br_acf_field(get_sub_field('printcutting03_area02', false, false)); ?></p><?php } ?>
						</div>
						<div class="area_flex">
							<div class="w480">
								<?php if( get_sub_field('printcutting03_img01') ) { ?><?php $imgid = get_sub_field('printcutting03_img01');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="321" height="426" alt="PC画面"><?php } ?>
							</div>
							<?php if( get_sub_field('printcutting03_img02') ) { ?><?php $imgid = get_sub_field('printcutting03_img02');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="mgl40" src="<?php echo $img[0]; ?>" width="480" height="263" alt="PC画面"><?php } ?>
						</div>
					</div>
					<div class="other_section_inr">
						<div class="area_flex">
							<?php if( get_sub_field('printcutting03_area03') ) { ?><p class="w480"><?php echo custom_nl2br_acf_field(get_sub_field('printcutting03_area03', false, false)); ?></p><?php } ?>
							<?php if( get_sub_field('printcutting03_img03') ) { ?><?php $imgid = get_sub_field('printcutting03_img03');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="mgl40" src="<?php echo $img[0]; ?>" width="376" height="286" alt="PC画面"><?php } ?>
						</div>
					</div>
					<div class="other_section_inr">
						<div class="area">
							<?php if( get_sub_field('printcutting03_area04') ) { ?><p class="flow_red"><?php echo custom_nl2br_acf_field(get_sub_field('printcutting03_area04', false, false)); ?></p><?php } ?>
							<?php if( get_sub_field('printcutting03_area05') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('printcutting03_area05', false, false)); ?></p><?php } ?>
						</div>
					</div>
					<div class="other_section_inr">
						<div class="area">
							<?php if( get_sub_field('printcutting03_area06') ) { ?><p class="flow_black2"><?php echo custom_nl2br_acf_field(get_sub_field('printcutting03_area06', false, false)); ?></p><?php } ?>
						</div>
						<div class="area_flex">
							<?php if( get_sub_field('printcutting03_img04') ) { ?><?php $imgid = get_sub_field('printcutting03_img04');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="pc" src="<?php echo $img[0]; ?>" width="480" height="455" alt="印刷画像、画像レイヤー"><?php } ?>
							<?php if( get_sub_field('printcutting03_img05') ) { ?><?php $imgid = get_sub_field('printcutting03_img05');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="sp" src="<?php echo $img[0]; ?>" width="480" height="445" alt="印刷画像、画像レイヤー"><?php } ?>
							<?php if( get_sub_field('printcutting03_img06') ) { ?><?php $imgid = get_sub_field('printcutting03_img06');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="mgl40 pc" src="<?php echo $img[0]; ?>" width="480" height="455" alt="カットライン、カットレイヤー"><?php } ?>
							<?php if( get_sub_field('printcutting03_img07') ) { ?><?php $imgid = get_sub_field('printcutting03_img07');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="mgl40 sp" src="<?php echo $img[0]; ?>" width="480" height="410" alt="カットライン、カットレイヤー"><?php } ?>
						</div>
					</div>
					<div class="other_section_inr">
						<div class="area">
							<?php if( get_sub_field('printcutting03_area07') ) { ?><p class="flow_black2"><?php echo custom_nl2br_acf_field(get_sub_field('printcutting03_area07', false, false)); ?></p><?php } ?>
						</div>
						<div class="area_flex">
							<?php if( get_sub_field('printcutting03_img08') ) { ?><?php $imgid = get_sub_field('printcutting03_img08');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="pc" src="<?php echo $img[0]; ?>" width="480" height="455" alt="印刷画像、画像レイヤー"><?php } ?>
							<?php if( get_sub_field('printcutting03_img09') ) { ?><?php $imgid = get_sub_field('printcutting03_img09');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="sp" src="<?php echo $img[0]; ?>" width="480" height="436" alt="印刷画像、画像レイヤー"><?php } ?>
							<?php if( get_sub_field('printcutting03_img10') ) { ?><?php $imgid = get_sub_field('printcutting03_img10');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="mgl40 pc" src="<?php echo $img[0]; ?>" width="480" height="455" alt="カットライン、カットレイヤー"><?php } ?>
							<?php if( get_sub_field('printcutting03_img11') ) { ?><?php $imgid = get_sub_field('printcutting03_img11');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="mgl40 sp" src="<?php echo $img[0]; ?>" width="480" height="410" alt="カットライン、カットレイヤー"><?php } ?>
						</div>
					</div>
					<div class="other_section_inr">
						<div class="area">
							<?php if( get_sub_field('printcutting03_area08') ) { ?><p class="flow_black2"><?php echo custom_nl2br_acf_field(get_sub_field('printcutting03_area08', false, false)); ?></p><?php } ?>
						</div>
						<div class="area_flex">
							<?php if( get_sub_field('printcutting03_img12') ) { ?><?php $imgid = get_sub_field('printcutting03_img12');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="pc" src="<?php echo $img[0]; ?>" width="480" height="455" alt="印刷画像、画像レイヤー"><?php } ?>
							<?php if( get_sub_field('printcutting03_img13') ) { ?><?php $imgid = get_sub_field('printcutting03_img13');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="sp" src="<?php echo $img[0]; ?>" width="480" height="412" alt="印刷画像、画像レイヤー"><?php } ?>
							<?php if( get_sub_field('printcutting03_img14') ) { ?><?php $imgid = get_sub_field('printcutting03_img14');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="mgl40 pc" src="<?php echo $img[0]; ?>" width="480" height="455" alt="カットライン、カットレイヤー"><?php } ?>
							<?php if( get_sub_field('printcutting03_img15') ) { ?><?php $imgid = get_sub_field('printcutting03_img15');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="mgl40 sp" src="<?php echo $img[0]; ?>" width="480" height="408" alt="カットライン、カットレイヤー"><?php } ?>
						</div>
					</div>
				</section>
			<?php elseif(get_row_layout() == 'printcutting04') : ?>
				<section class="other_section">
					<div class="other_section_inr">
						<div class="area_flex">
							<?php if( get_sub_field('printcutting04_img01') ) { ?><?php $imgid = get_sub_field('printcutting04_img01');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="pc" src="<?php echo $img[0]; ?>" width="480" height="455" alt="印刷画像、画像レイヤー、この白い部分はシートの色になります。蓄光シート：薄いクリーム色／反射シート：薄いグレー"><?php } ?>
							<?php if( get_sub_field('printcutting04_img02') ) { ?><?php $imgid = get_sub_field('printcutting04_img02');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="sp" src="<?php echo $img[0]; ?>" width="480" height="423" alt="印刷画像、画像レイヤー、この白い部分はシートの色になります。蓄光シート：薄いクリーム色／反射シート：薄いグレー"><?php } ?>
							<?php if( get_sub_field('printcutting04_img03') ) { ?><?php $imgid = get_sub_field('printcutting04_img03');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="mgl40 pc" src="<?php echo $img[0]; ?>" width="480" height="455" alt="カットライン、カットレイヤー"><?php } ?>
							<?php if( get_sub_field('printcutting04_img04') ) { ?><?php $imgid = get_sub_field('printcutting04_img04');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="mgl40 sp" src="<?php echo $img[0]; ?>" width="480" height="352" alt="カットライン、カットレイヤー"><?php } ?>
						</div>
					</div>
				</section>
			<?php elseif(get_row_layout() == 'printcutting05') : ?>
				<section class="other_section">
					<div class="other_section_inr">
						<div class="area_flex02">
							<?php if( get_sub_field('printcutting05_img01') ) { ?><?php $imgid = get_sub_field('printcutting05_img01');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="pc" src="<?php echo $img[0]; ?>" width="480" height="375" alt="印刷画像、カットライン"><?php } ?>
							<?php if( get_sub_field('printcutting05_img02') ) { ?><?php $imgid = get_sub_field('printcutting05_img02');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="sp" src="<?php echo $img[0]; ?>" width="412" height="341" alt="印刷画像、カットライン"><?php } ?>
							<?php if( get_sub_field('printcutting05_area01') ) { ?><p class="flow_red_box" style="margin-left: 10px;"><?php echo custom_nl2br_acf_field(get_sub_field('printcutting05_area01', false, false)); ?></p><?php } ?>
						</div>
					</div>
					<div class="other_section_inr">
						<div class="area">
							<?php if( get_sub_field('printcutting05_area02') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('printcutting05_area02', false, false)); ?></p><?php } ?>
						</div>
					</div>
				</section>
			<?php elseif(get_row_layout() == 'printcutting06') : ?>
				<section class="other_section">
					<div class="other_section_inr">
						<div class="area">
							<?php if( get_sub_field('printcutting06_head') ) { ?><h4><?php echo custom_nl2br_acf_field(get_sub_field('printcutting06_head', false, false)); ?></h4><?php } ?>
							<?php if( get_sub_field('printcutting06_area') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('printcutting06_area', false, false)); ?></p><?php } ?>
						</div>
					</div>
				</section>
			<?php elseif(get_row_layout() == 'printcutting07') : ?>
				<section class="other_section">
					<div class="other_section_inr">
						<div class="area">
							<?php if( get_sub_field('printcutting07_head01') ) { ?><h5><?php echo custom_nl2br_acf_field(get_sub_field('printcutting07_head01', false, false)); ?></h5><?php } ?>
							<?php if( get_sub_field('printcutting07_area01') ) { ?><p class="pc"><?php echo custom_nl2br_acf_field(get_sub_field('printcutting07_area01', false, false)); ?></p><?php } ?>
							<?php if( get_sub_field('printcutting07_area02') ) { ?><p class="sp"><?php echo custom_nl2br_acf_field(get_sub_field('printcutting07_area02', false, false)); ?></p><?php } ?>
						</div>
					</div>
				</section>
			<?php elseif(get_row_layout() == 'printcutting08') : ?>
				<section class="other_section">
					<div class="other_section_inr">
						<div class="area">
							<?php if( get_sub_field('printcutting08_head') ) { ?><h5><?php echo custom_nl2br_acf_field(get_sub_field('printcutting08_head', false, false)); ?></h5><?php } ?>
							<?php if( get_sub_field('printcutting08_area') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('printcutting08_area', false, false)); ?></p><?php } ?>
						</div>
					</div>
				</section>
			<?php elseif(get_row_layout() == 'printcutting09') : ?>
				<section class="other_section">
					<div class="other_section_inr">
						<div class="area">
							<?php if( get_sub_field('printcutting09_head') ) { ?><h4><?php echo custom_nl2br_acf_field(get_sub_field('printcutting09_head', false, false)); ?></h4><?php } ?>
							<?php if( get_sub_field('printcutting09_area01') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('printcutting09_area01', false, false)); ?></p><?php } ?>
						</div>
					</div>
					<?php if( get_sub_field('company09_table') ) { ?>
					<div>
						<div class="touch-caption">
							<p class="fa fa-hand-o-down fa-lg">スライドすると全体を表示します。</p>
						</div>
					</div>
					<div class="other_section_inr_table">
						<table class="other_table03 SCROLL">
							<tbody>
								<?php echo custom_nl2br_acf_field(get_sub_field('company09_table', false, false)); ?>
							</tbody>
						</table>
					</div>
					<?php } ?>
					<div class="other_section_inr">
						<div class="area">
							<?php if( get_sub_field('printcutting09_area02') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('printcutting09_area02', false, false)); ?></p><?php } ?>
						</div>
					</div>
				</section>
			<?php elseif(get_row_layout() == 'printcutting10') : ?>
				<section class="other_section">
					<div class="other_section_inr">
						<div class="area">
							<?php if( get_sub_field('printcutting10_head') ) { ?><h4><?php echo custom_nl2br_acf_field(get_sub_field('printcutting10_head', false, false)); ?></h4><?php } ?>
							<?php if( get_sub_field('printcutting10_area01') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('printcutting10_area01', false, false)); ?></p><?php } ?>
							<?php if( get_sub_field('printcutting10_area02') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('printcutting10_area02', false, false)); ?></p><?php } ?>
						</div>
					</div>
				</section>
			<?php elseif(get_row_layout() == 'printcutting11') : ?>
				<section class="other_section">
					<div class="other_section_inr">
						<div class="area">
							<?php if( get_sub_field('printcutting11_head') ) { ?><h3><?php echo custom_nl2br_acf_field(get_sub_field('printcutting11_head', false, false)); ?></h3><?php } ?>
							<?php if( get_sub_field('printcutting11_area') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('printcutting11_area', false, false)); ?></p><?php } ?>
						</div>
					</div>
					<div class="other_section_inr">
						<div class="area">
							<a href="contact"><?php if( get_sub_field('printcutting11_img01') ) { ?><?php $imgid = get_sub_field('printcutting11_img01');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="pc" src="<?php echo $img[0]; ?>" width="1000" height="64" alt="お問い合わせフォームへ"><?php } ?><?php if( get_sub_field('printcutting11_img02') ) { ?><?php $imgid = get_sub_field('printcutting11_img02');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="sp" src="<?php echo $img[0]; ?>" width="400" height="64" alt="お問い合わせフォームへ"><?php } ?></a>
						</div>
					</div>
				</section>
			<?php endif; ?>
		<?php endwhile; ?>
		
<!-- 		モーダルよう -->
		<section class="other_section">
			<div class="other_section_inr" style="margin-bottom: 0;">
				<div class="area">
					<h3>入稿データの作成
					</h3>
					<label for="popup-on"><label for="popup-on"><div class="btn-open"><p>詳しいデータの作り方はこちら</p></div></label>
				</div>
			</div>
		</section>
		
		<div class="pop-box">
			
			<input type="checkbox" id="popup-on">
				<div class="popup">
					<label for="popup-on" class="icon-close">×</label>
					<div class="popup-content">
					<?php while(has_sub_field('printcutting_2')) : ?>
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
						<?php elseif(get_row_layout() == 'printcutting01') : ?>
							<section class="other_section">
								<div class="other_section_inr">
									<div class="area">
										<?php if( get_sub_field('printcutting01_head') ) { ?><h3><?php echo custom_nl2br_acf_field(get_sub_field('printcutting01_head', false, false)); ?></h3><?php } ?>
										<?php if( get_sub_field('printcutting01_area01') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('printcutting01_area01', false, false)); ?></p><?php } ?>
									</div>
									<div class="area_flex">
										<?php if( get_sub_field('printcutting01_img01') ) { ?><?php $imgid = get_sub_field('printcutting01_img01');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="mgb20" src="<?php echo $img[0]; ?>" width="480" height="340" alt="印刷・カッティング"><?php } ?>
										<?php if( get_sub_field('printcutting01_img02') ) { ?><?php $imgid = get_sub_field('printcutting01_img02');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="mgl40" src="<?php echo $img[0]; ?>" width="480" height="340" alt="印刷・カッティング"><?php } ?>
									</div>
								</div>
								<div class="other_section_inr">
									<div class="area">
										<?php if( get_sub_field('printcutting01_area02') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('printcutting01_area02', false, false)); ?></p><?php } ?>
									</div>
								</div>
							</section>
						<?php elseif(get_row_layout() == 'printcutting02') : ?>
							<section class="other_section">
								<div class="other_section_inr">
									<div class="area">
										<?php if( get_sub_field('printcutting02_head01') ) { ?><h3><?php echo custom_nl2br_acf_field(get_sub_field('printcutting02_head01', false, false)); ?></h3><?php } ?>
									</div>
									<div class="area_flex">
										<div class="flow_left">
											<?php if( get_sub_field('printcutting02_head02') ) { ?><h4><?php echo custom_nl2br_acf_field(get_sub_field('printcutting02_head02', false, false)); ?></h4><?php } ?>
											<?php if( get_sub_field('printcutting02_area01') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('printcutting02_area01', false, false)); ?></p><?php } ?><br>
											<?php if( get_sub_field('printcutting02_area02') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('printcutting02_area02', false, false)); ?></p><?php } ?>
										</div>
										<div class="flow_right">
											<?php if( get_sub_field('printcutting02_head03') ) { ?><h4><?php echo custom_nl2br_acf_field(get_sub_field('printcutting02_head03', false, false)); ?></h4><?php } ?>
											<div class="flow_box">
												<div class="flow_box2">
													<?php if( get_sub_field('printcutting02_area03') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('printcutting02_area03', false, false)); ?></p><?php } ?>
												</div>
												<span>&#9660;</span>
												<div class="flow_box2">
													<?php if( get_sub_field('printcutting02_area04') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('printcutting02_area04', false, false)); ?></p><?php } ?>
												</div>
												<span>&#9660;</span>
												<div class="flow_box3">
													<?php if( get_sub_field('printcutting02_area05') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('printcutting02_area05', false, false)); ?></p><?php } ?>
													<?php if( get_sub_field('printcutting02_area06') ) { ?><p class="flow_black"><?php echo custom_nl2br_acf_field(get_sub_field('printcutting02_area06', false, false)); ?></p><?php } ?>
												</div>
												<span>&#9660;</span>
												<div class="flow_box3">
													<?php if( get_sub_field('printcutting02_area07') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('printcutting02_area07', false, false)); ?></p><?php } ?>
													<?php if( get_sub_field('printcutting02_area08') ) { ?><p class="flow_black"><?php echo custom_nl2br_acf_field(get_sub_field('printcutting02_area08', false, false)); ?></p><?php } ?>
												</div>
											</div>
										</div>
									</div>
								</div>
							</section>
						<?php elseif(get_row_layout() == 'printcutting03') : ?>
							<section class="other_section">
								<div class="other_section_inr">
									<div class="area">
										<?php if( get_sub_field('printcutting03_head01') ) { ?><h5><?php echo custom_nl2br_acf_field(get_sub_field('printcutting03_head01', false, false)); ?></h5><?php } ?>
										<?php if( get_sub_field('printcutting03_area01') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('printcutting03_area01', false, false)); ?></p><?php } ?>
										<?php if( get_sub_field('printcutting03_area02') ) { ?><p class="flow_black2"><?php echo custom_nl2br_acf_field(get_sub_field('printcutting03_area02', false, false)); ?></p><?php } ?>
									</div>
									<div class="area_flex">
										<div class="w480">
											<?php if( get_sub_field('printcutting03_img01') ) { ?><?php $imgid = get_sub_field('printcutting03_img01');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="321" height="426" alt="PC画面"><?php } ?>
										</div>
										<?php if( get_sub_field('printcutting03_img02') ) { ?><?php $imgid = get_sub_field('printcutting03_img02');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="mgl40" src="<?php echo $img[0]; ?>" width="480" height="263" alt="PC画面"><?php } ?>
									</div>
								</div>
								<div class="other_section_inr">
									<div class="area_flex">
										<?php if( get_sub_field('printcutting03_area03') ) { ?><p class="w480"><?php echo custom_nl2br_acf_field(get_sub_field('printcutting03_area03', false, false)); ?></p><?php } ?>
										<?php if( get_sub_field('printcutting03_img03') ) { ?><?php $imgid = get_sub_field('printcutting03_img03');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="mgl40" src="<?php echo $img[0]; ?>" width="376" height="286" alt="PC画面"><?php } ?>
									</div>
								</div>
								<div class="other_section_inr">
									<div class="area">
										<?php if( get_sub_field('printcutting03_area04') ) { ?><p class="flow_red"><?php echo custom_nl2br_acf_field(get_sub_field('printcutting03_area04', false, false)); ?></p><?php } ?>
										<?php if( get_sub_field('printcutting03_area05') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('printcutting03_area05', false, false)); ?></p><?php } ?>
									</div>
								</div>
								<div class="other_section_inr">
									<div class="area">
										<?php if( get_sub_field('printcutting03_area06') ) { ?><p class="flow_black2"><?php echo custom_nl2br_acf_field(get_sub_field('printcutting03_area06', false, false)); ?></p><?php } ?>
									</div>
									<div class="area_flex">
										<?php if( get_sub_field('printcutting03_img04') ) { ?><?php $imgid = get_sub_field('printcutting03_img04');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="pc" src="<?php echo $img[0]; ?>" width="480" height="455" alt="印刷画像、画像レイヤー"><?php } ?>
										<?php if( get_sub_field('printcutting03_img05') ) { ?><?php $imgid = get_sub_field('printcutting03_img05');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="sp" src="<?php echo $img[0]; ?>" width="480" height="445" alt="印刷画像、画像レイヤー"><?php } ?>
										<?php if( get_sub_field('printcutting03_img06') ) { ?><?php $imgid = get_sub_field('printcutting03_img06');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="mgl40 pc" src="<?php echo $img[0]; ?>" width="480" height="455" alt="カットライン、カットレイヤー"><?php } ?>
										<?php if( get_sub_field('printcutting03_img07') ) { ?><?php $imgid = get_sub_field('printcutting03_img07');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="mgl40 sp" src="<?php echo $img[0]; ?>" width="480" height="410" alt="カットライン、カットレイヤー"><?php } ?>
									</div>
								</div>
								<div class="other_section_inr">
									<div class="area">
										<?php if( get_sub_field('printcutting03_area07') ) { ?><p class="flow_black2"><?php echo custom_nl2br_acf_field(get_sub_field('printcutting03_area07', false, false)); ?></p><?php } ?>
									</div>
									<div class="area_flex">
										<?php if( get_sub_field('printcutting03_img08') ) { ?><?php $imgid = get_sub_field('printcutting03_img08');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="pc" src="<?php echo $img[0]; ?>" width="480" height="455" alt="印刷画像、画像レイヤー"><?php } ?>
										<?php if( get_sub_field('printcutting03_img09') ) { ?><?php $imgid = get_sub_field('printcutting03_img09');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="sp" src="<?php echo $img[0]; ?>" width="480" height="436" alt="印刷画像、画像レイヤー"><?php } ?>
										<?php if( get_sub_field('printcutting03_img10') ) { ?><?php $imgid = get_sub_field('printcutting03_img10');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="mgl40 pc" src="<?php echo $img[0]; ?>" width="480" height="455" alt="カットライン、カットレイヤー"><?php } ?>
										<?php if( get_sub_field('printcutting03_img11') ) { ?><?php $imgid = get_sub_field('printcutting03_img11');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="mgl40 sp" src="<?php echo $img[0]; ?>" width="480" height="410" alt="カットライン、カットレイヤー"><?php } ?>
									</div>
								</div>
								<div class="other_section_inr">
									<div class="area">
										<?php if( get_sub_field('printcutting03_area08') ) { ?><p class="flow_black2"><?php echo custom_nl2br_acf_field(get_sub_field('printcutting03_area08', false, false)); ?></p><?php } ?>
									</div>
									<div class="area_flex">
										<?php if( get_sub_field('printcutting03_img12') ) { ?><?php $imgid = get_sub_field('printcutting03_img12');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="pc" src="<?php echo $img[0]; ?>" width="480" height="455" alt="印刷画像、画像レイヤー"><?php } ?>
										<?php if( get_sub_field('printcutting03_img13') ) { ?><?php $imgid = get_sub_field('printcutting03_img13');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="sp" src="<?php echo $img[0]; ?>" width="480" height="412" alt="印刷画像、画像レイヤー"><?php } ?>
										<?php if( get_sub_field('printcutting03_img14') ) { ?><?php $imgid = get_sub_field('printcutting03_img14');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="mgl40 pc" src="<?php echo $img[0]; ?>" width="480" height="455" alt="カットライン、カットレイヤー"><?php } ?>
										<?php if( get_sub_field('printcutting03_img15') ) { ?><?php $imgid = get_sub_field('printcutting03_img15');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="mgl40 sp" src="<?php echo $img[0]; ?>" width="480" height="408" alt="カットライン、カットレイヤー"><?php } ?>
									</div>
								</div>
							</section>
						<?php elseif(get_row_layout() == 'printcutting04') : ?>
							<section class="other_section">
								<div class="other_section_inr">
									<div class="area_flex">
										<?php if( get_sub_field('printcutting04_img01') ) { ?><?php $imgid = get_sub_field('printcutting04_img01');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="pc" src="<?php echo $img[0]; ?>" width="480" height="455" alt="印刷画像、画像レイヤー、この白い部分はシートの色になります。蓄光シート：薄いクリーム色／反射シート：薄いグレー"><?php } ?>
										<?php if( get_sub_field('printcutting04_img02') ) { ?><?php $imgid = get_sub_field('printcutting04_img02');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="sp" src="<?php echo $img[0]; ?>" width="480" height="423" alt="印刷画像、画像レイヤー、この白い部分はシートの色になります。蓄光シート：薄いクリーム色／反射シート：薄いグレー"><?php } ?>
										<?php if( get_sub_field('printcutting04_img03') ) { ?><?php $imgid = get_sub_field('printcutting04_img03');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="mgl40 pc" src="<?php echo $img[0]; ?>" width="480" height="455" alt="カットライン、カットレイヤー"><?php } ?>
										<?php if( get_sub_field('printcutting04_img04') ) { ?><?php $imgid = get_sub_field('printcutting04_img04');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="mgl40 sp" src="<?php echo $img[0]; ?>" width="480" height="352" alt="カットライン、カットレイヤー"><?php } ?>
									</div>
								</div>
							</section>
						<?php elseif(get_row_layout() == 'printcutting05') : ?>
							<section class="other_section">
								<div class="other_section_inr">
									<div class="area_flex02">
										<?php if( get_sub_field('printcutting05_img01') ) { ?><?php $imgid = get_sub_field('printcutting05_img01');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="pc" src="<?php echo $img[0]; ?>" width="480" height="375" alt="印刷画像、カットライン"><?php } ?>
										<?php if( get_sub_field('printcutting05_img02') ) { ?><?php $imgid = get_sub_field('printcutting05_img02');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="sp" src="<?php echo $img[0]; ?>" width="412" height="341" alt="印刷画像、カットライン"><?php } ?>
										<?php if( get_sub_field('printcutting05_area01') ) { ?><p class="flow_red_box" style="margin-left: 10px;"><?php echo custom_nl2br_acf_field(get_sub_field('printcutting05_area01', false, false)); ?></p><?php } ?>
									</div>
								</div>
								<div class="other_section_inr">
									<div class="area">
										<?php if( get_sub_field('printcutting05_area02') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('printcutting05_area02', false, false)); ?></p><?php } ?>
									</div>
								</div>
							</section>
						<?php elseif(get_row_layout() == 'printcutting06') : ?>
							<section class="other_section">
								<div class="other_section_inr">
									<div class="area">
										<?php if( get_sub_field('printcutting06_head') ) { ?><h4><?php echo custom_nl2br_acf_field(get_sub_field('printcutting06_head', false, false)); ?></h4><?php } ?>
										<?php if( get_sub_field('printcutting06_area') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('printcutting06_area', false, false)); ?></p><?php } ?>
									</div>
								</div>
							</section>
						<?php elseif(get_row_layout() == 'printcutting07') : ?>
							<section class="other_section">
								<div class="other_section_inr">
									<div class="area">
										<?php if( get_sub_field('printcutting07_head01') ) { ?><h5><?php echo custom_nl2br_acf_field(get_sub_field('printcutting07_head01', false, false)); ?></h5><?php } ?>
										<?php if( get_sub_field('printcutting07_area01') ) { ?><p class="pc"><?php echo custom_nl2br_acf_field(get_sub_field('printcutting07_area01', false, false)); ?></p><?php } ?>
										<?php if( get_sub_field('printcutting07_area02') ) { ?><p class="sp"><?php echo custom_nl2br_acf_field(get_sub_field('printcutting07_area02', false, false)); ?></p><?php } ?>
									</div>
								</div>
							</section>
						<?php elseif(get_row_layout() == 'printcutting08') : ?>
							<section class="other_section">
								<div class="other_section_inr">
									<div class="area">
										<?php if( get_sub_field('printcutting08_head') ) { ?><h5><?php echo custom_nl2br_acf_field(get_sub_field('printcutting08_head', false, false)); ?></h5><?php } ?>
										<?php if( get_sub_field('printcutting08_area') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('printcutting08_area', false, false)); ?></p><?php } ?>
									</div>
								</div>
							</section>
						<?php elseif(get_row_layout() == 'printcutting09') : ?>
							<section class="other_section">
								<div class="other_section_inr">
									<div class="area">
										<?php if( get_sub_field('printcutting09_head') ) { ?><h4><?php echo custom_nl2br_acf_field(get_sub_field('printcutting09_head', false, false)); ?></h4><?php } ?>
										<?php if( get_sub_field('printcutting09_area01') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('printcutting09_area01', false, false)); ?></p><?php } ?>
									</div>
								</div>
								<?php if( get_sub_field('company09_table') ) { ?>
								<div>
									<div class="touch-caption">
										<p class="fa fa-hand-o-down fa-lg">スライドすると全体を表示します。</p>
									</div>
								</div>
								<div class="other_section_inr_table">
									<table class="other_table03 SCROLL">
										<tbody>
											<?php echo custom_nl2br_acf_field(get_sub_field('company09_table', false, false)); ?>
										</tbody>
									</table>
								</div>
								<?php } ?>
								<div class="other_section_inr">
									<div class="area">
										<?php if( get_sub_field('printcutting09_area02') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('printcutting09_area02', false, false)); ?></p><?php } ?>
									</div>
								</div>
							</section>
						<?php elseif(get_row_layout() == 'printcutting10') : ?>
							<section class="other_section">
								<div class="other_section_inr">
									<div class="area">
										<?php if( get_sub_field('printcutting10_head') ) { ?><h4><?php echo custom_nl2br_acf_field(get_sub_field('printcutting10_head', false, false)); ?></h4><?php } ?>
										<?php if( get_sub_field('printcutting10_area01') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('printcutting10_area01', false, false)); ?></p><?php } ?>
										<?php if( get_sub_field('printcutting10_area02') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('printcutting10_area02', false, false)); ?></p><?php } ?>
									</div>
								</div>
							</section>
						<?php elseif(get_row_layout() == 'printcutting11') : ?>
							<section class="other_section">
								<div class="other_section_inr">
									<div class="area">
										<?php if( get_sub_field('printcutting11_head') ) { ?><h3><?php echo custom_nl2br_acf_field(get_sub_field('printcutting11_head', false, false)); ?></h3><?php } ?>
										<?php if( get_sub_field('printcutting11_area') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('printcutting11_area', false, false)); ?></p><?php } ?>
									</div>
								</div>
								<div class="other_section_inr">
									<div class="area">
										<a href="contact"><?php if( get_sub_field('printcutting11_img01') ) { ?><?php $imgid = get_sub_field('printcutting11_img01');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="pc" src="<?php echo $img[0]; ?>" width="1000" height="64" alt="お問い合わせフォームへ"><?php } ?><?php if( get_sub_field('printcutting11_img02') ) { ?><?php $imgid = get_sub_field('printcutting11_img02');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="sp" src="<?php echo $img[0]; ?>" width="400" height="64" alt="お問い合わせフォームへ"><?php } ?></a>
									</div>
								</div>
							</section>
						<?php endif; ?>
					<?php endwhile; ?>
				</div>
				<label for="popup-on"><div class="btn-close">閉じる</div></label>
			</div>
		</div>
		
<!-- 		モーダルおわり -->
		
		
		<?php while(has_sub_field('printcutting_3')) : ?>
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
			<?php elseif(get_row_layout() == 'printcutting01') : ?>
				<section class="other_section">
					<div class="other_section_inr">
						<div class="area">
							<?php if( get_sub_field('printcutting01_head') ) { ?><h3><?php echo custom_nl2br_acf_field(get_sub_field('printcutting01_head', false, false)); ?></h3><?php } ?>
							<?php if( get_sub_field('printcutting01_area01') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('printcutting01_area01', false, false)); ?></p><?php } ?>
						</div>
						<div class="area_flex">
							<?php if( get_sub_field('printcutting01_img01') ) { ?><?php $imgid = get_sub_field('printcutting01_img01');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="mgb20" src="<?php echo $img[0]; ?>" width="480" height="340" alt="印刷・カッティング"><?php } ?>
							<?php if( get_sub_field('printcutting01_img02') ) { ?><?php $imgid = get_sub_field('printcutting01_img02');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="mgl40" src="<?php echo $img[0]; ?>" width="480" height="340" alt="印刷・カッティング"><?php } ?>
						</div>
					</div>
					<div class="other_section_inr">
						<div class="area">
							<?php if( get_sub_field('printcutting01_area02') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('printcutting01_area02', false, false)); ?></p><?php } ?>
						</div>
					</div>
				</section>
			<?php elseif(get_row_layout() == 'printcutting02') : ?>
				<section class="other_section">
					<div class="other_section_inr">
						<div class="area">
							<?php if( get_sub_field('printcutting02_head01') ) { ?><h3><?php echo custom_nl2br_acf_field(get_sub_field('printcutting02_head01', false, false)); ?></h3><?php } ?>
						</div>
						<div class="area_flex">
							<div class="flow_left">
								<?php if( get_sub_field('printcutting02_head02') ) { ?><h4><?php echo custom_nl2br_acf_field(get_sub_field('printcutting02_head02', false, false)); ?></h4><?php } ?>
								<?php if( get_sub_field('printcutting02_area01') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('printcutting02_area01', false, false)); ?></p><?php } ?><br>
								<?php if( get_sub_field('printcutting02_area02') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('printcutting02_area02', false, false)); ?></p><?php } ?>
							</div>
							<div class="flow_right">
								<?php if( get_sub_field('printcutting02_head03') ) { ?><h4><?php echo custom_nl2br_acf_field(get_sub_field('printcutting02_head03', false, false)); ?></h4><?php } ?>
								<div class="flow_box">
									<div class="flow_box2">
										<?php if( get_sub_field('printcutting02_area03') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('printcutting02_area03', false, false)); ?></p><?php } ?>
									</div>
									<span>&#9660;</span>
									<div class="flow_box2">
										<?php if( get_sub_field('printcutting02_area04') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('printcutting02_area04', false, false)); ?></p><?php } ?>
									</div>
									<span>&#9660;</span>
									<div class="flow_box3">
										<?php if( get_sub_field('printcutting02_area05') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('printcutting02_area05', false, false)); ?></p><?php } ?>
										<?php if( get_sub_field('printcutting02_area06') ) { ?><p class="flow_black"><?php echo custom_nl2br_acf_field(get_sub_field('printcutting02_area06', false, false)); ?></p><?php } ?>
									</div>
									<span>&#9660;</span>
									<div class="flow_box3">
										<?php if( get_sub_field('printcutting02_area07') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('printcutting02_area07', false, false)); ?></p><?php } ?>
										<?php if( get_sub_field('printcutting02_area08') ) { ?><p class="flow_black"><?php echo custom_nl2br_acf_field(get_sub_field('printcutting02_area08', false, false)); ?></p><?php } ?>
									</div>
								</div>
							</div>
						</div>
					</div>
				</section>
			<?php elseif(get_row_layout() == 'printcutting03') : ?>
				<section class="other_section">
					<div class="other_section_inr">
						<div class="area">
							<?php if( get_sub_field('printcutting03_head01') ) { ?><h5><?php echo custom_nl2br_acf_field(get_sub_field('printcutting03_head01', false, false)); ?></h5><?php } ?>
							<?php if( get_sub_field('printcutting03_area01') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('printcutting03_area01', false, false)); ?></p><?php } ?>
							<?php if( get_sub_field('printcutting03_area02') ) { ?><p class="flow_black2"><?php echo custom_nl2br_acf_field(get_sub_field('printcutting03_area02', false, false)); ?></p><?php } ?>
						</div>
						<div class="area_flex">
							<div class="w480">
								<?php if( get_sub_field('printcutting03_img01') ) { ?><?php $imgid = get_sub_field('printcutting03_img01');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="321" height="426" alt="PC画面"><?php } ?>
							</div>
							<?php if( get_sub_field('printcutting03_img02') ) { ?><?php $imgid = get_sub_field('printcutting03_img02');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="mgl40" src="<?php echo $img[0]; ?>" width="480" height="263" alt="PC画面"><?php } ?>
						</div>
					</div>
					<div class="other_section_inr">
						<div class="area_flex">
							<?php if( get_sub_field('printcutting03_area03') ) { ?><p class="w480"><?php echo custom_nl2br_acf_field(get_sub_field('printcutting03_area03', false, false)); ?></p><?php } ?>
							<?php if( get_sub_field('printcutting03_img03') ) { ?><?php $imgid = get_sub_field('printcutting03_img03');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="mgl40" src="<?php echo $img[0]; ?>" width="376" height="286" alt="PC画面"><?php } ?>
						</div>
					</div>
					<div class="other_section_inr">
						<div class="area">
							<?php if( get_sub_field('printcutting03_area04') ) { ?><p class="flow_red"><?php echo custom_nl2br_acf_field(get_sub_field('printcutting03_area04', false, false)); ?></p><?php } ?>
							<?php if( get_sub_field('printcutting03_area05') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('printcutting03_area05', false, false)); ?></p><?php } ?>
						</div>
					</div>
					<div class="other_section_inr">
						<div class="area">
							<?php if( get_sub_field('printcutting03_area06') ) { ?><p class="flow_black2"><?php echo custom_nl2br_acf_field(get_sub_field('printcutting03_area06', false, false)); ?></p><?php } ?>
						</div>
						<div class="area_flex">
							<?php if( get_sub_field('printcutting03_img04') ) { ?><?php $imgid = get_sub_field('printcutting03_img04');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="pc" src="<?php echo $img[0]; ?>" width="480" height="455" alt="印刷画像、画像レイヤー"><?php } ?>
							<?php if( get_sub_field('printcutting03_img05') ) { ?><?php $imgid = get_sub_field('printcutting03_img05');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="sp" src="<?php echo $img[0]; ?>" width="480" height="445" alt="印刷画像、画像レイヤー"><?php } ?>
							<?php if( get_sub_field('printcutting03_img06') ) { ?><?php $imgid = get_sub_field('printcutting03_img06');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="mgl40 pc" src="<?php echo $img[0]; ?>" width="480" height="455" alt="カットライン、カットレイヤー"><?php } ?>
							<?php if( get_sub_field('printcutting03_img07') ) { ?><?php $imgid = get_sub_field('printcutting03_img07');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="mgl40 sp" src="<?php echo $img[0]; ?>" width="480" height="410" alt="カットライン、カットレイヤー"><?php } ?>
						</div>
					</div>
					<div class="other_section_inr">
						<div class="area">
							<?php if( get_sub_field('printcutting03_area07') ) { ?><p class="flow_black2"><?php echo custom_nl2br_acf_field(get_sub_field('printcutting03_area07', false, false)); ?></p><?php } ?>
						</div>
						<div class="area_flex">
							<?php if( get_sub_field('printcutting03_img08') ) { ?><?php $imgid = get_sub_field('printcutting03_img08');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="pc" src="<?php echo $img[0]; ?>" width="480" height="455" alt="印刷画像、画像レイヤー"><?php } ?>
							<?php if( get_sub_field('printcutting03_img09') ) { ?><?php $imgid = get_sub_field('printcutting03_img09');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="sp" src="<?php echo $img[0]; ?>" width="480" height="436" alt="印刷画像、画像レイヤー"><?php } ?>
							<?php if( get_sub_field('printcutting03_img10') ) { ?><?php $imgid = get_sub_field('printcutting03_img10');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="mgl40 pc" src="<?php echo $img[0]; ?>" width="480" height="455" alt="カットライン、カットレイヤー"><?php } ?>
							<?php if( get_sub_field('printcutting03_img11') ) { ?><?php $imgid = get_sub_field('printcutting03_img11');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="mgl40 sp" src="<?php echo $img[0]; ?>" width="480" height="410" alt="カットライン、カットレイヤー"><?php } ?>
						</div>
					</div>
					<div class="other_section_inr">
						<div class="area">
							<?php if( get_sub_field('printcutting03_area08') ) { ?><p class="flow_black2"><?php echo custom_nl2br_acf_field(get_sub_field('printcutting03_area08', false, false)); ?></p><?php } ?>
						</div>
						<div class="area_flex">
							<?php if( get_sub_field('printcutting03_img12') ) { ?><?php $imgid = get_sub_field('printcutting03_img12');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="pc" src="<?php echo $img[0]; ?>" width="480" height="455" alt="印刷画像、画像レイヤー"><?php } ?>
							<?php if( get_sub_field('printcutting03_img13') ) { ?><?php $imgid = get_sub_field('printcutting03_img13');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="sp" src="<?php echo $img[0]; ?>" width="480" height="412" alt="印刷画像、画像レイヤー"><?php } ?>
							<?php if( get_sub_field('printcutting03_img14') ) { ?><?php $imgid = get_sub_field('printcutting03_img14');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="mgl40 pc" src="<?php echo $img[0]; ?>" width="480" height="455" alt="カットライン、カットレイヤー"><?php } ?>
							<?php if( get_sub_field('printcutting03_img15') ) { ?><?php $imgid = get_sub_field('printcutting03_img15');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="mgl40 sp" src="<?php echo $img[0]; ?>" width="480" height="408" alt="カットライン、カットレイヤー"><?php } ?>
						</div>
					</div>
				</section>
			<?php elseif(get_row_layout() == 'printcutting04') : ?>
				<section class="other_section">
					<div class="other_section_inr">
						<div class="area_flex">
							<?php if( get_sub_field('printcutting04_img01') ) { ?><?php $imgid = get_sub_field('printcutting04_img01');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="pc" src="<?php echo $img[0]; ?>" width="480" height="455" alt="印刷画像、画像レイヤー、この白い部分はシートの色になります。蓄光シート：薄いクリーム色／反射シート：薄いグレー"><?php } ?>
							<?php if( get_sub_field('printcutting04_img02') ) { ?><?php $imgid = get_sub_field('printcutting04_img02');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="sp" src="<?php echo $img[0]; ?>" width="480" height="423" alt="印刷画像、画像レイヤー、この白い部分はシートの色になります。蓄光シート：薄いクリーム色／反射シート：薄いグレー"><?php } ?>
							<?php if( get_sub_field('printcutting04_img03') ) { ?><?php $imgid = get_sub_field('printcutting04_img03');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="mgl40 pc" src="<?php echo $img[0]; ?>" width="480" height="455" alt="カットライン、カットレイヤー"><?php } ?>
							<?php if( get_sub_field('printcutting04_img04') ) { ?><?php $imgid = get_sub_field('printcutting04_img04');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="mgl40 sp" src="<?php echo $img[0]; ?>" width="480" height="352" alt="カットライン、カットレイヤー"><?php } ?>
						</div>
					</div>
				</section>
			<?php elseif(get_row_layout() == 'printcutting05') : ?>
				<section class="other_section">
					<div class="other_section_inr">
						<div class="area_flex02">
							<?php if( get_sub_field('printcutting05_img01') ) { ?><?php $imgid = get_sub_field('printcutting05_img01');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="pc" src="<?php echo $img[0]; ?>" width="480" height="375" alt="印刷画像、カットライン"><?php } ?>
							<?php if( get_sub_field('printcutting05_img02') ) { ?><?php $imgid = get_sub_field('printcutting05_img02');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="sp" src="<?php echo $img[0]; ?>" width="412" height="341" alt="印刷画像、カットライン"><?php } ?>
							<?php if( get_sub_field('printcutting05_area01') ) { ?><p class="flow_red_box" style="margin-left: 10px;"><?php echo custom_nl2br_acf_field(get_sub_field('printcutting05_area01', false, false)); ?></p><?php } ?>
						</div>
					</div>
					<div class="other_section_inr">
						<div class="area">
							<?php if( get_sub_field('printcutting05_area02') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('printcutting05_area02', false, false)); ?></p><?php } ?>
						</div>
					</div>
				</section>
			<?php elseif(get_row_layout() == 'printcutting06') : ?>
				<section class="other_section">
					<div class="other_section_inr">
						<div class="area">
							<?php if( get_sub_field('printcutting06_head') ) { ?><h4><?php echo custom_nl2br_acf_field(get_sub_field('printcutting06_head', false, false)); ?></h4><?php } ?>
							<?php if( get_sub_field('printcutting06_area') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('printcutting06_area', false, false)); ?></p><?php } ?>
						</div>
					</div>
				</section>
			<?php elseif(get_row_layout() == 'printcutting07') : ?>
				<section class="other_section">
					<div class="other_section_inr">
						<div class="area">
							<?php if( get_sub_field('printcutting07_head01') ) { ?><h5><?php echo custom_nl2br_acf_field(get_sub_field('printcutting07_head01', false, false)); ?></h5><?php } ?>
							<?php if( get_sub_field('printcutting07_area01') ) { ?><p class="pc"><?php echo custom_nl2br_acf_field(get_sub_field('printcutting07_area01', false, false)); ?></p><?php } ?>
							<?php if( get_sub_field('printcutting07_area02') ) { ?><p class="sp"><?php echo custom_nl2br_acf_field(get_sub_field('printcutting07_area02', false, false)); ?></p><?php } ?>
						</div>
					</div>
				</section>
			<?php elseif(get_row_layout() == 'printcutting08') : ?>
				<section class="other_section">
					<div class="other_section_inr">
						<div class="area">
							<?php if( get_sub_field('printcutting08_head') ) { ?><h5><?php echo custom_nl2br_acf_field(get_sub_field('printcutting08_head', false, false)); ?></h5><?php } ?>
							<?php if( get_sub_field('printcutting08_area') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('printcutting08_area', false, false)); ?></p><?php } ?>
						</div>
					</div>
				</section>
			<?php elseif(get_row_layout() == 'printcutting09') : ?>
				<section class="other_section">
					<div class="other_section_inr">
						<div class="area">
							<?php if( get_sub_field('printcutting09_head') ) { ?><h4><?php echo custom_nl2br_acf_field(get_sub_field('printcutting09_head', false, false)); ?></h4><?php } ?>
							<?php if( get_sub_field('printcutting09_area01') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('printcutting09_area01', false, false)); ?></p><?php } ?>
						</div>
					</div>
					<?php if( get_sub_field('company09_table') ) { ?>
					<div>
						<div class="touch-caption">
							<p class="fa fa-hand-o-down fa-lg">スライドすると全体を表示します。</p>
						</div>
					</div>
					<div class="other_section_inr_table">
						<table class="other_table03 SCROLL">
							<tbody>
								<?php echo custom_nl2br_acf_field(get_sub_field('company09_table', false, false)); ?>
							</tbody>
						</table>
					</div>
					<?php } ?>
					<div class="other_section_inr">
						<div class="area">
							<?php if( get_sub_field('printcutting09_area02') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('printcutting09_area02', false, false)); ?></p><?php } ?>
						</div>
					</div>
				</section>
			<?php elseif(get_row_layout() == 'printcutting10') : ?>
				<section class="other_section">
					<div class="other_section_inr">
						<div class="area">
							<?php if( get_sub_field('printcutting10_head') ) { ?><h4><?php echo custom_nl2br_acf_field(get_sub_field('printcutting10_head', false, false)); ?></h4><?php } ?>
							<?php if( get_sub_field('printcutting10_area01') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('printcutting10_area01', false, false)); ?></p><?php } ?>
							<?php if( get_sub_field('printcutting10_area02') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('printcutting10_area02', false, false)); ?></p><?php } ?>
						</div>
					</div>
				</section>
			<?php elseif(get_row_layout() == 'printcutting11') : ?>
				<section class="other_section">
					<div class="other_section_inr">
						<div class="area">
							<?php if( get_sub_field('printcutting11_head') ) { ?><h3><?php echo custom_nl2br_acf_field(get_sub_field('printcutting11_head', false, false)); ?></h3><?php } ?>
							<?php if( get_sub_field('printcutting11_area') ) { ?><p><?php echo custom_nl2br_acf_field(get_sub_field('printcutting11_area', false, false)); ?></p><?php } ?>
						</div>
					</div>
					<div class="other_section_inr">
						<div class="area">
							<a href="contact"><?php if( get_sub_field('printcutting11_img01') ) { ?><?php $imgid = get_sub_field('printcutting11_img01');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="pc" src="<?php echo $img[0]; ?>" width="1000" height="64" alt="お問い合わせフォームへ"><?php } ?><?php if( get_sub_field('printcutting11_img02') ) { ?><?php $imgid = get_sub_field('printcutting11_img02');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img class="sp" src="<?php echo $img[0]; ?>" width="400" height="64" alt="お問い合わせフォームへ"><?php } ?></a>
						</div>
					</div>
				</section>
			<?php endif; ?>
		<?php endwhile; ?>
		<section class="other_section">
			<div class="other_section_inr">
				<div class="area">
<!--
					<h3>データ入稿</h3>
					<p>下記フォームよりデータの入稿をお願いいたします。</p>
-->
					<?php add_filter('wpcf7_autop_or_not', '__return_false');echo do_shortcode( '[contact-form-7 id="10483" title="プリントカッティング用" html_class="h-adr"]' ); ?>
					
				</div>
			</div>
		</section>
		
	</div>
</div>
<?php get_footer(); ?>