<?php get_header(); ?>

<div id="content_detail">
	<div class="page-title fixed">
		<p>HIKALUS -cycle shine-</p>
		<a href="/cycleshinecontact">ご注文・お問合せはこちら</a>
	</div>
	<?php while (has_sub_field('cycleshine')) : ?>
		<?php if (get_row_layout() == '08_midasi_setumei_img') : ?>
			<section class="detail_section">
				<div class="detail_section_inr02">
					<div class="detail_section_inr02">
						<?php if (get_sub_field('08_img')) { ?><?php $imgid = get_sub_field('08_img');
																$img = wp_get_attachment_image_src($imgid, 'full'); ?><img src="<?php echo $img[0]; ?>" width="1211" height="680" alt="HIKALUS -cycle shine-"><?php } ?>
					</div>
					<?php if (get_sub_field('08_bunsyo')) { ?><p><?php the_sub_field('08_bunsyo'); ?></p><?php } ?>
				</div>
			</section>
		<?php elseif (get_row_layout() == 'art_head_area') : ?>
			<section class="detail_section">
				<div class="detail_section_inr02">
					<?php if (get_sub_field('art_head_area_head')) { ?><h3><?php the_sub_field('art_head_area_head'); ?></h3><?php } ?>
					<?php if (get_sub_field('art_head_area_area')) { ?><p><?php the_sub_field('art_head_area_area'); ?></p><?php } ?>
				</div>





			</section>
		<?php elseif (get_row_layout() == 'head_area') : ?>
			<section class="detail_section">
				<div class="detail_section_inr02">
					<?php if (get_sub_field('head_area_head')) { ?><h3><?php the_sub_field('head_area_head'); ?></h3><?php } ?>
					<?php if (get_sub_field('head_area_area')) { ?><p><?php the_sub_field('head_area_area'); ?></p><?php } ?>
				</div>

			</section>
		<?php elseif (get_row_layout() == 'art_head_area2') : ?>
			<section class="detail_section">
				<div class="detail_section_inr02">
					<?php if (get_sub_field('art_head_area_head')) { ?><h3><?php the_sub_field('art_head_area_head'); ?></h3><?php } ?>
					<?php if (get_sub_field('art_head_area_area')) { ?><p><?php the_sub_field('art_head_area_area'); ?></p><?php } ?>


				</div>

			</section>


		<?php elseif (get_row_layout() == 'head_movie') : ?>
			<section class="detail_section">
				<div class="detail_section_inr02 ">

					<?php if (get_sub_field('head_movie_head')) { ?><h3><?php the_sub_field('head_movie_head'); ?></h3><?php } ?>
					<div class="frame-response">
						<?php if (get_sub_field('head_movie_movie')) { ?>
							<?php echo $embed_code = wp_oembed_get(the_sub_field('head_movie_movie')); ?>
						<?php } ?>
					</div>
				</div>
				<div class="detail_section_inr02 ">

					<?php if (get_sub_field('head_movie_text')) { ?><p><?php the_sub_field('head_movie_text'); ?></p><?php } ?>
				</div>
				<div class="detail_section_inr02 ">
					<div class="comment-wrap">
						<div class="comment-img">
							<div class="comment-img-content">
								<?php if (get_sub_field('head_movie_img')) { ?><?php $imgid = get_sub_field('head_movie_img');
																				$img = wp_get_attachment_image_src($imgid, 'full'); ?><img src="<?php echo $img[0]; ?>" width="1211" height="680" alt=""><?php } ?>
							</div>
						</div>
						<div class="comment-text">
							<div class="comment-text-content">

								<?php if (get_sub_field('head_movie_text2')) { ?><p><?php the_sub_field('head_movie_text2'); ?></p><?php } ?>
							</div>
						</div>
					</div>
				</div>
				<div class="detail_section_inr02 ">
					<div class="comment-wrap wrap-reverse">
						<div class="comment-img">
							<div class="comment-img-content">
								<?php if (get_sub_field('head_movie_img2')) { ?><?php $imgid = get_sub_field('head_movie_img2');
																				$img = wp_get_attachment_image_src($imgid, 'full'); ?><img src="<?php echo $img[0]; ?>" width="1211" height="680" alt=""><?php } ?>

							</div>
						</div>
						<div class="comment-text">
							<div class="comment-text-content">
								<?php if (get_sub_field('head_movie_text3')) { ?><p><?php the_sub_field('head_movie_text3'); ?></p><?php } ?>

							</div>
						</div>
					</div>
				</div>
				<div class="detail_section_inr02 ">
					<div class="comment-wrap three-pic">
						<div class="comment-img">
							<div class="comment-img-content">
								<?php if (get_sub_field('head_movie_img3')) { ?><?php $imgid = get_sub_field('head_movie_img3');
																				$img = wp_get_attachment_image_src($imgid, 'full'); ?><img src="<?php echo $img[0]; ?>" width="1211" height="680" alt=""><?php } ?>
							</div>
						</div>
						<div class="comment-img">
							<div class="comment-img-content">
								<div class="detail_section_inr02 ">

									<?php if (get_sub_field('head_movie_img4')) { ?><?php $imgid = get_sub_field('head_movie_img4');
																					$img = wp_get_attachment_image_src($imgid, 'full'); ?><img src="<?php echo $img[0]; ?>" width="1211" height="680" alt=""><?php } ?>
								</div>
								<?php if (get_sub_field('head_movie_img5')) { ?><?php $imgid = get_sub_field('head_movie_img5');
																				$img = wp_get_attachment_image_src($imgid, 'full'); ?><img src="<?php echo $img[0]; ?>" width="1211" height="680" alt=""><?php } ?>
							</div>
						</div>
					</div>



				</div>
				<div class="detail_section_inr02 comment-bottom">


					<?php if (get_sub_field('head_movie_img6')) { ?><?php $imgid = get_sub_field('head_movie_img6');
																	$img = wp_get_attachment_image_src($imgid, 'full'); ?><img src="<?php echo $img[0]; ?>" width="1211" height="680" alt=""><?php } ?>


				</div>

			</section>

		<?php elseif (get_row_layout() == '09_midasi_setumei_img') : ?>
			<section class="detail_section">
				<div class="detail_section_inr02">
					<?php if (get_sub_field('09_midashi')) { ?><h3><?php the_sub_field('09_midashi'); ?></h3><?php } ?>
					<?php if (get_sub_field('09_img')) { ?><?php $imgid = get_sub_field('09_img');
															$img = wp_get_attachment_image_src($imgid, 'full'); ?><img src="<?php echo $img[0]; ?>" width="1211" height="680" alt=""><?php } ?>
				<?php if (get_sub_field('09_bunsyo')) { ?><p><?php the_sub_field('09_bunsyo'); ?></p><?php } ?>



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
							<?php if( get_sub_field('head_area_cap10_img10_area10_cap1') ) { ?><p class="cap_t inr_pc">&nbsp;</p><?php } ?>
							<?php if( get_sub_field('head_area_cap10_img10_area10_area1') ) { ?><p><?php the_sub_field('head_area_cap10_img10_area10_area1'); ?></p><?php } ?>
						</div>
					</div>
					<div class="detail_section_inr">
						<div class="detail_section_left02">
							<?php if( get_sub_field('head_area_cap10_img10_area10_cap2') ) { ?><p class="cap_t"><?php the_sub_field('head_area_cap10_img10_area10_cap2'); ?></p><?php } ?>
							<?php if( get_sub_field('head_area_cap10_img10_area10_img2') ) { ?><?php $imgid = get_sub_field('head_area_cap10_img10_area10_img2');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="360" height="255" alt="<?php if( get_sub_field('head_area_cap10_img10_area10_cap2') ) { the_sub_field('head_area_cap10_img10_area10_cap2');} ?>"><?php } ?>
						</div>
						<div class="detail_section_right02">
							<?php if( get_sub_field('head_area_cap10_img10_area10_cap2') ) { ?><p class="cap_t inr_pc">&nbsp;</p><?php } ?>
							<?php if( get_sub_field('head_area_cap10_img10_area10_area2') ) { ?><p><?php the_sub_field('head_area_cap10_img10_area10_area2'); ?></p><?php } ?>
						</div>
					</div>
					<div class="detail_section_inr">
						<div class="detail_section_left02">
							<?php if( get_sub_field('head_area_cap10_img10_area10_cap3') ) { ?><p class="cap_t"><?php the_sub_field('head_area_cap10_img10_area10_cap3'); ?></p><?php } ?>
							<?php if( get_sub_field('head_area_cap10_img10_area10_img3') ) { ?><?php $imgid = get_sub_field('head_area_cap10_img10_area10_img3');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="360" height="255" alt="<?php if( get_sub_field('head_area_cap10_img10_area10_cap3') ) { the_sub_field('head_area_cap10_img10_area10_cap3');} ?>"><?php } ?>
						</div>
						<div class="detail_section_right02">
							<?php if( get_sub_field('head_area_cap10_img10_area10_cap3') ) { ?><p class="cap_t inr_pc">&nbsp;</p><?php } ?>
							<?php if( get_sub_field('head_area_cap10_img10_area10_area3') ) { ?><p><?php the_sub_field('head_area_cap10_img10_area10_area3'); ?></p><?php } ?>
						</div>
					</div>
					<div class="detail_section_inr">
						<div class="detail_section_left02">
							<?php if( get_sub_field('head_area_cap10_img10_area10_cap4') ) { ?><p class="cap_t"><?php the_sub_field('head_area_cap10_img10_area10_cap4'); ?></p><?php } ?>
							<?php if( get_sub_field('head_area_cap10_img10_area10_img4') ) { ?><?php $imgid = get_sub_field('head_area_cap10_img10_area10_img4');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="360" height="255" alt="<?php if( get_sub_field('head_area_cap10_img10_area10_cap4') ) { the_sub_field('head_area_cap10_img10_area10_cap4');} ?>"><?php } ?>
						</div>
						<div class="detail_section_right02">
							<?php if( get_sub_field('head_area_cap10_img10_area10_cap4') ) { ?><p class="cap_t inr_pc">&nbsp;</p><?php } ?>
							<?php if( get_sub_field('head_area_cap10_img10_area10_area4') ) { ?><p><?php the_sub_field('head_area_cap10_img10_area10_area4'); ?></p><?php } ?>
						</div>
					</div>
					<div class="detail_section_inr">
						<div class="detail_section_left02">
							<?php if( get_sub_field('head_area_cap10_img10_area10_cap5') ) { ?><p class="cap_t"><?php the_sub_field('head_area_cap10_img10_area10_cap5'); ?></p><?php } ?>
							<?php if( get_sub_field('head_area_cap10_img10_area10_img5') ) { ?><?php $imgid = get_sub_field('head_area_cap10_img10_area10_img5');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="360" height="255" alt="<?php if( get_sub_field('head_area_cap10_img10_area10_cap5') ) { the_sub_field('head_area_cap10_img10_area10_cap5');} ?>"><?php } ?>
						</div>
						<div class="detail_section_right02">
							<?php if( get_sub_field('head_area_cap10_img10_area10_cap5') ) { ?><p class="cap_t inr_pc">&nbsp;</p><?php } ?>
							<?php if( get_sub_field('head_area_cap10_img10_area10_area5') ) { ?><p><?php the_sub_field('head_area_cap10_img10_area10_area5'); ?></p><?php } ?>
						</div>
					</div>
					<div class="detail_section_inr">
						<div class="detail_section_left02">
							<?php if( get_sub_field('head_area_cap10_img10_area10_cap6') ) { ?><p class="cap_t"><?php the_sub_field('head_area_cap10_img10_area10_cap6'); ?></p><?php } ?>
							<?php if( get_sub_field('head_area_cap10_img10_area10_img6') ) { ?><?php $imgid = get_sub_field('head_area_cap10_img10_area10_img6');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="360" height="255" alt="<?php if( get_sub_field('head_area_cap10_img10_area10_cap6') ) { the_sub_field('head_area_cap10_img10_area10_cap6');} ?>"><?php } ?>
						</div>
						<div class="detail_section_right02">
							<?php if( get_sub_field('head_area_cap10_img10_area10_cap6') ) { ?><p class="cap_t inr_pc">&nbsp;</p><?php } ?>
							<?php if( get_sub_field('head_area_cap10_img10_area10_area6') ) { ?><p><?php the_sub_field('head_area_cap10_img10_area10_area6'); ?></p><?php } ?>
						</div>
					</div>
					<div class="detail_section_inr">
						<div class="detail_section_left02">
							<?php if( get_sub_field('head_area_cap10_img10_area10_cap7') ) { ?><p class="cap_t"><?php the_sub_field('head_area_cap10_img10_area10_cap7'); ?></p><?php } ?>
							<?php if( get_sub_field('head_area_cap10_img10_area10_img7') ) { ?><?php $imgid = get_sub_field('head_area_cap10_img10_area10_img7');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="360" height="255" alt="<?php if( get_sub_field('head_area_cap10_img10_area10_cap7') ) { the_sub_field('head_area_cap10_img10_area10_cap7');} ?>"><?php } ?>
						</div>
						<div class="detail_section_right02">
							<?php if( get_sub_field('head_area_cap10_img10_area10_cap7') ) { ?><p class="cap_t inr_pc">&nbsp;</p><?php } ?>
							<?php if( get_sub_field('head_area_cap10_img10_area10_area7') ) { ?><p><?php the_sub_field('head_area_cap10_img10_area10_area7'); ?></p><?php } ?>
						</div>
					</div>
					<div class="detail_section_inr">
						<div class="detail_section_left02">
							<?php if( get_sub_field('head_area_cap10_img10_area10_cap8') ) { ?><p class="cap_t"><?php the_sub_field('head_area_cap10_img10_area10_cap8'); ?></p><?php } ?>
							<?php if( get_sub_field('head_area_cap10_img10_area10_img8') ) { ?><?php $imgid = get_sub_field('head_area_cap10_img10_area10_img8');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="360" height="255" alt="<?php if( get_sub_field('head_area_cap10_img10_area10_cap8') ) { the_sub_field('head_area_cap10_img10_area10_cap8');} ?>"><?php } ?>
						</div>
						<div class="detail_section_right02">
							<?php if( get_sub_field('head_area_cap10_img10_area10_cap8') ) { ?><p class="cap_t inr_pc">&nbsp;</p><?php } ?>
							<?php if( get_sub_field('head_area_cap10_img10_area10_area8') ) { ?><p><?php the_sub_field('head_area_cap10_img10_area10_area8'); ?></p><?php } ?>
						</div>
					</div>
					<div class="detail_section_inr">
						<div class="detail_section_left02">
							<?php if( get_sub_field('head_area_cap10_img10_area10_cap9') ) { ?><p class="cap_t"><?php the_sub_field('head_area_cap10_img10_area10_cap9'); ?></p><?php } ?>
							<?php if( get_sub_field('head_area_cap10_img10_area10_img9') ) { ?><?php $imgid = get_sub_field('head_area_cap10_img10_area10_img9');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="360" height="255" alt="<?php if( get_sub_field('head_area_cap10_img10_area10_cap9') ) { the_sub_field('head_area_cap10_img10_area10_cap9');} ?>"><?php } ?>
						</div>
						<div class="detail_section_right02">
							<?php if( get_sub_field('head_area_cap10_img10_area10_cap9') ) { ?><p class="cap_t inr_pc">&nbsp;</p><?php } ?>
							<?php if( get_sub_field('head_area_cap10_img10_area10_area9') ) { ?><p><?php the_sub_field('head_area_cap10_img10_area10_area9'); ?></p><?php } ?>
						</div>
					</div>
					<div class="detail_section_inr">
						<div class="detail_section_left02">
							<?php if( get_sub_field('head_area_cap10_img10_area10_cap10') ) { ?><p class="cap_t"><?php the_sub_field('head_area_cap10_img10_area10_cap10'); ?></p><?php } ?>
							<?php if( get_sub_field('head_area_cap10_img10_area10_img10') ) { ?><?php $imgid = get_sub_field('head_area_cap10_img10_area10_img10');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="360" height="255" alt="<?php if( get_sub_field('head_area_cap10_img10_area10_cap10') ) { the_sub_field('head_area_cap10_img10_area10_cap10');} ?>"><?php } ?>
						</div>
						<div class="detail_section_right02">
							<?php if( get_sub_field('head_area_cap10_img10_area10_cap10') ) { ?><p class="cap_t inr_pc">&nbsp;</p><?php } ?>
							<?php if( get_sub_field('head_area_cap10_img10_area10_area10') ) { ?><p><?php the_sub_field('head_area_cap10_img10_area10_area10'); ?></p><?php } ?>
						</div>
					</div>
				</section>
			<?php elseif(get_row_layout() == 'art_img2_cap2') : ?>
				<section class="detail_section">
					<div class="detail_section_inr">
						<div class="detail_section_left">
							<?php if( get_sub_field('art_img2_cap2_img1') ) { ?><?php $imgid = get_sub_field('art_img2_cap2_img1');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="480" height="340" alt="<?php the_sub_field('art_img2_cap2_cap1'); ?>"><?php } ?>
							<?php if( get_sub_field('art_img2_cap2_cap1') ) { ?><p class="cap_b"><?php the_sub_field('art_img2_cap2_cap1'); ?></p><?php } ?>
						</div>
						<div class="detail_section_right">
							<?php if( get_sub_field('art_img2_cap2_img2') ) { ?><?php $imgid = get_sub_field('art_img2_cap2_img2');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="480" height="340" alt="<?php the_sub_field('art_img2_cap2_cap2'); ?>"><?php } ?>
							<?php if( get_sub_field('art_img2_cap2_cap2') ) { ?><p class="cap_b"><?php the_sub_field('art_img2_cap2_cap2'); ?></p><?php } ?>
						</div>
					</div>
				</section>
			<?php elseif(get_row_layout() == 'art_img_head_area') : ?>
				<section class="detail_section">
					<div class="detail_section_inr">
						<div class="detail_section_left">
							<?php if( get_sub_field('art_img_head_area_img1') ) { ?><?php $imgid = get_sub_field('art_img_head_area_img1');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="480" height="340" alt="アートブライトカラー"><?php } ?>
						</div>
						<div class="detail_section_right">
							<h3><?php the_sub_field('art_img_head_area_head'); ?></h3>
							<p><?php the_sub_field('art_img_head_area_area'); ?></p>
						</div>
					</div>
				</section>
				
			<?php elseif(get_row_layout() == 'art_head_area_img2_cap2') : ?>
				<section class="detail_section">
					<div class="detail_section_inr02">
						<h3><?php the_sub_field('art_head_area_img2_cap2_head'); ?></h3>
						<p><?php the_sub_field('art_head_area_img2_cap2_area'); ?></p> 
					</div>
					<div class="detail_section_inr">
						<div class="detail_section_left">
							<?php if( get_sub_field('art_head_area_img2_cap2_img1') ) { ?><?php $imgid = get_sub_field('art_head_area_img2_cap2_img1');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="480" height="340" alt="<?php the_sub_field('art_head_area_img2_cap2_cap1'); ?>"><?php } ?>
							<p class="cap_b"><?php the_sub_field('art_head_area_img2_cap2_cap1'); ?></p>
						</div>
						<div class="detail_section_right">
							<?php if( get_sub_field('art_head_area_img2_cap2_img2') ) { ?><?php $imgid = get_sub_field('art_head_area_img2_cap2_img2');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="480" height="340" alt="<?php the_sub_field('art_head_area_img2_cap2_cap2'); ?>"><?php } ?>
							<p class="cap_b"><?php the_sub_field('art_head_area_img2_cap2_cap2'); ?></p>
						</div>
					</div>
				</section>
			<?php elseif(get_row_layout() == 'art_head_area_img2_cap2_area_table_area_area_table_area') : ?>
				<section class="detail_section">
					<div class="detail_section_inr02">
						<h3><?php the_sub_field('art_head_area_img2_cap2_area_table_area_area_table_area_head'); ?></h3>
						<p><?php the_sub_field('art_head_area_img2_cap2_area_table_area_area_table_area_area'); ?></p>
					</div>
					<div class="detail_section_inr">
						<div class="detail_section_left">
							<?php if( get_sub_field('art_head_area_img2_cap2_area_table_area_area_table_area_img1') ) { ?><?php $imgid = get_sub_field('art_head_area_img2_cap2_area_table_area_area_table_area_img1');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="480" height="340" alt="<?php the_sub_field('art_head_area_img2_cap2_area_table_area_area_table_area_cap1'); ?>"><?php } ?>
							<p class="cap_b"><?php the_sub_field('art_head_area_img2_cap2_area_table_area_area_table_area_cap1'); ?></p>
						</div>
						<div class="detail_section_right">
							<?php if( get_sub_field('art_head_area_img2_cap2_area_table_area_area_table_area_img2') ) { ?><?php $imgid = get_sub_field('art_head_area_img2_cap2_area_table_area_area_table_area_img2');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="480" height="340" alt="<?php the_sub_field('art_head_area_img2_cap2_area_table_area_area_table_area_cap2'); ?>"><?php } ?>
							<p class="cap_b"><?php the_sub_field('art_head_area_img2_cap2_area_table_area_area_table_area_cap2'); ?></p>
						</div>
					</div>
					<div class="detail_section_inr02">
						<p><?php the_sub_field('art_head_area_img2_cap2_area_table_area_area_table_area_area2'); ?></p>
						<div class="touch-caption">
							<p class="fa fa-hand-o-down fa-lg">スライドすると全体を表示します。</p>
						</div>
						<div class="detail_section_inr_table">
							<table class="detail_table SCROLL">
								<tbody>
									<?php the_sub_field('art_head_area_img2_cap2_area_table_area_area_table_area_table1'); ?>
								</tbody>
							</table>
						</div>
						<p><?php the_sub_field('art_head_area_img2_cap2_area_table_area_area_table_area_area3'); ?></p>
					</div>
				</section>
			<?php elseif(get_row_layout() == 'art_head_area') : ?>
				<section class="detail_section">
					<div class="detail_section_inr02">
						<h3><?php the_sub_field('art_head_area_head'); ?></h3>
						<p><?php the_sub_field('art_head_area_area'); ?></p>
					</div>
				</section>
			<?php elseif(get_row_layout() == 'data-flex__area') : ?>
				<section class="data-flex_006">
					<?php if( get_sub_field('midasi') ) { ?><p class="data-flex__title"><?php the_sub_field('midasi'); ?></p><?php } ?>
						<?php if( get_sub_field('top_detail_text') ) { ?><p class="data-flex__detail"><?php the_sub_field('top_detail_text'); ?></p><?php } ?>
					<div class="data-flex__area">
						<div class="data-flex__area-left">
							<?php if( get_sub_field('small_midasi-left') ) { ?><p class="data-flex__small-title"><?php the_sub_field('small_midasi-left'); ?></p><?php } ?>
							<?php if( get_sub_field('img-left') ) { ?><?php $imgid = get_sub_field('img-left');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="360" height="255" alt="<?php if( get_sub_field('cap__left') ) { the_sub_field('cap__left');} ?>"><?php } ?>
							<?php if( get_sub_field('cap__left') ) { ?><p class="caption"><?php the_sub_field('cap__left'); ?></p><?php } ?>
						</div>
						<div class="data-flex__area-right">

							<?php if( get_sub_field('small_midasi-right') ) { ?><p class="data-flex__small-title"><?php the_sub_field('small_midasi-right'); ?></p><?php } ?>
							<?php if( get_sub_field('img-right') ) { ?><?php $imgid = get_sub_field('img-right');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="360" height="255" alt="<?php if( get_sub_field('cap__right') ) { the_sub_field('cap__right');} ?>"><?php } ?>
							<?php if( get_sub_field('cap__right') ) { ?><p class="caption"><?php the_sub_field('cap__right'); ?></p><?php } ?>
						</div>
					</div>
					<?php if( get_sub_field('detail_text') ) { ?><p class="data-flex__area-detail"><?php the_sub_field('detail_text'); ?></p><?php } ?>
				</section>
			<?php elseif(get_row_layout() == 'img_rightcap') : ?>
				<section class="data-flex_007">
					<?php if( get_sub_field('img_left') ) { ?><?php $imgid = get_sub_field('img_left');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="360" height="255" alt="<?php if( get_sub_field('text_right') ) { the_sub_field('text_right');} ?>"><?php } ?>
					<?php if( get_sub_field('text_right') ) { ?><p class="caption"><?php the_sub_field('text_right'); ?></p><?php } ?>
				</section>
			<?php elseif(get_row_layout() == '08_midasi_setumei_img-2') : ?>
				<section class="data_008">
					<div class="data_008_flex">
						<?php if( get_sub_field('08_midashi') ) { ?><p class="midasi"><?php the_sub_field('08_midashi'); ?></p><?php } ?>
						<?php if( get_sub_field('08_bunsyo') ) { ?><p class="bunsyo"><?php the_sub_field('08_bunsyo'); ?></p><?php } ?>
					</div>
					<?php if( get_sub_field('08_img') ) { ?><?php $imgid = get_sub_field('08_img');$img = wp_get_attachment_image_src( $imgid , 'full' ); ?><img src="<?php echo $img[0]; ?>" width="360" height="255" alt="<?php if( get_sub_field('text_right') ) { the_sub_field('text_right');} ?>"><?php } ?>
				</section>
			<?php elseif(get_row_layout() == 'カタログ') : ?>
				<section class="data_008">
					<div class="data_008_flex">
						<p class="midasi">カタログダウンロード</p>
						<a style="background-color: #000;color: #fff;padding: 15px 30px;" class="linkbox" href="<?php the_sub_field('カタログファイル'); ?>"><?php the_sub_field('linkテキスト'); ?></a>
					</div>
				</section>
			<?php endif; ?>
	<?php endwhile; ?>
<!-- 	comments_template(); -->
</div>

<?php get_footer(); ?>