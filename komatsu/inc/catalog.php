<p class="markertitle">製品カタログ</p>
	<?php
	$terms = get_the_terms( $post->ID, 'items_name');
	if($terms){
		foreach ( $terms as $term ){
			if($term->slug == 'ninja'){
				echo '<a href="';echo get_template_directory_uri().'/catalog/ninja.pdf" target="_blank" rel="noopener" class="cataloglink">';
			}elseif($term->slug == 'ninjasheet'){
				echo '<a href="';echo get_template_directory_uri().'/catalog/ninjaseat.pdf" target="_blank" rel="noopener" class="cataloglink">';
			}elseif($term->slug == 'marker'){
				echo '<a href="';echo get_template_directory_uri().'/catalog/marker.pdf" target="_blank" rel="noopener" class="cataloglink">';
			}elseif($term->slug == 'rope'){
				echo '<a href="';echo get_template_directory_uri().'/catalog/rope.pdf" target="_blank" rel="noopener" class="cataloglink">';
			}elseif($term->slug == 'art'){
				echo '<a href="';echo get_template_directory_uri().'/catalog/art.pdf" target="_blank" rel="noopener" class="cataloglink">';
			}elseif($term->slug == 'pikala'){
				echo '<a href="';echo get_template_directory_uri().'/catalog/pikala.zip" target="_blank" rel="noopener" class="cataloglink">';
			}elseif($term->slug == 'brightcoat'){
				echo '<a href="';echo get_template_directory_uri().'/catalog/brightcoat.pdf" target="_blank" rel="noopener" class="cataloglink">';
			}elseif($term->slug == 'reflection'){
				echo '<a href="';echo get_template_directory_uri().'/catalog/reflection.pdf" target="_blank" rel="noopener" class="cataloglink">';
			}elseif($term->slug == 'no1'){
				echo '<a href="';echo get_template_directory_uri().'/catalog/no1.pdf" target="_blank" rel="noopener" class="cataloglink">';
			}elseif($term->slug == 'printcutting'){
				echo '<a href="';echo get_template_directory_uri().'/catalog/printcutting.pdf" target="_blank" rel="noopener" class="cataloglink">';
			}elseif($term->slug == 'night'){
				echo '<a href="';echo get_template_directory_uri().'/catalog/night.pdf" target="_blank" rel="noopener" class="cataloglink">';
			}elseif($term->slug == 'chikuko'){
				echo '<a href="';echo get_template_directory_uri().'/catalog/chikuko.pdf" target="_blank" rel="noopener" class="cataloglink">';
			}elseif($term->slug == 'chikukoseat'){
				echo '<a href="';echo get_template_directory_uri().'/catalog/chikukoseat.pdf" target="_blank" rel="noopener" class="cataloglink">';
			}elseif($term->slug == 'chikukosticker'){
				echo '<a href="';echo get_template_directory_uri().'/catalog/chikukosticker.pdf" target="_blank" rel="noopener" class="cataloglink">';
			}elseif($term->slug == 'chain'){
				echo '<a href="';echo get_template_directory_uri().'/catalog/chain.pdf" target="_blank" rel="noopener" class="cataloglink">';
			}elseif($term->slug == 'keiko'){
				echo '<a href="';echo get_template_directory_uri().'/catalog/keiko.pdf" target="_blank" rel="noopener" class="cataloglink">';
			}elseif($term->slug == 'ninjaseat'){
				echo '<a href="';echo get_template_directory_uri().'/catalog/keiko.pdf" target="_blank" rel="noopener" class="cataloglink">';
			}
		}
	}
	?>
		<p class="text"><?php $terms = get_the_terms( $post->ID, 'items_name');if($terms){foreach ( $terms as $term ){echo $term->name;}} ?>
<img class="icon" src="<?php echo get_template_directory_uri(); ?>/assets/images/common/catalog_icon02.svg" width="28" height="24" alt=""></p>
	</a>
	
<!--
	<p class="text">ダウンロードにはパスワードが必要です。<br>資料をご希望の際、まずはこちらからお問い合わせください。</p>
	<?php
	$terms = get_the_terms( $post->ID, 'items_name');
	if($terms){
		foreach ( $terms as $term ){
			echo '<a class="cataloglink" href="/contactpdf/?param='.$term->slug, '" onClick="ga(\'send\',\'event\',\'password-click\',\'click\',\''.$term->slug,'\')">'; 
		}
	}
	?>
		<p class="text">カタログ請求</p>
	</a>
-->